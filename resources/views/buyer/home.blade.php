@extends('layouts.app', ['title' => 'Eksplorasi Surplus Food Terdekat'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 space-y-6">

    <!-- Top Bar: Location & GPS Detection Banner -->
    <div class="bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 rounded-3xl p-5 sm:p-7 text-white shadow-lg relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 relative z-10">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/30 text-emerald-100 backdrop-blur-sm border border-emerald-400/20 mb-2">
                    <i class="fa-solid fa-leaf text-emerald-300"></i> Gerakan Stop Food Waste
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamatkan Makanan Lezat & Hemat</h1>
                <p class="text-sm text-emerald-100/90 mt-1 max-w-xl">
                    Ambil langsung di usaha surplus favoritmu dengan potongan harga hingga 70%.
                </p>
            </div>

            <!-- Location Action Box -->
            <div class="w-full lg:w-auto bg-white/10 backdrop-blur-md p-3 sm:p-4 rounded-2xl border border-white/20 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center text-white flex-shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="text-left">
                        <span class="block text-[11px] text-emerald-200 uppercase font-semibold tracking-wider">Lokasi Anda</span>
                        <span class="block text-sm font-bold text-white truncate max-w-[200px]" id="currentLocationText">{{ $locationLabel }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <!-- GPS Detect Button -->
                    <button type="button" onclick="detectGPSLocation()" id="gpsBtn" class="flex-1 sm:flex-none px-3.5 py-2 bg-emerald-500 hover:bg-emerald-400 text-slate-900 font-bold rounded-xl text-xs transition-all shadow-sm flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-crosshairs"></i>
                        <span>GPS Saya</span>
                    </button>

                    <!-- Manual Preset Dropdown -->
                    <div class="relative">
                        <select onchange="window.location.href = this.value" class="w-full sm:w-auto bg-emerald-900/80 hover:bg-emerald-900 text-white text-xs font-semibold px-3 py-2 rounded-xl border border-emerald-500/30 focus:outline-none cursor-pointer">
                            <option value="" disabled selected>Pilih Area Lain</option>
                            @foreach($presets as $key => $preset)
                                <option value="{{ route('buyer.home', array_merge(request()->query(), ['preset' => $key])) }}" {{ request('preset') === $key ? 'selected' : '' }}>
                                    {{ $preset['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search, Category & Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <form method="GET" action="{{ route('buyer.home') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            @if(request('preset'))
                <input type="hidden" name="preset" value="{{ request('preset') }}">
            @endif
            @if(request('lat') && request('lng'))
                <input type="hidden" name="lat" value="{{ request('lat') }}">
                <input type="hidden" name="lng" value="{{ request('lng') }}">
            @endif

            <!-- Search input -->
            <div class="md:col-span-5 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Cari roti, gudeg, nama usaha, atau jalan..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none">
            </div>

            <!-- Type Filter -->
            <div class="md:col-span-3">
                <select name="type" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none bg-white">
                    <option value="">Semua Tipe Penawaran</option>
                    <option value="surprise_bag" {{ $offerType === 'surprise_bag' ? 'selected' : '' }}>Surprise Bag (Kejutan)</option>
                    <option value="specific_item" {{ $offerType === 'specific_item' ? 'selected' : '' }}>Item Specifics</option>
                </select>
            </div>

            <!-- Radius Filter -->
            <div class="md:col-span-2">
                <select name="radius" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none bg-white">
                    <option value="5" {{ $maxRadius == 5 ? 'selected' : '' }}>Radius 5 km</option>
                    <option value="10" {{ $maxRadius == 10 ? 'selected' : '' }}>Radius 10 km</option>
                    <option value="15" {{ $maxRadius == 15 ? 'selected' : '' }}>Radius 15 km</option>
                    <option value="20" {{ $maxRadius == 20 ? 'selected' : '' }}>Radius 20 km</option>
                    <option value="50" {{ $maxRadius == 50 ? 'selected' : '' }}>Radius 50 km</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition-all shadow-sm">
                    Filter
                </button>
                @if($searchQuery || $offerType || $categorySlug || request('radius'))
                    <a href="{{ route('buyer.home') }}" class="p-2.5 text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Category Horizontal Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 pt-1 scrollbar-none">
            <a href="{{ route('buyer.home', array_merge(request()->except('category'))) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ empty($categorySlug) ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                Semua Kategori
            </a>
            @foreach($categories as $category)
                <a href="{{ route('buyer.home', array_merge(request()->query(), ['category' => $category->slug])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                    {{ $categorySlug === $category->slug ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Interactive Leaflet Map Section -->
    <div class="bg-white rounded-3xl p-4 border border-slate-200 shadow-sm space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-1">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Peta Sebaran Usaha Terdekat</h2>
            </div>
            <span class="text-xs text-slate-500">{{ $offers->count() }} penawaran dalam jangkauan</span>
        </div>

        <!-- Map Search Bar -->
        <form onsubmit="searchMapLocation(event)" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass-location"></i>
                </span>
                <input type="text" id="mapSearchInput"
                    placeholder="Cari lokasi di peta (cth: Subang, atau Jl. Mayor Dedeng, Pasirkareumbi, Subang, Jawa Barat)..."
                    class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-xs outline-none">
            </div>
            <button type="submit" id="mapSearchBtn"
                class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-location-crosshairs"></i>
                <span>Cari Lokasi Peta</span>
            </button>
        </form>

        <div id="mapSearchResults" class="hidden bg-slate-50 border border-slate-200 rounded-2xl p-2 space-y-1 text-xs"></div>

        <div id="offersMap" class="w-full h-64 sm:h-80 rounded-2xl border border-slate-200 z-10"></div>
    </div>

    <!-- Offers List Section -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <span>Penawaran Makanan Tersedia</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800 font-bold">{{ $offers->count() }}</span>
            </h2>
            <span class="text-xs text-slate-500 font-medium">Urut jarak terdekat dari lokasi Anda</span>
        </div>

        @if($offers->isEmpty())
            <div class="bg-white rounded-3xl p-10 text-center border border-slate-200 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">Belum Ada Penawaran di Sekitar Radius Ini</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">
                    Coba perluas radius pencarian menjadi 20 km atau 50 km, atau pilih area manual lain pada menu di atas.
                </p>
                <div class="mt-4">
                    <a href="{{ route('buyer.home', ['radius' => 50]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-xs font-bold rounded-xl shadow-sm hover:bg-emerald-700 transition-all">
                        <i class="fa-solid fa-maximize"></i> Perluas Radius ke 50 km
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($offers as $offer)
                    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col group">
                        <!-- Top Image / Placeholder Banner with Badge -->
                        <div class="h-44 bg-gradient-to-tr from-slate-800 to-slate-700 relative p-4 flex flex-col justify-between overflow-hidden">
                            @if($offer->image_url)
                                <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/45"></div>
                            @endif

                            <div class="flex items-start justify-between gap-2 relative z-10">
                                <!-- Type Badge -->
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider backdrop-blur-md shadow-sm
                                    {{ $offer->offer_type === 'surprise_bag' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }}">
                                    {{ $offer->offer_type === 'surprise_bag' ? 'Surprise Bag' : 'Item Specifics' }}
                                </span>

                                <!-- Discount Pill -->
                                <span class="px-2.5 py-1 rounded-xl text-xs font-extrabold bg-rose-500 text-white shadow-sm">
                                    -{{ $offer->discountPercentage() }}%
                                </span>
                            </div>

                            <div class="relative z-10">
                                <!-- Category & Stock alert -->
                                <div class="flex items-center justify-between text-white text-xs">
                                    <span class="bg-black/50 backdrop-blur-md px-2.5 py-0.5 rounded-lg font-medium">
                                        {{ $offer->category->name }}
                                    </span>
                                    <span class="bg-rose-600/90 backdrop-blur-md px-2 py-0.5 rounded-lg font-bold">
                                        Sisa {{ $offer->remaining_qty }} porsi!
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <div>
                                <h3 class="font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors line-clamp-1 text-base">
                                    <a href="{{ route('buyer.offers.show', $offer->id) }}">
                                        {{ $offer->title }}
                                    </a>
                                </h3>

                                <!-- Store Name & Distance -->
                                <div class="flex items-center justify-between text-xs text-slate-600 mt-1">
                                    <span class="font-bold text-slate-800 truncate max-w-[180px]">
                                        <i class="fa-solid fa-store text-emerald-600 mr-1"></i>
                                        {{ $offer->merchant->store_name }}
                                    </span>
                                    @if(isset($offer->distance))
                                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md flex-shrink-0">
                                            <i class="fa-solid fa-location-arrow mr-1"></i>{{ round($offer->distance, 1) }} km
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-500 line-clamp-1 mt-1">
                                    {{ $offer->merchant->address }}
                                </p>

                                <!-- Pickup Window -->
                                <div class="mt-3.5 p-2.5 bg-slate-50 rounded-xl border border-slate-100 flex items-center gap-2 text-xs text-slate-700">
                                    <i class="fa-regular fa-clock text-amber-600 flex-shrink-0"></i>
                                    <div class="truncate">
                                        <span class="text-[10px] uppercase font-bold text-slate-400 block -mb-0.5">Jam Ambil di Usaha</span>
                                        <span class="font-semibold">{{ $offer->formattedPickupWindow() }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Price and CTA button -->
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-[11px] text-slate-400 line-through block">
                                        Rp {{ number_format($offer->original_price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-lg font-black text-emerald-700 leading-tight">
                                        Rp {{ number_format($offer->discounted_price, 0, ',', '.') }}
                                    </span>
                                </div>

                                <a href="{{ route('buyer.offers.show', $offer->id) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm shadow-emerald-600/20 hover:shadow-md transition-all flex items-center gap-1.5">
                                    <span>Pesan</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
    const userLat = {{ $userLat }};
    const userLng = {{ $userLng }};
    const customMapZoom = {{ $mapZoom ? $mapZoom : 'null' }};
    const mapMarkers = @json($mapMarkers);
    let offersMap = null;
    let userLocationMarker = null;

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function initOffersMap() {
        offersMap = L.map('offersMap').setView([userLat, userLng], customMapZoom || 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(offersMap);

        // User Current Location Blue Circle Marker
        const userIcon = L.divIcon({
            className: 'custom-user-pin',
            html: `<div style="background-color: #2563eb; width: 22px; height: 22px; border: 3px solid white; border-radius: 50%; box-shadow: 0 0 10px rgba(0,0,0,0.3);"></div>`,
            iconSize: [22, 22],
            iconAnchor: [11, 11]
        });

        userLocationMarker = L.marker([userLat, userLng], { icon: userIcon })
            .addTo(offersMap)
            .bindPopup(`<b>Lokasi Anda</b><br>${escapeHtml(document.getElementById('currentLocationText').innerText)}`);

        // Add pins for businesses with surplus offers
        const storeIcon = L.divIcon({
            className: 'custom-store-pin',
            html: `<div style="background-color: #059669; color: white; width: 30px; height: 30px; border: 2px solid white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.2);"><i class="fa-solid fa-store"></i></div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 15]
        });

        const bounds = [[userLat, userLng]];

        mapMarkers.forEach(marker => {
            if (marker.lat && marker.lng) {
                bounds.push([marker.lat, marker.lng]);
                const imageHtml = marker.image_url
                    ? `<img src="${escapeHtml(marker.image_url)}" alt="${escapeHtml(marker.title)}" style="width: 100%; height: 80px; object-fit: cover; border-radius: 8px; margin-bottom: 6px;">`
                    : '';
                const popupContent = `
                    <div style="font-family: inherit; font-size: 12px; line-height: 1.4; max-width: 210px;">
                        ${imageHtml}
                        <span style="font-size: 9px; font-weight: bold; text-transform: uppercase; color: #059669;">${escapeHtml(marker.type)}</span>
                        <h4 style="margin: 2px 0; font-weight: bold; font-size: 13px;">${escapeHtml(marker.title)}</h4>
                        <p style="margin: 0; color: #475569; font-size: 11px;">${escapeHtml(marker.store_name)}</p>
                        <div style="margin: 6px 0; display: flex; align-items: baseline; gap: 4px;">
                            <span style="font-weight: 800; color: #047857; font-size: 14px;">${escapeHtml(marker.price)}</span>
                            <span style="text-decoration: line-through; color: #94a3b8; font-size: 10px;">${escapeHtml(marker.original_price)}</span>
                        </div>
                        <div style="margin-bottom: 6px; font-size: 10px; color: #d97706;">
                            <i class="fa-regular fa-clock"></i> ${escapeHtml(marker.pickup_time)}
                        </div>
                        <div style="display: flex; gap: 4px; margin-top: 6px;">
                            <a href="${escapeHtml(marker.url)}" style="background-color: #059669; color: white; padding: 4px 8px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 11px; flex: 1; text-align: center;">Lihat Paket</a>
                            <a href="${escapeHtml(marker.directions_url)}" target="_blank" style="background-color: #f1f5f9; color: #334155; padding: 4px 8px; border-radius: 6px; text-decoration: none; font-size: 11px;" title="Rute Google Maps"><i class="fa-solid fa-diamond-turn-right"></i></a>
                        </div>
                    </div>
                `;
                L.marker([marker.lat, marker.lng], { icon: storeIcon })
                    .addTo(offersMap)
                    .bindPopup(popupContent);
            }
        });

        if (!customMapZoom && bounds.length > 1) {
            offersMap.fitBounds(bounds, { padding: [40, 40] });
        }
    }

    function determineZoomFromPlace(place) {
        const type = (place.addresstype || place.type || '').toLowerCase();
        if (['state', 'province'].includes(type)) return 9;
        if (['county', 'regency', 'city', 'municipality', 'administrative'].includes(type)) return 12;
        if (['suburb', 'city_district', 'town', 'village', 'district'].includes(type)) return 14;
        return 16;
    }

    function applySearchedLocation(lat, lon, label, zoom) {
        const url = new URL(`{{ route('buyer.home') }}`, window.location.origin);
        const currentParams = new URLSearchParams(window.location.search);
        currentParams.set('lat', lat);
        currentParams.set('lng', lon);
        currentParams.set('label', label);
        currentParams.set('zoom', zoom);
        currentParams.delete('preset');
        url.search = currentParams.toString();
        window.location.href = url.toString();
    }

    async function searchMapLocation(event) {
        event.preventDefault();
        const input = document.getElementById('mapSearchInput');
        const resultsBox = document.getElementById('mapSearchResults');
        const btn = document.getElementById('mapSearchBtn');
        const queryText = input.value.trim();

        if (!queryText) {
            alert('Masukkan nama daerah, kecamatan, kabupaten, provinsi, atau nama jalan yang ingin dicari.');
            return;
        }

        const originalBtnHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Mencari...';
        btn.disabled = true;

        try {
            const url = `https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=5&countrycodes=id&q=${encodeURIComponent(queryText)}`;
            const res = await fetch(url);
            const places = await res.json();

            if (!places || places.length === 0) {
                resultsBox.innerHTML = '<p class="text-rose-600 font-semibold px-2 py-1">Lokasi tidak ditemukan. Coba gunakan kata kunci yang lebih umum atau cek ejaan daerah.</p>';
                resultsBox.classList.remove('hidden');
                return;
            }

            if (places.length === 1) {
                const place = places[0];
                const zoom = determineZoomFromPlace(place);
                applySearchedLocation(place.lat, place.lon, place.display_name.split(',').slice(0, 3).join(','), zoom);
                return;
            }

            // Show candidate list and preview first result on map
            const first = places[0];
            if (first.boundingbox && first.boundingbox.length === 4) {
                const bb = first.boundingbox.map(Number);
                offersMap.fitBounds([[bb[0], bb[2]], [bb[1], bb[3]]]);
            } else {
                offersMap.setView([first.lat, first.lon], determineZoomFromPlace(first));
            }

            resultsBox.innerHTML = '<div class="text-[11px] font-bold text-slate-500 px-2 pt-1">Pilih hasil lokasi untuk memuat penawaran sekitar:</div>' +
                places.map(p => {
                    const shortLabel = p.display_name.split(',').slice(0, 3).join(',').trim();
                    const zoom = determineZoomFromPlace(p);
                    return `<button type="button" onclick="applySearchedLocation('${escapeHtml(p.lat)}', '${escapeHtml(p.lon)}', '${escapeHtml(shortLabel.replace(/'/g, ''))}', ${zoom})"
                        class="w-full text-left px-3 py-2 rounded-xl hover:bg-emerald-50 hover:text-emerald-800 transition-colors flex items-center justify-between gap-2">
                        <span><i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i>${escapeHtml(p.display_name)}</span>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-lg flex-shrink-0">Pilih</span>
                    </button>`;
                }).join('');
            resultsBox.classList.remove('hidden');
        } catch (err) {
            alert('Gagal mencari lokasi di peta. Periksa koneksi internet Anda.');
        } finally {
            btn.innerHTML = originalBtnHtml;
            btn.disabled = false;
        }
    }

    function detectGPSLocation() {
        const btn = document.getElementById('gpsBtn');
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung deteksi lokasi GPS.');
            return;
        }

        btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin"></i> Mendeteksi...`;
        btn.disabled = true;

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                window.location.href = `{{ route('buyer.home') }}?lat=${lat}&lng=${lng}&label=GPS+Saya`;
            },
            function (error) {
                btn.innerHTML = `<i class="fa-solid fa-crosshairs"></i> GPS Saya`;
                btn.disabled = false;
                let message = 'Gagal mendeteksi lokasi GPS.';
                if (error.code === error.PERMISSION_DENIED) {
                    message = 'Izin akses lokasi GPS ditolak oleh browser. Anda dapat memilih kota manual di menu samping.';
                }
                alert(message);
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    document.addEventListener('DOMContentLoaded', initOffersMap);
</script>
@endsection
