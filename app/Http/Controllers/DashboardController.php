<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Lahan;
use App\Models\Panen;
use App\Models\Pembayaran;
use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Models\Petani;
use App\Models\Produk;
use App\Models\Pupuk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_petani' => Petani::count(),
            'total_lahan' => Lahan::count(),
            'total_luas_hektar' => Lahan::sum('luas_hektar'),
            'total_produk' => Produk::count(),
            'total_panen_kg' => Panen::sum('jumlah'),
            'nilai_panen' => Panen::sum(DB::raw('jumlah * harga_per_satuan')),
            'total_distributor' => Distributor::count(),
            'total_pesanan' => Pesanan::count(),
            'total_omzet' => Pesanan::where('status', '!=', 'batal')->sum('total_harga'),
            'pengiriman_aktif' => Pengiriman::where('status_kirim', 'dalam_perjalanan')->count(),
            'stok_pupuk_kg' => Pupuk::sum('stok_kg'),
            'pembayaran_lunas' => Pembayaran::where('status_bayar', 'lunas')->sum('jumlah_bayar'),
        ];

        $panenTerbaru = Panen::with(['lahan.petani', 'produk'])->latest('tanggal_panen')->take(5)->get();
        $pesananTerbaru = Pesanan::with(['distributor', 'panen.produk', 'pembayaran', 'pengiriman'])->latest('tanggal_pesan')->take(5)->get();

        return view('dashboard', compact('stats', 'panenTerbaru', 'pesananTerbaru'));
    }
}
