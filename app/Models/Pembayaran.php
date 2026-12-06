<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $fillable = ['pesanan_id', 'metode_pembayaran', 'jumlah_bayar', 'tanggal_bayar', 'status_bayar', 'keterangan'];
    protected $casts = ['tanggal_bayar' => 'datetime'];

    public function pesanan(): BelongsTo { return $this->belongsTo(Pesanan::class, 'pesanan_id'); }
}
