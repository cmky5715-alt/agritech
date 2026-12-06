<?php

namespace App\Http\Controllers;

use App\Models\Lahan;
use App\Models\Petani;
use Illuminate\Http\Request;

class LahanController extends Controller
{
    public function index()
    {
        $lahan = Lahan::with('petani')->latest()->paginate(10);
        $petaniList = Petani::orderBy('nama_petani')->get();
        return view('lahan.index', compact('lahan', 'petaniList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'petani_id' => 'required|exists:petani,id',
            'lokasi' => 'required|string|max:150',
            'luas_hektar' => 'required|numeric|min:0.01',
            'jenis_tanah' => 'nullable|string|max:50',
        ]);
        Lahan::create($validated);
        return back()->with('success', 'Data lahan berhasil ditambahkan.');
    }

    public function destroy(Lahan $lahan)
    {
        $lahan->delete();
        return back()->with('success', 'Data lahan berhasil dihapus.');
    }
}
