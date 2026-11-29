<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    protected $table = 'presensi';
    protected $fillable = ['pertemuan_id', 'user_id', 'status', 'checkin_at', 'catatan', 'verifikator_id'];
    protected $casts = ['checkin_at' => 'datetime'];

    public const STATUS = ['hadir', 'izin', 'sakit', 'alpha'];

    public function pertemuan(): BelongsTo { return $this->belongsTo(Pertemuan::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function verifikator(): BelongsTo { return $this->belongsTo(User::class, 'verifikator_id'); }
}
