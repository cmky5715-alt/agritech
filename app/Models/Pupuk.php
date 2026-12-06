<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pupuk extends Model
{
    protected $table = 'pupuk';
    protected $fillable = ['nama_pupuk', 'jenis_pupuk', 'stok_kg', 'harga_per_kg', 'deskripsi'];

    public function pemupukan(): HasMany { return $this->hasMany(Pemupukan::class, 'pupuk_id'); }
}
