@extends('layouts.dashboard')

@section('content')
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <!-- Tombol Kembali ke Pemilihan -->
            <a href="{{ route('perbandingan.index') }}" class="text-[#198754] hover:underline mb-2 inline-block text-sm">
                <i class="bi bi-arrow-left"></i> Kembali Pilih Produk
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Hasil Perbandingan Produk</h1>
            <p class="text-gray-500 text-sm mt-1">Berikut adalah hasil analisis MOORA untuk <strong>{{ count($susu) }} produk</strong> yang Anda pilih.</p>
        </div>
        
        <!-- TOMBOL UNDUH PDF (BARU) -->
        <!-- Mengambil ID semua susu yang sedang dibandingkan -->
        @php
            $ids = $susu->pluck('id')->implode(',');
        @endphp
        <a href="{{ route('perbandingan.cetak', ['ids' => $ids]) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition shadow-md">
            <i class="bi bi-printer-fill mr-2"></i> Unduh PDF Hasil Perhitungan
        </a>
    </div>

    <!-- HASIL PERANGKINGAN (Utama) -->
    <div class="bg-white rounded-2xl shadow-lg border border-emerald-100 overflow-hidden mb-12 animate-fade-in-up">
        <div class="p-6 border-b border-emerald-100 bg-emerald-50/50 flex justify-between items-center">
            <h3 class="font-bold text-emerald-800 flex items-center gap-2 text-lg">
                <i class="bi bi-trophy-fill text-yellow-500"></i> Rekomendasi Terbaik
            </h3>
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
                        <tr class="hover:bg-emerald-50/30 transition-colors {{ $index == 0 ? 'bg-yellow-50/40 border-l-4 border-l-yellow-400' : '' }}">
                            <td class="px-6 py-4 text-center">
                                @if($index == 0)
                                    <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-700 font-bold flex items-center justify-center mx-auto shadow-sm ring-4 ring-yellow-50 text-lg">1</div>
                                @elseif($index == 1)
                                    <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 font-bold flex items-center justify-center mx-auto ring-1 ring-gray-200">2</div>
                                @else
                                    <span class="font-semibold text-gray-500">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-white border border-gray-200 flex items-center justify-center text-emerald-600 font-bold text-sm shadow-sm">
                                        {{ substr($res['susu']->merek, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="block font-bold text-gray-800 text-lg">{{ $res['susu']->merek }}</span>
                                        <div class="flex items-center gap-2 text-xs text-gray-500 mt-1">
                                            <span class="bg-gray-100 px-2 py-0.5 rounded">{{ $res['susu']->nomor_id }}</span>
                                            <span>{{ $res['susu']->umur }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="font-mono font-bold text-emerald-600 text-lg">
                                    {{ number_format($res['nilai_yi'], 4) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($index == 0)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 shadow-sm">
                                        <i class="bi bi-check-circle-fill"></i> Pilihan Terbaik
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

    <!-- DETAIL PERHITUNGAN LENGKAP (Accordion) -->
    <details class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8 group" open>
        <summary class="p-6 cursor-pointer hover:bg-gray-50 flex justify-between items-center font-bold text-gray-700 list-none select-none">
            <span class="flex items-center gap-2"><i class="bi bi-table"></i> Lihat Detail Matriks Perhitungan</span>
            <i class="bi bi-chevron-down transform group-open:rotate-180 transition-transform"></i>
        </summary>
        
        <div class="p-6 border-t border-gray-100 bg-gray-50/30 space-y-10">
            
            <!-- 1. Matriks Keputusan (X) -->
            <div>
                <h4 class="font-bold text-gray-800 mb-2 text-sm uppercase tracking-wide">1. Matriks Keputusan (X)</h4>
                <p class="text-xs text-gray-500 mb-3">Data awal yang diambil dari nilai kriteria setiap alternatif.</p>
                <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-200">Alternatif</th>
                                @foreach($kriteria as $k)
                                    <th class="px-4 py-3 text-center border-b border-gray-200">
                                        {{ $k->kode }} <br>
                                        <span class="text-[10px] font-normal text-gray-400 capitalize">{{ $k->nama }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($susu as $s)
                                <tr>
                                    <td class="px-4 py-2 font-medium border-b border-gray-100">{{ $s->merek }}</td>
                                    @foreach($kriteria as $k)
                                        <td class="px-4 py-2 text-center text-gray-500 font-mono border-b border-gray-100">
                                            {{ isset($matriksKeputusan[$s->id][$k->id]) ? $matriksKeputusan[$s->id][$k->id] : 0 }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 2. Matriks Normalisasi (R) -->
            <div>
                <h4 class="font-bold text-gray-800 mb-2 text-sm uppercase tracking-wide">2. Matriks Normalisasi (R)</h4>
                <p class="text-xs text-gray-500 mb-3">Hasil pembagian nilai kriteria dengan akar kuadrat jumlah kuadrat kolom.</p>
                <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-200">Alternatif</th>
                                @foreach($kriteria as $k)
                                    <th class="px-4 py-3 text-center border-b border-gray-200">{{ $k->kode }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($susu as $s)
                                <tr>
                                    <td class="px-4 py-2 font-medium border-b border-gray-100">{{ $s->merek }}</td>
                                    @foreach($kriteria as $k)
                                        <td class="px-4 py-2 text-center text-gray-500 font-mono border-b border-gray-100">
                                            {{ number_format($matriksNormalisasi[$s->id][$k->id], 4) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 3. Matriks Normalisasi Terbobot -->
            <div>
                <h4 class="font-bold text-gray-800 mb-2 text-sm uppercase tracking-wide">3. Matriks Normalisasi Terbobot</h4>
                <p class="text-xs text-gray-500 mb-3">Nilai normalisasi dikalikan dengan bobot kriteria masing-masing.</p>
                <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-200">Alternatif</th>
                                @foreach($kriteria as $k)
                                    <th class="px-4 py-3 text-center border-b border-gray-200">
                                        {{ $k->kode }} <br>
                                        <span class="text-[10px] text-gray-400">({{ $k->bobot }})</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($susu as $s)
                                <tr>
                                    <td class="px-4 py-2 font-medium border-b border-gray-100">{{ $s->merek }}</td>
                                    @foreach($kriteria as $k)
                                        <td class="px-4 py-2 text-center text-gray-500 font-mono border-b border-gray-100">
                                            {{ number_format($matriksTerbobot[$s->id][$k->id], 4) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. Perhitungan Nilai Optimasi (Yi) -->
            <div>
                <h4 class="font-bold text-gray-800 mb-2 text-sm uppercase tracking-wide">4. Perhitungan Nilai Optimasi (Yi)</h4>
                <p class="text-xs text-gray-500 mb-3">Yi = Total Benefit (Max) - Total Cost (Min).</p>
                <div class="overflow-x-auto bg-white rounded-xl border border-gray-200 shadow-sm">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase">
                            <tr>
                                <th class="px-4 py-3 border-b border-gray-200">Alternatif</th>
                                <th class="px-4 py-3 text-center text-blue-600 border-b border-gray-200">Max (Benefit)</th>
                                <th class="px-4 py-3 text-center text-orange-600 border-b border-gray-200">Min (Cost)</th>
                                <th class="px-4 py-3 text-center text-emerald-600 border-b border-gray-200">Yi (Max-Min)</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @foreach($susu as $s)
                                <tr>
                                    <td class="px-4 py-2 font-medium border-b border-gray-100">{{ $s->merek }}</td>
                                    <td class="px-4 py-2 text-center font-mono border-b border-gray-100">{{ number_format($nilaiMax[$s->id], 4) }}</td>
                                    <td class="px-4 py-2 text-center font-mono border-b border-gray-100">{{ number_format($nilaiMin[$s->id], 4) }}</td>
                                    <td class="px-4 py-2 text-center font-mono font-bold text-emerald-600 bg-emerald-50/30 border-b border-gray-100">{{ number_format($nilaiYi[$s->id], 4) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </details>
@endsection