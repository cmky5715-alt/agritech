<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UlasanProduk extends Model
{
    protected $table = 'ulasan_produk';
    protected $fillable = ['produk_id', 'distributor_id', 'rating', 'komentar'];

    public function produk(): BelongsTo { return $this->belongsTo(Produk::class, 'produk_id'); }
    public function distributor(): BelongsTo { return $this->belongsTo(Distributor::class, 'distributor_id'); }
}
