<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemupukan extends Model
{
    protected $table = 'pemupukan';
    protected $fillable = ['lahan_id', 'pupuk_id', 'tanggal_pemupukan', 'jumlah_kg', 'catatan'];
    protected $casts = ['tanggal_pemupukan' => 'date'];

    public function lahan(): BelongsTo { return $this->belongsTo(Lahan::class, 'lahan_id'); }
    public function pupuk(): BelongsTo { return $this->belongsTo(Pupuk::class, 'pupuk_id'); }
}
