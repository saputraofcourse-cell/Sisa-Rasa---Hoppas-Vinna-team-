@extends('layouts.app', ['title' => 'Rekap Pesanan & Pendapatan Usaha'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Rekap Pesanan & Pendapatan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pantau transaksi pelanggan dan dampak makanan yang berhasil diselamatkan usaha Anda</p>
        </div>

        <a href="{{ route('merchant.verify.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold rounded-xl text-xs transition-colors shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-qrcode"></i>
            <span>Verifikasi Pengambilan</span>
        </a>
    </div>

    <!-- Revenue & Impact Recap Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Pendapatan Selesai</span>
            <div class="text-2xl font-black text-emerald-700">Rp {{ number_format($totalEarnings, 0, ',', '.') }}</div>
            <span class="text-[11px] text-emerald-600 font-semibold block">Dari {{ $totalCompleted }} pesanan berhasil</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Porsi Diselamatkan</span>
            <div class="text-2xl font-black text-slate-900">{{ $portionsSaved }} porsi</div>
            <span class="text-[11px] text-slate-500 block">Mencegah limbah pangan</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Menunggu Pengambilan</span>
            <div class="text-2xl font-black text-blue-700">{{ $totalReady }} pesanan</div>
            <span class="text-[11px] text-blue-600 font-semibold block">Siap diambil di usaha</span>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-sm space-y-1">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Rating Kepuasan Usaha</span>
            <div class="text-2xl font-black text-amber-500 flex items-center gap-1">
                <span>{{ $merchant->averageRating() }}</span>
                <span class="text-sm font-bold text-slate-400">/ 5.0</span>
            </div>
            <span class="text-[11px] text-slate-500 block">{{ $merchant->reviews->count() }} ulasan pembeli</span>
        </div>
    </div>

    <!-- Filter Status Tabs -->
    <div class="space-y-3">
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('merchant.orders.index') }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ empty($filterStatus) ? 'bg-slate-900 text-white border-slate-900 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                Semua ({{ $orders->total() }})
            </a>
            <a href="{{ route('merchant.orders.index', ['status' => 'paid_ready_for_pickup']) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ $filterStatus === 'paid_ready_for_pickup' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                Siap Diambil
            </a>
            <a href="{{ route('merchant.orders.index', ['status' => 'picked_up']) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ $filterStatus === 'picked_up' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                Sudah Diambil
            </a>
            <a href="{{ route('merchant.orders.index', ['status' => 'cancelled']) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ $filterStatus === 'cancelled' ? 'bg-rose-600 text-white border-rose-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                Dibatalkan
            </a>
            <a href="{{ route('merchant.orders.index', ['status' => 'disputed']) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-bold whitespace-nowrap transition-all border
                {{ $filterStatus === 'disputed' ? 'bg-purple-600 text-white border-purple-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                Sengketa ({{ $disputedActiveCount + $disputedResolvedCount }})
            </a>
        </div>

        @if($filterStatus === 'disputed')
            <div class="flex items-center gap-2 bg-purple-50/70 border border-purple-200 rounded-2xl p-2 w-fit">
                <span class="text-[11px] font-bold text-purple-800 px-2">Jenis Sengketa:</span>
                <a href="{{ route('merchant.orders.index', ['status' => 'disputed', 'dispute_state' => 'all']) }}"
                    class="px-3 py-1 rounded-xl text-xs font-bold transition-colors {{ ($disputeState ?? 'all') === 'all' ? 'bg-purple-600 text-white shadow-sm' : 'text-purple-800 hover:bg-purple-100' }}">
                    Semua ({{ $disputedActiveCount + $disputedResolvedCount }})
                </a>
                <a href="{{ route('merchant.orders.index', ['status' => 'disputed', 'dispute_state' => 'active']) }}"
                    class="px-3 py-1 rounded-xl text-xs font-bold transition-colors {{ ($disputeState ?? 'all') === 'active' ? 'bg-amber-500 text-white shadow-sm' : 'text-purple-800 hover:bg-purple-100' }}">
                    Dalam Sengketa ({{ $disputedActiveCount }})
                </a>
                <a href="{{ route('merchant.orders.index', ['status' => 'disputed', 'dispute_state' => 'resolved']) }}"
                    class="px-3 py-1 rounded-xl text-xs font-bold transition-colors {{ ($disputeState ?? 'all') === 'resolved' ? 'bg-indigo-600 text-white shadow-sm' : 'text-purple-800 hover:bg-purple-100' }}">
                    Sengketa Selesai ({{ $disputedResolvedCount }})
                </a>
            </div>
        @endif
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        @if($orders->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-solid fa-receipt text-3xl text-slate-300"></i>
                <p>Tidak ada pesanan dengan filter status ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-4">Kode Order</th>
                            <th class="py-3.5 px-4">Pelanggan</th>
                            <th class="py-3.5 px-4">Paket Makanan</th>
                            <th class="py-3.5 px-4">Porsi</th>
                            <th class="py-3.5 px-4">Total Bayar</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Waktu Diambil</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($orders as $ord)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-4 font-mono font-bold text-slate-900">{{ $ord->order_code }}</td>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-800">{{ $ord->user->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $ord->user->phone }}</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-medium text-slate-800 line-clamp-1 max-w-xs">{{ $ord->surplusOffer->title }}</span>
                                </td>
                                <td class="py-4 px-4 font-bold">{{ $ord->quantity }}</td>
                                <td class="py-4 px-4 font-bold text-emerald-700">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ord->status_badge_class }}">
                                        {{ $ord->status_label }}
                                    </span>
                                    @if($ord->dispute && in_array($ord->dispute->resolution_status, ['resolved_refund', 'resolved_rejected']))
                                        <span class="block text-[10px] text-slate-500 mt-1">
                                            {{ $ord->dispute->resolution_status === 'resolved_refund' ? 'Keputusan: Refund Disetujui' : 'Keputusan: Sengketa Ditolak' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-slate-500">
                                    {{ $ord->picked_up_at ? $ord->picked_up_at->translatedFormat('d M H:i') : '-' }}
                                </td>
                                <td class="py-4 px-4 text-right">
                                    @if($ord->canBePickedUp())
                                        <a href="{{ route('merchant.verify.index', ['code' => $ord->order_code]) }}" class="px-3 py-1 bg-amber-500 hover:bg-amber-600 text-slate-900 font-bold rounded-lg text-[11px]">
                                            Verifikasi
                                        </a>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
