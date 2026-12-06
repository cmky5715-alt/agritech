<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distributor extends Model
{
    protected $table = 'distributor';
    protected $fillable = ['nama_distributor', 'no_hp', 'alamat', 'jenis_usaha'];

    public function pesanan(): HasMany { return $this->hasMany(Pesanan::class, 'distributor_id'); }
    public function ulasan(): HasMany { return $this->hasMany(UlasanProduk::class, 'distributor_id'); }
}
