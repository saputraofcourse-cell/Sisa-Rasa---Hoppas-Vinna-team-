<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $merchant = Auth::user()->merchant;
        if (!$merchant) {
            return redirect()->route('merchant.dashboard');
        }

        $filterStatus = $request->query('status');
        $disputeState = $request->query('dispute_state', 'all');

        $query = Order::whereHas('surplusOffer', function ($q) use ($merchant) {
            $q->where('merchant_id', $merchant->id);
        })->with(['user', 'surplusOffer.category', 'review', 'dispute'])->latest();

        if ($filterStatus === 'cancelled') {
            $query->whereIn('status', ['cancelled', 'no_show']);
        } elseif ($filterStatus === 'disputed') {
            if ($disputeState === 'active') {
                $query->where(function ($q) {
                    $q->where('status', 'disputed')
                        ->orWhereHas('dispute', fn($d) => $d->whereIn('resolution_status', ['open', 'in_review']));
                });
            } elseif ($disputeState === 'resolved') {
                $query->whereHas('dispute', fn($d) => $d->whereIn('resolution_status', ['resolved_refund', 'resolved_rejected']));
            } else {
                $query->where(function ($q) {
                    $q->where('status', 'disputed')->orWhereHas('dispute');
                });
            }
        } elseif ($filterStatus && in_array($filterStatus, ['paid_ready_for_pickup', 'picked_up'])) {
            $query->where('status', $filterStatus);
        }

        $orders = $query->paginate(15)->withQueryString();

        // Revenue Recap stats
        $baseQuery = Order::whereHas('surplusOffer', fn($q) => $q->where('merchant_id', $merchant->id));
        $totalEarnings = (clone $baseQuery)->where('status', 'picked_up')->sum('total_amount');
        $portionsSaved = (clone $baseQuery)->where('status', 'picked_up')->sum('quantity');
        $totalCompleted = (clone $baseQuery)->where('status', 'picked_up')->count();
        $totalReady = (clone $baseQuery)->where('status', 'paid_ready_for_pickup')->count();

        $disputedActiveCount = (clone $baseQuery)->where(function ($q) {
            $q->where('status', 'disputed')
                ->orWhereHas('dispute', fn($d) => $d->whereIn('resolution_status', ['open', 'in_review']));
        })->count();
        $disputedResolvedCount = (clone $baseQuery)
            ->whereHas('dispute', fn($d) => $d->whereIn('resolution_status', ['resolved_refund', 'resolved_rejected']))
            ->count();

        return view('merchant.orders.index', compact(
            'orders',
            'merchant',
            'filterStatus',
            'disputeState',
            'totalEarnings',
            'portionsSaved',
            'totalCompleted',
            'totalReady',
            'disputedActiveCount',
            'disputedResolvedCount'
        ));
    }
}
