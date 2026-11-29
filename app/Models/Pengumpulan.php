<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumpulan extends Model
{
    protected $table = 'pengumpulan';
    protected $fillable = ['tugas_id', 'user_id', 'file_path', 'file_name', 'repo_link', 'catatan', 'submitted_at', 'nilai', 'feedback', 'dinilai_at', 'penilai_id'];
    protected $casts = ['submitted_at' => 'datetime', 'dinilai_at' => 'datetime', 'nilai' => 'float'];

    public function tugas(): BelongsTo { return $this->belongsTo(Tugas::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function terlambat(): bool { return $this->submitted_at->gt($this->tugas->deadline); }
}
