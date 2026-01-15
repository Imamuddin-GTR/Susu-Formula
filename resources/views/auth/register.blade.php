@extends('layouts.dashboard')

@section('content')
    <div class="max-w-3xl mx-auto">
        <!-- Header Halaman -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Admin Baru</h1>
            <p class="text-gray-500 text-sm mt-1">Daftarkan pengguna baru sebagai administrator sistem.</p>
        </div>

        <!-- Notifikasi Error jika ada -->
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 flex items-center gap-3">
                <i class="bi bi-exclamation-circle-fill text-xl"></i>
                <span class="font-medium">Gagal menambahkan admin. Silakan cek inputan Anda.</span>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="bi bi-person-plus-fill text-[#198754]"></i> Form Registrasi Admin
                </h3>
            </div>
            
            <div class="p-6">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-6">
                        
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" placeholder="Masukkan Nama Lengkap" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}" required
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Group -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                <input type="password" name="password" placeholder="Minimal 8 karakter" required
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi Password" required
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                            </div>
                        </div>

                        <!-- Checkbox Persetujuan (Opsional untuk admin internal, tapi boleh dibiarkan) -->
                        <div class="flex items-center">
                            <input id="agree" type="checkbox" class="w-4 h-4 text-[#198754] border-gray-300 rounded focus:ring-[#198754]" required>
                            <label for="agree" class="ml-2 text-sm text-gray-500 cursor-pointer">
                                Pastikan data yang dimasukkan sudah benar.
                            </label>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                        <!-- Tombol Batal kembali ke Dashboard -->
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-all text-sm">
                            Batal
                        </a>
                        
                        <!-- Tombol Simpan -->
                        <button type="submit" class="px-6 py-2.5 bg-[#198754] hover:bg-[#146c43] text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                            <i class="bi bi-person-plus-fill mr-2"></i> Tambah Admin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection