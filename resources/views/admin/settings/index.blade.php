@extends('layouts.app', ['title' => 'Pengaturan Platform - Admin'])

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Platform SisaRasa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Atur radius pencarian default, toleransi batas jam ambil, dan parameter operasional</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Dashboard
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="default_radius" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Radius Pencarian Default (Kilometer)
                </label>
                <div class="relative">
                    <input type="number" id="default_radius" name="default_radius" value="{{ old('default_radius', $defaultRadius) }}" required min="1" max="100"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-sm outline-none font-bold text-slate-800">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-bold text-slate-400">km</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">
                    Jarak radius awal ketika pembeli membuka beranda tanpa memilih filter radius khusus.
                </p>
            </div>

            <div>
                <label for="pickup_grace_minutes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Toleransi Keterlambatan Pengambilan (Menit)
                </label>
                <div class="relative">
                    <input type="number" id="pickup_grace_minutes" name="pickup_grace_minutes" value="{{ old('pickup_grace_minutes', $pickupGraceMinutes) }}" required min="0" max="180"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-sm outline-none font-bold text-slate-800">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-bold text-slate-400">menit</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">
                    Batas waktu tambahan setelah pickup_end_at sebelum pesanan boleh ditandai Dibatalkan oleh kasir usaha.
                </p>
            </div>

            <div>
                <label for="platform_fee" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Biaya Layanan Pembeli (Rp)
                </label>
                <div class="relative">
                    <input type="number" id="platform_fee" name="platform_fee" value="{{ old('platform_fee', $platformFee) }}" required min="0" step="500"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-sm outline-none font-bold text-slate-800">
                    <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-xs font-bold text-slate-400">IDR</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">
                    Biaya operasional tambahan per pesanan (saat ini diset Rp 0 untuk mendorong adopsi masyarakat).
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition-colors">
                    Simpan Konfigurasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
