<?php

namespace App\Http\Controllers;

use App\Models\Transaction; 
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Item;

class ExportController extends Controller
{
    public function exportPdf()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh mengakses laporan.');
    }
    // 1. Ambil data total stok barang saat ini
    $barang = Item::all();
       // Ambil data transaksi beserta nama barangnya, diurutkan dari yang terbaru (descending)
    $transaksi = Transaction::with('item')->orderBy('created_at', 'desc')->get();

    // 3. Kirim KEDUA variabel tersebut ke file tampilan laporan
    $pdf = Pdf::loadView('items.pdf', [
        'barang' => $barang,
        'transaksi' => $transaksi
    ]);

    return $pdf->download('Laporan_Riwayat_Stok_Detail.pdf');
    }
}