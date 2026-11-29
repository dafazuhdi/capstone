<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';
    protected $fillable = ['kelas_id', 'nomor', 'tanggal', 'modul_id', 'materi', 'token', 'token_expires_at'];
    protected $casts = ['tanggal' => 'date', 'token_expires_at' => 'datetime'];

    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }
    public function modul(): BelongsTo { return $this->belongsTo(Modul::class); }
    public function presensi(): HasMany { return $this->hasMany(Presensi::class); }

    public function tokenAktif(): bool
    {
        return $this->token && $this->token_expires_at && $this->token_expires_at->isFuture();
    }
}
