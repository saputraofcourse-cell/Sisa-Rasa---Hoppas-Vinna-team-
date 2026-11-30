<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dispute;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\Review;
use App\Models\SurplusOffer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Categories
        $categories = [
            ['name' => 'Roti & Pastri', 'slug' => 'roti-pastry', 'icon' => 'croissant', 'is_active' => true],
            ['name' => 'Makanan Berat', 'slug' => 'makanan-berat', 'icon' => 'bowl-food', 'is_active' => true],
            ['name' => 'Sayur & Buah', 'slug' => 'sayur-buah', 'icon' => 'carrot', 'is_active' => true],
            ['name' => 'Minuman', 'slug' => 'minuman-kopi', 'icon' => 'mug-hot', 'is_active' => true],
            ['name' => 'Camilan', 'slug' => 'camilan', 'icon' => 'cookie', 'is_active' => true],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 2. Seed Users
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@sisarasa.id'],
            [
                'name' => 'Administrator SisaRasa',
                'phone' => '082127241060',
                'role' => 'admin',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        // Buyer
        $buyer = User::firstOrCreate(
            ['email' => 'buyer@sisarasa.id'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081233334444',
                'role' => 'buyer',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );

        // Suspended Buyer
        $suspendedUser = User::firstOrCreate(
            ['email' => 'troublemaker@sisarasa.id'],
            [
                'name' => 'Akun Ditangguhkan',
                'phone' => '081200000000',
                'role' => 'buyer',
                'status' => 'suspended',
                'password' => Hash::make('password'),
            ]
        );

        // Merchant 1: Bakery (Jakarta Selatan)
        $userMerchant1 = User::firstOrCreate(
            ['email' => 'baker@sisarasa.id'],
            [
                'name' => 'Chef Pierre (Roti Berkah)',
                'phone' => '081211112222',
                'role' => 'merchant',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $merchant1 = Merchant::firstOrCreate(
            ['user_id' => $userMerchant1->id],
            [
                'store_name' => 'Roti Berkah Artisan Bakery',
                'description' => 'Toko roti artisan dengan bahan premium. Roti harian kami dipanggang setiap pagi dan makanan berlebih di sore hari kami jual dengan harga hemat!',
                'address' => 'Jl. Tebet Raya No. 42, Tebet Timur, Jakarta Selatan',
                'latitude' => -6.2289123,
                'longitude' => 106.8528456,
                'operating_hours' => '08:00 - 21:00 WIB',
                'verification_status' => 'approved',
            ]
        );

        // Merchant 2: Resto (Jakarta Pusat)
        $userMerchant2 = User::firstOrCreate(
            ['email' => 'resto@sisarasa.id'],
            [
                'name' => 'Ibu Siti (Dapur Nusantara)',
                'phone' => '081255556666',
                'role' => 'merchant',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $merchant2 = Merchant::firstOrCreate(
            ['user_id' => $userMerchant2->id],
            [
                'store_name' => 'Dapur Nusantara Surplus',
                'description' => 'Masakan khas nusantara higienis dan nikmat. Porsi lebih dari prasmanan dan catering siang kami kurasi hangat untuk dinikmati saat makan malam.',
                'address' => 'Jl. HOS Cokroaminoto No. 18, Menteng, Jakarta Pusat',
                'latitude' => -6.1925345,
                'longitude' => 106.8331234,
                'operating_hours' => '10:00 - 22:00 WIB',
                'verification_status' => 'approved',
            ]
        );

        // Merchant 3: Fresh Market (Jakarta Selatan)
        $userMerchant3 = User::firstOrCreate(
            ['email' => 'salad@sisarasa.id'],
            [
                'name' => 'Rian (Fresh Green Mart)',
                'phone' => '081277778888',
                'role' => 'merchant',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $merchant3 = Merchant::firstOrCreate(
            ['user_id' => $userMerchant3->id],
            [
                'store_name' => 'Fresh Green Mart & Salad Bar',
                'description' => 'Pasar mini organik dan salad bar sehat. Potongan buah segar, sayur hidroponik, dan cold pressed juice siap dinikmati.',
                'address' => 'Jl. Senopati No. 88, Kebayoran Baru, Jakarta Selatan',
                'latitude' => -6.2367890,
                'longitude' => 106.8091234,
                'operating_hours' => '09:00 - 20:30 WIB',
                'verification_status' => 'approved',
            ]
        );

        // Merchant 4: Pending Verification
        $userMerchant4 = User::firstOrCreate(
            ['email' => 'newtoko@sisarasa.id'],
            [
                'name' => 'Hendra (Kedai Kopi Senja)',
                'phone' => '081299998888',
                'role' => 'merchant',
                'status' => 'active',
                'password' => Hash::make('password'),
            ]
        );
        $merchant4 = Merchant::firstOrCreate(
            ['user_id' => $userMerchant4->id],
            [
                'store_name' => 'Kedai Kopi & Donat Senja',
                'description' => 'Donat kentang empuk aneka topping dan kopi susu gula aren buatan sendiri.',
                'address' => 'Jl. K.H. Mas Mansyur No. 55, Tanah Abang, Jakarta Pusat',
                'latitude' => -6.1872111,
                'longitude' => 106.8145222,
                'operating_hours' => '07:00 - 19:00 WIB',
                'verification_status' => 'pending',
                'rejection_reason' => null,
            ]
        );

        // 3. Seed Surplus Offers
        $today = Carbon::today();

        // Offer 1: Surprise Bag Roti (Tebet)
        $offer1 = SurplusOffer::create([
            'merchant_id' => $merchant1->id,
            'category_id' => $categoryModels['roti-pastry']->id,
            'title' => 'Surprise Bag Roti Artisan & Pastry',
            'offer_type' => 'surprise_bag',
            'original_price' => 85000,
            'discounted_price' => 32000,
            'total_qty' => 10,
            'remaining_qty' => 7,
            'pickup_start_at' => $today->copy()->setTime(17, 30),
            'pickup_end_at' => $today->copy()->setTime(21, 00),
            'allergen_notes' => 'Mengandung gluten, telur, susu, dan kemungkinan jejak kacang.',
            'status' => 'active',
        ]);

        // Offer 2: Croissant Almond (Tebet)
        $offer2 = SurplusOffer::create([
            'merchant_id' => $merchant1->id,
            'category_id' => $categoryModels['roti-pastry']->id,
            'title' => 'Paket 3 Pcs Croissant Almond & Cinnamon Danish',
            'offer_type' => 'specific_item',
            'original_price' => 60000,
            'discounted_price' => 24000,
            'total_qty' => 5,
            'remaining_qty' => 3,
            'pickup_start_at' => $today->copy()->setTime(18, 00),
            'pickup_end_at' => $today->copy()->setTime(20, 45),
            'allergen_notes' => 'Mengandung kacang almond, gandum (gluten), susu sapi.',
            'status' => 'active',
        ]);

        // Offer 3: Paket Nasi Gudeg (Menteng)
        $offer3 = SurplusOffer::create([
            'merchant_id' => $merchant2->id,
            'category_id' => $categoryModels['makanan-berat']->id,
            'title' => 'Paket Nasi Gudeg Komplit Ayam Suwir & Telur',
            'offer_type' => 'specific_item',
            'original_price' => 45000,
            'discounted_price' => 18000,
            'total_qty' => 8,
            'remaining_qty' => 5,
            'pickup_start_at' => $today->copy()->setTime(16, 30),
            'pickup_end_at' => $today->copy()->setTime(21, 30),
            'allergen_notes' => 'Mengandung santan kelapa dan telur.',
            'status' => 'active',
        ]);

        // Offer 4: Surprise Bag Prasmanan (Menteng)
        $offer4 = SurplusOffer::create([
            'merchant_id' => $merchant2->id,
            'category_id' => $categoryModels['makanan-berat']->id,
            'title' => 'Mystery Box Lauk Pauk Nusantara Senja',
            'offer_type' => 'surprise_bag',
            'original_price' => 70000,
            'discounted_price' => 28000,
            'total_qty' => 6,
            'remaining_qty' => 4,
            'pickup_start_at' => $today->copy()->setTime(17, 00),
            'pickup_end_at' => $today->copy()->setTime(21, 00),
            'allergen_notes' => 'Campuran aneka lauk harian (ayam, sayur, tempe, tahu). Bisa mengandung cabai/pedas.',
            'status' => 'active',
        ]);

        // Offer 5: Surprise Bag Buah & Salad (Senopati)
        $offer5 = SurplusOffer::create([
            'merchant_id' => $merchant3->id,
            'category_id' => $categoryModels['sayur-buah']->id,
            'title' => 'Fresh Bowl Salad Buah & Sayuran Organik',
            'offer_type' => 'surprise_bag',
            'original_price' => 90000,
            'discounted_price' => 35000,
            'total_qty' => 7,
            'remaining_qty' => 6,
            'pickup_start_at' => $today->copy()->setTime(16, 00),
            'pickup_end_at' => $today->copy()->setTime(20, 00),
            'allergen_notes' => 'Dressing mayones mengandung telur, opsi yogurt mengandung susu.',
            'status' => 'active',
        ]);

        // 4. Seed Sample Orders for Buyer
        // Order 1: Ready for pickup (active ticket ready to test)
        $orderActive = Order::create([
            'order_code' => 'SSR-' . date('Ymd') . '-A101',
            'qr_token' => (string) Str::uuid(),
            'user_id' => $buyer->id,
            'surplus_offer_id' => $offer1->id,
            'quantity' => 1,
            'total_amount' => 32000,
            'status' => 'paid_ready_for_pickup',
            'picked_up_at' => null,
            'created_at' => now()->subMinutes(25),
        ]);

        // Order 2: Already Picked Up with Review
        $orderPickedUp = Order::create([
            'order_code' => 'SSR-' . date('Ymd', strtotime('-1 day')) . '-B202',
            'qr_token' => (string) Str::uuid(),
            'user_id' => $buyer->id,
            'surplus_offer_id' => $offer3->id,
            'quantity' => 1,
            'total_amount' => 18000,
            'status' => 'picked_up',
            'picked_up_at' => now()->subDay()->setTime(19, 15),
            'created_at' => now()->subDay()->setTime(17, 00),
        ]);

        Review::create([
            'order_id' => $orderPickedUp->id,
            'user_id' => $buyer->id,
            'merchant_id' => $merchant2->id,
            'rating' => 5,
            'comment' => 'Porsinya sangat banyak dan rasanya masih hangat saat diambil! Sangat menghemat pengeluaran makan malam.',
        ]);

        // Order 3: Order with Dispute for testing admin dispute flow
        $orderDisputed = Order::create([
            'order_code' => 'SSR-' . date('Ymd', strtotime('-2 days')) . '-C303',
            'qr_token' => (string) Str::uuid(),
            'user_id' => $buyer->id,
            'surplus_offer_id' => $offer2->id,
            'quantity' => 1,
            'total_amount' => 24000,
            'status' => 'disputed',
            'picked_up_at' => null,
            'created_at' => now()->subDays(2),
        ]);

        Dispute::create([
            'order_id' => $orderDisputed->id,
            'user_id' => $buyer->id,
            'reason_category' => 'Toko Tutup Saat Jam Ambil',
            'description' => 'Saya datang ke toko pukul 19:30 sesuai jam pengambilan di tiket, namun rolling door toko sudah ditutup dan staf tidak ada.',
            'resolution_status' => 'open',
            'admin_notes' => null,
            'created_at' => now()->subDays(2)->addHours(3),
        ]);
    }
}
