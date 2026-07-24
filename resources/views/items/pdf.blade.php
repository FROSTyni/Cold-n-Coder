<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris Lengkap</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; margin-top: 30px; }
        h2:first-of-type { margin-top: 0; }
        .subtitle { text-align: center; margin-bottom: 20px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 30px; }
        th, td { border: 1px solid #dddddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .masuk { color: green; font-weight: bold; }
        .keluar { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <!-- BAGIAN 1: TABEL TOTAL STOK -->
    <h2>Ringkasan Sisa Stok Barang</h2>
    <div class="subtitle">Data dicetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y - H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Total Sisa Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->stock }} {{ $item->unit ?? 'pcs' }}</td> 
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align: center;">Belum ada data barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>


    <!-- BAGIAN 2: TABEL RIWAYAT TRANSAKSI -->
    <h2>Riwayat Keluar/Masuk Stok</h2>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal & Waktu</th>
                <th>Nama Barang</th>
                <th>Jenis Transaksi</th>
                <th>Jumlah (Qty)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $trx)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->created_at)->translatedFormat('d M Y, H:i') }}</td>
                <td>{{ $trx->item->name ?? 'Data Barang Terhapus' }}</td>
                <td>
                    @if($trx->type == 'masuk')
                        <span class="masuk">Stok Masuk (+)</span>
                    @else
                        <span class="keluar">Stok Keluar (-)</span>
                    @endif
                </td>
                <td>{{ $trx->quantity }} {{ $trx->item->unit ?? 'pcs' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center;">Belum ada riwayat transaksi stok.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>