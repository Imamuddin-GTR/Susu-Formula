@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-12">
        <div class="flex justify-center">
            <div class="w-full max-w-2xl">
                <div class="bg-white rounded-lg shadow-sm p-8 border-0">
                    <h2 class="text-2xl font-bold mb-6 text-gray-800">Hubungi Kami</h2>
                    <form>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Nama</label>
                            <input type="text"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#198754]/25 focus:border-[#198754] transition-all bg-[#f8fff9]"
                                placeholder="Nama Anda">
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Pesan</label>
                            <textarea
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#198754]/25 focus:border-[#198754] transition-all bg-[#f8fff9]"
                                rows="3"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full md:w-auto px-6 py-3 bg-[#198754] hover:bg-[#146c43] text-white font-semibold rounded-lg transition-colors duration-300">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection