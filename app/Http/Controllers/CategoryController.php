<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item; // Panggil model Item untuk mengecek relasi
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Menampilkan daftar kategori dan form tambah
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang boleh mengelola kategori.');
        }

        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // 2. Menyimpan kategori baru
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // 3. Menghapus kategori beserta sistem keamanannya
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $category = Category::findOrFail($id);

        // CEK RELASI: Apakah kategori ini sedang dipakai oleh barang?
        $barangTerkait = Item::where('category_id', $id)->count();

        if ($barangTerkait > 0) {
            // Jika ada barang yang memakai kategori ini, batalkan penghapusan!
            return back()->with('error', 'Gagal! Kategori ini tidak bisa dihapus karena sedang digunakan oleh ' . $barangTerkait . ' jenis barang.');
        }

        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}