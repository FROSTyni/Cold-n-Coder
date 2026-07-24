<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi
    public function index()
    {
        $transactions = Transaction::with(['item', 'user'])->latest()->get();
        $items = Item::all(); // Untuk pilihan di form tambah
        
        return view('transactions.index', compact('transactions', 'items'));
    }

    // Menyimpan transaksi dan memotong/menambah stok otomatis
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:masuk,keluar',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:255',
        ]);

        $item = Item::findOrFail($request->item_id);

        // LOGIKA PENCEGAHAN: Jika barang keluar melebihi stok yang ada
        if ($request->type === 'keluar' && $item->stock < $request->quantity) {
            return back()->with('error', 'Transaksi gagal! Stok tidak mencukupi. Stok saat ini: ' . $item->stock);
        }

        // 1. Simpan data transaksi
        Transaction::create([
            'item_id' => $request->item_id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'notes' => $request->notes,
            'user_id' => auth()->user()->id,
        ]);

        // 2. Ubah stok di tabel barang secara otomatis
        if ($request->type === 'masuk') {
            $item->stock += $request->quantity;
        } else {
            $item->stock -= $request->quantity;
        }
        $item->save();

        return back()->with('success', 'Transaksi berhasil dicatat dan stok telah diperbarui otomatis!');
    }
}