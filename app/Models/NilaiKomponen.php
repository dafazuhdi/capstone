<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKomponen extends Model
{
    protected $table = 'nilai_komponen';
    protected $fillable = ['kelas_id', 'user_id', 'komponen', 'nilai', 'feedback', 'penilai_id'];
    protected $casts = ['nilai' => 'float'];
}
