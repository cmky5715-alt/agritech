<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Panen;
use App\Models\Produk;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    public function index()
    {
        $panen = Panen::with(['lahan.petani', 'produk'])->latest('tanggal_panen')->paginate(10);
        $lahanList = Lahan::with('petani')->get();
        $produkList = Produk::orderBy('nama_produk')->get();
        return view('panen.index', compact('panen', 'lahanList', 'produkList'));
    }

    public function store(Request $request, WhatsAppService $wa)
    {
        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahan,id',
            'produk_id' => 'required|exists:produk,id',
            'tanggal_panen' => 'required|date',
            'jumlah' => 'required|numeric|min:0.1',
            'harga_per_satuan' => 'required|numeric|min:0',
            'kualitas' => 'required|in:A,B,C',
        ]);

        $panen = Panen::create($validated);
        $panen->load(['lahan.petani', 'produk']);

        $msg = 'Data panen berhasil dicatat.';
        if ($request->boolean('kirim_wa')) {
            $wa->notifPanenBaru($panen);
            $msg .= ' Notifikasi WA Fonnte terkirim ke petani.';
        }

        return back()->with('success', $msg);
    }

    public function kirimWa(Panen $panen, WhatsAppService $wa)
    {
        $panen->load(['lahan.petani', 'produk']);
        $wa->notifPanenBaru($panen);
        return back()->with('success', 'Notifikasi WA Fonnte dikirim ke ' . $panen->lahan->petani->nama_petani . '.');
    }

    public function destroy(Panen $panen)
    {
        $panen->delete();
        return back()->with('success', 'Data panen dihapus.');
    }
}
