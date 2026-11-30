@extends('layouts.app', ['title' => 'Terminal Verifikasi Pickup'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block">Terminal Kasir Usaha</span>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Verifikasi Pengambilan Pembeli</h1>
            <p class="text-xs text-slate-500 mt-0.5">Validasi tiket QR atau kode order pembeli yang datang ke lokasi usaha Anda</p>
        </div>
        <a href="{{ route('merchant.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
            &larr; Dashboard
        </a>
    </div>

    <!-- Scanner / Search Input Box -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
        <form method="GET" action="{{ route('merchant.verify.index') }}" id="verifySearchForm" class="space-y-4">
            <div>
                <label for="codeInput" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Masukkan Kode Pesanan atau Scan QR Token
                </label>
                <div class="flex items-stretch gap-2">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <i class="fa-solid fa-qrcode text-base"></i>
                        </span>
                        <input type="text" id="codeInput" name="code" value="{{ $code }}" autofocus required
                            placeholder="Contoh: SSR-20261128-XXXX atau tempel QR token..."
                            class="w-full pl-10 pr-4 py-3 rounded-2xl border-2 border-slate-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 text-sm font-mono font-bold outline-none uppercase transition-all">
                    </div>
                    <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-slate-900 font-extrabold text-xs rounded-2xl shadow-md transition-all flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Cari Pesanan</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Camera Scanner Toggle -->
        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">Punya kamera di perangkat kasir?</span>
            <button type="button" onclick="toggleCameraScanner()" id="scannerToggleBtn"
                class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-camera"></i>
                <span id="scannerToggleText">Buka Kamera Pemindai QR</span>
            </button>
        </div>

        <!-- Camera Preview Container -->
        <div id="cameraScannerBox" class="hidden pt-2">
            <div id="qrReader" class="w-full max-w-sm mx-auto rounded-2xl overflow-hidden border-2 border-dashed border-amber-400"></div>
            <p class="text-center text-[11px] text-slate-400 mt-2">Arahkan kamera ke layar HP pembeli yang menampilkan tiket QR SisaRasa</p>
        </div>
    </div>

    <!-- Search Result / Order Details Card -->
    @if($searchPerformed)
        @if($foundOrder)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-emerald-500 shadow-xl space-y-6 animate-fade-in">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-sm font-black text-slate-900 bg-slate-100 px-3 py-1 rounded-xl">
                                {{ $foundOrder->order_code }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase border {{ $foundOrder->status_badge_class }}">
                                {{ $foundOrder->status_label }}
                            </span>
                        </div>
                        <h2 class="text-xl font-black text-slate-900 mt-2">{{ $foundOrder->surplusOffer->title }}</h2>
                        <span class="text-xs text-slate-500">{{ $foundOrder->surplusOffer->category->name }}</span>
                    </div>

                    <div class="text-right">
                        <span class="text-xs text-slate-400 block uppercase font-bold">Total Nilai Pesanan</span>
                        <span class="text-2xl font-black text-emerald-700">Rp {{ number_format($foundOrder->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Customer & Items Breakdown Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Data Pembeli</span>
                        <div class="font-bold text-slate-900 text-sm">{{ $foundOrder->user->name }}</div>
                        <div class="text-slate-600 mt-0.5"><i class="fa-solid fa-phone text-slate-400 mr-1"></i> {{ $foundOrder->user->phone }}</div>
                        <div class="text-slate-500"><i class="fa-solid fa-envelope text-slate-400 mr-1"></i> {{ $foundOrder->user->email }}</div>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-1">Rincian Paket</span>
                        <div class="font-bold text-slate-900 text-sm">{{ $foundOrder->quantity }} Porsi Makanan</div>
                        <div class="text-slate-600 mt-0.5">
                            Jam Ambil: <b>{{ $foundOrder->surplusOffer->formattedPickupWindow() }}</b>
                        </div>
                        <div class="text-slate-500">
                            Waktu Order: {{ $foundOrder->created_at->translatedFormat('d M Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

                <!-- Action Confirm or No-Show -->
                @if($foundOrder->canBePickedUp())
                    <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                        <form action="{{ route('merchant.verify.pickup', $foundOrder->id) }}" method="POST" class="w-full sm:flex-1">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl shadow-lg shadow-emerald-600/20 text-sm flex items-center justify-center gap-2">
                                <i class="fa-solid fa-circle-check text-lg"></i>
                                <span>Konfirmasi Pengambilan (Serahkan Makanan)</span>
                            </button>
                        </form>

                        <form action="{{ route('merchant.verify.no-show', $foundOrder->id) }}" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Batalkan pesanan ini? Aksi ini dilakukan jika jam ambil sudah habis dan pembeli tidak datang.')">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-2xl text-xs transition-colors">
                                Tandai Dibatalkan
                            </button>
                        </form>
                    </div>
                @elseif($foundOrder->isPickedUp())
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-2xl text-blue-900 text-xs flex items-center gap-3 font-semibold">
                        <i class="fa-solid fa-circle-check text-2xl text-blue-600"></i>
                        <span>Pesanan ini SUDAH DIAMBIL pada {{ $foundOrder->picked_up_at?->translatedFormat('d M Y, H:i') }} WIB. Makanan sudah diserahkan sebelumnya.</span>
                    </div>
                @else
                    <div class="p-4 bg-slate-100 rounded-2xl text-slate-700 text-xs text-center font-medium">
                        Status pesanan: <b>{{ $foundOrder->status_label }}</b>. Tidak memerlukan aksi pengambilan.
                    </div>
                @endif
            </div>
        @else
            <!-- Not Found -->
            <div class="bg-rose-50 rounded-3xl p-8 border border-rose-200 text-center space-y-2">
                <i class="fa-solid fa-circle-xmark text-3xl text-rose-600"></i>
                <h3 class="font-bold text-rose-900 text-base">Pesanan Tidak Ditemukan</h3>
                <p class="text-xs text-rose-700 max-w-md mx-auto">
                    Kode "{{ $code }}" tidak cocok dengan pesanan aktif di usaha <b>{{ $merchant->store_name }}</b>. Pastikan kode atau QR token yang ditunjukkan pembeli benar dan ditujukan untuk usaha Anda.
                </p>
            </div>
        @endif
    @endif

    <!-- Recent Verifications Today Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
        <h3 class="text-base font-bold text-slate-900">Pengambilan Selesai Hari Ini</h3>
        @if($todayVerifications->isEmpty())
            <p class="text-xs text-slate-400 py-3 text-center">Belum ada verifikasi pengambilan pada hari ini.</p>
        @else
            <div class="divide-y divide-slate-100 text-xs">
                @foreach($todayVerifications as $ver)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <span class="font-mono font-bold text-slate-900">{{ $ver->order_code }}</span>
                                <span class="text-slate-500 block">{{ $ver->user->name }} &bull; {{ $ver->quantity }} porsi ({{ $ver->surplusOffer->title }})</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold text-emerald-700 block">Rp {{ number_format($ver->total_amount, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-slate-400">{{ $ver->updated_at->format('H:i') }} WIB</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Script for html5-qrcode camera integration -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrCode = null;
    let cameraActive = false;

    function toggleCameraScanner() {
        const box = document.getElementById('cameraScannerBox');
        const btnText = document.getElementById('scannerToggleText');

        if (!cameraActive) {
            box.classList.remove('hidden');
            btnText.innerText = 'Matikan Kamera';
            cameraActive = true;

            html5QrCode = new Html5Qrcode("qrReader");
            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: { width: 250, height: 250 } },
                (decodedText) => {
                    // QR scanned successfully!
                    html5QrCode.stop().then(() => {
                        cameraActive = false;
                        document.getElementById('codeInput').value = decodedText;
                        document.getElementById('verifySearchForm').submit();
                    });
                },
                (errorMessage) => {
                    // ignore scan frame errors
                }
            ).catch(err => {
                alert('Tidak dapat mengakses kamera: ' + err);
                box.classList.add('hidden');
                btnText.innerText = 'Buka Kamera Pemindai QR';
                cameraActive = false;
            });
        } else {
            if (html5QrCode) {
                html5QrCode.stop().then(() => {
                    box.classList.add('hidden');
                    btnText.innerText = 'Buka Kamera Pemindai QR';
                    cameraActive = false;
                });
            }
        }
    }
</script>
@endsection
