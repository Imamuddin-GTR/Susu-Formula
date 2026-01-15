@extends('layouts.dashboard')

@section('content')
    {{-- 
        CATATAN PENGEMBANG:
        Logika "Check-in Online" ini idealnya diletakkan di Middleware (contoh: App\Http\Middleware\ActivityUser).
        Namun untuk kemudahan implementasi Skripsi tanpa mengubah banyak file sistem, diletakkan di sini aman.
    --}}
    @php
        if(Auth::check()){
            \Illuminate\Support\Facades\Cache::put('user-is-online-' . Auth::id(), true, now()->addMinutes(5));
        }
    @endphp

    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Overview</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang kembali di Sistem Pendukung Keputusan pemilihan Susu Formula bagi Balita.</p>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

        <!-- CARD 1: DATA SUSU BALITA -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                <i class="bi bi-box2-heart-fill"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Data Susu Balita</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ \App\Models\Susu::count() }}</h3>
            </div>
        </div>

        <!-- CARD 2: DATA KRITERIA -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-[#198754]">
                <i class="bi bi-list-check text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Data Kriteria</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ \App\Models\Kriteria::count() }}</h3>
            </div>
        </div>

        <!-- CARD 3: DATA HASIL -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-500">
                <i class="bi bi-file-earmark-spreadsheet-fill text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Data Hasil</p>
                <h3 class="text-2xl font-bold text-gray-800">Completed</h3>
            </div>
        </div>

        <!-- CARD 4: ADMIN USER -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600">
                <i class="bi bi-person-badge-fill text-xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Admin User</p>
                <h3 class="text-2xl font-bold text-gray-800">{{ \App\Models\User::count() }}</h3>
            </div>
        </div>
    </div>

    <!-- TABLE USER -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h2 class="font-bold text-gray-800 text-lg">Data Pengguna Terdaftar</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama User</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Bergabung</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if(isset($users))
                        @forelse($users as $index => $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-xs font-bold text-[#198754] uppercase border border-emerald-200">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <span class="font-medium text-gray-800">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                {{-- LOGIKA LANGSUNG DI VIEW (INLINE) --}}
                                @if(\Illuminate\Support\Facades\Cache::has('user-is-online-' . $user->id))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                                        <span class="relative flex h-2 w-2">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                        Online
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-gray-50 text-gray-500 border border-gray-200">
                                        <span class="h-2 w-2 rounded-full bg-gray-400"></span>
                                        Offline
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Belum ada user lain.
                            </td>
                        </tr>
                        @endforelse
                    @else
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-red-500 bg-red-50">
                                <strong>Peringatan:</strong> Variabel users tidak ditemukan.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection