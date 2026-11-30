@extends('layouts.app', ['title' => 'Tangani Sengketa #' . $dispute->order->order_code])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider block">Resolusi Sengketa Transaksi</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Pesanan #{{ $dispute->order->order_code }}</h1>
        </div>
        <a href="{{ route('admin.disputes.index') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Kembali ke Daftar Sengketa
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

        <!-- Left: Complaint & Order details -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Dispute Complaint Box -->
            <div class="bg-white rounded-3xl p-6 border-2 border-rose-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider border {{ $dispute->status_badge_class }}">
                        {{ $dispute->status_label }}
                    </span>
                    <span class="text-xs text-slate-400">Diajukan: {{ $dispute->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>

                <div class="space-y-1">
                    <span class="text-[10px] uppercase font-bold text-rose-600 block">Kategori Masalah</span>
                    <h3 class="text-base font-black text-slate-900">{{ $dispute->reason_category }}</h3>
                </div>

                <div class="p-4 bg-rose-50/60 rounded-2xl border border-rose-100 text-xs text-slate-800 leading-relaxed">
                    <span class="font-bold block text-rose-900 mb-1">Kronologi dari Pembeli:</span>
                    "{{ $dispute->description }}"
                </div>

                @if($dispute->admin_notes)
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 text-xs space-y-1">
                        <span class="font-bold text-slate-900 block">Catatan Keputusan Admin Terakhir:</span>
                        <p class="text-slate-700">{{ $dispute->admin_notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Order & Parties details -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4 text-xs">
                <h3 class="font-bold text-slate-900 text-sm">Rincian Transaksi Terkait</h3>

                <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Pembeli (Pelapor)</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $dispute->user->name }}</div>
                        <div class="text-slate-500">{{ $dispute->user->phone }} &bull; {{ $dispute->user->email }}</div>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Usaha Terlapor</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $dispute->order->surplusOffer->merchant->store_name }}</div>
                        <div class="text-slate-500">{{ $dispute->order->surplusOffer->merchant->address }}</div>
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Paket Makanan:</span>
                        <span class="font-bold text-slate-800">{{ $dispute->order->surplusOffer->title }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jumlah Porsi:</span>
                        <span class="font-bold text-slate-800">{{ $dispute->order->quantity }} porsi</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Jam Ambil Tertera di Tiket:</span>
                        <span class="font-bold text-amber-700">{{ $dispute->order->surplusOffer->formattedPickupWindow() }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm font-black pt-2 border-t border-slate-200">
                        <span class="text-slate-900">Total Nilai Pesanan:</span>
                        <span class="text-emerald-700">Rp {{ number_format($dispute->order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Resolution Action Form -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-lg space-y-5 sticky top-24">
                <div>
                    <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider block">Panel Resolusi</span>
                    <h3 class="text-base font-bold text-slate-900">Keputusan Administrator</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tentukan langkah penyelesaian adil untuk kedua belah pihak</p>
                </div>

                <form action="{{ route('admin.disputes.resolve', $dispute->id) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tindakan Penyelesaian</label>
                        <div class="space-y-2 text-xs">
                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/60 transition-all">
                                <input type="radio" name="resolution_status" value="in_review" class="text-blue-600 focus:ring-blue-500" {{ $dispute->resolution_status === 'in_review' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-slate-900 block">Sedang Ditinjau (In Review)</span>
                                    <span class="text-slate-500 text-[11px]">Memeriksa konfirmasi kepada pemilik usaha</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 transition-all">
                                <input type="radio" name="resolution_status" value="resolved_refund" class="text-emerald-600 focus:ring-emerald-500" {{ $dispute->resolution_status === 'resolved_refund' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-emerald-800 block">Setujui Pengembalian Dana (Refund)</span>
                                    <span class="text-slate-500 text-[11px]">Keluhan valid (usaha tutup / makanan rusak), dana dikembalikan ke pembeli</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/60 transition-all">
                                <input type="radio" name="resolution_status" value="resolved_rejected" class="text-rose-600 focus:ring-rose-500" {{ $dispute->resolution_status === 'resolved_rejected' ? 'checked' : '' }}>
                                <div>
                                    <span class="font-bold text-rose-800 block">Tolak Sengketa (Rejected)</span>
                                    <span class="text-slate-500 text-[11px]">Keluhan tidak berdasar atau pembeli terlambat lewat batas jam</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="admin_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Catatan Resmi Penyelesaian Admin (Wajib)
                        </label>
                        <textarea id="admin_notes" name="admin_notes" rows="4" required minlength="5"
                            placeholder="Tuliskan alasan keputusan resolusi ini untuk pembeli dan pemilik usaha..."
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none">{{ old('admin_notes', $dispute->admin_notes) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                        Simpan Resolusi Sengketa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
