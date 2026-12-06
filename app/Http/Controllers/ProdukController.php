<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::withAvg('ulasan', 'rating')->withCount('panen')->latest()->paginate(10);
        return view('produk.index', compact('produk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'satuan' => 'required|string|max:20',
        ]);
        Produk::create($validated);
        return back()->with('success', 'Komoditas produk berhasil ditambahkan.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return back()->with('success', 'Komoditas produk berhasil dihapus.');
    }
}
