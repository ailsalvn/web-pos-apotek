@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Riwayat Transaksi</h1>
                <p class="text-gray-500 font-medium">Lihat dan cetak ulang invoice penjualan</p>
            </div>
        </div>

        <!-- Filter -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
            <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-2 rounded-xl border border-gray-200 focus:border-emerald-500 outline-none">
                </div>
                <div class="space-y-1">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-2 rounded-xl border border-gray-200 focus:border-emerald-500 outline-none">
                </div>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-8 rounded-xl transition-all">
                    Filter Laporan
                </button>
                <a href="{{ route('transactions.index') }}" class="px-6 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-bold hover:bg-gray-50 transition-all">Reset</a>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 italic">
                            <th class="px-6 py-4 text-sm font-bold text-gray-600">No. Invoice</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600">Tanggal & Waktu</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 text-right">Total</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600">Metode</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600">Kasir</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($transactions as $tx)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-black text-gray-800 tracking-tighter">{{ $tx->invoice_number }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700">{{ $tx->transaction_date->format('d M Y') }}</div>
                                    <div class="text-[10px] text-gray-400 font-bold tracking-widest">{{ $tx->transaction_date->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="font-extrabold text-gray-800">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-wider">
                                        {{ $tx->payment_method }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-600">
                                    {{ $tx->user->name ?? 'Kasir' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('transactions.show', $tx->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('transactions.print', $tx->id) }}" target="_blank" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors" title="Print">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500 font-medium">
                                    Belum ada transaksi ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
