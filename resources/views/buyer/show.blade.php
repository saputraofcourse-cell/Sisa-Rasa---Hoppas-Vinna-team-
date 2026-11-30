@extends('layouts.app', ['title' => $offer->title])

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
        <a href="{{ route('buyer.home') }}" class="hover:text-emerald-600">Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <a href="{{ route('buyer.home', ['category' => $offer->category->slug]) }}" class="hover:text-emerald-600">{{ $offer->category->name }}</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-slate-800 truncate max-w-xs">{{ $offer->title }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- Left Column: Details -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Header card -->
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm">
                @if($offer->image_url)
                    <div class="h-60 sm:h-72 w-full bg-slate-100 relative overflow-hidden">
                        <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                        {{ $offer->offer_type === 'surprise_bag' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white' }}">
                        {{ $offer->offer_type === 'surprise_bag' ? 'Surprise Bag (Kantong Kejutan)' : 'Item Specifics' }}
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                        {{ $offer->category->name }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    {{ $offer->title }}
                </h1>

                <!-- Price & Discount -->
                <div class="flex items-baseline gap-3 p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                    <div>
                        <span class="text-xs text-slate-500 block">Harga Spesial SisaRasa</span>
                        <span class="text-3xl font-black text-emerald-700">
                            Rp {{ number_format($offer->discounted_price, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm text-slate-400 line-through">
                            Rp {{ number_format($offer->original_price, 0, ',', '.') }}
                        </span>
                        <span class="px-2 py-0.5 rounded-lg text-xs font-extrabold bg-rose-500 text-white">
                            Hemat {{ $offer->discountPercentage() }}%
                        </span>
                    </div>
                </div>

                <!-- Pickup Window Alert Box -->
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 space-y-1.5">
                    <div class="flex items-center gap-2 font-bold text-sm text-amber-800">
                        <i class="fa-regular fa-clock text-base text-amber-600"></i>
                        <span>Rentang Jam Pengambilan (In-Store Pickup)</span>
                    </div>
                    <p class="text-xs text-amber-800/90 leading-relaxed">
                        {{ $offer->formattedPickupWindow() }}. Pembeli wajib datang langsung ke lokasi usaha dan menunjukkan tiket QR pada aplikasi sebelum batas waktu selesai.
                    </p>
                </div>

                <!-- Scarcity / Stock info -->
                <div class="flex items-center justify-between text-xs p-3 bg-slate-50 rounded-xl border border-slate-100">
                    <span class="text-slate-600">Sisa Kuota Makanan:</span>
                    <span class="font-extrabold {{ $offer->remaining_qty <= 2 ? 'text-rose-600' : 'text-slate-800' }}">
                        {{ $offer->remaining_qty }} dari {{ $offer->total_qty }} porsi tersedia
                    </span>
                </div>

                <!-- Allergen Notes -->
                @if($offer->allergen_notes)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1">
                        <h4 class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-amber-500"></i>
                            <span>Catatan Alergen & Bahan Makanan</span>
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ $offer->allergen_notes }}
                        </p>
                    </div>
                @endif
                </div>
            </div>

            <!-- Merchant Store Info & Location Map -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider block">Lokasi Pengambilan Usaha</span>
                        <h3 class="text-lg font-bold text-slate-900">{{ $offer->merchant->store_name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $offer->merchant->address }}</p>
                    </div>
                    @if($distance !== null)
                        <span class="px-3 py-1 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-1">
                            <i class="fa-solid fa-location-arrow"></i> {{ $distance }} km
                        </span>
                    @endif
                </div>

                @if($offer->merchant->operating_days)
                    <div class="text-xs text-slate-600 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-days text-emerald-600"></i>
                        <span>Hari Buka Usaha: <b>{{ $offer->merchant->operating_days }}</b></span>
                    </div>
                @endif

                @if($offer->merchant->operating_hours)
                    <div class="text-xs text-slate-600 flex items-center gap-2">
                        <i class="fa-regular fa-calendar-check text-emerald-600"></i>
                        <span>Jam Buka Usaha: <b>{{ $offer->merchant->operating_hours }}</b></span>
                    </div>
                @endif

                @if($offer->merchant->description)
                    <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100">
                        "{{ $offer->merchant->description }}"
                    </p>
                @endif

                <!-- Store Interactive Map -->
                <div id="storeDetailMap" class="w-full h-48 rounded-2xl border border-slate-200 z-10"></div>

                <div class="pt-2">
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $offer->merchant->latitude }},{{ $offer->merchant->longitude }}"
                        target="_blank"
                        class="w-full py-2.5 px-4 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-diamond-turn-right text-emerald-600"></i>
                        <span>Buka Penunjuk Rute di Google Maps</span>
                    </a>
                </div>
            </div>

            <!-- Merchant Reviews -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                        <span>Ulasan Pembeli Usaha</span>
                        <span class="text-xs font-bold text-amber-500 flex items-center gap-1">
                            <i class="fa-solid fa-star"></i> {{ $offer->merchant->averageRating() }} / 5.0
                        </span>
                    </h3>
                    <span class="text-xs text-slate-400">{{ $offer->merchant->reviews->count() }} ulasan</span>
                </div>

                @if($offer->merchant->reviews->isEmpty())
                    <p class="text-xs text-slate-500 py-3 text-center">Belum ada ulasan untuk usaha ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach($offer->merchant->reviews->take(4) as $rev)
                            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 text-xs space-y-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-800">{{ $rev->user->name }}</span>
                                    <div class="text-amber-500 text-[11px]">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= $rev->rating ? '' : 'text-slate-300' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-slate-600">{{ $rev->comment }}</p>
                                <span class="text-[10px] text-slate-400 block">{{ $rev->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Checkout Box -->
        <div class="lg:col-span-5">
            <div class="sticky top-24 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-lg space-y-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Ringkasan Pemesanan</span>
                    <h3 class="text-lg font-bold text-slate-900">Ambil Langsung ke Usaha</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tiket QR & kode pengambilan instan diterbitkan setelah checkout.</p>
                </div>

                @if(!$offer->isAvailable())
                    <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs space-y-1 text-center">
                        <i class="fa-solid fa-circle-xmark text-2xl text-rose-600 block mb-1"></i>
                        <span class="font-bold block text-sm">Penawaran Ini Tidak Tersedia</span>
                        <span>Stok habis atau batas jam pengambilan telah terlewat.</span>
                    </div>
                @else
                    <form action="{{ route('buyer.orders.checkout', $offer->id) }}" method="POST" id="checkoutForm" class="space-y-4">
                        @csrf

                        <!-- Quantity Selector -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Jumlah Porsi</label>
                            <div class="flex items-center gap-3">
                                <button type="button" onclick="adjustQty(-1)" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-minus text-xs"></i>
                                </button>
                                <input type="number" id="qtyInput" name="quantity" value="1" min="1" max="{{ $offer->remaining_qty }}" readonly
                                    class="w-16 text-center font-extrabold text-base py-2 rounded-xl border border-slate-200 bg-slate-50">
                                <button type="button" onclick="adjustQty(1)" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                                <span class="text-xs text-slate-500">(Maks {{ $offer->remaining_qty }} porsi)</span>
                            </div>
                        </div>

                        <!-- Calculation breakdown -->
                        <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                            <div class="flex items-center justify-between text-slate-500">
                                <span>Harga Satuan</span>
                                <span>Rp {{ number_format($offer->discounted_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-500">
                                <span>Jumlah</span>
                                <span id="qtyLabel">1 x</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-500">
                                <span>Biaya Penanganan / Layanan</span>
                                @if(($platformFee ?? 0) > 0)
                                    <span class="font-semibold text-slate-700">Rp {{ number_format($platformFee, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-emerald-600 font-semibold">Gratis</span>
                                @endif
                            </div>
                            <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-sm font-extrabold text-slate-900">
                                <span>Total Pembayaran</span>
                                <span class="text-emerald-700 text-lg" id="totalPriceLabel">
                                    Rp {{ number_format($offer->discounted_price + ($platformFee ?? 0), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        @auth
                            @if(auth()->user()->isBuyer())
                                <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-lg shadow-emerald-600/30 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bag-shopping"></i>
                                    <span>Pesan & Dapatkan Tiket Pickup</span>
                                </button>
                            @else
                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-800 text-xs text-center font-semibold">
                                    Anda sedang login sebagai {{ auth()->user()->role }}. Gunakan akun Pembeli untuk memesan.
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-lg shadow-emerald-600/30 hover:shadow-xl transition-all text-sm flex items-center justify-center gap-2 text-center">
                                <i class="fa-solid fa-lock"></i>
                                <span>Masuk Akun untuk Memesan</span>
                            </a>
                        @endauth
                    </form>
                @endif

                <div class="text-[11px] text-slate-400 space-y-1">
                    <div class="flex items-center gap-1.5 text-slate-500 font-semibold">
                        <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                        <span>Jaminan SisaRasa</span>
                    </div>
                    <p>
                        Jika usaha tutup saat jam pengambilan atau makanan tidak layak, Anda berhak membuka tiket sengketa untuk pengembalian dana penuh.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const pricePerUnit = {{ $offer->discounted_price }};
    const platformFee = {{ $platformFee ?? 0 }};
    const maxQty = {{ $offer->remaining_qty }};
    const storeName = @json($offer->merchant->store_name);
    const storeAddress = @json($offer->merchant->address);

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function adjustQty(amount) {
        const input = document.getElementById('qtyInput');
        let current = parseInt(input.value) || 1;
        current += amount;
        if (current < 1) current = 1;
        if (current > maxQty) current = maxQty;
        input.value = current;

        document.getElementById('qtyLabel').innerText = current + ' x';
        const total = (current * pricePerUnit) + platformFee;
        document.getElementById('totalPriceLabel').innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const storeLat = {{ $offer->merchant->latitude }};
        const storeLng = {{ $offer->merchant->longitude }};

        const map = L.map('storeDetailMap', { attributionControl: false }).setView([storeLat, storeLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        const storeIcon = L.divIcon({
            html: `<div style="background-color: #059669; color: white; width: 28px; height: 28px; border: 2px solid white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.2);"><i class="fa-solid fa-store"></i></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        });

        L.marker([storeLat, storeLng], { icon: storeIcon })
            .addTo(map)
            .bindPopup(`<b>${escapeHtml(storeName)}</b><br>${escapeHtml(storeAddress)}`);
    });
</script>
@endsection
