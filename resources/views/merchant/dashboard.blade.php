@extends('layouts.app', ['title' => 'Dashboard Usaha - ' . $merchant->store_name])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <!-- Store Verification Status Banner -->
    @if($merchant->isPending())
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-3xl text-amber-900 flex items-start gap-3">
            <i class="fa-solid fa-clock-rotate-left text-2xl text-amber-600 flex-shrink-0 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Pendaftaran Usaha Sedang Ditinjau Admin</h4>
                <p class="text-xs text-amber-800/90 mt-0.5">
                    Usaha Anda sedang menunggu proses verifikasi oleh Tim Admin SisaRasa. Anda dapat melengkapi profil dan melihat menu, namun penawaran aktif baru dapat diterbitkan setelah status disetujui (Approved).
                </p>
            </div>
        </div>
    @elseif($merchant->isNeedsRevision())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-3xl text-rose-900 flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-2xl text-rose-600 flex-shrink-0 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Usaha Membutuhkan Revisi Data</h4>
                <p class="text-xs text-rose-800 mt-0.5 font-semibold">
                    Catatan Admin: "{{ $merchant->rejection_reason }}"
                </p>
                <div class="mt-2">
                    <a href="{{ route('merchant.profile.edit') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 text-white font-bold rounded-xl text-xs hover:bg-rose-700">
                        <i class="fa-solid fa-pen-to-square"></i> Perbarui Profil Usaha Sekarang
                    </a>
                </div>
            </div>
        </div>
    @elseif($merchant->isRejected())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-3xl text-rose-900 flex items-start gap-3">
            <i class="fa-solid fa-circle-xmark text-2xl text-rose-600 flex-shrink-0 mt-0.5"></i>
            <div>
                <h4 class="font-bold text-sm">Pendaftaran Usaha Ditolak</h4>
                <p class="text-xs text-rose-800 mt-0.5">
                    Alasan: "{{ $merchant->rejection_reason }}". Silakan hubungi admin SisaRasa jika Anda memiliki pertanyaan.
                </p>
            </div>
        </div>
    @else
        <!-- Approved Banner -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-800 rounded-3xl p-6 text-white shadow-md flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-400 text-slate-900">
                        <i class="fa-solid fa-circle-check"></i> Terverifikasi
                    </span>
                    <span class="text-xs text-emerald-200 font-mono">{{ $merchant->operating_hours }}</span>
                </div>
                <h1 class="text-2xl font-black tracking-tight">{{ $merchant->store_name }}</h1>
                <p class="text-xs text-emerald-100/90 mt-0.5 max-w-xl truncate">{{ $merchant->address }}</p>
            </div>

            <div class="flex items-center gap-2 self-stretch sm:self-auto">
                <a href="{{ route('merchant.verify.index') }}" class="flex-1 sm:flex-none px-4 py-2.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold text-xs rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-qrcode text-sm"></i>
                    <span>Verifikasi Pengambilan</span>
                </a>
                <a href="{{ route('merchant.offers.create') }}" class="flex-1 sm:flex-none px-4 py-2.5 bg-white hover:bg-slate-100 text-emerald-800 font-extrabold text-xs rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus text-sm"></i>
                    <span>Tambah Penawaran</span>
                </a>
            </div>
        </div>
    @endif

    <!-- Metrics Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Metric 1: Rescued Meals -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Porsi Diselamatkan</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-leaf"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900">
                {{ $rescuedMeals }} <span class="text-xs font-medium text-slate-500">porsi</span>
            </div>
            <p class="text-[11px] text-emerald-600 font-semibold">Terselamatkan dari food waste</p>
        </div>

        <!-- Metric 2: Revenue -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Total Pendapatan</span>
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-700">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-500">Dari pesanan yang sudah diambil</p>
        </div>

        <!-- Metric 3: Ready for pickup today -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Siap Diambil Hari Ini</span>
                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-blue-700">
                {{ $pendingPickupCount }}
            </div>
            <p class="text-[11px] text-blue-600 font-semibold">Menunggu kedatangan pembeli</p>
        </div>

        <!-- Metric 4: Active Offers -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-xs font-bold uppercase tracking-wider">Katalog Penawaran</span>
                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-purple-700">
                {{ $activeOffersCount }} <span class="text-xs font-medium text-slate-400">/ {{ $offersCount }} total</span>
            </div>
            <p class="text-[11px] text-slate-500">Penawaran aktif live</p>
        </div>
    </div>

    <!-- Quick Navigation Tiles -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('merchant.verify.index') }}" class="p-5 bg-amber-50 hover:bg-amber-100/80 rounded-3xl border border-amber-200 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Terminal Verifikasi Pickup</h3>
                <p class="text-xs text-amber-800">Scan QR atau input order code pembeli</p>
            </div>
        </a>

        <a href="{{ route('merchant.offers.index') }}" class="p-5 bg-emerald-50 hover:bg-emerald-100/80 rounded-3xl border border-emerald-200 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Kelola Stok & Penawaran</h3>
                <p class="text-xs text-emerald-800">Atur kuota, harga hemat, & jam ambil</p>
            </div>
        </a>

        <a href="{{ route('merchant.profile.edit') }}" class="p-5 bg-slate-100 hover:bg-slate-200/80 rounded-3xl border border-slate-200 transition-all flex items-center gap-4 group">
            <div class="w-12 h-12 rounded-2xl bg-slate-700 text-white flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-map-pin"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-900 text-sm">Profil & Koordinat Usaha</h3>
                <p class="text-xs text-slate-600">Perbarui alamat dan titik GPS di peta</p>
            </div>
        </a>
    </div>

    <!-- Recent Orders Section -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Pesanan Pelanggan Terbaru</h3>
                <p class="text-xs text-slate-500">Pantau pembeli yang akan datang ke usaha Anda</p>
            </div>
            <a href="{{ route('merchant.orders.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="text-center py-8 text-xs text-slate-400">
                Belum ada pesanan yang masuk ke usaha Anda.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase">
                            <th class="pb-3">Kode Order</th>
                            <th class="pb-3">Pembeli</th>
                            <th class="pb-3">Paket Makanan</th>
                            <th class="pb-3">Porsi</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-slate-50">
                                <td class="py-3 font-mono font-bold text-slate-900">{{ $order->order_code }}</td>
                                <td class="py-3 font-semibold text-slate-800">{{ $order->user->name }}</td>
                                <td class="py-3 text-slate-700 max-w-xs truncate">{{ $order->surplusOffer->title }}</td>
                                <td class="py-3 font-bold">{{ $order->quantity }}</td>
                                <td class="py-3 font-bold text-emerald-700">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_class }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    @if($order->canBePickedUp())
                                        <a href="{{ route('merchant.verify.index', ['code' => $order->order_code]) }}" class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-lg text-[11px]">
                                            Verifikasi
                                        </a>
                                    @else
                                        <span class="text-slate-400 text-[11px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
