{{-- Overlay untuk mobile --}}
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-[98] hidden lg:hidden"></div>

<div>
    <div class="flex items-start">
        <nav id="sidebar" class="lg:min-w-[250px] w-max max-lg:min-w-8">
            <div id="sidebar-collapse-menu"
                style="height: calc(100vh - 72px);"
                class="bg-white shadow-lg h-screen fixed top-[70px] left-0 overflow-auto z-[99] lg:min-w-[250px] lg:w-max transition-all duration-300 py-6 px-4 sidebar-closed lg:sidebar-open">

                <ul class="space-y-2">
                    <li>
                        <a href="{{ url('/admin') }}"
                            class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3"
                                viewBox="0 0 24 24">
                                <path d="M3,13H11V3H3V13M3,21H11V15H3V21M13,21H21V11H13V21M13,3V9H21V3H13Z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>

                <div class="mt-6">
                    <h6 class="text-emerald-600 text-sm font-bold px-4">Menu Utama</h6>
                    <ul class="mt-3 space-y-2">
                        <li>
                            <a href="{{ route('products.index') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M11,9H13V7H11M11,17H13V11H11M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z" />
                                </svg>
                                <span>Manajemen Obat</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('categories.index') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M10,16.5V10.74L5,8V10.74V16.5L10,19.26M11,19.26L16,16.5V10.74L11,8V19.26M10.5,3.15L15.1,5.71L10.5,8.27L5.9,5.71L10.5,3.15M2,6.18L10.5,11L19,6.18V13.5H21V6.18C21,5.66 20.73,5.17 20.29,4.88L11.3,0.15C10.8,-0.1 10.2,-0.1 9.7,0.15L0.71,4.88C0.27,5.17 0,5.66 0,6.18V16.5C0,17.03 0.27,17.52 0.71,17.81L9.7,22.54C10.2,22.79 10.8,22.79 11.3,22.54L20.29,17.82C20.73,17.52 21,17.03 21,16.5V15.5H19V16.5L11,20.74V15L15.1,12.71L10.5,10.15L5.9,12.71L10,15V20.74L2,16.5V6.18Z" />
                                </svg>
                                <span>Kategori Obat</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-6">
                    <h6 class="text-emerald-600 text-sm font-bold px-4">Transaksi</h6>
                    <ul class="mt-3 space-y-2">
                        <li>
                            <a href="{{ route('cashier.index') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M7,18C5.89,18 5,18.89 5,20C5,21.11 5.89,22 7,22C8.11,22 9,21.11 9,20C9,18.89 8.11,18 7,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15C5,16.11 5.89,17 7,17H19V15H7.42C7.29,15 7.17,14.89 7.17,14.75L7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.59 17.3,11.97L20.88,5.49C21.05,5.19 21.15,4.86 21.15,4.5C21.15,3.67 20.48,3 19.65,3H5.21L4.27,1H1M17,18C15.89,18 15,18.89 15,20C15,21.11 15.89,22 17,22C18.11,22 19,21.11 19,20C19,18.89 18.11,18 17,18Z" />
                                </svg>
                                <span>Kasir / Penjualan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('transactions.index') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M14,10H19.5L14,4.5V10M5,3H15L21,9V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5C3,3.89 3.89,3 5,3M5,5V19H19V12H12V5H5Z" />
                                </svg>
                                <span>Riwayat Transaksi</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-6">
                    <h6 class="text-emerald-600 text-sm font-bold px-4">Laporan</h6>
                    <ul class="mt-3 space-y-2">
                        <li>
                            <a href="{{ route('reports.inventory') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M16,6H13V3H11V6H8V8H11V11H13V8H16V6M21,12A9,9 0 0,1 12,21A9,9 0 0,1 3,12A9,9 0 0,1 12,3C12,3 12,3 12.03,3H12.19L11,12.19C10.69,12.07 10.35,12 10,12A2,2 0 0,0 8,14A2,2 0 0,0 10,16A2,2 0 0,0 12,14C12,13.88 11.97,13.77 11.93,13.66L13.1,12.5C13.65,13.25 14.28,13.91 15,14.44L14.44,15.65C14.17,15.42 13.84,15.29 13.5,15.29A2,2 0 0,0 11.5,17.29A2,2 0 0,0 13.5,19.29A2,2 0 0,0 15.5,17.29C15.5,17.15 15.46,17 15.4,16.89L16.5,15.54C17.38,15.89 18.25,16.12 19.12,16.22L18.66,17.41C18.39,17.25 18.08,17.16 17.75,17.16A2,2 0 0,0 15.75,19.16A2,2 0 0,0 17.75,21.16A2,2 0 0,0 19.75,19.16C19.75,19 19.7,18.84 19.61,18.7L21,17.65C21.65,17.07 22,15.9 22,12A9,9 0 0,1 21,12Z" />
                                </svg>
                                <span>Laporan Stok</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.sales') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M5,3H19A2,2 0 0,1 21,5V19A2,2 0 0,1 19,21H5A2,2 0 0,1 3,19V5A2,2 0 0,1 5,3M5,5V19H19V5H5M7,7H17V9H7V7M7,11H17V13H7V11M7,15H17V17H7V15Z" />
                                </svg>
                                <span>Laporan Penjualan</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="mt-6">
                    <h6 class="text-emerald-600 text-sm font-bold px-4">Pengaturan</h6>
                    <ul class="mt-3 space-y-2">
                        <li>
                            <a href="{{ route('users.index') }}"
                                class="text-gray-800 text-sm flex items-center hover:bg-emerald-50 hover:text-emerald-600 rounded-md px-4 py-2 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                    <path d="M12,15.5A3.5,3.5 0 0,1 8.5,12A3.5,3.5 0 0,1 12,8.5A3.5,3.5 0 0,1 15.5,12A3.5,3.5 0 0,1 12,15.5M19.43,12.97C19.47,12.65 19.5,12.33 19.5,12C19.5,11.67 19.47,11.35 19.43,11.03L21.54,9.37C21.73,9.22 21.78,8.95 21.66,8.73L19.66,5.27C19.54,5.05 19.27,4.97 19.05,5.05L16.56,6.05C16.04,5.66 15.5,5.32 14.87,5.07L14.5,2.42C14.46,2.18 14.25,2 14,2H10C9.75,2 9.54,2.18 9.5,2.42L9.13,5.07C8.5,5.32 7.96,5.66 7.44,6.05L4.95,5.05C4.73,4.97 4.46,5.05 4.34,5.27L2.34,8.73C2.21,8.95 2.27,9.22 2.46,9.37L4.57,11.03C4.53,11.35 4.5,11.67 4.5,12C4.5,12.33 4.53,12.65 4.57,12.97L2.46,14.63C2.27,14.78 2.21,15.05 2.34,15.27L4.34,18.73C4.46,18.95 4.73,19.03 4.95,18.95L7.44,17.95C7.96,18.34 8.5,18.68 9.13,18.93L9.5,21.58C9.54,21.82 9.75,22 10,22H14C14.25,22 14.46,21.82 14.5,21.58L14.87,18.93C15.5,18.68 16.04,18.34 16.56,17.95L19.05,18.95C19.27,19.03 19.54,18.95 19.66,18.73L21.66,15.27C21.78,15.05 21.73,14.78 21.54,14.63L19.43,12.97Z" />
                                </svg>
                                <span>Manajemen User</span>
                            </a>
                        </li>
                        <li>
                            <form action="{{ url('/logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="text-gray-800 text-sm flex items-center cursor-pointer hover:bg-red-50 hover:text-red-600 rounded-md px-4 py-2 w-full transition-all text-left">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                        class="w-[18px] h-[18px] mr-3" viewBox="0 0 24 24">
                                        <path d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z" />
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Tombol Toggle Mobile --}}
        <button id="toggle-sidebar"
            class="lg:hidden w-8 h-8 z-[100] fixed top-[74px] left-[10px] cursor-pointer bg-emerald-600 flex items-center justify-center rounded-full outline-none transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" fill="#fff" class="w-3 h-3 transition-transform duration-300" viewBox="0 0 55.752 55.752">
                <path d="M43.006 23.916a5.36 5.36 0 0 0-.912-.727L20.485 1.581a5.4 5.4 0 0 0-7.637 7.638l18.611 18.609-18.705 18.707a5.398 5.398 0 1 0 7.634 7.635l21.706-21.703a5.35 5.35 0 0 0 .912-.727 5.373 5.373 0 0 0 1.574-3.912 5.363 5.363 0 0 0-1.574-3.912z" />
            </svg>
        </button>
    </div>
</div>

<style>
    .sidebar-closed {
        width: 0;
        visibility: hidden;
        padding: 0 !important;
        overflow: hidden !important;
    }

    @media (min-width: 1024px) {
        .sidebar-closed {
            width: max-content;
            min-width: 250px;
            visibility: visible;
            padding: 1.5rem 1rem !important;
            overflow: auto !important;
        }
    }

    .sidebar-open {
        width: 250px;
        visibility: visible;
    }
</style>

<script>
    (function () {
        const toggleBtn = document.getElementById('toggle-sidebar');
        const sidebarMenu = document.getElementById('sidebar-collapse-menu');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebarMenu.classList.remove('sidebar-closed');
            sidebarMenu.classList.add('sidebar-open');
            overlay && overlay.classList.remove('hidden');
            if (toggleBtn) toggleBtn.querySelector('svg').style.transform = 'rotate(180deg)';
        }

        function closeSidebar() {
            sidebarMenu.classList.remove('sidebar-open');
            sidebarMenu.classList.add('sidebar-closed');
            overlay && overlay.classList.add('hidden');
            if (toggleBtn) toggleBtn.querySelector('svg').style.transform = 'rotate(0deg)';
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                sidebarMenu.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
            });
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Tutup sidebar saat klik link menu di mobile
        sidebarMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 1024) closeSidebar();
            });
        });
    })();
</script>