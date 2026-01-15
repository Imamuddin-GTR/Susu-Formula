@extends('layouts.app')

@section('content')
    {{-- LOGIKA WAKTU REAL-TIME --}}
    @php
        // Set timezone ke Indonesia Barat (WIB) agar akurat
        date_default_timezone_set('Asia/Jakarta');
        $hour = date('H');
        $greeting = '';
        $icon = '';
        $iconColor = '';

        if ($hour >= 3 && $hour < 11) {
            $greeting = 'Selamat Pagi';
            $icon = 'bi-brightness-alt-high-fill'; // Matahari Pagi
            $iconColor = 'text-yellow-400';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat Siang';
            $icon = 'bi-sun-fill'; // Matahari Terik
            $iconColor = 'text-orange-400';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
            $icon = 'bi-sunset-fill'; // Matahari Terbenam
            $iconColor = 'text-orange-500';
        } else {
            $greeting = 'Selamat Malam';
            $icon = 'bi-moon-stars-fill'; // Bulan & Bintang
            $iconColor = 'text-blue-600'; // Warna bulan agak kebiruan/gelap
        }
    @endphp

    <div class="relative min-h-[calc(100vh-64px)] w-full bg-cover bg-center bg-fixed bg-no-repeat flex items-center justify-center"
        style="background-image: url('https://budikemuliaan.org/public/assets/front/images/lkbk.jpg');">

        <div class="absolute inset-0 bg-[#f0f9f4]/60 z-0"></div>

        <div class="relative z-10 text-center px-4 py-20">
            <div class="mb-4 h-20"></div>

            <h1 class="text-5xl md:text-6xl font-bold text-[#198754] mb-6 drop-shadow-[3px_3px_4px_rgba(255,255,255,0.8)] flex items-center justify-center gap-3">
                <!-- Ucapan Dinamis -->
                <span>{{ $greeting }}!</span>
                
                <!-- Ikon Dinamis -->
                <i class="bi {{ $icon }} {{ $iconColor }}"></i>
            </h1>

            <div class="flex justify-center">
                <div class="max-w-3xl">
                    <p class="text-xl md:text-2xl text-white font-medium mb-12 drop-shadow-[3px_3px_4px_rgba(0,0,0,0.9)]">
                        <strong>Sistem Pendukung Keputusan untuk pemilihan susu formula terbaik
                            bagi balita di Rumah Sakit Budi Kemuliaan</strong>.
                    </p>
                </div>
            </div>

            <a href="{{ url('/login') }}"
                class="inline-flex items-center justify-center px-10 py-4 text-lg font-bold text-[#198754] bg-white border-2 border-[#198754] rounded-full shadow-sm hover:bg-[#198754] hover:text-white hover:-translate-y-1 hover:shadow-[0_5px_15px_rgba(25,135,84,0.4)] transition-all duration-300">
                Mulai Sekarang <i class="bi bi-arrow-right-circle-fill ml-2"></i>
            </a>
        </div>
    </div>
@endsection