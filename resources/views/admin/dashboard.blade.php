@extends('layouts.app', ['title' => 'Admin Dashboard - SisaRasa'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block">Panel Administrator Pusat</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Ringkasan Sistem & Operasional</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pengawasan pendaftaran usaha, aktivitas pembeli, sengketa, dan dampak penyelamatan makanan</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.merchants.index', ['status' => 'pending']) }}" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-store"></i> Antrean Usaha ({{ $pendingMerchantsCount }})
            </a>
            <a href="{{ route('admin.disputes.index', ['status' => 'open']) }}" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-triangle-exclamation"></i> Sengketa ({{ $openDisputesCount }})
            </a>
        </div>
    </div>

    <!-- Metrik Utama Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Porsi Terselamatkan -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Porsi Diselamatkan</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-leaf"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $rescuedMealsCount }} porsi</div>
            <span class="text-[11px] text-emerald-600 font-semibold block">Dampak nyata food waste</span>
        </div>

        <!-- 2. Usaha Terverifikasi -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Usaha Aktif Mitra</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-building-circle-check"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-indigo-700">{{ $approvedMerchantsCount }} usaha</div>
            <span class="text-[11px] text-slate-500 block">Antrean verifikasi: <b>{{ $pendingMerchantsCount }}</b></span>
        </div>

        <!-- 3. Nilai Transaksi Selesai -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Nilai Transaksi Selesai</span>
                <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-rupiah-sign"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-emerald-700">Rp {{ number_format($totalCompletedSales, 0, ',', '.') }}</div>
            <span class="text-[11px] text-slate-500 block">Total perputaran surplus food</span>
        </div>

        <!-- 4. Sengketa Terbuka -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <div class="flex items-center justify-between text-slate-500">
                <span class="text-[11px] font-bold uppercase tracking-wider">Sengketa Butuh Solusi</span>
                <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-rose-600">{{ $openDisputesCount }} tiket</div>
            <span class="text-[11px] text-rose-600 font-semibold block">Menunggu resolusi admin</span>
        </div>
    </div>

    <!-- Two Columns: Pending Store Queue & Open Disputes Queue -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Column 1: Store Verification Queue -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Antrean Verifikasi Usaha</h3>
                        <p class="text-xs text-slate-500">Usaha baru yang mendaftar atau memperbaiki data</p>
                    </div>
                </div>
                <a href="{{ route('admin.merchants.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">
                    Semua Usaha &rarr;
                </a>
            </div>

            @if($pendingVerifications->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <i class="fa-solid fa-check-circle text-2xl text-emerald-500 block mb-1"></i>
                    Tidak ada antrean verifikasi usaha yang tertunda.
                </div>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($pendingVerifications as $pm)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">{{ $pm->store_name }}</span>
                                <span class="text-slate-500 block">Pemilik: {{ $pm->user->name }} &bull; {{ $pm->address }}</span>
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase mt-1
                                    {{ $pm->verification_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $pm->verification_status }}
                                </span>
                            </div>
                            <a href="{{ route('admin.merchants.show', $pm->id) }}" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition-colors flex-shrink-0">
                                Tinjau
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Column 2: Open Disputes Queue -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tiket Sengketa Transaksi</h3>
                        <p class="text-xs text-slate-500">Keluhan pembeli terkait pengambilan atau makanan</p>
                    </div>
                </div>
                <a href="{{ route('admin.disputes.index') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700">
                    Semua Sengketa &rarr;
                </a>
            </div>

            @if($recentDisputes->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <i class="fa-solid fa-check-circle text-2xl text-emerald-500 block mb-1"></i>
                    Tidak ada tiket sengketa yang perlu ditangani.
                </div>
            @else
                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($recentDisputes as $disp)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="font-mono font-bold text-slate-900">{{ $disp->order->order_code }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $disp->status_badge_class }}">
                                        {{ $disp->status_label }}
                                    </span>
                                </div>
                                <span class="font-bold text-slate-800 block mt-0.5">{{ $disp->reason_category }}</span>
                                <p class="text-slate-500 line-clamp-1 text-[11px]">{{ $disp->description }}</p>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Usaha: {{ $disp->order->surplusOffer->merchant->store_name }}</span>
                            </div>
                            <a href="{{ route('admin.disputes.show', $disp->id) }}" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition-colors flex-shrink-0">
                                Proses
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
