<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Produk;
use App\Models\UlasanProduk;
use Illuminate\Http\Request;

class UlasanProdukController extends Controller
{
    public function index()
    {
        $ulasan = UlasanProduk::with(['produk', 'distributor'])->latest()->paginate(10);
        $produkList = Produk::orderBy('nama_produk')->get();
        $distributorList = Distributor::orderBy('nama_distributor')->get();
        return view('ulasan.index', compact('ulasan', 'produkList', 'distributorList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'distributor_id' => 'required|exists:distributor,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ]);
        UlasanProduk::create($validated);
        return back()->with('success', 'Ulasan kualitas produk berhasil disimpan.');
    }
}
