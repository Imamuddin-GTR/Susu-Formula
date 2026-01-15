@extends('layouts.dashboard')

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <a href="{{ route('datasusu') }}" class="text-[#198754] hover:underline mb-2 inline-block text-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Susu
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Detail Produk</h1>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('datakriteria') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-50 transition shadow-sm">
                <i class="bi bi-gear-fill mr-2"></i> Atur Kriteria
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-[#198754] flex items-center gap-3 animate-fade-in-down">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: INFORMASI DASAR (PERMANEN / READ-ONLY) -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">Informasi Dasar</h3>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-emerald-50 flex items-center justify-center text-[#198754] text-2xl font-bold border-4 border-emerald-100">
                            {{ substr($susu->merek, 0, 1) }}
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block uppercase tracking-wide">Merek Produk</span>
                            <span class="font-bold text-gray-800 text-lg leading-tight">{{ $susu->merek }}</span>
                        </div>
                    </div>

                    <div class="border-t border-gray-50 pt-4">
                        <div class="space-y-4">
                            <div>
                                <span class="text-xs text-gray-400 block mb-1">Nomor ID</span>
                                <span class="font-mono text-gray-700 bg-gray-100 px-2 py-1 rounded text-sm font-bold">{{ $susu->nomor_id }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block mb-1">Peruntukan Umur</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100">
                                    <i class="bi bi-person-check-fill mr-1"></i> {{ $susu->umur }}
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-50 pt-4 text-xs text-gray-400">
                        Diupdate: {{ $susu->updated_at->format('d M Y, H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: RINCIAN KOMPOSISI & HARGA -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- BAGIAN 1: DATA REAL (KOMPOSISI & HARGA) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i class="bi bi-clipboard-data text-[#198754]"></i> Rincian Komposisi & Harga
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Data real kandungan nutrisi dan harga pasar.</p>
                    </div>
                    <!-- Tombol Edit Komposisi -->
                    <button onclick="document.getElementById('editCompositionModal').classList.remove('hidden')" 
                        class="inline-flex items-center px-4 py-2 bg-[#198754] text-white rounded-lg text-sm font-medium hover:bg-[#146c43] transition shadow-md">
                        <i class="bi bi-pencil-square mr-2"></i> Edit Data
                    </button>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        <!-- URUTAN BARU: Protein, Kalsium, DHA, Zat Besi, Serat, Harga, Gula -->
                        
                        <!-- 1. Protein -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Protein</span>
                            <span class="font-bold text-gray-800">{{ $susu->protein ?? '-' }}</span>
                        </div>

                        <!-- 2. Kalsium -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Kalsium</span>
                            <span class="font-bold text-gray-800">{{ $susu->kalsium ?? '-' }}</span>
                        </div>

                        <!-- 3. DHA -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">DHA</span>
                            <span class="font-bold text-gray-800">{{ $susu->dha ?? '-' }}</span>
                        </div>

                        <!-- 4. Zat Besi -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Zat Besi</span>
                            <span class="font-bold text-gray-800">{{ $susu->zat_besi ?? '-' }}</span>
                        </div>

                        <!-- 5. Serat -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Serat</span>
                            <span class="font-bold text-gray-800">{{ $susu->serat ?? '-' }}</span>
                        </div>

                        <!-- 6. Harga -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Harga</span>
                            <span class="font-bold text-emerald-600">Rp {{ number_format($susu->harga ?? 0, 0, ',', '.') }}</span>
                        </div>

                        <!-- 7. Gula -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-emerald-100 bg-gray-50/50">
                            <span class="text-sm text-gray-500">Gula</span>
                            <span class="font-bold text-gray-800">{{ $susu->gula ?? '-' }}</span>
                        </div>

                        <!-- LEMAK SUDAH DIHAPUS -->

                    </div>
                </div>
            </div>

            <!-- BAGIAN 2: SKOR PENILAIAN OTOMATIS -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i class="bi bi-star-half text-orange-500"></i> Skor Penilaian MOORA (Otomatis)
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Skor 1-5 yang dihasilkan otomatis dari data di atas.</p>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($kriteria as $k)
                        @php $score = $nilaiOtomatis[$k->id] ?? 0; @endphp
                        <div class="flex items-center gap-3 p-3 rounded-xl border {{ $score > 4 ? 'border-emerald-200 bg-emerald-50' : 'border-gray-100 bg-white' }}">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm {{ $score > 4 ? 'bg-emerald-100 text-emerald-600' : 'bg-gray-100 text-gray-500' }}">
                                {{ $score }}
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 block">{{ $k->kode }}</span>
                                <span class="text-xs font-bold text-gray-700">{{ $k->nama }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT KOMPOSISI & HARGA -->
    <div id="editCompositionModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 transition-opacity bg-gray-900/60 backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('editCompositionModal').classList.add('hidden')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="relative z-10 inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-2xl w-full">
                <!-- Form Update Komposisi -->
                <form action="{{ route('susu.update', $susu->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- HIDDEN FIELDS: Agar validasi controller 'required' untuk info dasar tetap lolos -->
                    <input type="hidden" name="nomor_id" value="{{ $susu->nomor_id }}">
                    <input type="hidden" name="merek" value="{{ $susu->merek }}">
                    <input type="hidden" name="umur" value="{{ $susu->umur }}">

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">Edit Komposisi & Harga</h3>
                                <p class="text-sm text-gray-500">Masukkan nilai real sesuai kemasan produk.</p>
                            </div>
                            <button type="button" onclick="document.getElementById('editCompositionModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><i class="bi bi-x-lg text-xl"></i></button>
                        </div>

                        <!-- URUTAN INPUT DISESUAIKAN -->
                        <div class="grid grid-cols-2 gap-4 max-h-[60vh] overflow-y-auto pr-2">
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Protein</label>
                                <input type="text" name="protein" value="{{ $susu->protein }}" placeholder="5g" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Kalsium</label>
                                <input type="text" name="kalsium" value="{{ $susu->kalsium }}" placeholder="200mg" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">DHA</label>
                                <input type="text" name="dha" value="{{ $susu->dha }}" placeholder="10mg" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Zat Besi</label>
                                <input type="text" name="zat_besi" value="{{ $susu->zat_besi }}" placeholder="3mg" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Serat</label>
                                <input type="text" name="serat" value="{{ $susu->serat }}" placeholder="2g" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Harga (Rp)</label>
                                <input type="number" name="harga" value="{{ $susu->harga }}" placeholder="Contoh: 150000" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <div class="col-span-2">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Gula</label>
                                <input type="text" name="gula" value="{{ $susu->gula }}" placeholder="5g" class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754]">
                            </div>

                            <!-- LEMAK DIHAPUS DARI INPUT -->
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex justify-end gap-3 border-t border-gray-100">
                        <button type="button" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm font-medium" onclick="document.getElementById('editCompositionModal').classList.add('hidden')">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-[#198754] text-white rounded-lg hover:bg-[#146c43] text-sm font-medium shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection