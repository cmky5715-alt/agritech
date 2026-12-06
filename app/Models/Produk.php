<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';
    protected $fillable = ['nama_produk', 'kategori', 'satuan'];

    public function panen(): HasMany { return $this->hasMany(Panen::class, 'produk_id'); }
    public function ulasan(): HasMany { return $this->hasMany(UlasanProduk::class, 'produk_id'); }
}
