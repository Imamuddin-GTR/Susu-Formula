@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-4 bg-[#f0f9f4]">
        <div class="w-full max-w-5xl bg-white shadow-2xl rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-emerald-900/10">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">

                <!-- BAGIAN KIRI: GAMBAR (Sama seperti Login) -->
                <div class="hidden lg:relative lg:flex lg:flex-col lg:justify-center lg:items-center text-white p-12 bg-cover bg-center"
                     style="background-image: url('{{ asset('images/BG-RS.jpg') }}');">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#198754]/90 to-[#146c43]/80 z-0"></div>
                    <div class="relative z-10 text-center">
                        <div class="mb-6 bg-white/20 backdrop-blur-sm p-4 rounded-full inline-block">
                            <i class="bi bi-shield-lock-fill text-5xl"></i>
                        </div>
                        <h2 class="text-3xl font-bold mb-4 drop-shadow-md">Lupa Password?</h2>
                        <p class="text-lg font-light opacity-90">
                            Jangan khawatir, masukkan email Anda untuk mereset password.
                        </p>
                    </div>
                </div>

                <!-- BAGIAN KANAN: FORM EMAIL -->
                <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center bg-white relative">
                    
                    <div class="text-center lg:text-left mb-10">
                        <h3 class="text-3xl font-bold text-gray-800">Reset Password</h3>
                        <p class="text-gray-500 mt-2">Langkah 1 dari 2: Verifikasi Email</p>
                    </div>

                    <form action="{{ route('password.email.verify') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Input Email -->
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-envelope text-gray-400 group-focus-within:text-[#198754] transition-colors"></i>
                            </div>
                            <input type="email" name="email" 
                                   class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all duration-200 placeholder-gray-400 @error('email') border-red-500 @enderror" 
                                   placeholder="Masukkan Email Terdaftar" required value="{{ old('email') }}">
                        </div>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <!-- Tombol Next -->
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-[#198754] to-[#146c43] text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 tracking-wide text-lg flex justify-center items-center gap-2">
                            NEXT <i class="bi bi-arrow-right-circle"></i>
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-500 hover:text-[#198754] transition-all">
                            <i class="bi bi-arrow-left mr-1"></i> Kembali ke Login
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection