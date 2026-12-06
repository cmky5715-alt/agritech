<?php

namespace App\Http\Controllers;

use App\Models\Pengiriman;
use App\Models\Pesanan;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    public function index()
    {
        $pengiriman = Pengiriman::with(['pesanan.distributor', 'pesanan.panen.produk'])
            ->latest('tanggal_kirim')->paginate(10);
        $pesananSiapKirim = Pesanan::with(['distributor', 'panen.produk'])
            ->whereDoesntHave('pengiriman')
            ->whereIn('status', ['diproses', 'dikirim'])
            ->get();
        return view('pengiriman.index', compact('pengiriman', 'pesananSiapKirim'));
    }

    public function store(Request $request, WhatsAppService $wa)
    {
        $validated = $request->validate([
            'pesanan_id' => 'required|exists:pesanan,id|unique:pengiriman,pesanan_id',
            'nama_kurir' => 'required|string|max:100',
            'plat_kendaraan' => 'nullable|string|max:15',
            'tanggal_kirim' => 'required|date',
        ]);

        $pengiriman = Pengiriman::create([
            'pesanan_id' => $validated['pesanan_id'],
            'nama_kurir' => $validated['nama_kurir'],
            'plat_kendaraan' => $validated['plat_kendaraan'],
            'tanggal_kirim' => $validated['tanggal_kirim'],
            'status_kirim' => 'dalam_perjalanan',
        ]);

        $pengiriman->pesanan->update(['status' => 'dikirim']);
        $pengiriman->load(['pesanan.distributor', 'pesanan.panen.produk']);

        if ($request->boolean('kirim_wa')) {
            $wa->notifPengiriman($pengiriman);
        }

        return back()->with('success', 'Jadwal pengiriman dibuat & notifikasi WA Fonnte dikirim.');
    }

    public function updateStatus(Request $request, Pengiriman $pengiriman, WhatsAppService $wa)
    {
        $request->validate(['status_kirim' => 'required|in:dalam_perjalanan,tiba,tertunda']);

        $data = ['status_kirim' => $request->status_kirim];
        if ($request->status_kirim === 'tiba') {
            $data['tanggal_tiba'] = now()->toDateString();
            $pengiriman->pesanan->update(['status' => 'selesai']);
        }

        $pengiriman->update($data);
        $pengiriman->load(['pesanan.distributor', 'pesanan.panen.produk']);
        $wa->notifPengiriman($pengiriman);

        return back()->with('success', 'Status pengiriman diperbarui & notifikasi WA Fonnte dikirim.');
    }
}
