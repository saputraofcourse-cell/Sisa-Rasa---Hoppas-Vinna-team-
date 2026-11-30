@extends('layouts.app', ['title' => 'Manajemen Pengguna - Admin'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Manajemen Akun Pengguna</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akses akun pembeli, mitra usaha, dan administrator (Aktif / Suspended)</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Dashboard
        </a>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, no HP..."
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none">
            </div>

            <div class="md:col-span-3">
                <select name="role" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none bg-white">
                    <option value="">Semua Peran (Role)</option>
                    <option value="buyer" {{ $role === 'buyer' ? 'selected' : '' }}>Pembeli</option>
                    <option value="merchant" {{ $role === 'merchant' ? 'selected' : '' }}>Pemilik Usaha</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif (Active)</option>
                    <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Ditangguhkan (Suspended)</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm">
                    Filter
                </button>
                @if($search || $role || $status)
                    <a href="{{ route('admin.users.index') }}" class="p-2.5 text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl" title="Reset">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4">Nama & Email</th>
                        <th class="py-3.5 px-4">No. Telepon</th>
                        <th class="py-3.5 px-4">Peran (Role)</th>
                        <th class="py-3.5 px-4">Kaitan Usaha</th>
                        <th class="py-3.5 px-4">Status Akun</th>
                        <th class="py-3.5 px-4">Tanggal Daftar</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $u->phone ?? '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                    {{ $u->role === 'admin' ? 'bg-indigo-100 text-indigo-800' : ($u->role === 'merchant' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-700">
                                {{ $u->merchant ? $u->merchant->store_name : '-' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                    {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $u->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-400">
                                {{ $u->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin {{ $u->status === 'active' ? 'menonaktifkan (suspend)' : 'mengaktifkan kembali' }} akun {{ $u->name }}?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-lg text-xs font-bold transition-colors
                                            {{ $u->status === 'active' ? 'bg-rose-50 hover:bg-rose-100 text-rose-700' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                            {{ $u->status === 'active' ? 'Suspend Akun' : 'Aktifkan Akun' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 text-[11px] font-bold">Akun Anda</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
