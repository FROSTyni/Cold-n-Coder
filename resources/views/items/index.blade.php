<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Stok Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- Header Tabel & Tombol Tambah -->
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Daftar Inventaris</h3>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('items.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow text-sm">+ Tambah Barang
                            </a>
                        @endif
                    </div>
                    <!-- Bungkus dengan overflow-x-auto agar tabel bisa digeser (responsif) di HP -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 border">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Nama Barang</th>
                                    <th scope="col" class="px-6 py-3">Kategori</th>
                                    <th scope="col" class="px-6 py-3 text-center">Stok</th>
                                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                                <tbody>
                                @forelse($items as $item)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4">{{ $item->name }}</td>
                                        <td class="px-6 py-4">{{ $item->category->name }}</td>
                                        <td class="px-6 py-4 text-center">{{ $item->stock }} {{ $item->unit }}</td>
                                        <td class="px-6 py-4 text-center space-x-2">
                                        @if(auth()->user()->role === 'admin')
                                            <a href="{{ route('items.edit', $item->id) }}" class="text-blue-500 hover:underline">Edit</a>
                                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-xs italic">Hanya lihat</span>
                                        @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada data barang.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>