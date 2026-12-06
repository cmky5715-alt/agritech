<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"><title>Laporan Hasil Panen</title>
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
    <h2>LAPORAN HASIL PANEN PERTANIAN — AGRITECH</h2>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>Petani</th><th>Lokasi Lahan</th><th>Komoditas</th><th>Grade</th><th class="text-right">Jumlah</th><th class="text-right">Harga</th><th class="text-right">Total Nilai</th></tr></thead>
        <tbody>
            @foreach($panen as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td><td>{{ $p->tanggal_panen->format('d/m/Y') }}</td><td>{{ $p->lahan->petani->nama_petani ?? '-' }}</td><td>{{ $p->lahan->lokasi ?? '-' }}</td><td>{{ $p->produk->nama_produk ?? '-' }}</td><td>{{ $p->kualitas }}</td>
                <td class="text-right">{{ number_format($p->jumlah,0,',','.') }} {{ $p->produk->satuan ?? '' }}</td>
                <td class="text-right">Rp {{ number_format($p->harga_per_satuan,0,',','.') }}</td>
                <td class="text-right">Rp {{ number_format($p->jumlah * $p->harga_per_satuan,0,',','.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row"><td colspan="6">TOTAL KESELURUHAN</td><td class="text-right">{{ number_format($totalJumlah,0,',','.') }}</td><td></td><td class="text-right">Rp {{ number_format($totalNilai,0,',','.') }}</td></tr>
        </tbody>
    </table>
</body>
</html>
