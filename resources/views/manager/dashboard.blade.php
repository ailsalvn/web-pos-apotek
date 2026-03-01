@extends('manager.layouts.main')

@section('page-title', 'Dashboard Manager')
@section('page-subtitle', 'Ringkasan performa apotek hari ini')

@section('container')
<div class="p-8">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-black text-gray-400 uppercase tracking-wider">Pendapatan Hari Ini</p>
                <div class="bg-emerald-100 p-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-emerald-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $todayTrx }} transaksi</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-black text-gray-400 uppercase tracking-wider">Pendapatan Bulan Ini</p>
                <div class="bg-blue-100 p-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-blue-600">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $monthTrx }} transaksi</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-black text-gray-400 uppercase tracking-wider">Stok Menipis</p>
                <div class="bg-amber-100 p-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-amber-600">{{ $lowStockCount }}</p>
            <p class="text-xs text-gray-400 mt-1">produk perlu restock</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-3">
                <p class="text-xs font-black text-gray-400 uppercase tracking-wider">Profit Bulan Ini</p>
                <div class="bg-purple-100 p-2 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-purple-600">Rp {{ number_format($monthProfit, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Margin: {{ number_format($profitMargin, 1) }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart penjualan 7 hari --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-800">Penjualan 7 Hari Terakhir</h3>
                <a href="{{ route('reports.sales') }}" class="text-xs text-emerald-600 font-bold hover:underline">Lihat Detail →</a>
            </div>
            <canvas id="weeklyChart" height="100"></canvas>
        </div>

        {{-- Top 5 obat terlaris --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-800">Top 5 Obat Terlaris</h3>
                <a href="{{ route('reports.top-products') }}" class="text-xs text-emerald-600 font-bold hover:underline">Semua →</a>
            </div>
            <div class="space-y-4">
                @foreach($topProducts as $i => $product)
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-black flex-shrink-0
                        {{ $i===0?'bg-yellow-100 text-yellow-700':($i===1?'bg-gray-100 text-gray-600':($i===2?'bg-orange-100 text-orange-700':'bg-gray-50 text-gray-400')) }}">
                        {{ $i+1 }}
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate">{{ $product->name }}</p>
                        <p class="text-xs text-gray-400">{{ number_format($product->total_qty) }} terjual</p>
                    </div>
                    <span class="text-xs font-black text-emerald-600 flex-shrink-0">
                        Rp {{ number_format($product->total_revenue, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Quick links --}}
    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach([
            ['route'=>'reports.sales',       'label'=>'Laporan Penjualan', 'color'=>'emerald', 'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['route'=>'reports.inventory',   'label'=>'Laporan Stok',      'color'=>'blue',    'icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['route'=>'reports.top-products','label'=>'Obat Terlaris',     'color'=>'amber',   'icon'=>'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
            ['route'=>'reports.profit',      'label'=>'Laporan Profit',    'color'=>'purple',  'icon'=>'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
        ] as $link)
        <a href="{{ route($link['route']) }}"
           class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:border-{{ $link['color'] }}-200 transition-all group">
            <div class="bg-{{ $link['color'] }}-100 w-10 h-10 rounded-xl flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-{{ $link['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $link['icon'] }}"/>
                </svg>
            </div>
            <p class="text-sm font-bold text-gray-800">{{ $link['label'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">Lihat laporan →</p>
        </a>
        @endforeach
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('weeklyChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: {!! json_encode($weeklyChart->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($weeklyChart->pluck('total')) !!},
            borderColor: 'rgba(16,185,129,1)',
            backgroundColor: 'rgba(16,185,129,0.1)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(16,185,129,1)',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') },
                grid: { color: 'rgba(0,0,0,0.04)' }
            },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endsection
