@extends($layout)

@section('container')
<div class="mt-20 pb-10 px-4 h-full">
    <div class="flex flex-col lg:flex-row gap-6 h-full">

        <!-- Left Side: Product Selection -->
        <div class="lg:w-2/3 flex flex-col gap-6">
            <!-- Search & Filters -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-col md:flex-row gap-4">

                    {{-- Search Input + Scan Button --}}
                    <div class="flex items-center gap-2 bg-white rounded-2xl border border-gray-200 px-4 py-2.5 shadow-sm flex-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="text"
                            id="search-input"
                            placeholder="Ketik nama atau SKU obat..."
                            class="flex-1 outline-none text-sm text-gray-700 bg-transparent"
                        >
                        {{-- Tombol Scan Kamera --}}
                        <button
                            onclick="openScannerModal()"
                            class="flex items-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold text-xs px-3 py-1.5 rounded-lg transition-colors flex-shrink-0"
                            title="Scan Barcode via Kamera">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            Scan
                        </button>
                    </div>

                    {{-- Category Filters --}}
                    <div class="flex gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-hide">
                        <button class="category-btn active px-4 py-2 rounded-xl border border-gray-100 bg-emerald-50 text-emerald-600 font-bold whitespace-nowrap transition-all" data-category="all">Semua</button>
                        @foreach($categories as $category)
                            <button class="category-btn px-4 py-2 rounded-xl border border-gray-100 hover:border-emerald-500 hover:bg-emerald-50 text-gray-600 font-bold whitespace-nowrap transition-all" data-category="{{ $category->id }}">{{ $category->name }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 overflow-y-auto pr-2 max-h-[calc(100vh-280px)]" id="productGrid">
                <!-- Loaded via JS -->
            </div>
        </div>

        <!-- Right Side: Cart & Summary -->
        <div class="lg:w-1/3">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 flex flex-col h-[calc(100vh-120px)] sticky top-24">
                <!-- Cart Header -->
                <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Keranjang
                    </h2>
                    <span class="bg-emerald-100 text-emerald-600 px-3 py-1 rounded-full text-xs font-bold" id="itemCount">0 Item</span>
                </div>

                <!-- Cart List -->
                <div class="flex-1 overflow-y-auto p-6 space-y-4" id="cartList"></div>

                <!-- Cart Summary -->
                <div class="p-6 bg-gray-50/50 border-t border-gray-100 rounded-b-2xl">
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between items-center text-gray-500">
                            <span class="text-sm font-medium">Subtotal</span>
                            <span class="font-bold" id="subtotalText">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-gray-500">
                            <span class="text-sm font-medium">Diskon</span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs">Rp</span>
                                <input type="number" id="discountInput" class="w-24 text-right bg-transparent border-b border-gray-300 focus:border-emerald-500 outline-none font-bold text-gray-700" value="0">
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                            <span class="text-lg font-bold text-gray-800">Total</span>
                            <span class="text-2xl font-extrabold text-emerald-600" id="totalText">Rp 0</span>
                        </div>
                    </div>
                    <button id="checkoutBtn" disabled class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-extrabold py-4 rounded-xl shadow-lg shadow-emerald-100 transition-all flex items-center justify-center gap-2 text-lg">
                        <span>BAYAR SEKARANG</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== SCANNER MODAL ===================== --}}
<div id="scanner-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeScannerModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm z-10 overflow-hidden" id="scanner-card">
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
            <div>
                <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-widest">Scan Barcode</p>
                <h3 class="font-bold text-gray-800 text-sm mt-0.5">Arahkan kamera ke barcode obat</h3>
            </div>
            <button onclick="closeScannerModal()" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-400 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="relative bg-black">
            <div id="scanner-viewfinder" class="w-full" style="height: 320px;"></div>
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="relative w-72 h-36">
                    <div class="absolute top-0 left-0 w-6 h-6" style="border-width: 3px 0 0 3px; border-color: #34d399; border-style: solid;"></div>
                    <div class="absolute top-0 right-0 w-6 h-6" style="border-width: 3px 3px 0 0; border-color: #34d399; border-style: solid;"></div>
                    <div class="absolute bottom-0 left-0 w-6 h-6" style="border-width: 0 0 3px 3px; border-color: #34d399; border-style: solid;"></div>
                    <div class="absolute bottom-0 right-0 w-6 h-6" style="border-width: 0 3px 3px 0; border-color: #34d399; border-style: solid;"></div>
                    <div class="scan-line absolute left-0 right-0 h-0.5 bg-emerald-400 opacity-80"></div>
                </div>
            </div>
        </div>

        <div class="px-5 py-4">
            <div id="scanner-status" class="flex items-center gap-2 text-sm text-gray-500">
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></div>
                <span>Memulai kamera...</span>
            </div>
            <div id="scanner-result" class="hidden mt-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                <p class="text-xs text-emerald-600 font-bold uppercase tracking-wider mb-1">✓ Produk Ditemukan</p>
                <p class="font-bold text-gray-800" id="scanner-product-name">-</p>
                <p class="text-sm text-emerald-600 font-bold" id="scanner-product-price">-</p>
            </div>
            <div id="scanner-error" class="hidden mt-3 p-3 bg-rose-50 border border-rose-200 rounded-xl">
                <p class="text-xs text-rose-600 font-bold uppercase tracking-wider mb-1">Tidak Ditemukan</p>
                <p class="text-sm text-gray-600" id="scanner-error-msg">-</p>
            </div>
        </div>

        <div class="px-5 pb-4">
            <select id="camera-select" class="w-full text-xs px-3 py-2 rounded-lg border border-gray-200 text-gray-500 outline-none focus:border-emerald-400 transition">
                <option value="">Memuat kamera...</option>
            </select>
        </div>
    </div>
</div>

{{-- ===================== PAYMENT MODAL ===================== --}}
<div id="paymentModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="bg-emerald-600 p-8 text-white relative">
            <button id="closeModal" class="absolute right-6 top-6 text-white/50 hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <h3 class="text-sm font-bold uppercase tracking-widest text-emerald-100 mb-1">Total yang Harus Dibayar</h3>
            <h2 class="text-4xl font-black mb-4" id="modalTotal">Rp 0</h2>
            <div class="grid grid-cols-4 gap-4 mt-6">
                <button class="payment-method-btn active flex flex-col items-center gap-2 p-3 rounded-2xl bg-white/20 border border-white/20 transition-all" data-method="cash">
                    <div class="bg-white text-emerald-600 p-2 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase">Tunai</span>
                </button>
                <button class="payment-method-btn flex flex-col items-center gap-2 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 transition-all" data-method="debit">
                    <div class="bg-white text-emerald-600 p-2 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase">Debit</span>
                </button>
                <button class="payment-method-btn flex flex-col items-center gap-2 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 transition-all" data-method="credit">
                    <div class="bg-white text-emerald-600 p-2 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase">Kredit</span>
                </button>
                <button class="payment-method-btn flex flex-col items-center gap-2 p-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 transition-all" data-method="ewallet">
                    <div class="bg-white text-emerald-600 p-2 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    </div>
                    <span class="text-[10px] font-bold uppercase">E-Wallet</span>
                </button>
            </div>
        </div>
        <div class="p-8 space-y-6">
            <div class="space-y-2">
                <label class="text-sm font-bold text-gray-500 uppercase tracking-wider">Jumlah Bayar</label>
                <div class="relative">
                    <span class="absolute left-6 top-1/2 -translate-y-1/2 text-2xl font-extrabold text-gray-300">Rp</span>
                    <input type="number" id="amountPaid" class="w-full pl-16 pr-6 py-5 rounded-2xl border-2 border-gray-100 focus:border-emerald-500 outline-none text-3xl font-black text-gray-800 transition-all" placeholder="0">
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <button class="quick-amount bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 px-4 py-2 rounded-xl text-sm font-bold transition-all border border-gray-100" data-amount="exact">Uang Pas</button>
                <button class="quick-amount bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 px-4 py-2 rounded-xl text-sm font-bold transition-all border border-gray-100" data-amount="50000">50.000</button>
                <button class="quick-amount bg-gray-50 hover:bg-emerald-50 hover:text-emerald-600 px-4 py-2 rounded-xl text-sm font-bold transition-all border border-gray-100" data-amount="100000">100.000</button>
            </div>
            <div class="bg-gray-50 p-6 rounded-2xl flex items-center justify-between border border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="bg-amber-100 p-2 rounded-xl text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <span class="text-sm font-bold text-gray-500">KEMBALIAN</span>
                </div>
                <span class="text-2xl font-black text-amber-600" id="changeAmount">Rp 0</span>
            </div>
            <button id="processPayment" disabled class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-5 rounded-2xl shadow-xl shadow-emerald-100 transition-all text-xl uppercase tracking-widest disabled:opacity-50">
                SELESAIKAN TRANSAKSI
            </button>
        </div>
    </div>
</div>

{{-- ===================== SCRIPTS ===================== --}}
{{-- Load jQuery jika belum ada (admin layout mungkin sudah include) --}}
<script>if (typeof jQuery === 'undefined') { document.write('<scr'+'ipt src="https://code.jquery.com/jquery-3.7.1.min.js"><\/scr'+'ipt>'); }</script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
$(document).ready(function () {

    // CSRF token — berlaku untuk semua $.post di halaman ini
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    // ===================== STATE =====================
    let currentCart    = @json(session('cart', []));
    let searchQuery    = '';
    let selectedCategory = 'all';
    let subtotal = 0;
    let total    = 0;
    let discount = 0;

    // ===================== PRODUCTS =====================
    function loadProducts() {
        $.get('{{ route("cashier.search") }}', { q: searchQuery, category: selectedCategory }, function(data) {
            const $grid = $('#productGrid');
            $grid.empty();

            if (data.length === 0) {
                $grid.append(`
                    <div class="col-span-4 flex flex-col items-center justify-center py-16 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="font-bold text-sm">Produk tidak ditemukan</p>
                    </div>
                `);
                return;
            }

            data.forEach(product => {
                $grid.append(`
                    <div class="product-card group relative bg-white rounded-2xl border border-gray-100 p-4 shadow-sm hover:shadow-xl hover:border-emerald-500 transition-all cursor-pointer overflow-hidden" data-id="${product.id}">
                        <div class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0">
                            <div class="bg-emerald-600 text-white p-2 rounded-xl shadow-lg shadow-emerald-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </div>
                        </div>
                        <div class="mb-4">
                            <span class="px-2 py-1 rounded bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider">${product.unit}</span>
                            <h3 class="font-bold text-gray-800 text-sm mt-2 limit-2 leading-tight h-10">${product.name}</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase mt-1 tracking-tighter">${product.sku}</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-gray-50 mt-auto">
                            <div class="text-xs text-gray-400">Stok: <span class="font-bold text-gray-700">${product.stock}</span></div>
                            <div class="font-black text-emerald-600">Rp ${Number(product.selling_price).toLocaleString('id-ID')}</div>
                        </div>
                    </div>
                `);
            });
        });
    }

    // ===================== CART =====================
    function renderCart() {
        const $cartList = $('#cartList');
        $cartList.empty();

        if (Object.keys(currentCart).length === 0) {
            $cartList.append(`
                <div class="flex flex-col items-center justify-center h-full text-gray-400 py-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="font-bold">Keranjang Kosong</p>
                    <p class="text-xs">Silahkan pilih obat di sebelah kiri</p>
                </div>
            `);
            return;
        }

        Object.values(currentCart).forEach(item => {
            $cartList.append(`
                <div class="group relative bg-gray-50 border border-gray-100 p-4 rounded-2xl flex items-center justify-between gap-4 transition-all hover:shadow-md hover:bg-white">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-gray-800 truncate">${item.name}</h4>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">${item.sku} • ${item.unit}</p>
                        <p class="text-emerald-600 font-bold text-sm mt-1">Rp ${(item.price * item.quantity).toLocaleString('id-ID')}</p>
                    </div>
                    <div class="flex items-center gap-3 bg-white p-1 rounded-xl shadow-sm border border-gray-50">
                        <button class="update-qty w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 text-gray-500 hover:bg-rose-50 hover:text-rose-600 transition-all font-bold" data-id="${item.id}" data-action="decrease">−</button>
                        <span class="w-6 text-center text-sm font-black text-gray-800">${item.quantity}</span>
                        <button class="update-qty w-7 h-7 flex items-center justify-center rounded-lg bg-gray-50 text-gray-500 hover:bg-emerald-50 hover:text-emerald-600 transition-all font-bold" data-id="${item.id}" data-action="increase">+</button>
                    </div>
                    <button class="remove-item p-2 text-gray-300 hover:text-rose-600 transition-colors" data-id="${item.id}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            `);
        });
    }

    function updateSummary() {
        subtotal = 0;
        let count = 0;
        Object.values(currentCart).forEach(item => {
            subtotal += item.price * item.quantity;
            count += parseInt(item.quantity);
        });

        discount = parseInt($('#discountInput').val()) || 0;
        total    = Math.max(0, subtotal - discount);

        $('#subtotalText').text('Rp ' + subtotal.toLocaleString('id-ID'));
        $('#totalText').text('Rp ' + total.toLocaleString('id-ID'));
        $('#itemCount').text(count + ' Item');
        $('#modalTotal').text('Rp ' + total.toLocaleString('id-ID'));
        $('#checkoutBtn').prop('disabled', count === 0);

        calculateChange();
    }

    function calculateChange() {
        const amountPaid = parseInt($('#amountPaid').val()) || 0;
        const change = amountPaid - total;
        $('#changeAmount').text('Rp ' + (change > 0 ? change.toLocaleString('id-ID') : 0));
        $('#processPayment').prop('disabled', amountPaid < total || total === 0);
    }

    function removeItem(id) {
        $.post('{{ route("cashier.cart.remove") }}', { id: id }, function(response) {
            currentCart = response.cart;
            renderCart();
            updateSummary();
        });
    }

    // ===================== EVENT LISTENERS =====================

    // Search input
    $('#search-input').on('input', function() {
        searchQuery = $(this).val();
        loadProducts();
    });

    // Category filter
    $('.category-btn').on('click', function() {
        $('.category-btn').removeClass('active bg-emerald-50 text-emerald-600').addClass('text-gray-600');
        $(this).addClass('active bg-emerald-50 text-emerald-600').removeClass('text-gray-600');
        selectedCategory = $(this).data('category');
        loadProducts();
    });

    // Add to cart (klik produk)
    $(document).on('click', '.product-card', function() {
        const id = $(this).data('id');
        $.post('{{ route("cashier.cart.add") }}', { product_id: id }, function(response) {
            currentCart = response.cart;
            renderCart();
            updateSummary();
        }).fail(err => alert(err.responseJSON?.error || 'Gagal menambahkan produk.'));
    });

    // Update qty
    $(document).on('click', '.update-qty', function() {
        const id     = $(this).data('id');
        const action = $(this).data('action');
        let newQty   = currentCart[id].quantity;

        if (action === 'increase') newQty++;
        else newQty--;

        if (newQty <= 0) {
            removeItem(id);
        } else {
            $.post('{{ route("cashier.cart.update") }}', { id: id, quantity: newQty }, function(response) {
                currentCart = response.cart;
                renderCart();
                updateSummary();
            }).fail(err => alert(err.responseJSON?.error || 'Gagal update.'));
        }
    });

    // Remove item
    $(document).on('click', '.remove-item', function() {
        removeItem($(this).data('id'));
    });

    // Discount
    $('#discountInput').on('input', updateSummary);

    // Checkout
    $('#checkoutBtn').on('click', function() {
        $('#paymentModal').removeClass('hidden').addClass('flex');
        $('#amountPaid').val('').focus();
        calculateChange();
    });

    // Payment method
    $('.payment-method-btn').on('click', function() {
        $('.payment-method-btn').removeClass('bg-white/20').addClass('bg-white/10');
        $(this).addClass('bg-white/20').removeClass('bg-white/10');
        const method = $(this).data('method');
        if (method !== 'cash') {
            $('#amountPaid').val(total).prop('readonly', true);
        } else {
            $('#amountPaid').val('').prop('readonly', false).focus();
        }
        calculateChange();
    });

    $('#closeModal').on('click', function() {
        $('#paymentModal').addClass('hidden').removeClass('flex');
    });

    $('#amountPaid').on('input', calculateChange);

    $('.quick-amount').on('click', function() {
        const amt = $(this).data('amount');
        if (amt === 'exact') $('#amountPaid').val(total);
        else $('#amountPaid').val(amt);
        calculateChange();
    });

    // Process payment
    $('#processPayment').on('click', function() {
        const data = {
            payment_method:  $('.payment-method-btn.active').data('method') || 'cash',
            amount_paid:     $('#amountPaid').val(),
            discount_amount: $('#discountInput').val()
        };

        $(this).prop('disabled', true).text('MEMPROSES...');

        $.post('{{ route("cashier.payment") }}', data, function(response) {
            window.location.href = `/transactions/${response.transaction_id}/print`;
        }).fail(err => {
            alert(err.responseJSON?.error || 'Gagal memproses transaksi.');
            $('#processPayment').prop('disabled', false).text('SELESAIKAN TRANSAKSI');
        });
    });

    // ===================== INITIAL LOAD =====================
    loadProducts();
    renderCart();
    updateSummary();

    // Expose fungsi ke window agar bisa diakses scanner (di luar jQuery scope)
    window._cartAddFromScanner = function(productId) {
        $.post('{{ route("cashier.cart.add") }}', { product_id: productId }, function(response) {
            currentCart = response.cart;
            renderCart();
            updateSummary();
        }).fail(function(err) {
            // Tampilkan error di scanner modal
            document.getElementById('scanner-result').classList.add('hidden');
            document.getElementById('scanner-error-msg').textContent = err.responseJSON?.error || 'Gagal menambahkan ke keranjang.';
            document.getElementById('scanner-error').classList.remove('hidden');
        });
    };

}); // END document.ready


// ===================== SCANNER (di luar jQuery ready) =====================
let html5QrCode   = null;
let scannerActive = false;
let scanCooldown  = false;

function openScannerModal() {
    const modal = document.getElementById('scanner-modal');
    modal.classList.remove('hidden');
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';

    document.getElementById('scanner-result').classList.add('hidden');
    document.getElementById('scanner-error').classList.add('hidden');
    document.getElementById('scanner-status').classList.remove('hidden');
    document.getElementById('scanner-status').innerHTML = `
        <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></div>
        <span>Memulai kamera...</span>
    `;
    scanCooldown = false;
    startScanner();
}

function closeScannerModal() {
    // Tutup modal DULU secara visual — jangan tunggu kamera stop
    const modal = document.getElementById('scanner-modal');
    modal.classList.add('hidden');
    modal.classList.remove('open');
    document.body.style.overflow = '';
    scanCooldown = false;

    // Stop kamera di background
    const instance = html5QrCode;
    html5QrCode   = null;
    scannerActive = false;

    if (instance) {
        instance.stop().catch(() => {}).finally(() => {
            try { instance.clear(); } catch (e) {}
        });
    }
}

async function stopScanner() {
    if (html5QrCode && scannerActive) {
        try {
            await html5QrCode.stop();
            html5QrCode.clear();
        } catch (e) {}
        scannerActive = false;
    }
    return Promise.resolve(); // ← tambah ini
}

async function startScanner() {
    if (scannerActive) return;
    try {
        html5QrCode = new Html5Qrcode('scanner-viewfinder');
        const cameras = await Html5Qrcode.getCameras();

        if (!cameras || cameras.length === 0) throw new Error('Tidak ada kamera ditemukan');

        const cameraSelect = document.getElementById('camera-select');
        cameraSelect.innerHTML = '';
        cameras.forEach((cam, i) => {
            const opt = document.createElement('option');
            opt.value = cam.id;
            opt.textContent = cam.label || `Kamera ${i + 1}`;
            if (cam.label && (cam.label.toLowerCase().includes('back') || cam.label.toLowerCase().includes('rear'))) {
                opt.selected = true;
            }
            cameraSelect.appendChild(opt);
        });

        cameraSelect.onchange = async () => {
            await stopScanner();
            await startScannerWithCamera(cameraSelect.value);
        };

        await startScannerWithCamera(cameraSelect.value || cameras[0]?.id);

        document.getElementById('scanner-status').innerHTML = `
            <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></div>
            <span>Kamera aktif — arahkan ke barcode...</span>
        `;
    } catch (err) {
        document.getElementById('scanner-status').innerHTML = `
            <div class="w-2 h-2 rounded-full bg-rose-400 flex-shrink-0"></div>
            <span class="text-rose-500">Gagal akses kamera: ${err.message || 'Izin ditolak'}</span>
        `;
    }
}

async function startScannerWithCamera(cameraId) {
    if (!cameraId || !html5QrCode) return;
    try {
        await html5QrCode.start(
            cameraId,
            {
                fps: 15,
                qrbox: { width: 300, height: 150 },
                formatsToSupport: [
                    Html5QrcodeSupportedFormats.CODE_128,
                    Html5QrcodeSupportedFormats.CODE_39,
                    Html5QrcodeSupportedFormats.EAN_13,
                    Html5QrcodeSupportedFormats.EAN_8,
                    Html5QrcodeSupportedFormats.QR_CODE,
                ],
                aspectRatio: 1.5,
            },
            onScanSuccess,
            () => {}
        );
        scannerActive = true;
    } catch (err) {
        console.error('Start scanner error:', err);
    }
}

// ===================== SOUND & ANIMATION =====================
function playBeep() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();

        const osc1 = ctx.createOscillator();
        const gain1 = ctx.createGain();
        osc1.connect(gain1);
        gain1.connect(ctx.destination);
        osc1.frequency.value = 880;
        osc1.type = 'sine';
        gain1.gain.setValueAtTime(0.3, ctx.currentTime);
        gain1.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.1);
        osc1.start(ctx.currentTime);
        osc1.stop(ctx.currentTime + 0.1);

        const osc2 = ctx.createOscillator();
        const gain2 = ctx.createGain();
        osc2.connect(gain2);
        gain2.connect(ctx.destination);
        osc2.frequency.value = 1320;
        osc2.type = 'sine';
        gain2.gain.setValueAtTime(0.3, ctx.currentTime + 0.12);
        gain2.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.25);
        osc2.start(ctx.currentTime + 0.12);
        osc2.stop(ctx.currentTime + 0.25);
    } catch (e) {}
}

function playErrorBeep() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.frequency.value = 220;
        osc.type = 'sawtooth';
        gain.gain.setValueAtTime(0.2, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
        osc.start(ctx.currentTime);
        osc.stop(ctx.currentTime + 0.3);
    } catch (e) {}
}

function flashScannerSuccess() {
    const card = document.getElementById('scanner-card');
    card.style.transition = 'box-shadow 0.15s';
    card.style.boxShadow = '0 0 0 4px #34d399, 0 20px 40px rgba(52,211,153,0.3)';

    const viewfinder = document.getElementById('scanner-viewfinder');
    const flash = document.createElement('div');
    flash.style.cssText = `
        position: absolute; inset: 0;
        background: rgba(52, 211, 153, 0.4);
        z-index: 10; pointer-events: none;
        animation: flashFade 0.4s ease-out forwards;
    `;
    viewfinder.style.position = 'relative';
    viewfinder.appendChild(flash);

    setTimeout(() => {
        card.style.boxShadow = '';
        flash.remove();
    }, 600);
}

function flashScannerError() {
    const card = document.getElementById('scanner-card');
    card.style.transition = 'box-shadow 0.15s';
    card.style.boxShadow = '0 0 0 4px #f87171, 0 20px 40px rgba(248,113,113,0.2)';
    setTimeout(() => { card.style.boxShadow = ''; }, 500);
}

function onScanSuccess(decodedText) {
    if (scanCooldown) return;
    scanCooldown = true;

    document.getElementById('scanner-error').classList.add('hidden');
    document.getElementById('scanner-result').classList.add('hidden');
    document.getElementById('scanner-status').classList.remove('hidden');
    document.getElementById('scanner-status').innerHTML = `
        <div class="w-2 h-2 rounded-full bg-amber-400 animate-pulse flex-shrink-0"></div>
        <span>Mencari: <strong>${decodedText}</strong>...</span>
    `;

    $.get('{{ route("cashier.search") }}', { q: decodedText }, function(products) {
        const product = products.find(p => p.sku === decodedText) || products[0];

        if (product) {
            playBeep();
            flashScannerSuccess();

            document.getElementById('scanner-product-name').textContent = product.name;
            document.getElementById('scanner-product-price').textContent = 'Rp ' + Number(product.selling_price).toLocaleString('id-ID');
            document.getElementById('scanner-result').classList.remove('hidden');
            document.getElementById('scanner-status').classList.add('hidden');

            if (typeof window._cartAddFromScanner === 'function') {
                window._cartAddFromScanner(product.id);
            }

            setTimeout(() => { closeScannerModal(); }, 1500);

        } else {
            playErrorBeep();
            flashScannerError();

            document.getElementById('scanner-error-msg').textContent = `SKU "${decodedText}" tidak ditemukan.`;
            document.getElementById('scanner-error').classList.remove('hidden');
            document.getElementById('scanner-status').innerHTML = `
                <div class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></div>
                <span>Kamera aktif — coba scan lagi...</span>
            `;
            setTimeout(() => { scanCooldown = false; }, 2000);
        }
    }).fail(function() {
        playErrorBeep();
        flashScannerError();

        document.getElementById('scanner-error-msg').textContent = 'Gagal menghubungi server.';
        document.getElementById('scanner-error').classList.remove('hidden');
        setTimeout(() => { scanCooldown = false; }, 2000);
    });
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeScannerModal();
});
</script>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    .limit-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    @keyframes scanLine {
        0%   { top: 10%; }
        50%  { top: 85%; }
        100% { top: 10%; }
    }
    .scan-line { animation: scanLine 2s ease-in-out infinite; }
    #scanner-modal.open { display: flex !important; }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.96) translateY(10px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    #scanner-card { animation: modalIn 0.18s ease-out; }
    #scanner-viewfinder video { width: 100% !important; height: 320px !important; object-fit: cover; }
    #scanner-viewfinder img { display: none !important; }
    #html5-qrcode-button-camera-permission,
    #html5-qrcode-button-camera-start,
    #html5-qrcode-button-camera-stop,
    #html5qrcode-button-file-selection,
    #html5qrcode-anchor-scan-type-change { display: none !important; }

    @keyframes flashFade {
    0%   { opacity: 1; }
    100% { opacity: 0; }
}
</style>
@endsection