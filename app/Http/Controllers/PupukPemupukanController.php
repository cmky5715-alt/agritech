<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Pemupukan;
use App\Models\Pupuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PupukPemupukanController extends Controller
{
    public function index()
    {
        $pupuk = Pupuk::latest()->get();
        $pemupukan = Pemupukan::with(['lahan.petani', 'pupuk'])->latest('tanggal_pemupukan')->paginate(10);
        $lahanList = Lahan::with('petani')->get();
        return view('pupuk.index', compact('pupuk', 'pemupukan', 'lahanList'));
    }

    public function storePupuk(Request $request)
    {
        $validated = $request->validate([
            'nama_pupuk' => 'required|string|max:255',
            'jenis_pupuk' => 'required|string|max:255',
            'stok_kg' => 'required|integer|min:0',
            'harga_per_kg' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);
        Pupuk::create($validated);
        return back()->with('success', 'Stok pupuk berhasil ditambahkan.');
    }

    public function storePemupukan(Request $request)
    {
        $validated = $request->validate([
            'lahan_id' => 'required|exists:lahan,id',
            'pupuk_id' => 'required|exists:pupuk,id',
            'tanggal_pemupukan' => 'required|date',
            'jumlah_kg' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        $pupuk = Pupuk::findOrFail($validated['pupuk_id']);
        if ($pupuk->stok_kg < $validated['jumlah_kg']) {
            return back()->with('error', 'Stok pupuk tidak mencukupi (Tersisa: ' . $pupuk->stok_kg . ' kg).');
        }

        DB::transaction(function () use ($validated, $pupuk) {
            Pemupukan::create($validated);
            $pupuk->decrement('stok_kg', $validated['jumlah_kg']);
        });

        return back()->with('success', 'Riwayat pemupukan dicatat & stok pupuk otomatis berkurang.');
    }

    public function destroyPupuk(Pupuk $pupuk)
    {
        $pupuk->delete();
        return back()->with('success', 'Data pupuk dihapus.');
    }
}
