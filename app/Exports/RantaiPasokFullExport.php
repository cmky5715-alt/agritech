<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class RantaiPasokFullExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Data Panen' => new PanenExport(),
            'Transaksi Rantai Pasok' => new PesananExport(),
        ];
    }
}
