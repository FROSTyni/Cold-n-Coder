<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Inventaris') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Grid Statistik (Responsif: 1 kolom di HP, 3 kolom di Desktop) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 px-4 sm:px-0">
                <!-- Kartu 1: Total Barang -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-medium">Total Jenis Barang</div>
                    <!-- Menggunakan variabel $totalBarang -->
                    <div class="text-3xl font-bold text-gray-800 mt-2">{{ $totalBarang }}</div>
                </div>

                <!-- Kartu 2: Stok Menipis -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-gray-500 text-sm font-medium">Stok Menipis (< 10)</div>
                    <!-- Menggunakan variabel $stokMenipis -->
                    <div class="text-3xl font-bold text-red-600 mt-2">{{ $stokMenipis }}</div>
                </div>

                <!-- Kartu 3: Transaksi Hari Ini -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="text-gray-500 text-sm font-medium uppercase tracking-wide">
                        Transaksi Hari Ini
                    </div>
                    <div class="mt-2 text-3xl font-bold text-indigo-600">
                        {{ $transaksiHariIni }} 
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Selamat datang, {{ Auth::user()->name }}!</h3>
            <div class="mt-4">
                @if(auth()->user()->role === 'admin')
                    <!-- Tombol hanya muncul jika yang login adalah Admin -->
                    <a href="{{ route('export.pdf') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow inline-block">Export PDF
                    </a>
                @else
                    <!-- Pesan yang muncul jika yang login adalah User biasa -->
                    <span class="text-sm text-gray-500 italic">
                    *Fitur cetak laporan hanya tersedia untuk Administrator.
                    </span>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>