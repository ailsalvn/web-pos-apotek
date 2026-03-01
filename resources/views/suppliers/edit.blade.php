@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center gap-4 mb-8">
                <a href="{{ route('suppliers.index') }}" class="p-2 bg-white border border-gray-100 rounded-xl text-gray-500 hover:text-emerald-600 shadow-sm transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-1">Edit Supplier</h1>
                    <p class="text-gray-500 font-medium">Perbarui informasi pemasok obat</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                        {{-- Nama Supplier --}}
                        <div class="col-span-full">
                            <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Supplier <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', $supplier->name) }}" required
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none @error('name') border-rose-500 @enderror"
                                placeholder="Nama perusahaan atau pemasok">
                            @error('name') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- PIC --}}
                        <div>
                            <label for="pic" class="block text-sm font-bold text-gray-700 mb-2">Nama PIC</label>
                            <input type="text" name="pic" id="pic" value="{{ old('pic', $supplier->pic) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none @error('pic') border-rose-500 @enderror"
                                placeholder="Person in charge / narahubung">
                            @error('pic') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- No. Telepon --}}
                        <div>
                            <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">No. Telepon</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $supplier->phone) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none @error('phone') border-rose-500 @enderror"
                                placeholder="08xx-xxxx-xxxx">
                            @error('phone') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $supplier->email) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none @error('email') border-rose-500 @enderror"
                                placeholder="email@supplier.com">
                            @error('email') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Kota --}}
                        <div>
                            <label for="city" class="block text-sm font-bold text-gray-700 mb-2">Kota</label>
                            <input type="text" name="city" id="city" value="{{ old('city', $supplier->city) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none @error('city') border-rose-500 @enderror"
                                placeholder="Kota domisili supplier">
                            @error('city') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Alamat --}}
                        <div class="col-span-full">
                            <label for="address" class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="address" id="address" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none resize-none @error('address') border-rose-500 @enderror"
                                placeholder="Jalan, nomor, kelurahan, kecamatan...">{{ old('address', $supplier->address) }}</textarea>
                            @error('address') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="col-span-full">
                            <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">Catatan</label>
                            <textarea name="notes" id="notes" rows="2"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-50 transition-all outline-none resize-none @error('notes') border-rose-500 @enderror"
                                placeholder="Informasi tambahan tentang supplier...">{{ old('notes', $supplier->notes) }}</textarea>
                            @error('notes') <p class="mt-1 text-sm text-rose-500">{{ $message }}</p> @enderror
                        </div>

                    </div>

                    <div class="flex justify-end gap-4">
                        <a href="{{ route('suppliers.index') }}" class="px-8 py-3 rounded-xl font-bold text-gray-500 hover:bg-gray-50 transition-all">Batal</a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-10 rounded-xl shadow-lg shadow-emerald-200 transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection