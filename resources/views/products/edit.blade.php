@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4 max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('products.index') }}" class="p-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Edit Data Obat</h1>
                <p class="text-gray-500 font-medium">Perbarui informasi obat {{ $product->name }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                    {{-- Upload Gambar --}}
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-bold text-gray-700">Foto Produk</label>
                        <div class="flex items-start gap-6">
                            {{-- Preview --}}
                            <div class="w-32 h-32 rounded-2xl border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden bg-gray-50 flex-shrink-0">
                                @if($product->image)
                                    <img id="image-preview" src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}" class="w-full h-full object-cover rounded-2xl">
                                @else
                                    <img id="image-preview" src="" alt="Preview" class="w-full h-full object-cover hidden rounded-2xl">
                                    <div id="image-placeholder" class="text-center text-gray-300">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span class="text-xs">No Image</span>
                                    </div>
                                @endif
                            </div>
                            {{-- Input --}}
                            <div class="flex-1">
                                <label for="image"
                                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer hover:border-emerald-400 hover:bg-emerald-50 transition-all group">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-300 group-hover:text-emerald-500 transition mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <span class="text-sm font-bold text-gray-400 group-hover:text-emerald-600">
                                        {{ $product->image ? 'Ganti foto produk' : 'Klik untuk upload foto' }}
                                    </span>
                                    <span class="text-xs text-gray-300 mt-1">JPG, PNG, WEBP • Maks 2MB</span>
                                    <input type="file" id="image" name="image" accept="image/*" class="hidden">
                                </label>
                                @if($product->image)
                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="text-xs text-gray-400">Foto saat ini tersimpan</span>
                                        <label class="flex items-center gap-1 text-xs text-rose-500 cursor-pointer">
                                            <input type="checkbox" name="remove_image" value="1" class="rounded">
                                            Hapus foto
                                        </label>
                                    </div>
                                @endif
                                @error('image') <p class="text-xs text-rose-500 font-bold mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SKU -->
                    <div class="space-y-2">
                        <label for="sku" class="text-sm font-bold text-gray-700">SKU / Kode Obat <span class="text-rose-500">*</span></label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}"
                            class="w-full px-4 py-2.5 rounded-xl border @error('sku') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                            placeholder="Contoh: OB-001">
                        @error('sku') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Obat -->
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-bold text-gray-700">Nama Obat <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                            placeholder="Contoh: Paracetamol 500mg">
                        @error('name') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="space-y-2">
                        <label for="category_id" class="text-sm font-bold text-gray-700">Kategori <span class="text-rose-500">*</span></label>
                        <select name="category_id" id="category_id"
                            class="w-full px-4 py-2.5 rounded-xl border @error('category_id') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]"
                            style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22 /%3E%3C/svg%3E')">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Satuan -->
                    <div class="space-y-2">
                        <label for="unit" class="text-sm font-bold text-gray-700">Satuan <span class="text-rose-500">*</span></label>
                        <select name="unit" id="unit"
                            class="w-full px-4 py-2.5 rounded-xl border @error('unit') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]"
                            style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22 /%3E%3C/svg%3E')">
                            <option value="pcs"    {{ old('unit', $product->unit) == 'pcs'    ? 'selected' : '' }}>Pcs</option>
                            <option value="strip"  {{ old('unit', $product->unit) == 'strip'  ? 'selected' : '' }}>Strip</option>
                            <option value="botol"  {{ old('unit', $product->unit) == 'botol'  ? 'selected' : '' }}>Botol</option>
                            <option value="tablet" {{ old('unit', $product->unit) == 'tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="box"    {{ old('unit', $product->unit) == 'box'    ? 'selected' : '' }}>Box</option>
                        </select>
                        @error('unit') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Harga Beli -->
                    <div class="space-y-2">
                        <label for="purchase_price" class="text-sm font-bold text-gray-700">Harga Beli <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rp</span>
                            <input type="number" name="purchase_price" id="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}"
                                class="w-full pl-12 pr-4 py-2.5 rounded-xl border @error('purchase_price') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                                placeholder="0">
                        </div>
                        @error('purchase_price') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Harga Jual -->
                    <div class="space-y-2">
                        <label for="selling_price" class="text-sm font-bold text-gray-700">Harga Jual <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">Rp</span>
                            <input type="number" name="selling_price" id="selling_price" value="{{ old('selling_price', $product->selling_price) }}"
                                class="w-full pl-12 pr-4 py-2.5 rounded-xl border @error('selling_price') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                                placeholder="0">
                        </div>
                        @error('selling_price') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Stok -->
                    <div class="space-y-2">
                        <label for="stock" class="text-sm font-bold text-gray-700">Stok Saat Ini <span class="text-rose-500">*</span></label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}"
                            class="w-full px-4 py-2.5 rounded-xl border @error('stock') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                            placeholder="0">
                        @error('stock') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Stok Minimum -->
                    <div class="space-y-2">
                        <label for="minimum_stock" class="text-sm font-bold text-gray-700">Stok Minimum Alert <span class="text-rose-500">*</span></label>
                        <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}"
                            class="w-full px-4 py-2.5 rounded-xl border @error('minimum_stock') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                            placeholder="5">
                        @error('minimum_stock') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Expired Date -->
                    <div class="space-y-2">
                        <label for="expired_date" class="text-sm font-bold text-gray-700">Tanggal Kadaluarsa</label>
                        <input type="date" name="expired_date" id="expired_date"
                            value="{{ old('expired_date', $product->expired_date ? $product->expired_date->format('Y-m-d') : '') }}"
                            class="w-full px-4 py-2.5 rounded-xl border @error('expired_date') border-rose-500 @else border-gray-200 @enderror focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none">
                        @error('expired_date') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2 space-y-2">
                        <label for="description" class="text-sm font-bold text-gray-700">Keterangan / Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none"
                            placeholder="Tambahkan catatan obat jika ada...">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('products.index') }}" class="px-8 py-3 rounded-xl border border-gray-100 text-gray-600 font-bold hover:bg-gray-50 transition-all">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-12 rounded-xl shadow-lg shadow-blue-200 transition-all">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('image').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const preview = document.getElementById('image-preview');
                const placeholder = document.getElementById('image-placeholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection