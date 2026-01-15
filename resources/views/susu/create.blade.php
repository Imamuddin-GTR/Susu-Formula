@extends('layouts.dashboard')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('datasusu') }}" class="text-[#198754] hover:underline mb-2 inline-block text-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Susu
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Data Susu</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Form Input Data</h3>
            </div>
            
            <div class="p-6">
                <form action="{{ route('susu.store') }}" method="POST">
                    @csrf
                    
                    <!-- INPUT NOMOR ID (MANUAL) -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor ID</label>
                        <input type="text" name="nomor_id" placeholder="Contoh: A001" required value="{{ old('nomor_id') }}"
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('nomor_id') border-red-500 @enderror">
                        @error('nomor_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- INPUT MEREK -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Merek Susu Formula</label>
                        <input type="text" name="merek" placeholder="Contoh: SGM Eksplor 1+" required value="{{ old('merek') }}"
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('merek') border-red-500 @enderror">
                        @error('merek')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- INPUT UMUR -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Umur</label>
                        <select name="umur" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                            <option value="">-- Pilih Rentang Umur --</option>
                            {{-- <option value="0 - 6 Bulan" {{ old('umur') == '0 - 6 Bulan' ? 'selected' : '' }}>0 - 6 Bulan</option>
                            <option value="6 - 12 Bulan" {{ old('umur') == '6 - 12 Bulan' ? 'selected' : '' }}>6 - 12 Bulan</option> --}}
                            <option value="1 - 3 Tahun" {{ old('umur') == '1 - 3 Tahun' ? 'selected' : '' }}>1 - 3 Tahun</option>
                            {{-- <option value="1 - 5 Tahun" {{ old('umur') == '1 - 5 Tahun' ? 'selected' : '' }}>1 - 5 Tahun</option> --}}
                            <option value="3 - 5 Tahun" {{ old('umur') == '3 - 5 Tahun' ? 'selected' : '' }}>3 - 5 Tahun</option>
                            {{-- <option value="1 - 10 Tahun" {{ old('umur') == '1 - 10 Tahun' ? 'selected' : '' }}>1 - 10 Tahun</option> --}}
                        </select>
                        @error('umur')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="flex justify-end gap-3">
                        <button type="reset" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-all text-sm">
                            Reset
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-[#198754] hover:bg-[#146c43] text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection