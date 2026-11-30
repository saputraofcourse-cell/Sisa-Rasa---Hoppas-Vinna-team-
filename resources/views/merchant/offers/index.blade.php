@extends('layouts.app', ['title' => 'Kelola Penawaran Makanan'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Katalog Penawaran Makanan Berlebih</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola stok harian, harga promo, jam pengambilan di usaha, dan status ketersediaan</p>
        </div>

        @if($merchant->isApproved())
            <a href="{{ route('merchant.offers.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Penawaran Baru</span>
            </a>
        @else
            <button disabled class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-200 text-slate-400 font-bold rounded-xl text-xs cursor-not-allowed">
                <i class="fa-solid fa-lock"></i> Menunggu Persetujuan Admin
            </button>
        @endif
    </div>

    @if($offers->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm space-y-3">
            <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-base">Belum Ada Penawaran Makanan</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Mulai kurasi makanan berlebih layak konsumsi hari ini untuk dijual dengan harga hemat.
            </p>
            @if($merchant->isApproved())
                <div class="pt-2">
                    <a href="{{ route('merchant.offers.create') }}" class="px-5 py-2.5 bg-emerald-600 text-white text-xs font-bold rounded-xl shadow-md hover:bg-emerald-700 transition-colors inline-block">
                        Buat Penawaran Pertama
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="py-3.5 px-4">Penawaran</th>
                            <th class="py-3.5 px-4">Tipe & Kategori</th>
                            <th class="py-3.5 px-4">Harga Normal / Promo</th>
                            <th class="py-3.5 px-4">Stok (Sisa/Total)</th>
                            <th class="py-3.5 px-4">Jam Pengambilan</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($offers as $offer)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-4 px-4 font-bold text-slate-900">
                                    <div class="flex items-center gap-3 max-w-xs">
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center text-slate-400">
                                            @if($offer->image_url)
                                                <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fa-solid fa-utensils text-sm"></i>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-sm line-clamp-1">{{ $offer->title }}</span>
                                            @if($offer->allergen_notes)
                                                <span class="text-[10px] text-slate-400 line-clamp-1 mt-0.5">Alergen: {{ $offer->allergen_notes }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                        {{ $offer->offer_type === 'surprise_bag' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $offer->offer_type === 'surprise_bag' ? 'Surprise Bag' : 'Item Specifics' }}
                                    </span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ $offer->category->name }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="space-y-0.5">
                                        <span class="text-[10px] text-slate-400 line-through block">Rp {{ number_format($offer->original_price, 0, ',', '.') }}</span>
                                        <span class="font-extrabold text-emerald-700 text-sm">Rp {{ number_format($offer->discounted_price, 0, ',', '.') }}</span>
                                        <span class="text-[10px] font-bold text-rose-600 block">Hemat {{ $offer->discountPercentage() }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-slate-900 text-sm">
                                        {{ $offer->remaining_qty }} <span class="text-xs text-slate-400 font-normal">/ {{ $offer->total_qty }}</span>
                                    </div>
                                    <div class="w-20 bg-slate-100 h-1.5 rounded-full overflow-hidden mt-1">
                                        @php
                                            $percent = $offer->total_qty > 0 ? ($offer->remaining_qty / $offer->total_qty) * 100 : 0;
                                        @endphp
                                        <div class="h-full {{ $offer->remaining_qty <= 2 ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $percent }}%"></div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-slate-700">
                                    <span class="font-medium text-[11px] block">{{ $offer->formattedPickupWindow() }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                        {{ $offer->status === 'active' ? 'bg-emerald-100 text-emerald-800' : ($offer->status === 'paused' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                                        {{ $offer->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Toggle Status -->
                                        <form action="{{ route('merchant.offers.toggle', $offer->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-1.5 text-slate-500 hover:text-amber-600 rounded-lg hover:bg-slate-100" title="{{ $offer->status === 'active' ? 'Jeda Sementara' : 'Aktifkan' }}">
                                                <i class="fa-solid {{ $offer->status === 'active' ? 'fa-pause' : 'fa-play' }}"></i>
                                            </button>
                                        </form>

                                        <!-- Edit -->
                                        <a href="{{ route('merchant.offers.edit', $offer->id) }}" class="p-1.5 text-slate-500 hover:text-emerald-600 rounded-lg hover:bg-slate-100" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <!-- Delete -->
                                        <form action="{{ route('merchant.offers.destroy', $offer->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus penawaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-slate-100" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $offers->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
