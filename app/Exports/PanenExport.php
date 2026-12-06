<?php

namespace App\Exports;

use App\Models\Panen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PanenExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Panen::with(['lahan.petani', 'produk'])->latest('tanggal_panen')->get();
    }

    public function headings(): array
    {
        return ['ID Panen', 'Tanggal Panen', 'Petani', 'Kelompok Tani', 'Lokasi Lahan', 'Komoditas', 'Kategori', 'Grade', 'Jumlah', 'Satuan', 'Harga/Satuan (Rp)', 'Total Nilai (Rp)'];
    }

    public function map($panen): array
    {
        return [
            $panen->id,
            $panen->tanggal_panen->format('Y-m-d'),
            $panen->lahan->petani->nama_petani ?? '-',
            $panen->lahan->petani->kelompok_tani ?? '-',
            $panen->lahan->lokasi ?? '-',
            $panen->produk->nama_produk ?? '-',
            $panen->produk->kategori ?? '-',
            'Grade ' . $panen->kualitas,
            (float) $panen->jumlah,
            $panen->produk->satuan ?? '-',
            (float) $panen->harga_per_satuan,
            (float) ($panen->jumlah * $panen->harga_per_satuan),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
