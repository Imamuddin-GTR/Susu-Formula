@extends('layouts.dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Perbandingan Produk</h1>
        <p class="text-gray-500 text-sm mt-1">Pilih minimal 2 produk susu formula untuk dibandingkan secara spesifik menggunakan perhitungan MOORA.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 flex items-center gap-3">
            <i class="bi bi-exclamation-circle-fill text-xl"></i>
            <span class="font-medium">{{ $errors->first() }}</span>
        </div>
    @endif

    <form action="{{ route('perbandingan.proses') }}" method="POST">
        @csrf
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Pilih Produk Susu</h3>
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-[#198754] text-white rounded-lg text-sm font-bold hover:bg-[#146c43] transition shadow-md hover:shadow-lg">
                    Mulai Hitung <i class="bi bi-calculator-fill ml-2"></i>
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 w-16 text-center bg-gray-50/50">
                                <input type="checkbox" id="checkAll" class="w-4 h-4 rounded border-gray-300 text-[#198754] focus:ring-[#198754] cursor-pointer">
                            </th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider w-24">ID</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Merek Susu</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Umur</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($susu as $s)
                            <!-- Klik baris untuk mencentang -->
                            <tr class="hover:bg-emerald-50/30 transition-colors cursor-pointer group" onclick="document.getElementById('check_{{ $s->id }}').click()">
                                <td class="px-6 py-4 text-center" onclick="event.stopPropagation()">
                                    <input type="checkbox" name="susu_ids[]" value="{{ $s->id }}" id="check_{{ $s->id }}" 
                                        class="susu-checkbox w-5 h-5 rounded border-gray-300 text-[#198754] focus:ring-[#198754] transition cursor-pointer">
                                </td>
                                <td class="px-6 py-4 font-medium text-gray-600 bg-gray-50/30">
                                    {{ $s->nomor_id }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-gray-800 group-hover:text-[#198754] transition-colors">{{ $s->merek }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $s->umur }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-mono text-emerald-600 text-right">
                                    Rp {{ number_format($s->harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data susu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 border-t border-gray-100 bg-gray-50/30 text-xs text-gray-500 flex justify-between items-center">
                <span>Centang produk yang ingin dibandingkan, lalu klik tombol "Mulai Hitung".</span>
            </div>
        </div>
    </form>

    <script>
        // Fitur Check All
        document.getElementById('checkAll').addEventListener('change', function() {
            var checkboxes = document.querySelectorAll('.susu-checkbox');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });
    </script>
@endsection