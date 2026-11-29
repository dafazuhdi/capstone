<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluasiPeserta extends Model
{
    protected $table = 'evaluasi_peserta';
    protected $fillable = ['kelas_id', 'user_id'];
}
