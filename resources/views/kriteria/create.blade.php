@extends('layouts.dashboard')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('datakriteria') }}" class="text-[#198754] hover:underline mb-2 inline-block text-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Kriteria
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Kriteria Baru</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Form Input Kriteria</h3>
            </div>
            
            <div class="p-6">
                <form action="{{ route('kriteria.store') }}" method="POST">
                    @csrf
                    
                    <!-- KODE -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kode Kriteria</label>
                        <input type="text" name="kode" placeholder="Contoh: C1" required
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                    </div>

                    <!-- NAMA -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kriteria</label>
                        <input type="text" name="nama" placeholder="Contoh: Harga Susu" required
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <!-- ATRIBUT -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Atribut</label>
                            <select name="atribut" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                                <option value="Benefit">Benefit (Keuntungan)</option>
                                <option value="Cost">Cost (Biaya)</option>
                            </select>
                        </div>

                        <!-- BOBOT -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bobot</label>
                            <input type="number" step="0.01" name="bobot" placeholder="Contoh: 0.25" required
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                        </div>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="submit" class="px-6 py-2.5 bg-[#198754] hover:bg-[#146c43] text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                            Simpan Kriteria
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection