<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SPK RS Budi Kemuliaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-[Poppins] bg-gray-50 text-gray-800 antialiased">

    <!-- Overlay Mobile -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"
        class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden transition-opacity opacity-0"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 shadow-lg transition-transform duration-300 -translate-x-full lg:translate-x-0 h-screen flex flex-col">

        <!-- Logo -->
        <div class="flex items-center justify-center h-20 border-b border-gray-100 shrink-0">
            <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 text-[#198754] font-bold text-lg">
                <i class="bi bi-hospital text-2xl"></i> RS Budi Kemuliaan
            </a>
        </div>

        <!-- Menu Navigation -->
        <nav class="p-4 space-y-1 overflow-y-auto flex-1">
            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>

            <a href="{{ url('/dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('dashboard') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-grid-fill"></i>
                <span class="font-medium">Dashboard</span>
            </a>

            <a href="{{ url('/datasusu') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('datasusu') || request()->is('data-susu*') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-box2-heart-fill"></i>
                <span class="font-medium">Data Susu Balita</span>
            </a>

            <a href="{{ url('/datakriteria') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('datakriteria') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-list-task"></i>
                <span class="font-medium">Data Kriteria</span>
            </a>

            {{-- <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-emerald-50 hover:text-[#198754] transition-all">
                <i class="bi bi-diagram-3-fill"></i>
                <span class="font-medium">Data Alternatif</span>
            </a> --}}

            {{-- <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-emerald-50 hover:text-[#198754] transition-all">
                <i class="bi bi-sliders"></i>
                <span class="font-medium">Data Bobot</span>
            </a> --}}
            
            <a href="{{ route('perbandingan.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('perbandingan.index') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-calculator-fill"></i>
                <span class="font-medium">Perhitungan MOORA</span>
            </a>

            <a href="{{ route('perhitungan.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('perhitungan.*') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">                
                <i class="bi bi-trophy-fill"></i>
                <span class="font-medium">Data Hasil</span>
            </a>

            <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-6">Pengaturan</p>

            <a href="{{ url('/profile') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('profile') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-person-circle"></i>
                <span class="font-medium">Profile</span>
            </a>

            <!-- FITUR BARU: TAMBAH ADMIN -->
            <a href="{{ url('/register') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->is('register') ? 'bg-[#198754] text-white shadow-md shadow-emerald-200' : 'text-gray-600 hover:bg-emerald-50 hover:text-[#198754]' }}">
                <i class="bi bi-person-plus-fill"></i>
                <span class="font-medium">Tambah Admin</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition-all">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="font-medium">Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:ml-64 flex flex-col flex-1 min-w-0 overflow-hidden h-screen">

        <header
            class="bg-white border-b border-gray-200 h-20 flex items-center justify-between px-6 lg:px-10 shrink-0 sticky top-0 z-30">
            <button id="mobile-menu-btn" class="lg:hidden text-gray-500 focus:outline-none">
                <i class="bi bi-list text-3xl"></i>
            </button>

            <div class="flex items-center gap-4 ml-auto">
                <div class="hidden md:block text-right">
                    <div class="text-sm font-bold text-gray-800">{{ Auth::user()->name ?? 'User' }}</div>
                    <div class="text-xs text-gray-500">Administrator</div>
                </div>
                <div
                    class="h-10 w-10 rounded-full bg-emerald-100 flex items-center justify-center text-[#198754] font-bold border border-emerald-200 uppercase">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6 lg:p-10 scroll-smooth bg-gray-50">
            @yield('content')
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => overlay.classList.remove('opacity-0'), 10);
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                setTimeout(() => overlay.classList.add('hidden'), 300);
            }
        }

        if (mobileBtn) {
            mobileBtn.addEventListener('click', toggleSidebar);
        }
    </script>
</body>

</html>