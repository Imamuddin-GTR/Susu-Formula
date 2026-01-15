@extends('layouts.dashboard')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <!-- PERBAIKAN: Menggunakan route('datasusu') agar sesuai dengan web.php -->
            <a href="{{ route('datasusu') }}" class="text-[#198754] hover:underline mb-2 inline-block text-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Data Susu
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Edit Data Susu</h1>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800">Form Edit Data</h3>
            </div>
            
            <div class="p-6">
                <!-- Pastikan action mengarah ke route update yang benar -->
                <form action="{{ route('susu.update', $susu->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- INPUT NOMOR ID (MANUAL - EDITABLE) -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor ID</label>
                        <input type="text" name="nomor_id" value="{{ old('nomor_id', $susu->nomor_id) }}" placeholder="Contoh: A001" required
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('nomor_id') border-red-500 @enderror">
                        @error('nomor_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- INPUT MEREK -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Merek Susu Formula</label>
                        <input type="text" name="merek" value="{{ old('merek', $susu->merek) }}" required
                            class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('merek') border-red-500 @enderror">
                        @error('merek')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- INPUT UMUR -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rentang Umur</label>
                        <select name="umur" required class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('umur') border-red-500 @enderror">
                            <option value="">-- Pilih Rentang Umur --</option>
                            @foreach(['1 - 3 Tahun', '3 - 5 Tahun'] as $opt)
                                <option value="{{ $opt }}" {{ old('umur', $susu->umur) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                        @error('umur')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TOMBOL UPDATE -->
                    <div class="flex justify-end gap-3">
                        <!-- PERBAIKAN: Mengganti route('susu') menjadi route('datasusu') -->
                        <a href="{{ route('datasusu') }}" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-all text-sm">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 bg-[#198754] hover:bg-[#146c43] text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                            Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection