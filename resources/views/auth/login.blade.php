@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex flex-col items-center justify-center p-4 bg-[#f0f9f4]">

        <div
            class="w-full max-w-5xl bg-white shadow-2xl rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-emerald-900/10">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">

                <div
                    class="hidden lg:relative lg:flex lg:flex-col lg:justify-center lg:items-center text-white p-12 bg-cover bg-center">


                    <div class="absolute inset-0 bg-gradient-to-br from-[#198754]/90 to-[#146c43]/80 z-0"></div>

                    <div class="relative z-10 text-center">
                        <div class="mb-6 bg-white/20 backdrop-blur-sm p-4 rounded-full inline-block">
                            <i class="bi bi-hospital text-5xl"></i>
                        </div>
                        <h2 class="text-3xl font-bold mb-4 drop-shadow-md">RS Budi Kemuliaan</h2>
                        <p class="text-lg font-light opacity-90">
                            Sistem Pendukung Keputusan Pemilihan Susu Formula Terbaik Bagi Balita.
                        </p>
                    </div>

                    <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                </div>

                <div class="p-8 md:p-12 lg:p-16 flex flex-col justify-center bg-white relative">

                    <div class="lg:hidden text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#e6f4ea] mb-4">
                            <i class="bi bi-hospital text-3xl text-[#198754]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#198754]">RS Budi Kemuliaan</h3>
                    </div>

                    <div class="text-center lg:text-left mb-10">
                        <div class="flex items-center justify-center mb-4 md:mb-6">
                            <img src="images/BG-RS.jpg" alt="" class="w-1/2" />
                        </div>

                        <h3 class="text-3xl font-medium text-gray-800">Welcome <span class="text-[#198754]">Back👋</span>
                        </h3>
                        <p class="text-gray-500 mt-2 text-sm md:text-base">Masukkan kredensial Anda untuk mengakses
                            dashboard.</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i
                                    class="bi bi-envelope text-gray-400 group-focus-within:text-[#198754] transition-colors"></i>
                            </div>
                            <input type="email" id="emailInput" name="email"
                                class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all duration-200 placeholder-gray-400 @error('email') border-red-500 @enderror"
                                placeholder="Masukkan Email Anda" required value="{{ old('email') }}">
                        </div>

                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-lock text-gray-400 group-focus-within:text-[#198754] transition-colors"></i>
                            </div>
                            <input type="password" id="passwordInput" name="password"
                                class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] transition-all duration-200 placeholder-gray-400"
                                placeholder="Masukkan Password" required>
                        </div>

                        <div class="flex flex-col sm:flex-row justify-between items-center space-y-3 sm:space-y-0">
                            <label class="flex items-center cursor-pointer group">
                                <input type="checkbox" id="rememberMe" name="remember"
                                    class="w-5 h-5 text-[#198754] border-gray-300 rounded focus:ring-[#198754] cursor-pointer transition-all">
                                <span class="ml-2 text-sm text-gray-500 group-hover:text-gray-700">Ingat Saya</span>
                            </label>
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-semibold text-[#198754] hover:text-[#146c43] hover:underline transition-all">Lupa
                                Password?</a>
                        </div>

                        <button type="submit"
                            class="w-full py-4 bg-gradient-to-r from-[#198754] to-[#146c43] text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 tracking-wide text-lg flex justify-center items-center gap-2">
                            MASUK SEKARANG <i class="bi bi-box-arrow-in-right"></i>
                        </button>
                    </form>
                    
                    {{-- <div class="mt-8 text-center">
                        <p class="text-sm text-gray-500">
                            Belum punya akun?
                            <a href="{{ url('/register') }}"
                                class="text-[#198754] font-bold hover:text-[#146c43] transition-colors hover:underline">Daftar
                                sebagai Member</a>
                        </p>
                    </div> --}}
                </div>

            </div>
        </div>

        <div class="pt-4 text-xs text-gray-400">
            &copy; {{ date('Y') }} Rumah Sakit Budi Kemuliaan. All rights reserved.
        </div>
    </div>
@endsection