@extends('layouts.dashboard')

@section('content')
    <!-- Header Halaman -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan Profil</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola informasi akun dan keamanan Anda.</p>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if (session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-[#198754] flex items-center gap-3">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 flex items-center gap-3">
            <i class="bi bi-exclamation-circle-fill text-xl"></i>
            <span class="font-medium">Terdapat kesalahan. Silakan cek kembali inputan Anda.</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- KOLOM KIRI: KARTU PROFIL -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center sticky top-24">
                
                <!-- Avatar -->
                <div class="w-28 h-28 mx-auto bg-emerald-50 rounded-full flex items-center justify-center text-4xl font-bold text-[#198754] mb-4 border-4 border-white shadow-lg uppercase">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>

                <h2 class="text-xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
                <p class="text-gray-500 text-sm mb-4">{{ Auth::user()->email }}</p>
                
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-[#198754] text-xs font-semibold">
                    Administrator
                </div>

                <div class="mt-8 border-t border-gray-100 pt-6 text-left">
                    <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Detail Akun</h4>
                    <div class="mb-3">
                        <span class="block text-xs text-gray-400">Bergabung Sejak</span>
                        <span class="text-sm font-medium text-gray-700">
                            {{ Auth::user()->created_at ? Auth::user()->created_at->format('d F Y') : '-' }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-xs text-gray-400">Status</span>
                        <span class="text-sm font-medium text-emerald-600 flex items-center gap-1">
                            <i class="bi bi-check-circle-fill"></i> Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: FORM EDIT -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- CARD 1: UPDATE INFORMASI DASAR -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="bi bi-person-lines-fill text-[#198754]"></i> Informasi Dasar
                    </h3>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('profile.update') }}" method="POST"> 
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" 
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" 
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-[#198754] hover:bg-[#146c43] text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CARD 2: GANTI PASSWORD -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="bi bi-shield-lock-fill text-[#198754]"></i> Ganti Password
                    </h3>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                            <input type="password" name="current_password" 
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('current_password') border-red-500 @enderror">
                            @error('current_password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="password" 
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" 
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all">
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- CARD 3: HAPUS AKUN (DANGER ZONE) -->
            <div class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
                <div class="p-6 border-b border-red-100 bg-red-50/50">
                    <h3 class="font-bold text-red-600 flex items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill"></i> Hapus Akun
                    </h3>
                </div>
                
                <div class="p-6">
                    <p class="text-sm text-gray-600 mb-4">
                        Tindakan ini tidak dapat dibatalkan. Setelah akun dihapus, semua data dan akses Anda akan hilang secara permanen.
                    </p>

                    <form action="{{ route('profile.destroy') }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Masukkan Password untuk Konfirmasi</label>
                            <input type="password" name="delete_password" placeholder="Password Anda"
                                class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all @error('delete_password') border-red-500 @enderror">
                            @error('delete_password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus akun ini secara permanen?')" 
                                class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all text-sm">
                                Hapus Akun Saya
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection