@extends('admin.layouts.main')

@section('container')
<div class="mt-6 px-4 pb-10">
    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('products.index') }}" class="p-2 rounded-lg hover:bg-gray-100 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Barcode Produk</h1>
                <p class="text-gray-500 text-sm">Generate & print barcode untuk {{ $product->name }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Barcode Preview Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center mb-6">
            <div class="mb-3">
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full uppercase tracking-wider">
                    {{ $product->unit }}
                </span>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-1">{{ $product->name }}</h2>
            <p class="text-gray-400 text-sm mb-6">{{ $product->category->name ?? '-' }}</p>

            {{-- Barcode SVG --}}
            <div class="flex justify-center mb-3 overflow-hidden">
                {!! $barcodeImage !!}
            </div>

            <p class="font-mono font-bold text-gray-700 tracking-widest text-lg mb-2">{{ $product->sku }}</p>
            <p class="text-emerald-600 font-bold text-xl">
                Rp {{ number_format($product->selling_price, 0, ',', '.') }}
            </p>
        </div>

        {{-- Info Produk --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-4">Info Produk</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Harga Beli</p>
                    <p class="font-bold text-gray-700">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Harga Jual</p>
                    <p class="font-bold text-emerald-600">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Stok</p>
                    <p class="font-bold text-gray-700">{{ $product->stock }} {{ $product->unit }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Expired</p>
                    <p class="font-bold text-gray-700">
                        {{ $product->expired_date ? $product->expired_date->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Print Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-1">Print Barcode</h3>
            <p class="text-gray-400 text-sm mb-4">Pilih jumlah label yang ingin dicetak</p>
            <form action="{{ route('products.print-barcode', $product) }}" method="GET" target="_blank">
                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <label class="text-sm font-semibold text-gray-600 mb-2 block">Jumlah Label</label>
                        <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                            <button type="button" onclick="changeQty(-1)"
                                class="px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-lg transition">−</button>
                            <input type="number" id="qty-input" name="qty" value="1" min="1" max="100"
                                class="flex-1 text-center font-bold text-lg py-3 outline-none border-none focus:ring-0">
                            <button type="button" onclick="changeQty(1)"
                                class="px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-lg transition">+</button>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Maksimal 100 label per print</p>
                    </div>
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-8 py-3 rounded-xl transition flex items-center gap-2 mb-0.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Print
                    </button>
                </div>
            </form>
        </div>

        {{-- Action Buttons --}}
        <div class="flex gap-3">
            <a href="{{ route('products.edit', $product) }}"
                class="flex-1 text-center bg-white border border-gray-200 hover:border-emerald-500 text-gray-700 font-bold px-6 py-3 rounded-xl transition">
                ✏️ Edit Produk
            </a>
            <a href="{{ route('products.index') }}"
                class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-xl transition">
                ← Kembali ke Daftar
            </a>
        </div>

    </div>
</div>

<script>
    function changeQty(delta) {
        const input = document.getElementById('qty-input');
        let val = parseInt(input.value) + delta;
        if (val < 1) val = 1;
        if (val > 100) val = 100;
        input.value = val;
    }
</script>
@endsection