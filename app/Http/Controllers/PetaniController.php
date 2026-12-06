<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use Illuminate\Http\Request;

class PetaniController extends Controller
{
    public function index()
    {
        $petani = Petani::withCount('lahan')->latest()->paginate(10);
        return view('petani.index', compact('petani'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_petani' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'kelompok_tani' => 'nullable|string|max:100',
        ]);
        Petani::create($validated);
        return back()->with('success', 'Data petani berhasil ditambahkan.');
    }

    public function destroy(Petani $petani)
    {
        $petani->delete();
        return back()->with('success', 'Data petani berhasil dihapus.');
    }
}
