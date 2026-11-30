@extends('layouts.app', ['title' => 'Masuk ke Akun'])

@section('content')
<div class="max-w-md mx-auto mt-8 px-4 sm:px-0">
    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-white border border-emerald-200 flex items-center justify-center mx-auto mb-3 shadow-sm overflow-hidden">
                <img src="{{ asset('images/logo-sisarasa.jpg') }}" alt="Logo SisaRasa" class="w-full h-full object-cover">
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk menjelajah atau mengelola surplus food</p>
        </div>

        @if($errors->any())
            <div class="p-4 mb-5 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="contoh@sisarasa.id"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none transition-all">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <i class="fa-solid fa-key"></i>
                    </span>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 text-sm outline-none transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password', 'toggleLoginPassIcon')"
                        class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                        title="Tampilkan / Sembunyikan Kata Sandi">
                        <i id="toggleLoginPassIcon" class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300">
                    <span class="text-xs">Ingat saya</span>
                </label>
                <a href="{{ $adminWhatsappUrl ?? 'https://wa.me/6281299990001' }}" target="_blank" rel="noopener noreferrer"
                    class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Lupa sandi?</span>
                </a>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 hover:shadow-lg transition-all text-sm flex items-center justify-center gap-2">
                <span>Masuk Sekarang</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>

        <p class="text-center text-xs text-slate-500 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-emerald-600 font-bold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
