@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-gray-800 tracking-tight">Obat Terlaris</h1>
                <p class="text-gray-500 font-medium">Ranking produk berdasarkan kuantitas terjual</p>
            </div>
            <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center gap-2 print:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Laporan
            </button>
        </div>

        <!-- Filter -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 print:hidden">
            <form action="{{ route('reports.top-products') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
                <div class="flex-1 space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Periode Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="w-full px-5 py-3 rounded-2xl border border-gray-100 focus:border-emerald-500 bg-gray-50/50 outline-none font-bold text-gray-700">
                </div>
                <div class="flex-1 space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase tracking-widest">Periode Selesai</label>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="w-full px-5 py-3 rounded-2xl border border-gray-100 focus:border-emerald-500 bg-gray-50/50 outline-none font-bold text-gray-700">
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 px-10 rounded-2xl shadow-xl shadow-emerald-100 transition-all uppercase tracking-widest text-xs">
                    Tampilkan Data
                </button>
            </form>
        </div>

        <!-- Summary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Produk Terjual</div>
                <div class="text-3xl font-black text-gray-800">{{ number_format($topProducts->sum('total_qty')) }}</div>
                <div class="text-xs text-gray-400 mt-1">Unit pada periode ini</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</div>
                <div class="text-3xl font-black text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Dari produk terlaris</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                <h2 class="text-lg font-black text-gray-800 tracking-tight">Top 20 Produk Terlaris</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="italic text-[10px] uppercase font-black text-gray-400 tracking-widest border-b border-gray-50">
                            <th class="px-8 py-4">#</th>
                            <th class="px-8 py-4">Nama Obat</th>
                            <th class="px-8 py-4">SKU</th>
                            <th class="px-8 py-4 text-center">Terjual</th>
                            <th class="px-8 py-4 text-right">Pendapatan</th>
                            <th class="px-8 py-4 text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($topProducts as $i => $product)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-8 py-6 font-black text-gray-400 text-sm">{{ $i + 1 }}</td>
                                <td class="px-8 py-6 font-bold text-gray-700">
                                    <div>{{ $product->name }}</div>
                                    <div class="text-[10px] text-gray-400 font-medium uppercase">{{ $product->unit }}</div>
                                </td>
                                <td class="px-8 py-6 text-xs font-bold text-gray-400 uppercase">{{ $product->sku }}</td>
                                <td class="px-8 py-6 text-center">
                                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 font-black text-xs">{{ number_format($product->total_qty) }}</span>
                                </td>
                                <td class="px-8 py-6 text-right font-black text-gray-800">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-right font-black text-emerald-600">Rp {{ number_format($product->total_profit, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-12 text-center text-gray-400 italic font-medium">Belum ada data penjualan pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .mt-20 { margin-top: 0 !important; }
            .print\:hidden { display: none !important; }
        }
    </style>
@endsection