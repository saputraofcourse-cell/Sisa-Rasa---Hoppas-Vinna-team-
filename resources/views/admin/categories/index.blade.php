@extends('layouts.app', ['title' => 'Kelola Kategori Makanan - Admin'])

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Kategori Makanan Berlebih</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola kategori untuk memudahkan pembeli menyaring jenis makanan</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-slate-500 hover:text-indigo-600">
            &larr; Dashboard
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Form Tambah Kategori -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-900 text-sm">Tambah Kategori Baru</h3>

                <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Kategori</label>
                        <input type="text" id="name" name="name" required placeholder="Contoh: Aneka Dimsum & Snack"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none">
                    </div>

                    <div>
                        <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Slug URL (Opsional)</label>
                        <input type="text" id="slug" name="slug" placeholder="aneka-dimsum"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none font-mono">
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                            <span>Status Aktif</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition-colors">
                        Simpan Kategori Baru
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Kategori -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Daftar Kategori Terdaftar</span>
                    <span class="text-xs text-slate-500">{{ $categories->count() }} Kategori</span>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    @foreach($categories as $cat)
                        <div class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50 transition-colors">
                            <div>
                                <span class="font-bold text-slate-900 text-sm block">{{ $cat->name }}</span>
                                <span class="font-mono text-[11px] text-slate-400 block">{{ $cat->slug }}</span>
                                <span class="text-[11px] text-slate-500 mt-1 block">
                                    {{ $cat->surplus_offers_count }} penawaran aktif
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider
                                    {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>

                                <form action="{{ route('admin.categories.toggle', $cat->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-semibold transition-colors">
                                        {{ $cat->is_active ? 'Matikan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <button type="button"
                                    onclick='openEditCategoryModal(@json($cat->id), @json($cat->name), @json($cat->slug), @json($cat->is_active))'
                                    class="px-2.5 py-1 text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 rounded-lg text-xs font-semibold transition-colors">
                                    Edit
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 border border-slate-200 shadow-2xl">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-base text-slate-900">Edit Kategori</h3>
            <button type="button" onclick="document.getElementById('editCategoryModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="edit_cat_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Kategori</label>
                <input type="text" id="edit_cat_name" name="name" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none">
            </div>

            <div>
                <label for="edit_cat_slug" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Slug URL</label>
                <input type="text" id="edit_cat_slug" name="slug" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-indigo-500 text-xs outline-none font-mono">
            </div>

            <div>
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                    <input type="checkbox" id="edit_cat_active" name="is_active" value="1" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500">
                    <span>Status Aktif</span>
                </label>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-md transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
    function openEditCategoryModal(id, name, slug, isActive) {
        document.getElementById('editCategoryForm').action = `/admin/categories/${id}`;
        document.getElementById('edit_cat_name').value = name;
        document.getElementById('edit_cat_slug').value = slug;
        document.getElementById('edit_cat_active').checked = Boolean(isActive);
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }
</script>
@endsection
