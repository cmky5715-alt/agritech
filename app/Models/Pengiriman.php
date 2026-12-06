<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';
    protected $fillable = ['pesanan_id', 'nama_kurir', 'plat_kendaraan', 'tanggal_kirim', 'tanggal_tiba', 'status_kirim'];
    protected $casts = ['tanggal_kirim' => 'date', 'tanggal_tiba' => 'date'];

    public function pesanan(): BelongsTo { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
}
