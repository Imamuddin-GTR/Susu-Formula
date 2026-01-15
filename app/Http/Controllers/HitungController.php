<?php

namespace App\Http\Controllers;

use App\Models\Susu;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class HitungController extends Controller
{
    // 1. LOGIKA KONVERSI (SAMA DENGAN SUSU CONTROLLER)
    private function konversiNilai($kodeKriteria, $nilai)
    {
        $n = floatval($nilai);

        switch ($kodeKriteria) {            
            case 'C1': // Protein
                if ($n >= 6) return 5; if ($n == 6) return 4; if ($n == 5) return 3; if ($n == 4) return 2; return 1;
            case 'C2': // Kalsium
                if ($n > 240) return 5; if ($n >= 201) return 4; if ($n >= 161) return 3; if ($n >= 130) return 2; return 1;
            case 'C3': // DHA
                if ($n > 30) return 5; if ($n >= 21) return 4; if ($n >= 16) return 3; if ($n >= 10) return 2; return 1;
            case 'C4': // Zat Besi
                if ($n > 1.9) return 5; if ($n >= 1.5) return 4; if ($n >= 1.0) return 3; if ($n >= 0.5) return 2; return 1;
            case 'C5': // Serat
                if ($n > 1.5) return 5; if ($n >= 1.1) return 4; if ($n >= 0.6) return 3; if ($n >= 0.1) return 2; return 1;
            
            // COST
            case 'C6': // Harga
                if ($n <= 0) return 1; // Harga 0 atau minus dianggap error/mahal
                if ($n < 50000) return 5; if ($n <= 100000) return 4; if ($n <= 150000) return 3; if ($n <= 250000) return 2; return 1;
            case 'C7': // Gula
                if ($n == 0) return 5; if ($n <= 10) return 4; if ($n <= 15) return 3; if ($n <= 20) return 2; return 1;
            
            default: return 0;
        }
    }

    // 2. LOGIKA MOORA (MENGGUNAKAN DATA REAL DARI TABEL SUSU)
    private function hitungMoora($selectedIds = null, $filterUmur = null)
    {
        $query = Susu::query();

        if ($selectedIds) {
            $query->whereIn('id', $selectedIds);
        }
        if ($filterUmur) {
            $query->where('umur', $filterUmur);
        }

        $susu = $query->orderBy('umur', 'asc')
                      ->orderByRaw('LENGTH(nomor_id) ASC')
                      ->orderBy('nomor_id', 'ASC')
                      ->get();
        
        $kriteria = Kriteria::orderByRaw('LENGTH(kode) ASC')->orderBy('kode', 'ASC')->get();

        $matriksKeputusan = [];
        $matriksNormalisasi = [];
        $matriksTerbobot = [];
        $nilaiMax = []; $nilaiMin = []; $nilaiYi = [];
        $hasilAkhir = [];

        if ($susu->isNotEmpty() && $kriteria->isNotEmpty()) {
            
            // A. MATRIKS KEPUTUSAN (AMBIL DATA REAL -> KONVERSI)
            foreach ($susu as $s) {
                foreach ($kriteria as $k) {
                    $nilaiReal = 0;
                    
                    // Mapping Data Real
                    switch ($k->kode) {                        
                        case 'C1': $nilaiReal = $s->protein; break;
                        case 'C2': $nilaiReal = $s->kalsium; break;
                        case 'C3': $nilaiReal = $s->dha; break;
                        case 'C4': $nilaiReal = $s->zat_besi; break;
                        case 'C5': $nilaiReal = $s->serat; break;
                        case 'C6': $nilaiReal = $s->harga; break;
                        case 'C7': $nilaiReal = $s->gula; break;
                        // C8 Dihapus
                    }
                    
                    // Simpan Skor (1-5) ke Matriks
                    $matriksKeputusan[$s->id][$k->id] = $this->konversiNilai($k->kode, $nilaiReal);
                }
            }

            // B. PEMBAGI
            $pembagi = [];
            foreach ($kriteria as $k) {
                $sumKuadrat = 0;
                foreach ($susu as $s) {
                    $val = $matriksKeputusan[$s->id][$k->id];
                    $sumKuadrat += pow($val, 2);
                }
                $pembagi[$k->id] = sqrt($sumKuadrat);
            }

            // C. NORMALISASI
            foreach ($susu as $s) {
                foreach ($kriteria as $k) {
                    $val = $matriksKeputusan[$s->id][$k->id];
                    $div = $pembagi[$k->id] == 0 ? 1 : $pembagi[$k->id];
                    $matriksNormalisasi[$s->id][$k->id] = $val / $div;
                }
            }

            // D. TERBOBOT
            foreach ($susu as $s) {
                foreach ($kriteria as $k) {
                    $matriksTerbobot[$s->id][$k->id] = $matriksNormalisasi[$s->id][$k->id] * $k->bobot;
                }
            }

            // E. OPTIMASI (Y)
            foreach ($susu as $s) {
                $benefit = 0; $cost = 0;
                foreach ($kriteria as $k) {
                    $val = $matriksTerbobot[$s->id][$k->id];
                    if ($k->atribut == 'Benefit') $benefit += $val;
                    else $cost += $val;
                }
                $nilaiMax[$s->id] = $benefit;
                $nilaiMin[$s->id] = $cost;
                $nilaiYi[$s->id] = $benefit - $cost;
            }

            // F. RANGKING
            foreach ($susu as $s) {
                $hasilAkhir[] = [
                    'susu' => $s,
                    'nilai_yi' => $nilaiYi[$s->id] ?? 0
                ];
            }
            usort($hasilAkhir, function ($a, $b) {
                return $b['nilai_yi'] <=> $a['nilai_yi'];
            });
        }

        return compact('susu', 'kriteria', 'matriksKeputusan', 'matriksNormalisasi', 'matriksTerbobot', 'nilaiMax', 'nilaiMin', 'nilaiYi', 'hasilAkhir');
    }

    // METHOD PUBLIC UNTUK ROUTE
    public function index(Request $request) {
        $filterUmur = $request->query('umur');
        $data = $this->hitungMoora(null, $filterUmur); 
        return view('perhitunganmoora', $data); 
    }

    public function cetak(Request $request) {
        $filterUmur = $request->query('umur');
        $data = $this->hitungMoora(null, $filterUmur);
        return view('perhitungan.cetak', $data);
    }

    public function bandingIndex(Request $request) {
        $query = Susu::query();
        if ($request->has('umur') && $request->umur != '') {
            $query->where('umur', $request->umur);
        }
        $susu = $query->orderBy('umur', 'asc')->orderByRaw('LENGTH(nomor_id) ASC')->orderBy('nomor_id', 'ASC')->get();
        return view('perbandingan.index', compact('susu'));
    }

    public function bandingProses(Request $request) {
        $request->validate(['susu_ids' => 'required|array|min:2']);
        $data = $this->hitungMoora($request->susu_ids, null);
        return view('perbandingan.result', $data);
    }

    public function bandingCetak(Request $request) {
        $ids = $request->query('ids') ? explode(',', $request->query('ids')) : null;
        if (!$ids) return redirect()->route('perbandingan.index');
        $data = $this->hitungMoora($ids, null);
        return view('perhitungan.cetak', $data);
    }
}