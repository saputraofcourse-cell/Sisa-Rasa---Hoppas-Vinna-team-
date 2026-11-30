<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class VerificationController extends Controller
{
    /**
     * Verification terminal: input order_code or qr_token or scan with camera.
     */
    public function index(Request $request)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant) {
            return redirect()->route('merchant.dashboard');
        }

        $code = trim($request->query('code', ''));
        $foundOrder = null;
        $searchPerformed = false;

        if ($code !== '') {
            $searchPerformed = true;
            $foundOrder = Order::whereHas('surplusOffer', function ($q) use ($merchant) {
                $q->where('merchant_id', $merchant->id);
            })->where(function ($q) use ($code) {
                $q->where('order_code', $code)
                  ->orWhere('qr_token', $code);
            })->with(['user', 'surplusOffer.category'])->first();
        }

        // Recent 5 verifications today
        $todayVerifications = Order::whereHas('surplusOffer', function ($q) use ($merchant) {
            $q->where('merchant_id', $merchant->id);
        })->whereIn('status', ['picked_up', 'no_show'])
          ->whereDate('updated_at', today())
          ->with(['user', 'surplusOffer'])
          ->latest('updated_at')
          ->take(5)
          ->get();

        return view('merchant.verification.index', compact(
            'code',
            'foundOrder',
            'searchPerformed',
            'todayVerifications',
            'merchant'
        ));
    }

    /**
     * Confirm that customer picked up their surplus food order.
     */
    public function confirmPickup(Request $request, Order $order)
    {
        $merchant = Auth::user()->merchant;

        if ($order->surplusOffer->merchant_id !== $merchant->id) {
            abort(403, 'Akses pesanan usaha lain ditolak.');
        }

        if (!$order->canBePickedUp()) {
            return back()->with('error', 'Status pesanan tidak valid untuk diambil (Status saat ini: ' . $order->status_label . ').');
        }

        $order->update([
            'status' => 'picked_up',
            'picked_up_at' => now(),
        ]);

        return redirect()->route('merchant.verify.index')->with(
            'success',
            'Pesanan ' . $order->order_code . ' milik ' . $order->user->name . ' berhasil diverifikasi dan diambil! Terima kasih telah menyelamatkan makanan.'
        );
    }

    /**
     * Mark order as cancelled after pickup window + grace period has passed.
     */
    public function markNoShow(Request $request, Order $order)
    {
        $merchant = Auth::user()->merchant;

        if (!$merchant || $order->surplusOffer->merchant_id !== $merchant->id) {
            abort(403, 'Akses pesanan usaha lain ditolak.');
        }

        if ($order->status !== 'paid_ready_for_pickup') {
            return back()->with('error', 'Hanya pesanan yang siap diambil yang dapat dibatalkan.');
        }

        $graceMinutes = (int) Cache::get('setting_pickup_grace_minutes', 30);
        $deadline = $order->surplusOffer->pickup_end_at->copy()->addMinutes($graceMinutes);

        if (now()->lt($deadline)) {
            return back()->with(
                'error',
                'Belum dapat membatalkan pesanan. Batas waktu pengambilan beserta toleransi ' . $graceMinutes . ' menit berakhir pada ' . $deadline->format('H:i') . ' WIB.'
            );
        }

        $order->update([
            'status' => 'cancelled',
        ]);

        return redirect()->route('merchant.verify.index')->with(
            'info',
            'Pesanan ' . $order->order_code . ' telah ditandai sebagai Dibatalkan.'
        );
    }
}
