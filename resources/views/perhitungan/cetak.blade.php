<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SPK MOORA</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        h1, h2, h3 { text-align: center; margin: 0; }
        .header { margin-bottom: 20px; border-bottom: 2px solid black; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }
        th, td { border: 1px solid black; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
        .text-left { text-align: left; }
        .badge { font-weight: bold; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>RUMAH SAKIT BUDI KEMULIAAN</h2>
        <p>Laporan Hasil Perhitungan Sistem Pendukung Keputusan (Metode MOORA)</p>
        <p><small>Tanggal Cetak: {{ now()->format('d F Y') }}</small></p>
    </div>

    <!-- Tombol Kembali (Hanya tampil di layar, hilang saat diprint) -->
    <div class="no-print" style="margin-bottom: 20px;">
        <a href="{{ route('perhitungan.index') }}" style="background: #ccc; padding: 5px 10px; text-decoration: none; border-radius: 5px; color: black;">&larr; Kembali</a>
    </div>

    <!-- 1. MATRIKS KEPUTUSAN -->
    <h3>1. Matriks Keputusan (X)</h3>
    <h4>Data awal yang diambil dari nilai kriteria setiap alternatif.</h4>
    <table>
        <thead>
            <tr>
                <th>Alternatif</th>
                @foreach($kriteria as $k)
                    <th>{{ $k->kode }} ({{ $k->atribut }})</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($susu as $s)
                <tr>
                    <td class="text-left">{{ $s->merek }}</td>
                    @foreach($kriteria as $k)
                        <td>{{ isset($matriksKeputusan[$s->id][$k->id]) ? $matriksKeputusan[$s->id][$k->id] : 0 }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 2. MATRIKS NORMALISASI -->
    <h3>2. Matriks Normalisasi (R)</h3>
    <h4>Hasil pembagian nilai kriteria dengan akar kuadrat jumlah kuadrat kolom.</h4>
    <table>
        <thead>
            <tr>
                <th>Alternatif</th>
                @foreach($kriteria as $k)
                    <th>{{ $k->kode }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($susu as $s)
                <tr>
                    <td class="text-left">{{ $s->merek }}</td>
                    @foreach($kriteria as $k)
                        <td>{{ number_format($matriksNormalisasi[$s->id][$k->id], 4) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 3. MATRIKS NORMALISASI TERBOBOT -->
    <h3>3. Matriks Normalisasi Terbobot</h3>
    <h4>Nilai normalisasi dikalikan dengan bobot kriteria masing-masing.</h4>
    <table>
        <thead>
            <tr>
                <th>Alternatif</th>
                @foreach($kriteria as $k)
                    <th>{{ $k->kode }} ({{ $k->bobot }})</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($susu as $s)
                <tr>
                    <td class="text-left">{{ $s->merek }}</td>
                    @foreach($kriteria as $k)
                        <td>{{ number_format($matriksTerbobot[$s->id][$k->id], 4) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 4. PERHITUNGAN NILAI OPTIMASI (BARU) -->
    <h3>4. Perhitungan Nilai Optimasi (Yi)</h3>
    <h4>Yi = Total Benefit (Max) - Total Cost (Min).</h4>
    <table>
        <thead>
            <tr>
                <th>Alternatif</th>
                <th>Total Benefit (Max)</th>
                <th>Total Cost (Min)</th>
                <th>Nilai Yi (Max - Min)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($susu as $s)
                <tr>
                    <td class="text-left">{{ $s->merek }}</td>
                    <td>{{ number_format($nilaiMax[$s->id] ?? 0, 4) }}</td>
                    <td>{{ number_format($nilaiMin[$s->id] ?? 0, 4) }}</td>
                    <td><strong>{{ number_format($nilaiYi[$s->id] ?? 0, 4) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- 5. HASIL AKHIR -->
    <h3>5. Hasil Akhir Perangkingan</h3>
    <table>
        <thead>
            <tr>
                <th width="50">Rank</th>
                <th>Alternatif</th>
                <th>Nilai Yi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasilAkhir as $index => $res)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $res['susu']->merek }}</td>
                    <td>{{ number_format($res['nilai_yi'], 4) }}</td>
                    <td>
                        @if($index == 0) <strong>REKOMENDASI UTAMA</strong> @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; width: 200px;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p><strong>Admin SPK</strong></p>
    </div>

</body>
</html>