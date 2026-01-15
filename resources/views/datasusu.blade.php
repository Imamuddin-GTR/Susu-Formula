@extends('layouts.dashboard')

@section('content')
    <!-- Header Halaman -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Susu Balita</h1>
            <p class="text-gray-500 text-sm mt-1">Daftar merek susu formula dan kriteria umur balita.</p>
        </div>
        
        <!-- Tombol Tambah -->
        <a href="{{ route('susu.create') }}" class="inline-flex items-center px-4 py-2 bg-[#198754] text-white rounded-lg text-sm font-medium hover:bg-[#146c43] transition shadow-md hover:shadow-lg">
            <i class="bi bi-plus-lg mr-2"></i> Tambah Data Susu
        </a>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-[#198754] flex items-center gap-3 animate-fade-in-down">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabel Data -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden min-h-[400px]">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h2 class="font-bold text-gray-800 text-lg">
                Daftar Susu Formula
                @if(request('umur'))
                    <span class="text-sm font-normal text-[#198754] bg-emerald-100 px-2 py-1 rounded-md ml-2">
                        Filter: {{ request('umur') }} 
                        <a href="{{ route('datasusu') }}" class="ml-1 text-red-500 hover:text-red-700"><i class="bi bi-x-circle-fill"></i></a>
                    </span>
                @endif
            </h2>
            
            <!-- Form Pencarian -->
            <form action="{{ route('datasusu') }}" method="GET" class="relative hidden md:block">
                <!-- Jika sedang filter umur, input hidden ini menjaga agar filter tetap ada saat searching -->
                @if(request('umur'))
                    <input type="hidden" name="umur" value="{{ request('umur') }}">
                @endif

                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Cari merek..." 
                       class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] w-64 transition-all"
                       oninput="this.form.submit()" 
                       autofocus> 
                <i class="bi bi-search absolute left-3 top-2.5 text-gray-400"></i>
            </form>
        </div>
        
        <div class="overflow-visible"> <!-- Ubah jadi visible agar dropdown tidak terpotong -->
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-24">Nomor ID</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Merek Susu Formula Balita</th>
                        
                        <!-- FILTER DROPDOWN UMUR -->
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider relative group w-48">
                            <button type="button" onclick="toggleDropdown()" class="flex items-center gap-1 hover:text-[#198754] focus:outline-none">
                                Umur
                                <i class="bi bi-caret-down-fill text-[10px]"></i>
                            </button>

                            <!-- Menu Dropdown -->
                            <div id="umurDropdown" class="hidden absolute top-10 left-0 bg-white shadow-xl border border-gray-100 rounded-lg w-40 z-50">
                                <ul class="py-1 text-sm text-gray-700">
                                    <li>
                                        <a href="{{ route('datasusu', ['search' => request('search')]) }}" 
                                           class="block px-4 py-2 hover:bg-gray-50 {{ !request('umur') ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                            Semua Umur
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('datasusu', ['umur' => '1 - 3 Tahun', 'search' => request('search')]) }}" 
                                           class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '1 - 3 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                            1 - 3 Tahun
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('datasusu', ['umur' => '3 - 5 Tahun', 'search' => request('search')]) }}" 
                                           class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '3 - 5 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                            3 - 5 Tahun
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </th>

                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($susu as $index => $item)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-md bg-gray-100 font-bold text-gray-700 text-sm border border-gray-200">
                                {{ $item->nomor_id }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm">
                                    <i class="bi bi-box2-heart-fill"></i>
                                </div>
                                <span class="block font-semibold text-gray-800">{{ $item->merek }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <!-- Warna badge berbeda berdasarkan umur -->
                            @if($item->umur == '1 - 3 Tahun')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-[#198754]">
                                    {{ $item->umur }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-600">
                                    {{ $item->umur }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('susu.show', $item->id) }}" class="p-2 text-gray-500 hover:bg-gray-100 rounded-lg transition-colors" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('susu.edit', $item->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('susu.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                                    <i class="bi bi-inbox text-3xl text-gray-400"></i>
                                </div>
                                <p class="font-medium">Tidak ada data susu ditemukan.</p>
                                @if(request('umur'))
                                    <p class="text-xs mt-1 text-gray-400">Untuk kategori umur: <strong>{{ request('umur') }}</strong></p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-gray-100 bg-gray-50/30">
            {{ $susu->links() }} 
        </div>
    </div>

    <!-- Script untuk Toggle Dropdown & Search Focus -->
    <script>
        // Toggle Dropdown Filter
        function toggleDropdown() {
            const dropdown = document.getElementById('umurDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Tutup dropdown jika klik di luar
        window.addEventListener('click', function(e) {
            const button = document.querySelector('button[onclick="toggleDropdown()"]');
            const dropdown = document.getElementById('umurDropdown');
            if (button && dropdown && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        // Search Autofocus
        document.addEventListener("DOMContentLoaded", function() {
            var searchInput = document.querySelector('input[name="search"]');
            if(searchInput && searchInput.value) {
                var len = searchInput.value.length;
                searchInput.focus();
                searchInput.setSelectionRange(len, len);
            }
        });
    </script>
@endsection