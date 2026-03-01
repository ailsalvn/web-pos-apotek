@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Manajemen Obat</h1>
                <p class="text-gray-500 font-medium">Kelola daftar obat, stok, dan harga</p>
            </div>
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-emerald-200 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah Obat Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Filter & Search -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6">
            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari SKU atau nama obat..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none">
                </div>
                <div class="w-full md:w-48">
                    <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all outline-none appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1em_1em]" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%22currentColor%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22 /%3E%3C/svg%3E')">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl transition-all font-sans">
                    Filter
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Obat</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-right">Harga Jual</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Stok</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Expired</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50/50 transition-colors">

                                {{-- Kolom Obat: Thumbnail + Nama + SKU --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        {{-- Thumbnail --}}
                                        <div class="w-11 h-11 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 border border-gray-200">
                                            @if($product->image)
                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="w-full h-full object-cover cursor-pointer hover:opacity-80 transition-opacity"
                                                    onclick="openImagePreview('{{ asset('storage/' . $product->image) }}', '{{ addslashes($product->name) }}')"
                                                >
                                            @else
                                                {{-- Placeholder jika tidak ada gambar --}}
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        {{-- Info --}}
                                        <div>
                                            <div class="font-bold text-gray-800">{{ $product->name }}</div>
                                            <div class="text-xs text-gray-400 uppercase tracking-wider font-mono">{{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-600 text-xs font-bold uppercase">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="font-bold text-gray-800">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-gray-400 font-medium">Beli: Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center gap-1.5 {{ $product->stock <= $product->minimum_stock ? 'text-amber-600' : 'text-gray-700' }}">
                                        <span class="font-bold">{{ $product->stock }}</span>
                                        <span class="text-xs font-medium">{{ $product->unit }}</span>
                                    </div>
                                    @if($product->stock <= $product->minimum_stock)
                                        <div class="text-[10px] text-amber-500 font-bold uppercase mt-0.5">Stok Rendah</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($product->expired_date)
                                        <div class="text-sm font-medium {{ \Carbon\Carbon::parse($product->expired_date)->isPast() ? 'text-rose-600' : (\Carbon\Carbon::parse($product->expired_date)->diffInDays(now()) < 30 ? 'text-amber-600' : 'text-gray-600') }}">
                                            {{ \Carbon\Carbon::parse($product->expired_date)->format('d M Y') }}
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-1.5">

                                        {{-- Barcode Button --}}
                                        <button
                                            onclick="openBarcodeModal(
                                                {{ $product->id }},
                                                '{{ addslashes($product->name) }}',
                                                '{{ $product->sku }}',
                                                '{{ route('products.barcode', $product->id) }}',
                                                '{{ route('products.print-barcode', $product->id) }}',
                                                '{{ route('products.barcode-svg', $product->id) }}'
                                            )"
                                            class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors"
                                            title="Print Barcode">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                            </svg>
                                        </button>

                                        {{-- Edit Button --}}
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                           title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </div>
                                        <h3 class="text-gray-900 font-bold">Obat Tidak Ditemukan</h3>
                                        <p class="text-gray-500 text-sm">Coba kata kunci lain atau pilih kategori berbeda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($products->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- ===================== IMAGE PREVIEW MODAL ===================== --}}
    <div id="image-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" onclick="closeImagePreview()"></div>
        <div class="relative z-10 max-w-sm w-full" id="image-preview-card">
            <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
                <img id="preview-img" src="" alt="" class="w-full object-contain max-h-80">
                <div class="px-4 py-3 flex items-center justify-between">
                    <p class="text-sm font-bold text-gray-700 truncate" id="preview-name">-</p>
                    <button onclick="closeImagePreview()" class="text-xs text-gray-400 hover:text-gray-600 font-medium transition ml-3 flex-shrink-0">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== BARCODE MODAL ===================== --}}
    <div id="barcode-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeBarcodeModal()"></div>

        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm z-10 overflow-hidden" id="modal-card">

            {{-- Header --}}
            <div class="flex items-start justify-between p-5 border-b border-gray-100">
                <div>
                    <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-widest mb-0.5">Print Barcode</p>
                    <h3 class="font-bold text-gray-800 text-base leading-tight" id="modal-product-name">-</h3>
                    <p class="text-xs text-gray-400 font-mono mt-0.5" id="modal-product-sku">-</p>
                </div>
                <button onclick="closeBarcodeModal()" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition mt-0.5 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Barcode Preview --}}
            <div class="px-5 pt-5">
                <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 text-center">
                    <div id="barcode-loading" class="flex flex-col items-center justify-center py-4 gap-2">
                        <div class="w-5 h-5 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
                        <p class="text-xs text-gray-400">Memuat barcode...</p>
                    </div>
                    <div id="barcode-svg-container" class="hidden flex justify-center mb-2"></div>
                    <p class="font-mono text-xs font-bold text-gray-500 tracking-widest mt-2" id="modal-sku-label">-</p>
                </div>
            </div>

            {{-- Qty Picker --}}
            <div class="px-5 pt-4">
                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 block">Jumlah Label</label>
                <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                    <button type="button" onclick="changeModalQty(-1)"
                        class="w-12 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-xl transition flex items-center justify-center select-none">−</button>
                    <input type="number" id="modal-qty" value="1" min="1" max="100"
                        class="flex-1 text-center font-bold text-xl py-3 outline-none border-none focus:ring-0 bg-white"
                        oninput="clampQty(this); updatePrintLink()">
                    <button type="button" onclick="changeModalQty(1)"
                        class="w-12 py-3 bg-gray-50 hover:bg-gray-100 text-gray-600 font-bold text-xl transition flex items-center justify-center select-none">+</button>
                </div>
                <p class="text-[11px] text-gray-400 mt-1.5">Maksimal 100 label per print</p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex gap-3 p-5">
                <a id="modal-detail-btn" href="#"
                   class="flex-1 text-center border border-gray-200 hover:border-emerald-400 hover:text-emerald-600 text-gray-600 font-bold py-2.5 px-4 rounded-xl transition text-sm">
                    Lihat Detail
                </a>
                <a id="modal-print-btn" href="#" target="_blank"
                   class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl transition text-sm flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print Sekarang
                </a>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalSlideIn {
            from { opacity: 0; transform: scale(0.96) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        #modal-card, #image-preview-card { animation: modalSlideIn 0.18s ease-out; }
        #barcode-modal.open, #image-preview-modal.open { display: flex !important; }
        #modal-qty::-webkit-inner-spin-button,
        #modal-qty::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        #modal-qty { -moz-appearance: textfield; }
    </style>

    <script>
        // ===================== IMAGE PREVIEW =====================
        function openImagePreview(src, name) {
            document.getElementById('preview-img').src  = src;
            document.getElementById('preview-name').textContent = name;
            const modal = document.getElementById('image-preview-modal');
            modal.classList.remove('hidden');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeImagePreview() {
            const modal = document.getElementById('image-preview-modal');
            modal.classList.add('hidden');
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }

        // ===================== BARCODE MODAL =====================
        let _printBaseUrl  = null;
        let _detailBaseUrl = null;

        function openBarcodeModal(productId, productName, productSku, detailUrl, printBaseUrl, svgUrl) {
            document.getElementById('modal-product-name').textContent = productName;
            document.getElementById('modal-product-sku').textContent  = productSku;
            document.getElementById('modal-sku-label').textContent    = productSku;
            document.getElementById('modal-qty').value = 1;

            _detailBaseUrl = detailUrl;
            _printBaseUrl  = printBaseUrl;

            document.getElementById('modal-detail-btn').href = detailUrl;
            updatePrintLink();

            const loading   = document.getElementById('barcode-loading');
            const container = document.getElementById('barcode-svg-container');
            loading.classList.remove('hidden');
            loading.innerHTML = `
                <div class="w-5 h-5 border-2 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-xs text-gray-400">Memuat barcode...</p>
            `;
            container.classList.add('hidden');
            container.innerHTML = '';

            const modal = document.getElementById('barcode-modal');
            modal.classList.remove('hidden');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';

            fetchBarcodeSVG(svgUrl, productSku);
        }

        function fetchBarcodeSVG(svgUrl, sku) {
            fetch(svgUrl)
                .then(res => {
                    if (!res.ok) throw new Error('Network error');
                    return res.text();
                })
                .then(svgText => {
                    const container = document.getElementById('barcode-svg-container');
                    const loading   = document.getElementById('barcode-loading');

                    container.innerHTML = svgText;

                    const svg = container.querySelector('svg');
                    if (svg) {
                        svg.style.width   = '100%';
                        svg.style.height  = '60px';
                        svg.style.display = 'block';
                    }

                    loading.classList.add('hidden');
                    container.classList.remove('hidden');
                })
                .catch(() => {
                    document.getElementById('barcode-loading').innerHTML = `
                        <p class="text-xs text-gray-400 mb-1">Preview tidak tersedia</p>
                        <p class="font-mono font-bold text-gray-600 tracking-widest text-sm">${sku}</p>
                    `;
                });
        }

        function closeBarcodeModal() {
            const modal = document.getElementById('barcode-modal');
            modal.classList.add('hidden');
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }

        function updatePrintLink() {
            const qty = parseInt(document.getElementById('modal-qty').value) || 1;
            document.getElementById('modal-print-btn').href = `${_printBaseUrl}?qty=${qty}`;
        }

        function changeModalQty(delta) {
            const input = document.getElementById('modal-qty');
            let val = parseInt(input.value) + delta;
            if (val < 1)   val = 1;
            if (val > 100) val = 100;
            input.value = val;
            updatePrintLink();
        }

        function clampQty(input) {
            let val = parseInt(input.value);
            if (isNaN(val) || val < 1) input.value = 1;
            if (val > 100)             input.value = 100;
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeBarcodeModal();
                closeImagePreview();
            }
        });
    </script>
@endsection