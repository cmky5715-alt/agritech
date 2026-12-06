<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lahan extends Model
{
    protected $table = 'lahan';
    protected $fillable = ['petani_id', 'lokasi', 'luas_hektar', 'jenis_tanah'];

    public function petani(): BelongsTo { return $this->belongsTo(Petani::class, 'petani_id'); }
    public function panen(): HasMany { return $this->hasMany(Panen::class, 'lahan_id'); }
    public function pemupukan(): HasMany { return $this->hasMany(Pemupukan::class, 'lahan_id'); }
}
