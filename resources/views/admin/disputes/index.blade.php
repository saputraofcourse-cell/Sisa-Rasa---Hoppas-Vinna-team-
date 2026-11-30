@extends('layouts.app', ['title' => 'Pusat Penanganan Sengketa - Admin'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pusat Resolusi Sengketa Transaksi</h1>
            <p class="text-xs text-slate-500 mt-0.5">Mediasi keluhan pembeli vs usaha (misal usaha tutup saat jam ambil, makanan tidak layak, dsb.)</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Dashboard
        </a>
    </div>

    <!-- Status Tabs with Counts -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.disputes.index') }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'all' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Semua ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.disputes.index', ['status' => 'open']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'open' ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Menunggu Review ({{ $counts['open'] }})
        </a>
        <a href="{{ route('admin.disputes.index', ['status' => 'in_review']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'in_review' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Sedang Ditinjau ({{ $counts['in_review'] }})
        </a>
        <a href="{{ route('admin.disputes.index', ['status' => 'resolved_refund']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'resolved_refund' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Selesai - Refund ({{ $counts['resolved_refund'] }})
        </a>
        <a href="{{ route('admin.disputes.index', ['status' => 'resolved_rejected']) }}"
            class="px-4 py-2 rounded-2xl text-xs font-bold transition-all border
            {{ $status === 'resolved_rejected' ? 'bg-rose-600 text-white border-rose-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            Selesai - Ditolak ({{ $counts['resolved_rejected'] }})
        </a>
    </div>

    <!-- Disputes Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        @if($disputes->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400">
                Tidak ada tiket sengketa pada status ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-4">Kode Order</th>
                            <th class="py-3.5 px-4">Pelapor (Pembeli)</th>
                            <th class="py-3.5 px-4">Usaha Terkait</th>
                            <th class="py-3.5 px-4">Kategori Masalah</th>
                            <th class="py-3.5 px-4">Status Sengketa</th>
                            <th class="py-3.5 px-4">Tanggal Lapor</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($disputes as $d)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-4 font-mono font-bold text-slate-900">{{ $d->order->order_code }}</td>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800">{{ $d->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $d->user->phone }}</div>
                                </td>
                                <td class="py-4 px-4 text-slate-700">
                                    <span class="font-semibold">{{ $d->order->surplusOffer->merchant->store_name }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-slate-900 block">{{ $d->reason_category }}</span>
                                    <span class="text-[11px] text-slate-500 line-clamp-1">{{ $d->description }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider border {{ $d->status_badge_class }}">
                                        {{ $d->status_label }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-slate-400">
                                    {{ $d->created_at->translatedFormat('d M Y, H:i') }}
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <a href="{{ route('admin.disputes.show', $d->id) }}" class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition-colors inline-block">
                                        Tangani
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $disputes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
