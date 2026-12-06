<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        $distributor = Distributor::withCount('pesanan')->latest()->paginate(10);
        return view('distributor.index', compact('distributor'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_distributor' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'jenis_usaha' => 'nullable|string|max:50',
        ]);
        Distributor::create($validated);
        return back()->with('success', 'Data distributor berhasil ditambahkan.');
    }

    public function destroy(Distributor $distributor)
    {
        $distributor->delete();
        return back()->with('success', 'Data distributor dihapus.');
    }
}
