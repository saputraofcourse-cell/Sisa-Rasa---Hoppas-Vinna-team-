@extends('layouts.app', ['title' => 'Tiket Pickup #' . $order->order_code])

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 mt-4 mb-14 space-y-6">

    <!-- Back to Orders -->
    <a href="{{ route('buyer.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-emerald-600 transition-colors">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Riwayat Pesanan</span>
    </a>

    <!-- Digital Ticket Card (Boarding Pass Style) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden relative">

        <!-- Top Header Banner -->
        <div class="bg-gradient-to-r from-emerald-700 to-teal-800 p-6 text-white text-center relative">
            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider mb-2 border
                {{ $order->status_badge_class }}">
                {{ $order->status_label }}
            </span>
            <h1 class="text-xl sm:text-2xl font-black tracking-tight">Tiket Pengambilan Usaha</h1>
            <p class="text-xs text-emerald-100/90 mt-1">In-Store Pickup Digital Pass</p>

            <!-- Order Code Pill -->
            <div class="mt-3 inline-flex items-center gap-2 bg-black/30 backdrop-blur-md px-3.5 py-1.5 rounded-xl border border-white/20">
                <span class="text-[10px] text-emerald-200 uppercase font-semibold">Kode Pesanan:</span>
                <span class="font-mono font-bold text-sm tracking-wider">{{ $order->order_code }}</span>
            </div>
        </div>

        <!-- Ticket Body with QR Code -->
        <div class="p-6 sm:p-8 text-center space-y-6">

            <!-- QR Code Box -->
            <div class="relative inline-block p-4 bg-slate-50 border-2 border-dashed border-slate-300 rounded-3xl mx-auto shadow-inner">
                <div class="w-56 h-56 mx-auto flex items-center justify-center bg-white p-2 rounded-2xl shadow-sm">
                    {!! $qrSvg !!}
                </div>
                <div class="mt-2 text-center">
                    <span class="text-[11px] text-slate-400 font-mono block">QR Token: {{ substr($order->qr_token, 0, 8) }}...{{ substr($order->qr_token, -4) }}</span>
                </div>
            </div>

            <!-- Manual Backup Code for Staf Toko -->
            <div class="p-3 bg-amber-50 rounded-2xl border border-amber-200 text-amber-900 text-xs flex items-center justify-between gap-3">
                <div class="text-left">
                    <span class="block text-[10px] uppercase font-bold text-amber-600">Kode Cadangan Kasir:</span>
                    <span class="font-mono font-extrabold text-sm tracking-wider text-slate-900">{{ $order->order_code }}</span>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $order->order_code }}'); alert('Kode pesanan disalin ke clipboard!');"
                    class="px-2.5 py-1 bg-amber-200 hover:bg-amber-300 rounded-lg text-amber-900 text-xs font-bold transition-colors">
                    <i class="fa-regular fa-copy mr-1"></i> Salin
                </button>
            </div>

            <!-- Item & Store Summary -->
            <div class="text-left space-y-3 pt-2 border-t border-slate-100 text-xs">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Paket Makanan</span>
                        <span class="font-bold text-slate-900 text-sm block">{{ $order->surplusOffer->title }}</span>
                        <span class="text-slate-500">{{ $order->quantity }} porsi &bull; {{ $order->surplusOffer->category->name }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Total Bayar</span>
                        <span class="font-black text-emerald-700 text-base">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Lokasi Usaha</span>
                    <span class="font-bold text-slate-900 block">{{ $order->surplusOffer->merchant->store_name }}</span>
                    <p class="text-slate-600 text-[11px] leading-relaxed">{{ $order->surplusOffer->merchant->address }}</p>

                    <div class="pt-2">
                        <a href="{{ $directionsUrl }}" target="_blank"
                            class="inline-flex items-center gap-1.5 text-emerald-700 hover:text-emerald-800 font-bold text-xs">
                            <i class="fa-solid fa-diamond-turn-right"></i> Buka Petunjuk Arah Google Maps
                        </a>
                    </div>
                </div>

                <!-- Pickup Window Reminder -->
                <div class="p-3 bg-emerald-50/70 rounded-2xl border border-emerald-200 space-y-1">
                    <span class="text-[10px] uppercase font-bold text-emerald-700 block">Jadwal Pengambilan</span>
                    <span class="font-extrabold text-slate-900 text-sm block">{{ $order->surplusOffer->formattedPickupWindow() }}</span>
                    <p class="text-[11px] text-emerald-800">
                        Harap datang sesuai jam di atas. Tunjukkan QR ini ke staf saat Anda tiba.
                    </p>
                </div>
            </div>

            <!-- Actions: Cancel, Review or Dispute -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                @if($order->canBeCancelled())
                    <form action="{{ route('buyer.orders.cancel', $order->id) }}" method="POST" class="w-full"
                        onsubmit="return confirm('Batalkan pesanan ini? Kuota porsi akan dikembalikan.')">
                        @csrf
                        <button type="submit"
                            class="w-full py-2.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-ban"></i> Batalkan Pesanan
                        </button>
                    </form>
                @endif

                @if($order->canBeReviewed())
                    <button type="button" onclick="document.getElementById('reviewModal').classList.remove('hidden')"
                        class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-star"></i> Beri Ulasan Toko
                    </button>
                @endif

                @if($order->canBeDisputed())
                    <button type="button" onclick="document.getElementById('disputeModal').classList.remove('hidden')"
                        class="w-full py-2.5 px-4 bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200 hover:border-rose-200 font-bold rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-triangle-exclamation"></i> Ada Kendala? Ajukan Sengketa
                    </button>
                @endif

                @if($order->dispute)
                    <div class="w-full p-3 bg-purple-50 rounded-xl border border-purple-200 text-purple-900 text-xs text-left">
                        <span class="font-bold flex items-center gap-1"><i class="fa-solid fa-circle-info"></i> Sengketa Diajukan:</span>
                        <p class="text-[11px] mt-0.5">{{ $order->dispute->reason_category }} &bull; Status: <b>{{ $order->dispute->status_label }}</b></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal: Beri Ulasan -->
@if($order->canBeReviewed())
<div id="reviewModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 border border-slate-200 shadow-2xl">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-900">Beri Ulasan untuk {{ $order->surplusOffer->merchant->store_name }}</h3>
            <button type="button" onclick="document.getElementById('reviewModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form action="{{ route('buyer.orders.review', $order->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-2">Penilaian Bintang</label>
                <div class="flex items-center gap-2">
                    @for($i = 5; $i >= 1; $i--)
                        <label class="cursor-pointer">
                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" {{ $i === 5 ? 'checked' : '' }}>
                            <div class="w-9 h-9 rounded-xl border border-slate-200 peer-checked:bg-amber-400 peer-checked:border-amber-400 peer-checked:text-white flex items-center justify-center font-bold text-sm text-slate-600 hover:bg-amber-50">
                                {{ $i }} ★
                            </div>
                        </label>
                    @endfor
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Komentar / Pengalaman</label>
                <textarea name="comment" rows="3" placeholder="Bagaimana kondisi makanan saat diambil?..." required
                    class="w-full p-3 text-xs rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-200 outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition-colors">
                Kirim Ulasan
            </button>
        </form>
    </div>
</div>
@endif

<!-- Modal: Ajukan Sengketa -->
@if($order->canBeDisputed())
<div id="disputeModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 border border-slate-200 shadow-2xl">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-900 flex items-center gap-2 text-rose-700">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Ajukan Sengketa Pesanan</span>
            </h3>
            <button type="button" onclick="document.getElementById('disputeModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <p class="text-xs text-slate-500">
            Tim Admin SisaRasa akan meninjau kendala Anda secara objektif. Jika terbukti ada kelalaian toko, dana akan dikembalikan penuh.
        </p>

        <form action="{{ route('buyer.orders.dispute', $order->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Kategori Masalah</label>
                <select name="reason_category" required class="w-full p-2.5 text-xs rounded-xl border border-slate-200 focus:border-rose-500 focus:ring-1 focus:ring-rose-200 outline-none bg-white">
                    <option value="Usaha Tutup Saat Jam Ambil">Usaha Tutup Saat Jam Ambil</option>
                    <option value="Makanan Habis di Usaha">Makanan Habis / Dibatalkan Usaha di Lokasi</option>
                    <option value="Makanan Tidak Layak Konsumsi">Makanan Rusak / Basi / Tidak Layak Konsumsi</option>
                    <option value="Porsi / Isi Tidak Sesuai">Porsi atau Isi Makanan Tidak Sesuai Deskripsi</option>
                    <option value="Kendala Lainnya">Kendala Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Deskripsi Detail Masalah</label>
                <textarea name="description" rows="3" placeholder="Ceritakan kronologi saat Anda berada di lokasi usaha..." required minlength="10"
                    class="w-full p-3 text-xs rounded-xl border border-slate-200 focus:border-rose-500 focus:ring-1 focus:ring-rose-200 outline-none"></textarea>
            </div>

            <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl text-xs transition-colors">
                Kirim Tiket Sengketa ke Admin
            </button>
        </form>
    </div>
</div>
@endif

@endsection
