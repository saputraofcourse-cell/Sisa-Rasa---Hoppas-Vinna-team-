<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SisaRasa' }} - Penyelamat Makanan Berlebih</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sisarasa.jpg') }}">

    <!-- Tailwind CSS (CDN + Vite support) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                        },
                        amber: {
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet Maps CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Font & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .leaflet-container {
            z-index: 10;
        }
    </style>

    @stack('styles')
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('buyer.home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-white border border-emerald-200 flex items-center justify-center overflow-hidden shadow-md shadow-emerald-500/15 group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/logo-sisarasa.jpg') }}" alt="Logo SisaRasa" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight text-slate-900 flex items-center gap-1">
                                Sisa<span class="text-emerald-600">Rasa</span>
                            </span>
                            <span class="block text-[10px] font-semibold text-emerald-700 uppercase tracking-widest -mt-1">Surplus Food</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Center (Based on Role) -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('buyer.home') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('buyer.home') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        <i class="fa-solid fa-compass mr-1.5 text-emerald-600"></i> Eksplorasi Terdekat
                    </a>

                    @auth
                        @if(auth()->user()->isBuyer())
                            <a href="{{ route('buyer.orders.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('buyer.orders.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-receipt mr-1.5 text-emerald-600"></i> Pesanan Saya
                            </a>
                        @endif

                        @if(auth()->user()->isMerchant())
                            <a href="{{ route('merchant.dashboard') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('merchant.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-store mr-1.5 text-emerald-600"></i> Dashboard Usaha
                            </a>
                            <a href="{{ route('merchant.offers.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('merchant.offers.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-box-open mr-1.5 text-emerald-600"></i> Penawaran
                            </a>
                            <a href="{{ route('merchant.verify.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('merchant.verify.*') ? 'bg-amber-50 text-amber-700 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-qrcode mr-1.5 text-amber-600"></i> Verifikasi Pickup
                            </a>
                            <a href="{{ route('merchant.orders.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('merchant.orders.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-chart-line mr-1.5 text-emerald-600"></i> Rekap Penjualan
                            </a>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-gauge-high mr-1.5 text-indigo-600"></i> Admin Dashboard
                            </a>
                            <a href="{{ route('admin.merchants.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.merchants.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-building-circle-check mr-1.5 text-indigo-600"></i> Verifikasi Usaha
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-users mr-1.5 text-indigo-600"></i> Pengguna
                            </a>
                            <a href="{{ route('admin.disputes.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.disputes.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-triangle-exclamation mr-1.5 text-indigo-600"></i> Sengketa
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-layer-group mr-1.5 text-indigo-600"></i> Kategori
                            </a>
                            <a href="{{ route('admin.settings.index') }}" class="px-3 py-2 text-sm font-semibold rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                <i class="fa-solid fa-sliders mr-1.5 text-indigo-600"></i> Pengaturan
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Auth Buttons / User Profile -->
                <div class="flex items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 px-3 py-2 rounded-lg hover:bg-slate-100 transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl shadow-sm shadow-emerald-600/30 transition-all hover:shadow-md">
                            Daftar
                        </a>
                    @else
                        <!-- User Dropdown / Role Pill -->
                        <div class="flex items-center gap-3">
                            <div class="hidden sm:flex flex-col text-right">
                                <span class="text-xs font-bold text-slate-900">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] uppercase font-bold tracking-wider px-1.5 py-0.5 rounded-full inline-block self-end
                                    {{ auth()->user()->isAdmin() ? 'bg-indigo-100 text-indigo-700' : (auth()->user()->isMerchant() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ auth()->user()->role }}
                                </span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" title="Keluar" class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                    <i class="fa-solid fa-arrow-right-from-bracket text-base"></i>
                                </button>
                            </form>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <!-- Global Alerts / Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 mb-4 text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-2xl shadow-sm animate-fade-in">
                <i class="fa-solid fa-circle-check text-xl text-emerald-600 flex-shrink-0"></i>
                <div class="text-sm font-medium flex-1">{{ session('success') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-3 p-4 mb-4 text-rose-800 bg-rose-50 border border-rose-200 rounded-2xl shadow-sm">
                <i class="fa-solid fa-circle-exclamation text-xl text-rose-600 flex-shrink-0"></i>
                <div class="text-sm font-medium flex-1">{{ session('error') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('warning'))
            <div class="flex items-center gap-3 p-4 mb-4 text-amber-800 bg-amber-50 border border-amber-200 rounded-2xl shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-xl text-amber-600 flex-shrink-0"></i>
                <div class="text-sm font-medium flex-1">{{ session('warning') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="flex items-center gap-3 p-4 mb-4 text-blue-800 bg-blue-50 border border-blue-200 rounded-2xl shadow-sm">
                <i class="fa-solid fa-circle-info text-xl text-blue-600 flex-shrink-0"></i>
                <div class="text-sm font-medium flex-1">{{ session('info') }}</div>
                <button type="button" onclick="this.parentElement.remove()" class="text-blue-500 hover:text-blue-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 pb-16">
        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation (for Buyer role or guests) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-lg border-t border-slate-200 px-4 py-2 flex items-center justify-around shadow-lg">
        <a href="{{ route('buyer.home') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('buyer.home') ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
            <i class="fa-solid fa-compass text-lg"></i>
            <span class="text-[10px]">Eksplor</span>
        </a>

        @auth
            @if(auth()->user()->isBuyer())
                <a href="{{ route('buyer.orders.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('buyer.orders.*') ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-receipt text-lg"></i>
                    <span class="text-[10px]">Pesanan</span>
                </a>
            @elseif(auth()->user()->isMerchant())
                <a href="{{ route('merchant.dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('merchant.dashboard') ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-store text-lg"></i>
                    <span class="text-[10px]">Usaha</span>
                </a>
                <a href="{{ route('merchant.verify.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('merchant.verify.*') ? 'text-amber-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-qrcode text-lg"></i>
                    <span class="text-[10px]">Scan QR</span>
                </a>
                <a href="{{ route('merchant.offers.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('merchant.offers.*') ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-box text-lg"></i>
                    <span class="text-[10px]">Katalog</span>
                </a>
                <a href="{{ route('merchant.orders.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('merchant.orders.*') ? 'text-emerald-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-chart-line text-lg"></i>
                    <span class="text-[10px]">Rekap</span>
                </a>
            @elseif(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-gauge-high text-lg"></i>
                    <span class="text-[10px]">Admin</span>
                </a>
                <a href="{{ route('admin.merchants.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.merchants.*') ? 'text-indigo-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-check-to-slot text-lg"></i>
                    <span class="text-[10px]">Usaha</span>
                </a>
                <a href="{{ route('admin.disputes.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.disputes.*') ? 'text-indigo-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    <span class="text-[10px]">Sengketa</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('admin.settings.*') ? 'text-indigo-600 font-bold' : 'text-slate-500' }}">
                    <i class="fa-solid fa-sliders text-lg"></i>
                    <span class="text-[10px]">Setelan</span>
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="flex flex-col items-center gap-1 text-slate-500">
                <i class="fa-solid fa-right-to-bracket text-lg"></i>
                <span class="text-[10px]">Masuk</span>
            </a>
        @endauth
    </nav>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-8 mt-auto hidden md:block">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-white border border-emerald-200 overflow-hidden flex items-center justify-center">
                    <img src="{{ asset('images/logo-sisarasa.jpg') }}" alt="Logo SisaRasa" class="w-full h-full object-cover">
                </div>
                <span class="font-bold text-slate-900">SisaRasa</span>
                <span class="text-xs text-slate-500">— Selamatkan Makanan, Hemat Pengeluaran, Jaga Bumi.</span>
            </div>
            <div class="text-xs text-slate-400">
                &copy; {{ date('Y') }} SisaRasa Platform. In-store Pickup Surplus Food Solution.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
