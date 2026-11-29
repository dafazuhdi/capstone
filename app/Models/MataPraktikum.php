<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPraktikum extends Model
{
    protected $table = 'mata_praktikum';
    protected $fillable = ['kode', 'nama'];

    public function kelas(): HasMany { return $this->hasMany(Kelas::class); }
    public function modul(): HasMany { return $this->hasMany(Modul::class)->orderBy('nomor'); }
}
