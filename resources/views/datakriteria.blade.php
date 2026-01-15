@extends('layouts.dashboard')

@section('content')
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Kriteria</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola kriteria penilaian, bobot, dan atribut (Cost/Benefit).</p>
        </div>
        
        <a href="{{ route('kriteria.create') }}" class="inline-flex items-center px-4 py-2 bg-[#198754] text-white rounded-lg text-sm font-medium hover:bg-[#146c43] transition shadow-md hover:shadow-lg">
            <i class="bi bi-plus-lg mr-2"></i> Tambah Kriteria
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-[#198754] flex items-center gap-3">
            <i class="bi bi-check-circle-fill text-xl"></i>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabel -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <h2 class="font-bold text-gray-800 text-lg">Daftar Kriteria</h2>
            
            <form action="{{ route('datakriteria') }}" method="GET" class="relative hidden md:block">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kriteria..." class="pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#198754]/20 focus:border-[#198754] w-64" oninput="this.form.submit()">
                <i class="bi bi-search absolute left-3 top-2.5 text-gray-400"></i>
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-20">Kode</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Nama Kriteria</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Atribut</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Bobot</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kriteria as $item)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center justify-center w-10 h-8 rounded-md bg-gray-100 font-bold text-gray-700 text-sm border border-gray-200">
                                {{ $item->kode }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $item->nama }}
                        </td>
                        <td class="px-6 py-4">
                            @if($item->atribut == 'Benefit')
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                    <i class="bi bi-arrow-up-right me-1"></i> Benefit
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-orange-50 text-orange-700 border border-orange-100">
                                    <i class="bi bi-arrow-down-right me-1"></i> Cost
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-600">
                            {{ $item->bobot }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('kriteria.edit', $item->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kriteria {{ $item->nama }}?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                            Belum ada data kriteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100 bg-gray-50/30">
            {{ $kriteria->links() }}
        </div>
    </div>
@endsection