<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $fillable = ['distributor_id', 'panen_id', 'tanggal_pesan', 'jumlah_pesan', 'total_harga', 'status'];
    protected $casts = ['tanggal_pesan' => 'date'];

    public function distributor(): BelongsTo { return $this->belongsTo(Distributor::class, 'distributor_id'); }
    public function panen(): BelongsTo { return $this->belongsTo(Panen::class, 'panen_id'); }
    public function pengiriman(): HasOne { return $this->hasOne(Pengiriman::class, 'pesanan_id'); }
    public function pembayaran(): HasOne { return $this->hasOne(Pembayaran::class, 'pesanan_id'); }
}
