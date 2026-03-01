@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-gray-800 tracking-tight">Laporan Penjualan</h1>
                <p class="text-gray-500 font-medium">Analisis performa penjualan apotek</p>
            </div>
            <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white font-bold py-2.5 px-6 rounded-xl transition-all flex items-center gap-2 print:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Laporan
            </button>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 mb-8 print:hidden">
            <form action="{{ route('reports.sales') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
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

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Transaksi</div>
                <div class="text-3xl font-black text-gray-800">{{ number_format($summary['total_transactions']) }}</div>
                <div class="text-xs text-gray-400 mt-1">Order Berhasil</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Pendapatan Kotor</div>
                <div class="text-3xl font-black text-emerald-600">Rp {{ number_format($summary['total_sales'], 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Sebelum Potongan</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Diskon</div>
                <div class="text-3xl font-black text-rose-500">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Diskon Diberikan</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Rata-rata Order</div>
                @php
                    $avg = $summary['total_transactions'] > 0 ? $summary['total_sales'] / $summary['total_transactions'] : 0;
                @endphp
                <div class="text-3xl font-black text-blue-600">Rp {{ number_format($avg, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Rata-rata Per Transaksi</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Top Products -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex items-center justify-between bg-gray-50/50">
                    <h2 class="text-lg font-black text-gray-800 tracking-tight">10 Obat Terlaris</h2>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Berdasarkan Kuantitas</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="italic text-[10px] uppercase font-black text-gray-400 tracking-widest border-b border-gray-50">
                                <th class="px-8 py-4">Nama Obat</th>
                                <th class="px-8 py-4 text-center">Terjual</th>
                                <th class="px-8 py-4 text-right">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($topProducts as $product)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-8 py-6 font-bold text-gray-700">{{ $product->product_name }}</td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 font-black text-xs">{{ $product->total_qty }}</span>
                                    </td>
                                    <td class="px-8 py-6 text-right font-black text-gray-800">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-8 py-12 text-center text-gray-400 italic font-medium">Belum ada data penjualan pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                    <h2 class="text-lg font-black text-gray-800 tracking-tight">Metode Pembayaran</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-6">
                        @forelse($summary['payment_methods'] as $method => $count)
                            <div class="space-y-2">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-black text-gray-600 uppercase tracking-wider">{{ $method }}</span>
                                    <span class="text-xs font-bold text-gray-400">{{ $count }} Transaksi</span>
                                </div>
                                <div class="h-3 w-full bg-gray-50 rounded-full overflow-hidden">
                                    @php
                                        $percent = $summary['total_transactions'] > 0 ? ($count / $summary['total_transactions']) * 100 : 0;
                                    @endphp
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm italic">Belum ada data.</p>
                        @endforelse
                    </div>
                </div>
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