@extends('layouts.dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Perbandingan Produk</h1>
        <p class="text-gray-500 text-sm mt-1">Pilih minimal 2 produk susu formula untuk dibandingkan secara spesifik menggunakan metode MOORA.</p>
    </div>

    <!-- Error Validation -->
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 flex items-center gap-3">
            <i class="bi bi-exclamation-circle-fill text-xl"></i>
            <span class="font-medium">{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('perbandingan.proses') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <h3 class="font-bold text-gray-800">Pilih Produk Susu</h3>
                    
                    <!-- Label Indikator Filter Aktif -->
                    @if(request('umur'))
                        <span class="text-xs font-normal text-[#198754] bg-emerald-100 px-2 py-1 rounded-md flex items-center gap-1 border border-emerald-200">
                            Filter: {{ request('umur') }} 
                            <a href="{{ route('perbandingan.index') }}" class="text-emerald-600 hover:text-red-500 transition-colors" title="Hapus Filter">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                        </span>
                    @endif
                </div>
                
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-[#198754] text-white rounded-lg text-sm font-bold hover:bg-[#146c43] transition shadow-md hover:shadow-lg">
                    Mulai Hitung <i class="bi bi-calculator-fill ml-2"></i>
                </button>
            </div>
            
            <div class="overflow-visible"> <!-- Overflow visible agar dropdown tidak terpotong -->
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 w-16 text-center bg-gray-50/50">
                                <input type="checkbox" id="checkAll" class="w-5 h-5 rounded border-gray-300 text-[#198754] focus:ring-[#198754] cursor-pointer">
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-24">Nomor ID</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Merek Susu</th>
                            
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
                                            <a href="{{ route('perbandingan.index') }}" 
                                               class="block px-4 py-2 hover:bg-gray-50 {{ !request('umur') ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                                Semua Umur
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('perbandingan.index', ['umur' => '1 - 3 Tahun']) }}" 
                                               class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '1 - 3 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                                1 - 3 Tahun
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('perbandingan.index', ['umur' => '3 - 5 Tahun']) }}" 
                                               class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '3 - 5 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                                3 - 5 Tahun
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </th>

                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($susu as $s)
                            <tr class="hover:bg-emerald-50/30 transition-colors cursor-pointer group" onclick="document.getElementById('check_{{ $s->id }}').click()">
                                <td class="px-6 py-4 text-center" onclick="event.stopPropagation()">
                                    <input type="checkbox" name="susu_ids[]" value="{{ $s->id }}" id="check_{{ $s->id }}" 
                                        class="susu-checkbox w-5 h-5 rounded border-gray-300 text-[#198754] focus:ring-[#198754] transition cursor-pointer">
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-600 bg-gray-50/30">
                                    {{ $s->nomor_id }}
                                </td>
                                <td class="px-6 py-4 font-bold text-gray-800 group-hover:text-[#198754] transition-colors">
                                    {{ $s->merek }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <!-- Warna badge berbeda berdasarkan umur -->
                                    @if($s->umur == '1 - 3 Tahun')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-[#198754]">
                                            {{ $s->umur }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-600">
                                            {{ $s->umur }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-emerald-600 text-right">
                                    Rp {{ number_format($s->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center">
                                        <i class="bi bi-filter-circle text-4xl mb-2 text-gray-300"></i>
                                        <p>Tidak ada data susu untuk kategori umur ini.</p>
                                        <a href="{{ route('perbandingan.index') }}" class="text-[#198754] text-sm hover:underline mt-1">Tampilkan Semua</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-100 bg-gray-50/30 text-xs text-gray-500 flex justify-between items-center">
                <span>Centang produk yang ingin dibandingkan, lalu klik tombol "Mulai Hitung".</span>
            </div>
        </div>
    </form>

    <script>
        // Fitur Check All
        document.getElementById('checkAll').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.susu-checkbox');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });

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
    </script>
@endsection