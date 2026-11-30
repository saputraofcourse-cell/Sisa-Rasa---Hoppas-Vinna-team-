<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SurplusOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $merchant = $user->merchant;

        if (!$merchant) {
            return redirect()->route('merchant.profile.edit')->with('warning', 'Silakan lengkapi profil usaha Anda terlebih dahulu.');
        }

        // Aggregate statistics for this merchant
        $offersCount = SurplusOffer::where('merchant_id', $merchant->id)->count();
        $activeOffersCount = SurplusOffer::where('merchant_id', $merchant->id)->where('status', 'active')->count();

        $merchantOrderQuery = Order::whereHas('surplusOffer', function ($q) use ($merchant) {
            $q->where('merchant_id', $merchant->id);
        });

        $rescuedMeals = (clone $merchantOrderQuery)->where('status', 'picked_up')->sum('quantity');
        $totalRevenue = (clone $merchantOrderQuery)->where('status', 'picked_up')->sum('total_amount');
        $pendingPickupCount = (clone $merchantOrderQuery)->where('status', 'paid_ready_for_pickup')->count();

        // Recent 5 orders
        $recentOrders = (clone $merchantOrderQuery)->with(['user', 'surplusOffer'])
            ->latest()
            ->take(6)
            ->get();

        return view('merchant.dashboard', compact(
            'merchant',
            'offersCount',
            'activeOffersCount',
            'rescuedMeals',
            'totalRevenue',
            'pendingPickupCount',
            'recentOrders'
        ));
    }

    public function editProfile()
    {
        $user = Auth::user();
        $merchant = $user->merchant;

        return view('merchant.profile', compact('merchant'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $merchant = $user->merchant;

        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'province' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:15'],
            'street_address' => ['nullable', 'string', 'max:500'],
            'address_detail' => ['nullable', 'string', 'max:255'],
            'address' => ['required_without:street_address', 'nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'operating_hours' => ['nullable', 'string', 'max:100'],
            'operating_days' => ['nullable', 'array'],
            'operating_days.*' => ['string', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu'],
        ]);

        $fullAddress = $validated['address'] ?? null;
        if (!empty($validated['street_address']) || !empty($validated['city']) || !empty($validated['province'])) {
            $parts = array_filter([
                $validated['street_address'] ?? null,
                $validated['address_detail'] ?? null,
                $validated['district'] ?? null,
                $validated['city'] ?? null,
                $validated['province'] ?? null,
                $validated['postal_code'] ?? null,
            ]);
            if (!empty($parts)) {
                $fullAddress = implode(', ', $parts);
            }
        }

        $operatingDays = !empty($validated['operating_days'])
            ? implode(', ', $validated['operating_days'])
            : ($merchant->operating_days ?? 'Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu');

        $payload = [
            'store_name' => $validated['store_name'],
            'description' => $validated['description'] ?? null,
            'address' => $fullAddress,
            'province' => $validated['province'] ?? null,
            'city' => $validated['city'] ?? null,
            'district' => $validated['district'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'street_address' => $validated['street_address'] ?? null,
            'address_detail' => $validated['address_detail'] ?? null,
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'operating_hours' => $validated['operating_hours'] ?? null,
            'operating_days' => $operatingDays,
        ];

        if ($merchant) {
            // If was rejected or needs revision, changing profile can re-submit for review
            $status = $merchant->verification_status;
            if (in_array($status, ['needs_revision', 'rejected'])) {
                $status = 'pending';
            }

            $merchant->update([
                ...$payload,
                'verification_status' => $status,
            ]);
        } else {
            $merchant = $user->merchant()->create([
                ...$payload,
                'verification_status' => 'pending',
            ]);
        }

        return back()->with('success', 'Profil usaha dan titik koordinat GPS berhasil disimpan!');
    }
}
