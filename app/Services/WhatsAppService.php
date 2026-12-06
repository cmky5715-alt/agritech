<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $token;
    protected string $url;

    public function __construct()
    {
        $this->token = (string) config('services.fonnte.token');
        $this->url = (string) config('services.fonnte.url', 'https://api.fonnte.com/send');
    }

    public function formatPhone(string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        }
        return $clean;
    }

    public function send(string $target, string $message): array
    {
        $phone = $this->formatPhone($target);

        if (empty($this->token) || $this->token === 'your_fonnte_api_token_here') {
            Log::info("[WA Fonnte Simulasi] Ke: {$phone} | Pesan: {$message}");
            return [
                'status' => true,
                'simulated' => true,
                'message' => 'Token Fonnte belum diatur di .env. Pesan dicatat di storage/logs/laravel.log.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->asForm()->post($this->url, [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            $result = $response->json() ?? [];
            Log::info("[WA Fonnte Response] Ke: {$phone}", $result);
            return $result;
        } catch (\Throwable $e) {
            Log::error("[WA Fonnte Error] " . $e->getMessage());
            return ['status' => false, 'reason' => $e->getMessage()];
        }
    }

    public function notifPanenBaru($panen): array
    {
        $petani = $panen->lahan->petani;
        $produk = $panen->produk;
        $totalNilai = number_format($panen->jumlah * $panen->harga_per_satuan, 0, ',', '.');

        $pesan = "*AGRITECH - PENCATATAN PANEN BARU*\n"
            . "Halo *{$petani->nama_petani}*,\n"
            . "Data panen Anda berhasil dicatat:\n"
            . "• Komoditas: *{$produk->nama_produk}* (Grade {$panen->kualitas})\n"
            . "• Lahan: {$panen->lahan->lokasi}\n"
            . "• Jumlah: {$panen->jumlah} {$produk->satuan}\n"
            . "• Estimasi Nilai: Rp {$totalNilai}\n"
            . "• Tanggal Panen: " . $panen->tanggal_panen->format('d/m/Y') . "\n\n"
            . "_AgriTech Pertanian & Rantai Pasok_";

        return $this->send($petani->no_hp, $pesan);
    }

    public function notifPesananBaru($pesanan): array
    {
        $dist = $pesanan->distributor;
        $produk = $pesanan->panen->produk;
        $total = number_format($pesanan->total_harga, 0, ',', '.');

        $pesan = "*AGRITECH - KONFIRMASI PESANAN #{$pesanan->id}*\n"
            . "Yth. *{$dist->nama_distributor}*,\n"
            . "Pesanan Anda telah dicatat:\n"
            . "• Komoditas: *{$produk->nama_produk}*\n"
            . "• Volume: {$pesanan->jumlah_pesan} {$produk->satuan}\n"
            . "• Total Tagihan: *Rp {$total}*\n"
            . "• Status: " . strtoupper($pesanan->status) . "\n\n"
            . "_Silakan selesaikan pembayaran agar pengiriman segera dijadwalkan._";

        return $this->send($dist->no_hp, $pesan);
    }

    public function notifPembayaranLunas($pembayaran): array
    {
        $pesanan = $pembayaran->pesanan;
        $dist = $pesanan->distributor;
        $nominal = number_format($pembayaran->jumlah_bayar, 0, ',', '.');

        $pesan = "*AGRITECH - PEMBAYARAN LUNAS*\n"
            . "Yth. *{$dist->nama_distributor}*,\n"
            . "Pembayaran Pesanan *#{$pesanan->id}* telah diverifikasi *LUNAS*.\n"
            . "• Metode: {$pembayaran->metode_pembayaran}\n"
            . "• Nominal: *Rp {$nominal}*\n"
            . "• Waktu: " . ($pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d/m/Y H:i') : now()->format('d/m/Y H:i')) . "\n\n"
            . "_Terima kasih atas kerja sama Anda._";

        return $this->send($dist->no_hp, $pesan);
    }

    public function notifPengiriman($pengiriman): array
    {
        $pesanan = $pengiriman->pesanan;
        $dist = $pesanan->distributor;
        $produk = $pesanan->panen->produk;
        $statusLabel = str_replace('_', ' ', strtoupper($pengiriman->status_kirim));

        $pesan = "*AGRITECH - UPDATE PENGIRIMAN*\n"
            . "Yth. *{$dist->nama_distributor}*,\n"
            . "Update logistik Pesanan *#{$pesanan->id}* ({$produk->nama_produk}):\n"
            . "• Status: *{$statusLabel}*\n"
            . "• Kurir: {$pengiriman->nama_kurir}\n"
            . "• Plat Kendaraan: " . ($pengiriman->plat_kendaraan ?: '-') . "\n"
            . "• Tgl Kirim: " . $pengiriman->tanggal_kirim->format('d/m/Y') . "\n"
            . ($pengiriman->tanggal_tiba ? "• Tgl Tiba: " . $pengiriman->tanggal_tiba->format('d/m/Y') . "\n" : "")
            . "\n_AgriTech Supply Chain_";

        return $this->send($dist->no_hp, $pesan);
    }
}
