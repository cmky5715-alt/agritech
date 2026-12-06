<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petani extends Model
{
    protected $table = 'petani';
    protected $fillable = ['nama_petani', 'no_hp', 'alamat', 'kelompok_tani'];

    public function lahan(): HasMany
    {
        return $this->hasMany(Lahan::class, 'petani_id');
    }
}
