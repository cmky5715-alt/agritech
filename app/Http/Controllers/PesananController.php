<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Panen;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['distributor', 'panen.produk', 'panen.lahan.petani', 'pembayaran', 'pengiriman'])
            ->latest('tanggal_pesan')->paginate(10);
        $distributorList = Distributor::orderBy('nama_distributor')->get();
        $panenList = Panen::with(['produk', 'lahan.petani'])->where('jumlah', '>', 0)->latest('tanggal_panen')->get();
        return view('pesanan.index', compact('pesanan', 'distributorList', 'panenList'));
    }

    public function store(Request $request, WhatsAppService $wa)
    {
        $validated = $request->validate([
            'distributor_id' => 'required|exists:distributor,id',
            'panen_id' => 'required|exists:panen,id',
            'tanggal_pesan' => 'required|date',
            'jumlah_pesan' => 'required|numeric|min:0.1',
            'metode_pembayaran' => 'required|string|max:100',
        ]);

        $panen = Panen::findOrFail($validated['panen_id']);
        if ($panen->jumlah < $validated['jumlah_pesan']) {
            return back()->with('error', 'Stok panen tidak mencukupi (Tersedia: ' . $panen->jumlah . ').');
        }

        $pesanan = DB::transaction(function () use ($validated, $panen) {
            $totalHarga = $validated['jumlah_pesan'] * $panen->harga_per_satuan;

            $order = Pesanan::create([
                'distributor_id' => $validated['distributor_id'],
                'panen_id' => $validated['panen_id'],
                'tanggal_pesan' => $validated['tanggal_pesan'],
                'jumlah_pesan' => $validated['jumlah_pesan'],
                'total_harga' => $totalHarga,
                'status' => 'diproses',
            ]);

            Pembayaran::create([
                'pesanan_id' => $order->id,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'jumlah_bayar' => $totalHarga,
                'status_bayar' => 'menunggu',
            ]);

            $panen->decrement('jumlah', $validated['jumlah_pesan']);
            return $order;
        });

        $pesanan->load(['distributor', 'panen.produk']);
        $msg = 'Pesanan berhasil dibuat & tagihan diterbitkan.';
        if ($request->boolean('kirim_wa')) {
            $wa->notifPesananBaru($pesanan);
            $msg .= ' Notifikasi WA Fonnte terkirim.';
        }

        return back()->with('success', $msg);
    }

    public function konfirmasiBayar(Request $request, Pembayaran $pembayaran, WhatsAppService $wa)
    {
        $pembayaran->update([
            'status_bayar' => 'lunas',
            'tanggal_bayar' => now(),
            'keterangan' => $request->input('keterangan', 'Diverifikasi oleh Admin'),
        ]);

        $pembayaran->load(['pesanan.distributor']);
        $wa->notifPembayaranLunas($pembayaran);

        return back()->with('success', 'Pembayaran ditandai LUNAS & bukti WA Fonnte dikirim ke distributor.');
    }
}
