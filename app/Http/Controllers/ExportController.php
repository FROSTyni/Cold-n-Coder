<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Tambahkan ini untuk memanggil fungsi PDF

class ExportController extends Controller
{
    public function exportPdf()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403, 'Akses Ditolak! Hanya Admin yang boleh mengakses laporan.');
    }
        // 1. Ambil semua data barang beserta kategorinya
        $items = Item::with('category')->get();

        // 2. Kirim data tersebut ke sebuah fail tampilan khusus PDF
        $pdf = Pdf::loadView('items.pdf', compact('items'));

        // 3. Unduh failnya dengan nama "Laporan_Inventaris.pdf"
        return $pdf->download('Laporan_Inventaris.pdf');
    }
}