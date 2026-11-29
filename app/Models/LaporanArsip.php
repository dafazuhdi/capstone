<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanArsip extends Model
{
    protected $table = 'laporan_arsip';
    protected $fillable = ['user_id', 'kelas_id', 'jenis', 'nama', 'format', 'rentang'];

    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }
}
