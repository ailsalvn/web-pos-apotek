@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-black text-gray-800 tracking-tight">Laporan Profit</h1>
                <p class="text-gray-500 font-medium">Analisis keuntungan bersih apotek</p>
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
            <form action="{{ route('reports.profit') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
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
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Pendapatan</div>
                <div class="text-3xl font-black text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Gross Revenue</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total HPP</div>
                <div class="text-3xl font-black text-rose-500">Rp {{ number_format($totalCost, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Harga Pokok Penjualan</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Diskon</div>
                <div class="text-3xl font-black text-amber-500">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</div>
                <div class="text-xs text-gray-400 mt-1">Potongan Diberikan</div>
            </div>
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Net Profit</div>
                <div class="text-3xl font-black {{ $netProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </div>
                <div class="text-xs text-gray-400 mt-1">Margin: {{ number_format($profitMargin, 1) }}%</div>
            </div>
        </div>

        <!-- Daily Profit Table -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-8 border-b border-gray-50 bg-gray-50/50">
                <h2 class="text-lg font-black text-gray-800 tracking-tight">Detail Profit Harian</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="italic text-[10px] uppercase font-black text-gray-400 tracking-widest border-b border-gray-50">
                            <th class="px-8 py-4">Tanggal</th>
                            <th class="px-8 py-4 text-right">Pendapatan</th>
                            <th class="px-8 py-4 text-right">HPP</th>
                            <th class="px-8 py-4 text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($dailyProfit as $day)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-8 py-6 font-bold text-gray-700">
                                    {{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}
                                </td>
                                <td class="px-8 py-6 text-right font-bold text-gray-600">Rp {{ number_format($day->revenue, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-right font-bold text-rose-500">Rp {{ number_format($day->cost, 0, ',', '.') }}</td>
                                <td class="px-8 py-6 text-right font-black {{ $day->profit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                    Rp {{ number_format($day->profit, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-8 py-12 text-center text-gray-400 italic font-medium">Belum ada data profit pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($dailyProfit->count() > 0)
                    <tfoot>
                        <tr class="bg-gray-50 font-black">
                            <td class="px-8 py-5 text-gray-800 uppercase text-xs tracking-widest">Total</td>
                            <td class="px-8 py-5 text-right text-gray-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            <td class="px-8 py-5 text-right text-rose-500">Rp {{ number_format($totalCost, 0, ',', '.') }}</td>
                            <td class="px-8 py-5 text-right {{ $totalProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                    @endif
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