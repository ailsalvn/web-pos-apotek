<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - POS Apotek</title>

    {{-- jQuery HARUS di-load sebelum Vite/app.js --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white shadow-sm border-b border-gray-100 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="bg-emerald-600 p-2 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11 2V4.07283C7.06371 4.55403 4 7.92038 4 12C4 16.0796 7.06371 19.446 11 19.9272V22H13V19.9272C16.9363 19.446 20 16.0796 20 12C20 7.92038 16.9363 4.55403 13 4.07283V2H11Z" />
                </svg>
            </div>
            <span class="font-extrabold text-gray-800 text-lg">POS APOTEK</span>
            <span class="text-gray-300">|</span>
            <span class="text-emerald-600 font-bold text-sm">Kasir</span>
        </div>

        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2 text-sm text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="font-semibold">{{ auth()->user()->name }}</span>
            </div>

            <a href="{{ route('transactions.index') }}" class="flex items-center gap-2 text-sm text-gray-600 hover:text-emerald-600 font-medium transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Riwayat Transaksi
            </a>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-sm text-red-500 hover:text-red-600 font-bold transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('container')
    </main>

</body>
</html>