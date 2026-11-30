<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\Review;
use App\Models\SurplusOffer;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display a listing of buyer's orders.
     */
    public function index(Request $request)
    {
        $status = $request->query('tab', 'active'); // active, completed, all

        $query = Order::where('user_id', Auth::id())
            ->with(['surplusOffer.merchant', 'review', 'dispute'])
            ->latest();

        if ($status === 'active') {
            $query->whereIn('status', ['paid_ready_for_pickup', 'pending_payment']);
        } elseif ($status === 'completed') {
            $query->whereIn('status', ['picked_up', 'no_show', 'cancelled', 'disputed']);
        }

        $orders = $query->paginate(10);

        return view('buyer.orders.index', compact('orders', 'status'));
    }

    /**
     * Process checkout with DB Transaction and row locking to prevent overselling.
     */
    public function checkout(Request $request, SurplusOffer $offer)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $qty = (int) $validated['quantity'];
        $user = Auth::user();

        try {
            $platformFee = (float) Cache::get('setting_platform_fee', 0);

            $order = DB::transaction(function () use ($offer, $qty, $user, $platformFee) {
                // 1. Lock the offer row to avoid concurrency / race condition overselling
                $lockedOffer = SurplusOffer::with('merchant.user')->where('id', $offer->id)->lockForUpdate()->firstOrFail();

                // 2. Validate merchant status, availability, and pickup window
                if (!$lockedOffer->merchant || !$lockedOffer->merchant->isApproved() || !$lockedOffer->merchant->user?->isActive()) {
                    throw new \Exception('Maaf, usaha penyedia penawaran ini sedang tidak aktif atau belum terverifikasi.');
                }

                if ($lockedOffer->status !== 'active' || $lockedOffer->remaining_qty < $qty) {
                    throw new \Exception('Maaf, kuota makanan berlebih ini tidak mencukupi atau sudah habis.');
                }

                if (now()->gt($lockedOffer->pickup_end_at)) {
                    throw new \Exception('Maaf, batas waktu pengambilan (pickup window) untuk penawaran ini sudah berakhir.');
                }

                // 3. Decrement atomic remaining quantity
                $lockedOffer->decrement('remaining_qty', $qty);

                // 4. If remaining reaches 0, update status to sold_out
                if ($lockedOffer->remaining_qty <= 0) {
                    $lockedOffer->update(['status' => 'sold_out']);
                }

                // 5. Generate unique order code & QR token
                $orderCode = 'SSR-' . date('Ymd') . '-' . strtoupper(Str::random(5));
                $qrToken = (string) Str::uuid();
                $totalAmount = ($lockedOffer->discounted_price * $qty) + $platformFee;

                // 6. Create Order record
                return Order::create([
                    'order_code' => $orderCode,
                    'qr_token' => $qrToken,
                    'user_id' => $user->id,
                    'surplus_offer_id' => $lockedOffer->id,
                    'quantity' => $qty,
                    'total_amount' => $totalAmount,
                    'status' => 'paid_ready_for_pickup',
                    'picked_up_at' => null,
                ]);
            });

            return redirect()->route('buyer.orders.ticket', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Tunjukkan tiket QR berikut kepada staf usaha saat jam pengambilan.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show active pickup ticket with QR code and merchant directions.
     */
    public function ticket(Order $order)
    {
        // Ensure buyer owns this order or admin
        if ($order->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $order->load(['surplusOffer.merchant', 'surplusOffer.category', 'review', 'dispute']);

        // Generate QR Code SVG
        $qrSvg = QrCodeService::generateSvg($order->qr_token, 260, 2);

        $merchant = $order->surplusOffer->merchant;
        $directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . $merchant->latitude . ',' . $merchant->longitude;

        return view('buyer.orders.ticket', compact('order', 'qrSvg', 'directionsUrl'));
    }

    /**
     * Submit review for picked up order.
     */
    public function storeReview(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$order->canBeReviewed()) {
            return back()->with('error', 'Pesanan ini tidak dapat diulas atau sudah diulas sebelumnya.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'merchant_id' => $order->surplusOffer->merchant_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Terima kasih atas ulasan dan apresiasi Anda untuk penyelamatan makanan ini!');
    }

    /**
     * Open a dispute for problem during pickup or food issue.
     */
    public function storeDispute(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$order->canBeDisputed()) {
            return back()->with('error', 'Pesanan ini tidak dapat diajukan sengketa.');
        }

        $validated = $request->validate([
            'reason_category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Dispute::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'previous_order_status' => $order->status,
            'reason_category' => $validated['reason_category'],
            'description' => $validated['description'],
            'resolution_status' => 'open',
            'admin_notes' => null,
        ]);

        $order->update(['status' => 'disputed']);

        return back()->with('success', 'Tiket sengketa berhasil diajukan. Tim Admin SisaRasa akan segera meninjau dan menyelesaikan kendala Anda.');
    }

    /**
     * Cancel an active order before pickup and restore offer remaining quota.
     */
    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

                if (!$lockedOrder->canBeCancelled()) {
                    throw new \Exception('Pesanan ini tidak dapat dibatalkan karena statusnya sudah berubah.');
                }

                $lockedOffer = SurplusOffer::withTrashed()
                    ->where('id', $lockedOrder->surplus_offer_id)
                    ->lockForUpdate()
                    ->first();

                $lockedOrder->update(['status' => 'cancelled']);

                if ($lockedOffer && !$lockedOffer->trashed()) {
                    $lockedOffer->increment('remaining_qty', $lockedOrder->quantity);
                    if ($lockedOffer->status === 'sold_out' && now()->lte($lockedOffer->pickup_end_at)) {
                        $lockedOffer->update(['status' => 'active']);
                    }
                }
            });

            return back()->with('info', 'Pesanan berhasil dibatalkan dan kuota porsi telah dikembalikan.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
