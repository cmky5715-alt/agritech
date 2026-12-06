<?php

namespace App\Http\Controllers;

use App\Exports\PanenExport;
use App\Exports\PesananExport;
use App\Exports\RantaiPasokFullExport;
use App\Models\Panen;
use App\Models\Pesanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index()
    {
        $panen = Panen::with(['lahan.petani', 'produk'])->latest('tanggal_panen')->get();
        $pesanan = Pesanan::with(['distributor', 'panen.produk', 'pembayaran', 'pengiriman'])->latest('tanggal_pesan')->get();

        $ringkasan = [
            'total_panen_kg' => $panen->sum('jumlah'),
            'total_nilai_panen' => $panen->sum(fn($p) => $p->jumlah * $p->harga_per_satuan),
            'total_transaksi' => $pesanan->count(),
            'total_omzet' => $pesanan->where('status', '!=', 'batal')->sum('total_harga'),
        ];

        return view('laporan.index', compact('panen', 'pesanan', 'ringkasan'));
    }

    public function exportPdfPanen(Request $request)
    {
        $query = Panen::with(['lahan.petani', 'produk'])->latest('tanggal_panen');
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_panen', [$request->dari, $request->sampai]);
        }
        $panen = $query->get();
        $totalJumlah = $panen->sum('jumlah');
        $totalNilai = $panen->sum(fn($p) => $p->jumlah * $p->harga_per_satuan);

        $pdf = Pdf::loadView('laporan.pdf_panen', compact('panen', 'totalJumlah', 'totalNilai'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('Laporan-Hasil-Panen-' . now()->format('Ymd') . '.pdf');
    }

    public function exportPdfRantaiPasok(Request $request)
    {
        $query = Pesanan::with(['distributor', 'panen.produk', 'panen.lahan.petani', 'pembayaran', 'pengiriman'])->latest('tanggal_pesan');
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_pesan', [$request->dari, $request->sampai]);
        }
        $pesanan = $query->get();
        $totalOmzet = $pesanan->where('status', '!=', 'batal')->sum('total_harga');

        $pdf = Pdf::loadView('laporan.pdf_rantai_pasok', compact('pesanan', 'totalOmzet'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('Laporan-Rantai-Pasok-' . now()->format('Ymd') . '.pdf');
    }

    public function exportExcelPanen()
    {
        return Excel::download(new PanenExport(), 'Laporan-Panen-' . now()->format('Ymd') . '.xlsx');
    }

    public function exportExcelPesanan()
    {
        return Excel::download(new PesananExport(), 'Laporan-Transaksi-Rantai-Pasok-' . now()->format('Ymd') . '.xlsx');
    }

    public function exportExcelFull()
    {
        return Excel::download(new RantaiPasokFullExport(), 'Laporan-Lengkap-AgriTech-' . now()->format('Ymd') . '.xlsx');
    }
}
