@extends('layouts.app', ['title' => 'Tinjau Usaha: ' . $merchant->store_name])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block">Verifikasi Pendaftaran Usaha</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $merchant->store_name }}</h1>
        </div>
        <a href="{{ route('admin.merchants.index') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Kembali ke Daftar Usaha
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-700 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left: Information & Location Map -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-slate-900 text-sm">Informasi Fisik & Operasional</h3>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                        {{ $merchant->verification_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($merchant->verification_status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                        Status: {{ $merchant->verification_status }}
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase block">Alamat Usaha</span>
                        <p class="font-medium text-slate-800 text-sm mt-0.5 leading-relaxed">{{ $merchant->address }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Hari Operasional</span>
                            <span class="font-semibold text-slate-800">{{ $merchant->operating_days ?? 'Setiap Hari' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Jam Buka</span>
                            <span class="font-semibold text-slate-800">{{ $merchant->operating_hours ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Titik GPS</span>
                            <span class="font-mono text-slate-700">{{ round($merchant->latitude, 5) }}, {{ round($merchant->longitude, 5) }}</span>
                        </div>
                    </div>

                    @if($merchant->description)
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 uppercase block">Deskripsi Usaha</span>
                            <p class="text-slate-600 mt-0.5 leading-relaxed bg-slate-50 p-3 rounded-2xl border border-slate-100">
                                {{ $merchant->description }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Leaflet Location Map -->
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block mb-2">Peta Lokasi Usaha</span>
                    <div id="adminMerchantMap" class="w-full h-52 rounded-2xl border border-slate-200 z-10"></div>
                </div>
            </div>

            <!-- Owner Info -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-3 text-xs">
                <h3 class="font-bold text-slate-900 text-sm">Akun Pemilik Usaha</h3>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Nama Lengkap</span>
                        <span class="font-semibold text-slate-800">{{ $merchant->user->name }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">No. Telepon</span>
                        <span class="font-semibold text-slate-800">{{ $merchant->user->phone }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Email Akun</span>
                        <span class="font-semibold text-slate-800">{{ $merchant->user->email }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 font-bold uppercase block">Terdaftar Sejak</span>
                        <span class="text-slate-600">{{ $merchant->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Action Form -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-lg space-y-5 sticky top-24">
                <div>
                    <span class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider block">Aksi Verifikasi Admin</span>
                    <h3 class="text-base font-bold text-slate-900">Perbarui Status Verifikasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Usaha yang disetujui dapat langsung menerbitkan penawaran aktif.</p>
                </div>

                @if($merchant->rejection_reason)
                    <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 space-y-1">
                        <span class="font-bold block">Catatan Keputusan Sebelumnya:</span>
                        <p class="italic">"{{ $merchant->rejection_reason }}"</p>
                    </div>
                @endif

                <form action="{{ route('admin.merchants.status', $merchant->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Pilih Keputusan</label>
                        <div class="space-y-2 text-xs">
                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 transition-all">
                                <input type="radio" name="verification_status" value="approved" class="text-emerald-600 focus:ring-emerald-500" {{ $merchant->verification_status === 'approved' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-slate-900 block">Setujui Usaha (Approved)</span>
                                    <span class="text-slate-500 text-[11px]">Usaha terverifikasi dan dapat menjual surplus food</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-amber-600 has-[:checked]:bg-amber-50/60 transition-all">
                                <input type="radio" name="verification_status" value="needs_revision" class="text-amber-600 focus:ring-amber-500" {{ $merchant->verification_status === 'needs_revision' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-slate-900 block">Minta Revisi (Needs Revision)</span>
                                    <span class="text-slate-500 text-[11px]">Minta pemilik memperbaiki alamat / titik GPS</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/60 transition-all">
                                <input type="radio" name="verification_status" value="rejected" class="text-rose-600 focus:ring-rose-500" {{ $merchant->verification_status === 'rejected' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-slate-900 block">Tolak Pendaftaran (Rejected)</span>
                                    <span class="text-slate-500 text-[11px]">Usaha tidak memenuhi standar atau fiktif</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="rejection_reason" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Catatan Alasan (Wajib jika Revisi / Tolak)
                        </label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="3"
                            placeholder="Contoh: Titik GPS di peta tidak cocok dengan nama jalan, mohon perbaiki lokasi pin..."
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none">{{ old('rejection_reason', $merchant->rejection_reason) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                        Simpan Keputusan Verifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const storeLat = {{ $merchant->latitude }};
        const storeLng = {{ $merchant->longitude }};
        const storeName = @json($merchant->store_name);
        const storeAddress = @json($merchant->address);

        const map = L.map('adminMerchantMap', { attributionControl: false }).setView([storeLat, storeLng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        const storeIcon = L.divIcon({
            html: `<div style="background-color: #4f46e5; color: white; width: 28px; height: 28px; border: 2px solid white; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.2);"><i class="fa-solid fa-store"></i></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        });

        L.marker([storeLat, storeLng], { icon: storeIcon })
            .addTo(map)
            .bindPopup(`<b>${escapeHtml(storeName)}</b><br>${escapeHtml(storeAddress)}`);
    });
</script>
@endsection
