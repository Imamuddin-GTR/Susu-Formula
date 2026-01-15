@extends('layouts.dashboard')

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Hasil Perhitungan MOORA</h1>
            <p class="text-gray-500 text-sm mt-1">Langkah-langkah perhitungan sistem pendukung keputusan.</p>
        </div>
        
        <div class="flex gap-2">
            <!-- DROPDOWN FILTER UMUR -->
            <div class="relative">
                <button onclick="document.getElementById('umurDropdown').classList.toggle('hidden')" 
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition shadow-sm">
                    <i class="bi bi-funnel-fill mr-2 text-[#198754]"></i> 
                    {{ request('umur') ? request('umur') : 'Semua Umur' }}
                    <i class="bi bi-chevron-down ml-2 text-xs"></i>
                </button>

                <div id="umurDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-xl z-50">
                    <ul class="py-1 text-sm text-gray-700">
                        <li>
                            <a href="{{ route('perhitungan.index') }}" 
                               class="block px-4 py-2 hover:bg-gray-50 {{ !request('umur') ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                Semua Umur
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('perhitungan.index', ['umur' => '1 - 3 Tahun']) }}" 
                               class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '1 - 3 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                1 - 3 Tahun
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('perhitungan.index', ['umur' => '3 - 5 Tahun']) }}" 
                               class="block px-4 py-2 hover:bg-gray-50 {{ request('umur') == '3 - 5 Tahun' ? 'font-bold text-[#198754] bg-emerald-50' : '' }}">
                                3 - 5 Tahun
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- TOMBOL CETAK / SIMPAN PDF (Menyertakan Filter Umur) -->
            <a href="{{ route('perhitungan.cetak', ['umur' => request('umur')]) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition shadow-md">
                <i class="bi bi-printer-fill mr-2"></i> Unduh Laporan PDF
            </a>
        </div>
    </div>

    <!-- Tampilkan Pesan Jika Filter Aktif -->
    @if(request('umur'))
        <div class="mb-6 p-3 rounded-lg bg-emerald-50 border border-emerald-100 text-[#198754] text-sm flex items-center gap-2">
            <i class="bi bi-info-circle-fill"></i>
            Menampilkan hasil perhitungan untuk kategori umur: <strong>{{ request('umur') }}</strong>
        </div>
    @endif

    <!-- 1. MATRIKS KEPUTUSAN (X) -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs">1</span>
                Matriks Keputusan (X)
            </h3>
            <p class="text-xs text-gray-500 mt-1 ml-8">Data awal yang diambil dari nilai kriteria setiap alternatif.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-40">Alternatif</th>
                        @foreach($kriteria as $k)
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">
                                {{ $k->kode }} <br> 
                                <span class="text-[10px] font-normal text-gray-400 capitalize">{{ $k->nama }}</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($susu as $s)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800 bg-gray-50/30">
                                {{ $s->merek }}
                                <span class="block text-[10px] text-gray-400">{{ $s->nomor_id }}</span>
                            </td>
                            @foreach($kriteria as $k)
                                <td class="px-6 py-4 text-center text-gray-600">
                                    {{ isset($matriksKeputusan[$s->id][$k->id]) ? $matriksKeputusan[$s->id][$k->id] : 0 }}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $kriteria->count() + 1 }}" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data untuk kategori umur ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- HANYA TAMPILKAN LANGKAH SELANJUTNYA JIKA ADA DATA -->
    @if($susu->isNotEmpty())

        <!-- 2. MATRIKS NORMALISASI (R) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs">2</span>
                    Matriks Normalisasi (R)
                </h3>
                <p class="text-xs text-gray-500 mt-1 ml-8">Hasil pembagian nilai kriteria dengan akar kuadrat jumlah kuadrat kolom.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-40">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">{{ $k->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($susu as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800 bg-gray-50/30">{{ $s->merek }}</td>
                                @foreach($kriteria as $k)
                                    <td class="px-6 py-4 text-center text-gray-600 font-mono text-xs">
                                        {{ number_format($matriksNormalisasi[$s->id][$k->id], 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. MATRIKS TERBOBOT (Y) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs">3</span>
                    Matriks Normalisasi Terbobot
                </h3>
                <p class="text-xs text-gray-500 mt-1 ml-8">Nilai normalisasi dikalikan dengan bobot kriteria masing-masing.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-40">Alternatif</th>
                            @foreach($kriteria as $k)
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">
                                    {{ $k->kode }} <br>
                                    <span class="text-[10px] text-gray-400">({{ $k->bobot }})</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($susu as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800 bg-gray-50/30">{{ $s->merek }}</td>
                                @foreach($kriteria as $k)
                                    <td class="px-6 py-4 text-center text-gray-600 font-mono text-xs">
                                        {{ number_format($matriksTerbobot[$s->id][$k->id], 4) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. PERHITUNGAN NILAI OPTIMASI (Yi) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xs">4</span>
                    Perhitungan Nilai Optimasi (Yi)
                </h3>
                <p class="text-xs text-gray-500 mt-1 ml-8">
                    Yi = Total Benefit (Max) - Total Cost (Min).
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-40">Alternatif</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center text-blue-600">Total Benefit (Max)</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center text-orange-600">Total Cost (Min)</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center text-emerald-600">Nilai Yi (Max - Min)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($susu as $s)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-800 bg-gray-50/30">
                                    {{ $s->merek }}
                                    <span class="block text-[10px] text-gray-400">{{ $s->nomor_id }}</span>
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-blue-600 font-medium">
                                    {{ number_format($nilaiMax[$s->id] ?? 0, 4) }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-orange-600 font-medium">
                                    {{ number_format($nilaiMin[$s->id] ?? 0, 4) }}
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-emerald-600 font-bold bg-emerald-50/30">
                                    {{ number_format($nilaiYi[$s->id] ?? 0, 4) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. HASIL AKHIR & PERANGKINGAN -->
        <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 overflow-hidden mb-12">
            <div class="p-6 border-b border-emerald-100 bg-emerald-50/50 flex justify-between items-center">
                <h3 class="font-bold text-emerald-800 flex items-center gap-2 text-lg">
                    <i class="bi bi-trophy-fill text-yellow-500"></i> Hasil Perangkingan
                </h3>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">Final Result</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white text-gray-600 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center w-20">Rank</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Alternatif</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Nilai Optimasi (Yi)</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($hasilAkhir as $index => $res)
                            <tr class="hover:bg-emerald-50/30 transition-colors {{ $index == 0 ? 'bg-yellow-50/40' : '' }}">
                                <td class="px-6 py-4 text-center">
                                    @if($index == 0)
                                        <div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 font-bold flex items-center justify-center mx-auto shadow-sm ring-2 ring-yellow-200">1</div>
                                    @elseif($index == 1)
                                        <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 font-bold flex items-center justify-center mx-auto ring-1 ring-gray-200">2</div>
                                    @elseif($index == 2)
                                        <div class="w-8 h-8 rounded-full bg-orange-50 text-orange-700 font-bold flex items-center justify-center mx-auto ring-1 ring-orange-100">3</div>
                                    @else
                                        <span class="font-semibold text-gray-500">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold text-xs">
                                            {{ substr($res['susu']->merek, 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="block font-bold text-gray-800 text-base">{{ $res['susu']->merek }}</span>
                                            <span class="text-xs text-gray-500">ID: {{ $res['susu']->nomor_id }} | {{ $res['susu']->umur }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-mono font-bold text-emerald-600 text-base">
                                        {{ number_format($res['nilai_yi'], 4) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($index == 0)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                            <i class="bi bi-star-fill text-yellow-400"></i> Rekomendasi
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
    
    <!-- Script Tutup Dropdown -->
    <script>
        window.addEventListener('click', function(e) {
            const button = document.querySelector('button[onclick*="umurDropdown"]');
            const dropdown = document.getElementById('umurDropdown');
            if (button && dropdown && !button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
@endsection