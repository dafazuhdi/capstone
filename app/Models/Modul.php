<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Modul extends Model
{
    protected $table = 'modul';
    protected $fillable = ['mata_praktikum_id', 'nomor', 'judul'];

    public function mataPraktikum(): BelongsTo { return $this->belongsTo(MataPraktikum::class); }

    public function label(): string { return 'Modul '.$this->nomor.': '.$this->judul; }
}
