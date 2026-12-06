<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\Petani;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function index()
    {
        $petani = Petani::orderBy('nama_petani')->get();
        $distributor = Distributor::orderBy('nama_distributor')->get();
        $isConfigured = !empty(config('services.fonnte.token')) && config('services.fonnte.token') !== 'your_fonnte_api_token_here';
        return view('whatsapp.index', compact('petani', 'distributor', 'isConfigured'));
    }

    public function sendCustom(Request $request, WhatsAppService $wa)
    {
        $validated = $request->validate([
            'target' => 'required|string|max:20',
            'message' => 'required|string|max:2000',
        ]);

        $res = $wa->send($validated['target'], $validated['message']);
        if (!empty($res['simulated'])) {
            return back()->with('warning', 'Mode Simulasi: Token Fonnte belum diisi di .env. Pesan dicatat di storage/logs/laravel.log.');
        }

        return ($res['status'] ?? false)
            ? back()->with('success', 'Pesan WhatsApp berhasil dikirim via API Fonnte!')
            : back()->with('error', 'Gagal mengirim WA: ' . ($res['reason'] ?? 'Periksa token Fonnte'));
    }
}
