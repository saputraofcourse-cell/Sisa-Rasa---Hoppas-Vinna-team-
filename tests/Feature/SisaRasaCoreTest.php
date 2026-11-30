<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Dispute;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\SurplusOffer;
use App\Models\User;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class SisaRasaCoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test 1: Haversine distance formula calculation in MySQL query
     */
    public function test_haversine_distance_calculation_in_mysql(): void
    {
        // Tebet coordinates
        $tebetLat = -6.2289123;
        $tebetLng = 106.8528456;

        $offers = SurplusOffer::query()
            ->active()
            ->nearLocation($tebetLat, $tebetLng, 25.0)
            ->orderBy('distance', 'asc')
            ->get();

        $this->assertNotEmpty($offers, 'Penawaran terdekat harus ditemukan');

        // First offer should be within 0.1km (Tebet store itself)
        $nearest = $offers->first();
        $this->assertNotNull($nearest->distance);
        $this->assertLessThan(1.0, (float) $nearest->distance, 'Toko di Tebet harus berjarak < 1km dari Tebet');

        // Distance should be ascending
        $distances = $offers->pluck('distance')->map(fn($d) => (float) $d)->toArray();
        $sorted = $distances;
        sort($sorted);
        $this->assertEquals($sorted, $distances, 'Hasil penawaran harus urut dari jarak terdekat');
    }

    /**
     * Test 2: Database transaction & row locking prevents overselling
     */
    public function test_transaction_prevents_overselling_when_stock_is_limited(): void
    {
        $merchant = Merchant::where('verification_status', 'approved')->first();
        $category = Category::first();
        $buyer1 = User::where('role', 'buyer')->where('status', 'active')->first();
        $buyer2 = User::factory()->create(['role' => 'buyer', 'status' => 'active']);

        // Create offer with ONLY 1 remaining qty
        $offer = SurplusOffer::create([
            'merchant_id' => $merchant->id,
            'category_id' => $category->id,
            'title' => 'Stok Terbatas Hanya 1 Porsi',
            'offer_type' => 'specific_item',
            'original_price' => 50000,
            'discounted_price' => 20000,
            'total_qty' => 1,
            'remaining_qty' => 1,
            'pickup_start_at' => now(),
            'pickup_end_at' => now()->addHours(3),
            'status' => 'active',
        ]);

        // Buyer 1 orders the last item
        $response1 = $this->actingAs($buyer1)->post(route('buyer.orders.checkout', $offer->id), [
            'quantity' => 1,
        ]);
        $response1->assertRedirect();

        // Refresh offer from DB
        $offer->refresh();
        $this->assertEquals(0, $offer->remaining_qty, 'Sisa stok harus menjadi 0');
        $this->assertEquals('sold_out', $offer->status, 'Status penawaran harus berubah menjadi sold_out');

        // Buyer 2 attempts to order the same offer -> must be rejected
        $response2 = $this->actingAs($buyer2)->post(route('buyer.orders.checkout', $offer->id), [
            'quantity' => 1,
        ]);
        $response2->assertSessionHas('error');

        // Only 1 order should exist for this offer
        $this->assertEquals(1, Order::where('surplus_offer_id', $offer->id)->count());
    }

    /**
     * Test 3: QR Code SVG Generator works and contains valid SVG tag
     */
    public function test_qr_code_svg_generation(): void
    {
        $token = (string) Str::uuid();
        $svg = QrCodeService::generateSvg($token, 200, 2);

        $this->assertNotEmpty($svg);
        $this->assertStringContainsString('<svg', $svg);
        $this->assertStringContainsString('</svg>', $svg);
    }

    /**
     * Test 4: Merchant pickup verification flow
     */
    public function test_merchant_pickup_verification_flow(): void
    {
        $merchantUser = User::where('email', 'baker@sisarasa.id')->first();
        $buyer = User::where('email', 'buyer@sisarasa.id')->first();
        $merchant = $merchantUser->merchant;

        $offer = SurplusOffer::where('merchant_id', $merchant->id)->active()->first();

        // Create an active order
        $order = Order::create([
            'order_code' => 'SSR-TEST-001',
            'qr_token' => (string) Str::uuid(),
            'user_id' => $buyer->id,
            'surplus_offer_id' => $offer->id,
            'quantity' => 1,
            'total_amount' => $offer->discounted_price,
            'status' => 'paid_ready_for_pickup',
        ]);

        // Merchant looks up order via verification terminal
        $responseLookup = $this->actingAs($merchantUser)->get(route('merchant.verify.index', ['code' => 'SSR-TEST-001']));
        $responseLookup->assertOk();
        $responseLookup->assertSee('SSR-TEST-001');

        // Merchant confirms pickup
        $responseConfirm = $this->actingAs($merchantUser)->post(route('merchant.verify.pickup', $order->id));
        $responseConfirm->assertRedirect(route('merchant.verify.index'));

        $order->refresh();
        $this->assertEquals('picked_up', $order->status);
        $this->assertNotNull($order->picked_up_at);
    }

    /**
     * Test 5: Suspended user middleware prevents access
     */
    public function test_suspended_user_is_prevented(): void
    {
        $suspendedUser = User::where('email', 'troublemaker@sisarasa.id')->first();

        $response = $this->actingAs($suspendedUser)->get(route('buyer.orders.index'));
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /**
     * Test 6: Admin dispute resolution flow
     */
    public function test_admin_dispute_refund_resolution(): void
    {
        $admin = User::where('role', 'admin')->first();
        $dispute = Dispute::where('resolution_status', 'open')->first();

        $this->assertNotNull($dispute);

        $response = $this->actingAs($admin)->post(route('admin.disputes.resolve', $dispute->id), [
            'resolution_status' => 'resolved_refund',
            'admin_notes' => 'Toko terbukti tutup saat jam pengambilan. Dana dikembalikan ke pembeli.',
        ]);

        $response->assertRedirect(route('admin.disputes.index'));

        $dispute->refresh();
        $this->assertEquals('resolved_refund', $dispute->resolution_status);
        $this->assertEquals('cancelled', $dispute->order->status);
    }

    /**
     * Test 7: Merchant can upload food photo when creating & updating offers, and soft delete preserves orders
     */
    public function test_merchant_can_upload_food_photo_and_soft_delete_preserves_orders(): void
    {
        Storage::fake('public');

        $merchantUser = User::where('email', 'baker@sisarasa.id')->first();
        $buyer = User::where('email', 'buyer@sisarasa.id')->first();
        $category = Category::first();

        $file = UploadedFile::fake()->image('croissant.jpg', 800, 600);

        $response = $this->actingAs($merchantUser)->post(route('merchant.offers.store'), [
            'category_id' => $category->id,
            'title' => 'Paket Croissant Hangat',
            'image' => $file,
            'offer_type' => 'specific_item',
            'original_price' => 50000,
            'discounted_price' => 25000,
            'total_qty' => 3,
            'pickup_date' => now()->format('Y-m-d'),
            'pickup_start_time' => now()->subMinutes(10)->format('H:i'),
            'pickup_end_time' => now()->addHours(2)->format('H:i'),
            'status' => 'active',
        ]);

        $response->assertRedirect(route('merchant.offers.index'));

        $offer = SurplusOffer::where('title', 'Paket Croissant Hangat')->firstOrFail();
        $this->assertNotNull($offer->image_path);
        Storage::disk('public')->assertExists($offer->image_path);

        // Buyer checks out and then merchant soft-deletes offer
        $this->actingAs($buyer)->post(route('buyer.orders.checkout', $offer->id), [
            'quantity' => 1,
        ])->assertRedirect();

        $order = Order::where('surplus_offer_id', $offer->id)->firstOrFail();

        $this->actingAs($merchantUser)->delete(route('merchant.offers.destroy', $offer->id))
            ->assertRedirect(route('merchant.offers.index'));

        $this->assertSoftDeleted('surplus_offers', ['id' => $offer->id]);
        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertEquals($offer->id, $order->fresh()->surplusOffer->id);
    }

    /**
     * Test 7b: Merchant without store profile can open edit profile page without crashing
     */
    public function test_merchant_without_profile_can_access_edit_profile_page(): void
    {
        $merchantUser = User::factory()->create(['role' => 'merchant', 'status' => 'active']);

        $this->actingAs($merchantUser)
            ->get(route('merchant.profile.edit'))
            ->assertOk();
    }

    /**
     * Test 8: Platform settings apply to checkout fee & no-show grace period, and dispute rejection restores order status
     */
    public function test_platform_settings_and_dispute_rejection_restore_status(): void
    {
        Cache::forever('setting_platform_fee', 2000);
        Cache::forever('setting_pickup_grace_minutes', 30);

        $merchantUser = User::where('email', 'baker@sisarasa.id')->first();
        $buyer = User::where('email', 'buyer@sisarasa.id')->first();
        $admin = User::where('role', 'admin')->first();
        $offer = SurplusOffer::where('merchant_id', $merchantUser->merchant->id)->active()->firstOrFail();

        // Ensure pickup window hasn't ended yet
        $offer->update([
            'pickup_start_at' => now()->subHour(),
            'pickup_end_at' => now()->addHour(),
        ]);

        $this->actingAs($buyer)->post(route('buyer.orders.checkout', $offer->id), [
            'quantity' => 1,
        ])->assertRedirect();

        $order = Order::where('user_id', $buyer->id)->latest('id')->firstOrFail();
        $this->assertEquals($offer->discounted_price + 2000, (float) $order->total_amount);

        // Premature no-show must be blocked during pickup window + grace period
        $this->actingAs($merchantUser)->post(route('merchant.verify.no-show', $order->id))
            ->assertSessionHas('error');
        $this->assertEquals('paid_ready_for_pickup', $order->fresh()->status);

        // Buyer disputes, admin rejects -> status restored to paid_ready_for_pickup
        $this->actingAs($buyer)->post(route('buyer.orders.dispute', $order->id), [
            'reason_category' => 'Kendala Lainnya',
            'description' => 'Pembeli mengajukan kendala pengujian untuk verifikasi alur penolakan.',
        ])->assertSessionHas('success');

        $dispute = Dispute::where('order_id', $order->id)->firstOrFail();
        $this->assertEquals('paid_ready_for_pickup', $dispute->previous_order_status);

        $this->actingAs($admin)->post(route('admin.disputes.resolve', $dispute->id), [
            'resolution_status' => 'resolved_rejected',
            'admin_notes' => 'Tidak terbukti ada pelanggaran toko.',
        ])->assertRedirect(route('admin.disputes.index'));

        $this->assertEquals('paid_ready_for_pickup', $order->fresh()->status);
    }

    /**
     * Test 9: Merchant registration supports structured address & operating days, and buyer cancellation restores quota
     */
    public function test_merchant_structured_registration_and_buyer_cancel_restores_quota(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Bu Oyon',
            'email' => 'warungoyon@sisarasa.id',
            'phone' => '081288887777',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'merchant',
            'store_name' => 'Warung Bu Oyon',
            'province' => 'JAWA BARAT',
            'city' => 'KAB. SUBANG',
            'district' => 'SUBANG',
            'postal_code' => '41211',
            'street_address' => 'Jalan Mayor Dedeng Cimerta Gg Palasari, RT.20/RW.7, Pasirkareumbi',
            'address_detail' => 'Patokan Warung Bu Oyon',
            'operating_hours' => '08:00 - 20:00 WIB',
            'operating_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
            'latitude' => -6.5715,
            'longitude' => 107.7587,
        ]);

        $response->assertRedirect(route('merchant.dashboard'));

        $merchant = Merchant::where('store_name', 'Warung Bu Oyon')->firstOrFail();
        $this->assertEquals('JAWA BARAT', $merchant->province);
        $this->assertEquals('KAB. SUBANG', $merchant->city);
        $this->assertEquals('Senin, Selasa, Rabu, Kamis, Jumat', $merchant->operating_days);
        $this->assertStringContainsString('41211', $merchant->address);

        // Buyer cancels order and restores quota
        $buyer = User::where('role', 'buyer')->where('status', 'active')->firstOrFail();
        $offer = SurplusOffer::active()->firstOrFail();
        $initialQty = $offer->remaining_qty;

        $this->actingAs($buyer)->post(route('buyer.orders.checkout', $offer->id), [
            'quantity' => 1,
        ])->assertRedirect();

        $order = Order::where('user_id', $buyer->id)->latest('id')->firstOrFail();
        $this->assertEquals($initialQty - 1, $offer->fresh()->remaining_qty);

        $this->actingAs($buyer)->post(route('buyer.orders.cancel', $order->id))
            ->assertSessionHas('info');

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals($initialQty, $offer->fresh()->remaining_qty);
    }
}
