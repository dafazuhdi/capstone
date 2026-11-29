<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'kelas_id', 'tipe', 'judul', 'deskripsi'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }

    public static function catat(?User $user, string $tipe, string $judul, ?string $deskripsi = null, ?int $kelasId = null): self
    {
        return static::create(['user_id' => $user?->id, 'kelas_id' => $kelasId, 'tipe' => $tipe, 'judul' => $judul, 'deskripsi' => $deskripsi]);
    }
}
