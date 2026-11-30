@extends('layouts.app', ['title' => 'Pesanan Saya'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pesanan Saya</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola tiket pickup aktif dan riwayat penyelamatan makanan Anda</p>
        </div>

        <a href="{{ route('buyer.home') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i> Cari Makanan Lagi
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-2">
        <a href="{{ route('buyer.orders.index', ['tab' => 'active']) }}"
            class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $status === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            <i class="fa-solid fa-qrcode mr-1"></i> Siap Diambil (Aktif)
        </a>
        <a href="{{ route('buyer.orders.index', ['tab' => 'completed']) }}"
            class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $status === 'completed' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat Selesai
        </a>
        <a href="{{ route('buyer.orders.index', ['tab' => 'all']) }}"
            class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $status === 'all' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
            Semua Pesanan
        </a>
    </div>

    <!-- Orders Cards -->
    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm space-y-3">
            <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-base">Belum Ada Pesanan di Tab Ini</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Yuk jelajahi penawaran surplus food dari toko-toko terdekat sekarang!
            </p>
            <div class="pt-2">
                <a href="{{ route('buyer.home') }}" class="px-5 py-2.5 bg-emerald-600 text-white text-xs font-bold rounded-xl shadow-md hover:bg-emerald-700 transition-colors inline-block">
                    Eksplor Penawaran
                </a>
            </div>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-sm hover:border-slate-300 transition-all flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden flex-shrink-0 hidden sm:flex items-center justify-center text-slate-400">
                            @if($order->surplusOffer->image_url)
                                <img src="{{ $order->surplusOffer->image_url }}" alt="{{ $order->surplusOffer->title }}" class="w-full h-full object-cover">
                            @else
                                <i class="fa-solid fa-utensils text-lg"></i>
                            @endif
                        </div>

                        <div class="space-y-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-mono text-xs font-extrabold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg">
                                {{ $order->order_code }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                            <span class="text-[11px] text-slate-400">
                                {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900 text-base">{{ $order->surplusOffer->title }}</h3>
                            <div class="flex items-center gap-2 text-xs text-slate-600 mt-0.5">
                                <span class="font-semibold text-emerald-700">{{ $order->surplusOffer->merchant->store_name }}</span>
                                <span>&bull;</span>
                                <span>{{ $order->quantity }} porsi</span>
                                <span>&bull;</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
                            <i class="fa-regular fa-clock text-amber-600"></i>
                            <span>Jam Ambil: {{ $order->surplusOffer->formattedPickupWindow() }}</span>
                        </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-2 md:pt-0 border-t md:border-t-0 border-slate-100">
                        @if($order->canBeCancelled())
                            <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST"
                                onsubmit="return confirm('Batalkan pesanan ini? Kuota makanan akan dikembalikan ke penawaran usaha.')">
                                @csrf
                                <button type="submit"
                                    class="px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs rounded-xl transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-xmark"></i>
                                    <span>Batalkan</span>
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('buyer.orders.ticket', $order->id) }}"
                            class="flex-1 md:flex-none px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>Buka Tiket QR</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
