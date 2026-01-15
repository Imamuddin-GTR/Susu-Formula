@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-4 bg-[#f0f9f4]">
        <div class="w-full max-w-5xl bg-white shadow-2xl rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-emerald-900/10">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">

                <!-- BAGIAN KIRI -->
                <div class="hidden lg:relative lg:flex lg:flex-col lg:justify-center lg:items-center text-white p-12 bg-cover bg-center"
                     style="background-image: url('{{ asset('images/BG-RS.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#198754]/90 to-[#146c43]/80 z-0"></div>
                    <div class="relative z-10 text-center">
                        <div class="mb-6 bg-white/20 backdrop-blur-sm p-4 rounded-full inline-block">
                            <i class="bi bi-key-fill text-5xl"></i>
                        </div>
                        <h2 class="text-3xl font-bold mb-4 drop-shadow-md">Buat Password Baru</h2>
                        <p class="text-lg font-light opacity-90">
                            Pastikan password baru Anda kuat dan mudah diingat.
                        </p>
                    </div>
                </div>

                <!-- BAGIAN KANAN: FORM PASSWORD -->
                <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center bg-white relative">
                    
                    <div class="text-center lg:text-left mb-10">
                        <h3 class="text-3xl font-bold text-gray-800">Password Baru</h3>
                        <p class="text-gray-500 mt-2">Langkah 2 dari 2: Update Kredensial untuk <strong>{{ session('reset_email') }}</strong></p>
                    </div>

                    <form action="{{ route('password.update.custom') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Password Baru -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-lock text-gray-400 group-focus-within:text-[#198754] transition-colors"></i>
                            </div>
                            <input type="password" name="password" 
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all duration-200 placeholder-gray-400 @error('password') border-red-500 @enderror" 
                                   placeholder="Password Baru (Min 8 Karakter)" required>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <!-- Konfirmasi Password -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-shield-check text-gray-400 group-focus-within:text-[#198754] transition-colors"></i>
                            </div>
                            <input type="password" name="password_confirmation" 
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all duration-200 placeholder-gray-400" 
                                   placeholder="Ulangi Password Baru" required>
                        </div>

                        <!-- Tombol Simpan -->
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-[#198754] to-[#146c43] text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 tracking-wide text-lg flex justify-center items-center gap-2">
                            SIMPAN PASSWORD BARU <i class="bi bi-check-circle"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection