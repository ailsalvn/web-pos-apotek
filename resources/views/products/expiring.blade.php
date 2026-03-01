@extends('admin.layouts.main')

@section('container')
    <div class="mt-20 pb-10 px-4">
        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('admin') }}" class="p-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 transition-colors text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-1">Peringatan Kadaluarsa</h1>
                <p class="text-gray-500 font-medium">Obat yang mendekati atau sudah melewati tanggal kadaluarsa</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Obat</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Stok</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Tgl Kadaluarsa</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($products as $product)
                            @php
                                $expired = \Carbon\Carbon::parse($product->expired_date);
                                $isPast = $expired->isPast();
                                $daysLeft = now()->diffInDays($expired, false);
                            @endphp
                            <tr class="hover:bg-rose-50/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-400 uppercase tracking-wider">{{ $product->sku }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="inline-flex items-center gap-1 text-gray-700">
                                        <span class="font-bold">{{ $product->stock }}</span>
                                        <span class="text-xs">{{ $product->unit }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold {{ $isPast ? 'text-rose-600' : 'text-amber-600' }}">
                                        {{ $expired->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($isPast)
                                        <span class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-600 text-[10px] font-extrabold uppercase tracking-wider">Kadaluarsa</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-600 text-[10px] font-extrabold uppercase tracking-wider">{{ $daysLeft }} Hari Lagi</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center">
                                        <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-blue-600 hover:text-white transition-all">
                                            Edit Data
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    Tidak ada obat yang mendekati kadaluarsa.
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
@endsection
