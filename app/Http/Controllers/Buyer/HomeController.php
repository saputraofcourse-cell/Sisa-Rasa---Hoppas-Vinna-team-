<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SurplusOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Preset manual locations for instant fallback
     */
    public const PRESET_LOCATIONS = [
        'jkt-pusat' => ['name' => 'Jakarta Pusat (Monas)', 'lat' => -6.1753924, 'lng' => 106.8271528],
        'jkt-selatan' => ['name' => 'Jakarta Selatan (Blok M)', 'lat' => -6.2444444, 'lng' => 106.7977778],
        'jkt-tebet' => ['name' => 'Jakarta Selatan (Tebet)', 'lat' => -6.2289123, 'lng' => 106.8528456],
        'jkt-barat' => ['name' => 'Jakarta Barat (Tomang)', 'lat' => -6.1783333, 'lng' => 106.7927778],
        'bandung' => ['name' => 'Bandung (Alun-Alun)', 'lat' => -6.9218518, 'lng' => 107.6073747],
        'surabaya' => ['name' => 'Surabaya (Tunjungan)', 'lat' => -7.2574719, 'lng' => 112.7520883],
    ];

    public function index(Request $request)
    {
        // 1. Resolve coordinates (query > session > default Tebet/Jakarta)
        $presetKey = $request->query('preset');
        if ($presetKey && isset(self::PRESET_LOCATIONS[$presetKey])) {
            $userLat = self::PRESET_LOCATIONS[$presetKey]['lat'];
            $userLng = self::PRESET_LOCATIONS[$presetKey]['lng'];
            $locationLabel = self::PRESET_LOCATIONS[$presetKey]['name'];
            session(['user_lat' => $userLat, 'user_lng' => $userLng, 'location_label' => $locationLabel]);
        } elseif ($request->filled('lat') && $request->filled('lng')) {
            $userLat = (float) $request->query('lat');
            $userLng = (float) $request->query('lng');
            $locationLabel = $request->query('label', 'Lokasi GPS Anda (' . round($userLat, 4) . ', ' . round($userLng, 4) . ')');
            session(['user_lat' => $userLat, 'user_lng' => $userLng, 'location_label' => $locationLabel]);
        } else {
            $userLat = session('user_lat', -6.2289123); // Default Tebet Jakarta
            $userLng = session('user_lng', 106.8528456);
            $locationLabel = session('location_label', 'Jakarta Selatan (Tebet)');
        }

        // 2. Filters
        $categorySlug = $request->query('category');
        $offerType = $request->query('type');
        $searchQuery = $request->query('q');
        $defaultRadius = (float) Cache::get('setting_default_radius', 20);
        $maxRadius = $request->filled('radius') ? (float) $request->query('radius') : $defaultRadius;

        // 3. Query active surplus offers with Haversine distance
        $query = SurplusOffer::query()
            ->active()
            ->whereHas('merchant', function ($m) {
                $m->where('verification_status', 'approved')
                    ->whereHas('user', fn($u) => $u->where('status', 'active'));
            })
            ->nearLocation($userLat, $userLng, $maxRadius > 0 ? $maxRadius : null)
            ->with(['merchant.reviews', 'category']);

        if ($categorySlug) {
            $query->whereHas('category', function ($c) use ($categorySlug) {
                $c->where('slug', $categorySlug);
            });
        }

        if ($offerType && in_array($offerType, ['surprise_bag', 'specific_item'])) {
            $query->where('offer_type', $offerType);
        }

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('surplus_offers.title', 'like', "%{$searchQuery}%")
                    ->orWhere('merchants.store_name', 'like', "%{$searchQuery}%")
                    ->orWhere('merchants.address', 'like', "%{$searchQuery}%");
            });
        }

        // Sort by distance ascending
        $offers = $query->orderBy('distance', 'asc')->get();

        // 4. Categories list with active count
        $categories = Category::where('is_active', true)->get();

        // 5. Data for Leaflet Map Pins
        $mapMarkers = $offers->map(function ($offer) {
            return [
                'id' => $offer->id,
                'title' => $offer->title,
                'image_url' => $offer->image_url,
                'store_name' => $offer->merchant->store_name,
                'address' => $offer->merchant->address,
                'lat' => (float) $offer->merchant->latitude,
                'lng' => (float) $offer->merchant->longitude,
                'price' => 'Rp ' . number_format($offer->discounted_price, 0, ',', '.'),
                'original_price' => 'Rp ' . number_format($offer->original_price, 0, ',', '.'),
                'discount' => $offer->discountPercentage() . '%',
                'remaining' => $offer->remaining_qty,
                'pickup_time' => $offer->formattedPickupWindow(),
                'type' => $offer->offer_type === 'surprise_bag' ? 'Surprise Bag' : 'Item Specifics',
                'url' => route('buyer.offers.show', $offer->id),
                'directions_url' => 'https://www.google.com/maps/dir/?api=1&destination=' . $offer->merchant->latitude . ',' . $offer->merchant->longitude,
            ];
        });

        $presets = self::PRESET_LOCATIONS;
        $mapZoom = $request->filled('zoom') ? max(5, min(18, (int) $request->query('zoom'))) : null;

        return view('buyer.home', compact(
            'offers',
            'categories',
            'userLat',
            'userLng',
            'locationLabel',
            'mapMarkers',
            'presets',
            'categorySlug',
            'offerType',
            'searchQuery',
            'maxRadius',
            'mapZoom'
        ));
    }

    public function show(SurplusOffer $offer)
    {
        $offer->load(['merchant.reviews.user', 'category']);

        $userLat = session('user_lat', -6.2289123);
        $userLng = session('user_lng', 106.8528456);

        // Calculate distance for single offer
        $distance = null;
        if ($offer->merchant->latitude && $offer->merchant->longitude) {
            $theta = $userLng - $offer->merchant->longitude;
            $dist = sin(deg2rad($userLat)) * sin(deg2rad($offer->merchant->latitude)) +
                    cos(deg2rad($userLat)) * cos(deg2rad($offer->merchant->latitude)) * cos(deg2rad($theta));
            $dist = acos(max(-1.0, min(1.0, $dist)));
            $dist = rad2deg($dist);
            $distance = round($dist * 60 * 1.1515 * 1.609344, 2);
        }

        $platformFee = (float) Cache::get('setting_platform_fee', 0);

        return view('buyer.show', compact('offer', 'distance', 'userLat', 'userLng', 'platformFee'));
    }
}
