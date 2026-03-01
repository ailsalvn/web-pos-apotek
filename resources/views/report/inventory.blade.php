@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-gray-800 tracking-tight">Laporan Stok Obat</h1>
                <p class="text-gray-500 font-medium">Monitoring ketersediaan inventaris apotek</p>
            </div>
            <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center gap-2 print:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Laporan
            </button>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Jenis Obat</div>
                <div class="text-3xl font-black text-gray-800">{{ number_format($summary['total_items']) }}</div>
                <div class="text-xs text-gray-400 mt-1">Item Terdaftar</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Unit Stok</div>
                <div class="text-3xl font-black text-emerald-600">{{ number_format($summary['total_stock']) }}</div>
                <div class="text-xs text-gray-400 mt-1">Total Seluruh Item</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Stok Menipis</div>
                <div class="text-3xl font-black text-rose-500">{{ number_format($summary['low_stock']) }}</div>
                <div class="text-xs text-gray-400 mt-1">Perlu Re-stock</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Nilai Inventaris</div>
                <div class="text-3xl font-black text-blue-600">Rp {{ number_format($summary['total_value'], 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Berdasarkan Harga Beli</div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                <h2 class="text-lg font-black text-gray-800 tracking-tight">Detail Stok Obat</h2>
                <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Update Per: {{ now()->format('d M Y H:i') }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="italic text-[10px] uppercase font-black text-gray-400 tracking-widest border-b border-gray-50">
                            <th class="px-8 py-4">Nama Obat</th>
                            <th class="px-8 py-4">Kategori</th>
                            <th class="px-8 py-4 text-center">Stok Sisa</th>
                            <th class="px-8 py-4 text-center">Min. Stok</th>
                            <th class="px-8 py-4 text-right">Harga Beli</th>
                            <th class="px-8 py-4 text-right">Subtotal Nilai</th>
                            <th class="px-8 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-8 py-6 font-bold text-gray-700">
                                    <div>{{ $product->name }}</div>
                                    <div class="text-[10px] font-medium text-gray-400 uppercase tracking-wider">{{ $product->sku }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-lg bg-gray-100 text-gray-600 font-bold text-[10px]">{{ $product->category->name }}</span>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <span class="font-black text-gray-800">{{ $product->stock }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold ml-1 uppercase">{{ $product->unit }}</span>
                                </td>
                                <td class="px-8 py-6 text-center text-gray-400 font-bold text-xs">{{ $product->minimum_stock }}</td>
                                <td class="px-8 py-6 text-right font-bold text-gray-600">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-right font-black text-gray-800">Rp {{ number_format($product->stock * $product->purchase_price, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-center">
                                    @if($product->stock <= 0)
                                        <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-600 font-black text-[10px] uppercase">Habis</span>
                                    @elseif($product->stock <= $product->minimum_stock)
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-600 font-black text-[10px] uppercase">Menipis</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-600 font-black text-[10px] uppercase">Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-8 py-12 text-center text-gray-400 italic font-medium">Belum ada data obat terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-6 print:hidden">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <style>
        @media print {
            .mt-20 { margin-top: 0 !important; }
            .pb-10 { padding-bottom: 0 !important; }
            .px-4 { padding-left: 0 !important; padding-right: 0 !important; }
            .bg-white { border: none !important; box-shadow: none !important; }
            .rounded-3xl { border-radius: 0 !important; }
            .print\:hidden { display: none !important; }
        }
    </style>
@endsection