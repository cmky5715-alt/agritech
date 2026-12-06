<?php

namespace App\Exports;

use App\Models\Pesanan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PesananExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Pesanan::with(['distributor', 'panen.produk', 'panen.lahan.petani', 'pembayaran', 'pengiriman'])->latest('tanggal_pesan')->get();
    }

    public function headings(): array
    {
        return ['ID Pesanan', 'Tanggal Pesan', 'Distributor', 'No HP', 'Komoditas', 'Petani Asal', 'Jumlah', 'Satuan', 'Total Harga (Rp)', 'Status Pesanan', 'Pembayaran', 'Pengiriman', 'Kurir'];
    }

    public function map($o): array
    {
        return [
            'ORD-' . str_pad((string) $o->id, 4, '0', STR_PAD_LEFT),
            $o->tanggal_pesan->format('Y-m-d'),
            $o->distributor->nama_distributor ?? '-',
            $o->distributor->no_hp ?? '-',
            $o->panen->produk->nama_produk ?? '-',
            $o->panen->lahan->petani->nama_petani ?? '-',
            (float) $o->jumlah_pesan,
            $o->panen->produk->satuan ?? '-',
            (float) $o->total_harga,
            strtoupper($o->status),
            strtoupper($o->pembayaran->status_bayar ?? 'BELUM'),
            strtoupper(str_replace('_', ' ', $o->pengiriman->status_kirim ?? 'BELUM DIKIRIM')),
            $o->pengiriman->nama_kurir ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
