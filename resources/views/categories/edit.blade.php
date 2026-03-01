@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4 max-w-2xl mx-auto">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('categories.index') }}" class="p-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Edit Kategori</h1>
                <p class="text-gray-500 font-medium">Perbarui informasi kategori {{ $category->name }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden p-8">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-bold text-gray-700">Nama Kategori <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-3 rounded-xl border @error('name') border-rose-500 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all outline-none" placeholder="Contoh: Obat Bebas">
                        @error('name') <p class="text-xs text-rose-500 font-bold mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-bold text-gray-700">Deskripsi</label>
                        <textarea name="description" id="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all outline-none" placeholder="Jelaskan kategori ini...">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="pt-6 border-t border-gray-50 flex justify-end gap-3">
                        <a href="{{ route('categories.index') }}" class="px-8 py-3 rounded-xl border border-gray-200 text-gray-600 font-bold hover:bg-gray-50 transition-all">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-12 rounded-xl shadow-lg shadow-blue-200 transition-all">
                            Perbarui Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
