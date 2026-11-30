@extends('layouts.app', ['title' => 'Edit Penawaran - ' . $offer->title])

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 mt-6 mb-12 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Penawaran</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui informasi paket, harga promo, atau kuota porsi</p>
        </div>
        <a href="{{ route('merchant.offers.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-600">
            &larr; Kembali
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

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('merchant.offers.update', $offer->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Type Selector -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Tipe Penawaran</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="offer_type" value="surprise_bag" class="sr-only peer" {{ old('offer_type', $offer->offer_type) === 'surprise_bag' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-2xl border-2 border-amber-300 bg-amber-50/70 text-amber-950 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-600 peer-checked:shadow-md transition-all text-center">
                            <span class="block font-extrabold text-sm">Surprise Bag</span>
                            <span class="block text-[11px] opacity-85 mt-0.5">Isi kejutan sesuai sisa makanan hari ini</span>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="offer_type" value="specific_item" class="sr-only peer" {{ old('offer_type', $offer->offer_type) === 'specific_item' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-2xl border-2 border-emerald-300 bg-emerald-50/70 text-emerald-950 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-700 peer-checked:shadow-md transition-all text-center">
                            <span class="block font-extrabold text-sm">Item Specifics</span>
                            <span class="block text-[11px] opacity-85 mt-0.5">Menu / produk tertentu yang jelas namanya</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Judul Penawaran</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $offer->title) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 text-sm outline-none">
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Kategori Makanan</label>
                    <select id="category_id" name="category_id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 text-sm outline-none bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $offer->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Food Image Upload -->
            <div>
                <label for="image" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Foto Asli Makanan (Opsional, Maks. 2 MB)
                </label>
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70">
                    <div id="imagePreviewBox" class="w-28 h-28 rounded-2xl bg-slate-200/80 border border-slate-200 flex items-center justify-center overflow-hidden flex-shrink-0 text-slate-400">
                        @if($offer->image_url)
                            <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" class="w-full h-full object-cover">
                        @else
                            <i class="fa-regular fa-image text-2xl"></i>
                        @endif
                    </div>
                    <div class="flex-1 space-y-2">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" onchange="previewOfferImage(this)"
                            class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                        <p class="text-[11px] text-slate-500">
                            Pilih foto baru untuk mengganti foto saat ini (JPG, PNG, atau WEBP).
                        </p>
                        @if($offer->image_url)
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer pt-1">
                                <input type="checkbox" name="remove_image" value="1" class="rounded text-rose-600 focus:ring-rose-500">
                                <span>Hapus foto saat ini</span>
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Price & Stock -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100 items-end">
                <div>
                    <label for="original_price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">Harga Normal</label>
                    <div class="flex items-center rounded-xl border border-slate-200 focus-within:border-emerald-500 bg-white overflow-hidden">
                        <span class="px-3 py-2.5 bg-slate-100 text-slate-500 text-xs font-bold border-r border-slate-200">Rp</span>
                        <input type="number" id="original_price" name="original_price" value="{{ old('original_price', $offer->original_price) }}" required min="1000" step="500"
                            class="w-full px-3 py-2.5 text-sm outline-none bg-white font-mono">
                    </div>
                </div>

                <div>
                    <label for="discounted_price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">Harga SisaRasa</label>
                    <div class="flex items-center rounded-xl border border-slate-200 focus-within:border-emerald-500 bg-white overflow-hidden">
                        <span class="px-3 py-2.5 bg-emerald-50 text-emerald-700 text-xs font-bold border-r border-slate-200">Rp</span>
                        <input type="number" id="discounted_price" name="discounted_price" value="{{ old('discounted_price', $offer->discounted_price) }}" required min="500" step="500"
                            class="w-full px-3 py-2.5 text-sm outline-none bg-white font-mono font-bold text-emerald-700">
                    </div>
                </div>

                <div>
                    <label for="total_qty" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">Total Kuota</label>
                    <input type="number" id="total_qty" name="total_qty" value="{{ old('total_qty', $offer->total_qty) }}" required min="1"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none bg-white font-bold">
                </div>

                <div>
                    <label for="remaining_qty" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">Sisa Stok Real-Time</label>
                    <input type="number" id="remaining_qty" name="remaining_qty" value="{{ old('remaining_qty', $offer->remaining_qty) }}" required min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none bg-white font-bold text-amber-700">
                </div>
            </div>

            <!-- Pickup Window -->
            <div class="space-y-2 p-4 bg-amber-50/60 rounded-2xl border border-amber-200/80">
                <span class="block text-xs font-bold uppercase tracking-wider text-amber-900">
                    <i class="fa-regular fa-clock text-amber-600 mr-1"></i> Rentang Waktu Pengambilan
                </span>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="pickup_date" class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Ambil</label>
                        <input type="date" id="pickup_date" name="pickup_date" value="{{ old('pickup_date', $offer->pickup_start_at->format('Y-m-d')) }}" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white">
                    </div>
                    <div>
                        <label for="pickup_start_time" class="block text-[11px] font-bold text-slate-600 mb-1">Jam Mulai</label>
                        <input type="time" id="pickup_start_time" name="pickup_start_time" value="{{ old('pickup_start_time', $offer->pickup_start_at->format('H:i')) }}" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white font-mono">
                    </div>
                    <div>
                        <label for="pickup_end_time" class="block text-[11px] font-bold text-slate-600 mb-1">Jam Selesai (Batas)</label>
                        <input type="time" id="pickup_end_time" name="pickup_end_time" value="{{ old('pickup_end_time', $offer->pickup_end_at->format('H:i')) }}" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white font-mono">
                    </div>
                </div>
            </div>

            <!-- Allergen & Status -->
            <div class="space-y-4">
                <div>
                    <label for="allergen_notes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Catatan Bahan / Alergen (Opsional)</label>
                    <textarea id="allergen_notes" name="allergen_notes" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 text-sm outline-none">{{ old('allergen_notes', $offer->allergen_notes) }}</textarea>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Status Penawaran</label>
                    <select id="status" name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-emerald-500 text-sm outline-none bg-white">
                        <option value="active" {{ old('status', $offer->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="draft" {{ old('status', $offer->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="paused" {{ old('status', $offer->status) === 'paused' ? 'selected' : '' }}>Jeda (Paused)</option>
                        <option value="sold_out" {{ old('status', $offer->status) === 'sold_out' ? 'selected' : '' }}>Habis (Sold Out)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('merchant.offers.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewOfferImage(input) {
        const box = document.getElementById('imagePreviewBox');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                box.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">`;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
