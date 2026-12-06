<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"><title>Laporan Rantai Pasok</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 4px; color: #14532d; } p { margin: 0 0 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #14532d; color: #fff; } .text-right { text-align: right; }
        .total-row { font-weight: bold; background: #f0fdf4; }
    </style>
</head>
<body>
    <h2>LAPORAN TRANSAKSI & RANTAI PASOK — AGRITECH</h2>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>ID</th><th>Tanggal</th><th>Distributor</th><th>Komoditas</th><th>Petani Asal</th><th class="text-right">Volume</th><th class="text-right">Total Harga</th><th>Bayar</th><th>Pengiriman</th></tr></thead>
        <tbody>
            @foreach($pesanan as $o)
            <tr>
                <td>#{{ $o->id }}</td><td>{{ $o->tanggal_pesan->format('d/m/Y') }}</td><td>{{ $o->distributor->nama_distributor ?? '-' }}</td><td>{{ $o->panen->produk->nama_produk ?? '-' }}</td><td>{{ $o->panen->lahan->petani->nama_petani ?? '-' }}</td>
                <td class="text-right">{{ number_format($o->jumlah_pesan,0,',','.') }} {{ $o->panen->produk->satuan ?? '' }}</td>
                <td class="text-right">Rp {{ number_format($o->total_harga,0,',','.') }}</td>
                <td>{{ strtoupper($o->pembayaran->status_bayar ?? 'BELUM') }}</td>
                <td>{{ strtoupper(str_replace('_', ' ', $o->pengiriman->status_kirim ?? 'BELUM DIKIRIM')) }}</td>
            </tr>
            @endforeach
            <tr class="total-row"><td colspan="6">TOTAL OMZET RANTAI PASOK</td><td class="text-right">Rp {{ number_format($totalOmzet,0,',','.') }}</td><td colspan="2"></td></tr>
        </tbody>
    </table>
</body>
</html>
