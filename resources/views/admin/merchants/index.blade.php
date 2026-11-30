@extends('layouts.app', ['title' => 'Pusat Verifikasi Usaha - Admin'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pusat Verifikasi Usaha</h1>
            <p class="text-xs text-slate-500 mt-0.5">Tinjau kelayakan usaha pendaftar (alamat fisik, koordinat peta, dan kelengkapan data)</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Dashboard Admin
        </a>
    </div>

    <!-- Status Tabs with Counts -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.merchants.index') }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'all' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Semua Usaha ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.merchants.index', ['status' => 'pending']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'pending' ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Menunggu Verifikasi ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('admin.merchants.index', ['status' => 'approved']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'approved' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Disetujui / Aktif ({{ $counts['approved'] }})
        </a>
        <a href="{{ route('admin.merchants.index', ['status' => 'needs_revision']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'needs_revision' ? 'bg-rose-500 text-white border-rose-500 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Perlu Revisi ({{ $counts['needs_revision'] }})
        </a>
        <a href="{{ route('admin.merchants.index', ['status' => 'rejected']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'rejected' ? 'bg-slate-700 text-white border-slate-700 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Ditolak ({{ $counts['rejected'] }})
        </a>
    </div>

    <!-- Merchants Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        @if($merchants->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400">
                Tidak ada data usaha pada kategori status ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nama Usaha & Alamat</th>
                            <th class="py-3.5 px-4">Nama Lengkap Pemilik</th>
                            <th class="py-3.5 px-4">Koordinat GPS</th>
                            <th class="py-3.5 px-4">Jam Operasional</th>
                            <th class="py-3.5 px-4">Penawaran</th>
                            <th class="py-3.5 px-4">Status Verifikasi</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($merchants as $m)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-4 font-bold text-slate-900">
                                    <div class="max-w-xs">
                                        <span class="block text-sm">{{ $m->store_name }}</span>
                                        <span class="text-[11px] font-normal text-slate-500 line-clamp-1 mt-0.5">{{ $m->address }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800">{{ $m->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $m->user->email }} &bull; {{ $m->user->phone }}</div>
                                </td>
                                <td class="py-4 px-4 font-mono text-[11px] text-slate-600">
                                    {{ round($m->latitude, 5) }}, {{ round($m->longitude, 5) }}
                                </td>
                                <td class="py-4 px-4 text-slate-600">
                                    {{ $m->operating_hours ?? '-' }}
                                </td>
                                <td class="py-4 px-4 font-bold text-slate-800">
                                    {{ $m->surplus_offers_count }} aktif
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                        {{ $m->verification_status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($m->verification_status === 'pending' ? 'bg-amber-100 text-amber-800' : ($m->verification_status === 'needs_revision' ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700')) }}">
                                        {{ $m->verification_status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <a href="{{ route('admin.merchants.show', $m->id) }}" class="px-3.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition-colors inline-block">
                                        Periksa & Aksi
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $merchants->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
