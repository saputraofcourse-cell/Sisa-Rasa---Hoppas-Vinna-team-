<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\SurplusOffer;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $approvedMerchantsCount = Merchant::where('verification_status', 'approved')->count();
        $pendingMerchantsCount = Merchant::whereIn('verification_status', ['pending', 'needs_revision'])->count();
        $totalBuyersCount = User::where('role', 'buyer')->count();
        $rescuedMealsCount = Order::where('status', 'picked_up')->sum('quantity');
        $totalCompletedSales = Order::where('status', 'picked_up')->sum('total_amount');
        $openDisputesCount = Dispute::whereIn('resolution_status', ['open', 'in_review'])->count();
        $activeOffersCount = SurplusOffer::where('status', 'active')->count();

        // Pending verifications queue
        $pendingVerifications = Merchant::whereIn('verification_status', ['pending', 'needs_revision'])
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        // Recent disputes
        $recentDisputes = Dispute::with(['order.surplusOffer.merchant', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'approvedMerchantsCount',
            'pendingMerchantsCount',
            'totalBuyersCount',
            'rescuedMealsCount',
            'totalCompletedSales',
            'openDisputesCount',
            'activeOffersCount',
            'pendingVerifications',
            'recentDisputes'
        ));
    }
}
