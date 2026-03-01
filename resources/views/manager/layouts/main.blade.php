<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manager - POS Apotek</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

{{-- Sidebar --}}
<aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-white border-r border-gray-100 shadow-sm z-40 flex flex-col transition-transform duration-300">

    {{-- Logo --}}
    <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-100">
        <div class="bg-emerald-600 p-2 rounded-xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path d="M11 2V4.07283C7.06371 4.55403 4 7.92038 4 12C4 16.0796 7.06371 19.446 11 19.9272V22H13V19.9272C16.9363 19.446 20 16.0796 20 12C20 7.92038 16.9363 4.55403 13 4.07283V2H11Z" />
            </svg>
        </div>
        <div>
            <p class="font-extrabold text-gray-800 text-sm leading-tight">POS APOTEK</p>
            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Manager</p>
        </div>
    </div>

    {{-- User Info --}}
    <div class="px-6 py-4 border-b border-gray-50">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center">
                <span class="text-emerald-700 font-black text-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
            <div>
                <p class="text-sm font-bold text-gray-800 truncate max-w-[140px]">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-gray-400 font-medium">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-4 py-4 overflow-y-auto space-y-1">

        {{-- Dashboard --}}
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mb-2">Overview</p>

        <a href="{{ route('manager.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('manager.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            Dashboard
        </a>

        {{-- Laporan --}}
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mt-5 mb-2">Laporan</p>

        <a href="{{ route('reports.sales') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('reports.sales') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            Laporan Penjualan
        </a>

        <a href="{{ route('reports.inventory') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('reports.inventory') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            Laporan Stok
        </a>

        <a href="{{ route('reports.top-products') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('reports.top-products') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
            </svg>
            Obat Terlaris
        </a>

        <a href="{{ route('reports.profit') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('reports.profit') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Laporan Profit
        </a>

        {{-- Transaksi --}}
        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-3 mt-5 mb-2">Transaksi</p>

        <a href="{{ route('transactions.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold transition-all
                  {{ request()->routeIs('transactions.*') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Riwayat Transaksi
        </a>
    </nav>

    {{-- Logout --}}
    <div class="p-4 border-t border-gray-100">
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-rose-500 hover:bg-rose-50 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>

{{-- Main Content --}}
<div class="ml-64 min-h-screen">
    {{-- Top bar --}}
    <header class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between sticky top-0 z-30">
        <div>
            <h2 class="text-sm font-bold text-gray-800">
                @yield('page-title', 'Dashboard')
            </h2>
            <p class="text-xs text-gray-400">@yield('page-subtitle', 'POS Apotek Management System')</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs bg-emerald-100 text-emerald-700 font-black px-3 py-1 rounded-full uppercase tracking-wider">Manager</span>
            <span class="text-sm font-bold text-gray-700">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <main>
        @yield('container')
    </main>
</div>

<style>
    @media print {
        #sidebar { display: none !important; }
        header   { display: none !important; }
        .ml-64   { margin-left: 0 !important; }
    }
</style>
</body>
</html>


