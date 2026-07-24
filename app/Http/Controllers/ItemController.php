<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // READ: Menampilkan halaman daftar barang
    public function index()
    {
        // Mengambil semua barang beserta relasi kategorinya
        $items = Item::with('category')->get(); 
        return view('items.index', compact('items'));
    }

    // CREATE: Menampilkan formulir tambah barang
   public function create()
{
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh menambah atau mengubah barang.');
    }

    $categories = Category::all();
    return view('items.create', compact('categories'));
}

    // STORE: Memproses penyimpanan data barang ke database
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh menambah atau mengubah barang.');
    }

        // Validasi input agar tidak ada data kosong
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')->with('success', 'Barang berhasil ditambahkan!');
    }
    
    public function destroy(Item $item)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh menambah atau mengubah barang.');
    }

        $item->delete();
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus!');
    }
    
    public function edit(Item $item)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh menambah atau mengubah barang.');
    }

        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
        ]);

        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui!');
    }
}