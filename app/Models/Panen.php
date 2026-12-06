<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Panen extends Model
{
    protected $table = 'panen';
    protected $fillable = ['lahan_id', 'produk_id', 'tanggal_panen', 'jumlah', 'harga_per_satuan', 'kualitas'];
    protected $casts = ['tanggal_panen' => 'date'];

    public function lahan(): BelongsTo { return $this->belongsTo(Lahan::class, 'lahan_id'); }
    public function produk(): BelongsTo { return $this->belongsTo(Produk::class, 'produk_id'); }
    public function pesanan(): HasMany { return $this->hasMany(Pesanan::class, 'panen_id'); }
}
