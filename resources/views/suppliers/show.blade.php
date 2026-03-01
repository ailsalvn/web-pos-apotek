@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center justify-between gap-4 mb-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('suppliers.index') }}" class="p-2 bg-white border border-gray-100 rounded-xl text-gray-500 hover:text-emerald-600 shadow-sm transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-1">Detail Supplier</h1>
                        <p class="text-gray-500 font-medium">Informasi lengkap pemasok</p>
                    </div>
                </div>
                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-200 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
            </div>

            {{-- Info Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-6 bg-gray-50/50 border-b border-gray-100 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-2xl flex-shrink-0">
                        {{ strtoupper(substr($supplier->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-gray-800">{{ $supplier->name }}</h2>
                        @if($supplier->pic)
                            <p class="text-sm text-gray-500 font-medium">PIC: {{ $supplier->pic }}</p>
                        @endif
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">No. Telepon</p>
                        <p class="font-bold text-gray-700">{{ $supplier->phone ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Email</p>
                        <p class="font-bold text-gray-700">{{ $supplier->email ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Kota</p>
                        <p class="font-bold text-gray-700">{{ $supplier->city ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Terdaftar Sejak</p>
                        <p class="font-bold text-gray-700">{{ $supplier->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="col-span-full">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Alamat</p>
                        <p class="font-bold text-gray-700">{{ $supplier->address ?? '—' }}</p>
                    </div>
                    @if($supplier->notes)
                    <div class="col-span-full">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Catatan</p>
                        <p class="text-gray-600 bg-gray-50 p-3 rounded-xl text-sm">{{ $supplier->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Riwayat Stok Masuk --}}
            @if(isset($stockIns) && $stockIns->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-black text-gray-800">Riwayat Pembelian</h3>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">{{ $stockIns->count() }} Transaksi</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-50">
                                <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-center">Qty</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($stockIns as $stockIn)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $stockIn->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4 font-bold text-gray-700">{{ $stockIn->product->name ?? '—' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-black">{{ $stockIn->quantity }}</span>
                                </td>
                                <td class="px-6 py-4 text-right font-black text-gray-800">
                                    Rp {{ number_format($stockIn->total_price ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
@endsection