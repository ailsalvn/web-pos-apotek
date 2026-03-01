@extends($layout)

@section('container')
    <div class="mt-20 pb-10 px-4 max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <a href="{{ route('transactions.index') }}" class="p-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">Detail Transaksi</h1>
                    <p class="text-gray-500 font-medium">Invoice #{{ $transaction->invoice_number }}</p>
                </div>
            </div>
            <a href="{{ route('transactions.print', $transaction->id) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-emerald-200 transition-all flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak Invoice
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Header Info -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-10 bg-gray-50/50 border-b border-gray-100">
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Informasi Transaksi</p>
                    <div class="text-gray-700 font-bold">Tgl: {{ $transaction->transaction_date->format('d M Y') }}</div>
                    <div class="text-xs text-gray-400 italic">Waktu: {{ $transaction->transaction_date->format('H:i:s') }} WIB</div>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Metode Pembayaran</p>
                    <div class="inline-flex px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-black uppercase">
                        {{ $transaction->payment_method }}
                    </div>
                </div>
                <div class="space-y-1">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Petugas Kasir</p>
                    <div class="text-gray-700 font-bold">{{ $transaction->user->name ?? 'Administrator' }}</div>
                    <div class="text-xs text-gray-400 lowercase italic">{{ $transaction->user->email ?? '-' }}</div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="p-10">
                <table class="w-full text-left">
                    <thead>
                        <tr class="italic border-b border-gray-100">
                            <th class="py-4 text-xs font-black text-gray-400 uppercase tracking-widest">Item Obat</th>
                            <th class="py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Harga</th>
                            <th class="py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-center">Qty</th>
                            <th class="py-4 text-xs font-black text-gray-400 uppercase tracking-widest text-right">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($transaction->details as $item)
                            <tr>
                                <td class="py-6">
                                    <div class="font-bold text-gray-800">{{ $item->product_name }}</div>
                                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">{{ $item->product->sku ?? 'N/A' }}</div>
                                </td>
                                <td class="py-6 text-right font-medium text-gray-600">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </td>
                                <td class="py-6 text-center">
                                    <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-bold">{{ $item->quantity }}</span>
                                </td>
                                <td class="py-6 text-right font-black text-gray-800">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Totals -->
                <div class="mt-10 pt-10 border-t-2 border-dashed border-gray-100 grid grid-cols-1 md:grid-cols-2">
                    <div></div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-gray-500">
                            <span class="font-bold">Subtotal</span>
                            <span class="font-black">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-gray-500">
                            <span class="font-bold">Diskon Transaksi</span>
                            <span class="font-black text-rose-500">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 p-6 rounded-2xl">
                            <span class="text-xl font-black text-gray-800">TOTAL AKHIR</span>
                            <span class="text-3xl font-black text-emerald-600">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="space-y-2 pt-2 border-t border-gray-50">
                            <div class="flex justify-between items-center text-sm font-medium text-gray-400">
                                <span>Jumlah Bayar</span>
                                <span>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm font-medium text-amber-500">
                                <span>Kembalian</span>
                                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Message -->
            <div class="p-10 bg-gray-50/30 text-center">
                <p class="text-xs text-gray-400 font-medium italic">Terima kasih atas kunjungan Anda. Semoga lekas sembuh!</p>
            </div>
        </div>
    </div>
@endsection
