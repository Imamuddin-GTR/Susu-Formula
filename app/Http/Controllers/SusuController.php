<?php

namespace App\Http\Controllers;

use App\Models\Susu;
use App\Models\Kriteria; 
use App\Models\Nilai; 
use Illuminate\Http\Request;

class SusuController extends Controller
{
    // ==========================================
    // 1. HELPER: MENGAMBIL NILAI REAL DARI MODEL
    // ==========================================
    private function getNilaiReal($susu, $kodeKriteria)
    {
        switch ($kodeKriteria) {            
            case 'C1': return $susu->protein;
            case 'C2': return $susu->kalsium;
            case 'C3': return $susu->dha;
            case 'C4': return $susu->zat_besi;
            case 'C5': return $susu->serat;
            case 'C6': return $susu->harga;
            case 'C7': return $susu->gula;
            // C8 Lemak sudah dihapus
            default: return 0;
        }
    }

    // ==========================================
    // 2. LOGIKA KONVERSI (REAL -> SKOR 1-5)
    // ==========================================
    private function hitungSkor($kodeKriteria, $nilai)
    {
        $n = floatval($nilai);
        switch ($kodeKriteria) {
            // BENEFIT            
            case 'C1': if ($n > 6) return 5; if ($n == 6) return 4; if ($n == 5) return 3; if ($n == 4) return 2; return 1;
            case 'C2': if ($n > 240) return 5; if ($n >= 201) return 4; if ($n >= 161) return 3; if ($n >= 130) return 2; return 1;
            case 'C3': if ($n > 30) return 5; if ($n >= 21) return 4; if ($n >= 16) return 3; if ($n >= 10) return 2; return 1;
            case 'C4': if ($n > 1.9) return 5; if ($n >= 1.5) return 4; if ($n >= 1.0) return 3; if ($n >= 0.5) return 2; return 1;
            case 'C5': if ($n > 1.5) return 5; if ($n >= 1.1) return 4; if ($n >= 0.6) return 3; if ($n >= 0.1) return 2; return 1;
            // COST
            case 'C6': if ($n < 50000) return 5; if ($n <= 100000) return 4; if ($n <= 150000) return 3; if ($n <= 250000) return 2; return 1;
            case 'C7': if ($n == 0) return 5; if ($n <= 10) return 4; if ($n <= 15) return 3; if ($n <= 20) return 2; return 1;
            default: return 0;
        }
    }

    // ==========================================
    // 3. FUNGSI SIMPAN OTOMATIS KE DB
    // ==========================================
    private function simpanNilaiOtomatis($susu)
    {
        $kriterias = Kriteria::all();

        foreach ($kriterias as $k) {
            // Panggil Helper agar kodingan tidak panjang
            $nilaiReal = $this->getNilaiReal($susu, $k->kode);
            $skor = $this->hitungSkor($k->kode, $nilaiReal);

            // updateOrCreate mencegah data menumpuk/duplikat
            Nilai::updateOrCreate(
                ['susu_id' => $susu->id, 'kriteria_id' => $k->id],
                ['nilai' => $skor]
            );
        }
    }
    
    // ==========================================
    // 4. CRUD SUSU
    // ==========================================

    public function index(Request $request)
    {
        $query = Susu::query();

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('merek', 'like', '%' . $request->search . '%')
                  ->orWhere('nomor_id', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('umur') && $request->umur != '') {
            $query->where('umur', $request->umur);
        }

        // Natural Sort & Pagination
        $susu = $query->orderBy('umur', 'asc') 
                      ->orderByRaw('LENGTH(nomor_id) ASC')
                      ->orderBy('nomor_id', 'ASC')
                      ->paginate(10)
                      ->appends(['search' => $request->search, 'umur' => $request->umur]);

        return view('datasusu', compact('susu'));
    }

    public function create() { return view('susu.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_id' => 'required|string|unique:susus,nomor_id',
            'merek' => 'required', 'umur' => 'required',
        ]);

        $susu = Susu::create($request->all());
        $this->simpanNilaiOtomatis($susu); // Simpan skor

        return redirect()->route('datasusu')->with('success', 'Data Susu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $susu = Susu::findOrFail($id);
        return view('susu.edit', compact('susu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nomor_id' => 'required|string|unique:susus,nomor_id,' . $id,
            'merek' => 'required', 'umur' => 'required',
            'harga' => 'nullable|numeric',
        ]);

        $susu = Susu::findOrFail($id);
        $susu->update($request->all());
        $this->simpanNilaiOtomatis($susu); // Update skor otomatis

        return redirect()->route('datasusu')->with('success', 'Data & Skor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $susu = Susu::findOrFail($id);
        $susu->delete(); 
        return redirect()->route('datasusu')->with('success', 'Data berhasil dihapus!');
    }

    // ==========================================
    // DETAIL PRODUK
    // ==========================================
    public function show($id)
    {
        $susu = Susu::findOrFail($id);
        $kriteria = Kriteria::all(); 
        
        $nilaiOtomatis = [];
        foreach ($kriteria as $k) {
            // Panggil Helper lagi agar rapi
            $nilaiReal = $this->getNilaiReal($susu, $k->kode);
            $nilaiOtomatis[$k->id] = $this->hitungSkor($k->kode, $nilaiReal);
        }

        $nilaiAda = $nilaiOtomatis; // Compatibility

        return view('susu.show', compact('susu', 'kriteria', 'nilaiOtomatis', 'nilaiAda'));
    }

    public function updateNilai(Request $request, $id) { return redirect()->back(); }

    // ==========================================
    // KRITERIA CRUD
    // ==========================================
    public function kriteriaIndex(Request $request)
    {
        $kriteria = Kriteria::orderByRaw('LENGTH(kode) ASC')->orderBy('kode', 'ASC')->paginate(10);
        return view('datakriteria', compact('kriteria'));
    }

    public function kriteriaCreate() { return view('kriteria.create'); }
    
    public function kriteriaStore(Request $request) {
        $request->validate(['kode' => 'required|unique:kriterias,kode', 'nama' => 'required', 'atribut' => 'required', 'bobot' => 'required']);
        Kriteria::create($request->all());
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil ditambahkan!');
    }
    
    public function kriteriaEdit($id) {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }
    
    public function kriteriaUpdate(Request $request, $id) {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->update($request->all());
        return redirect()->route('kriteria.index')->with('success', 'Kriteria updated!');
    }
    
    public function kriteriaDestroy($id) {
        $kriteria = Kriteria::findOrFail($id);
        $kriteria->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria deleted!');
    }
}