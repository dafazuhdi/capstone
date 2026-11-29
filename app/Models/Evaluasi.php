<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluasi extends Model
{
    protected $table = 'evaluasi';
    protected $fillable = ['kelas_id', 'rating_materi', 'rating_waktu', 'rating_asisten', 'rating_feedback', 'pengalaman', 'saran'];

    public function kelas(): BelongsTo { return $this->belongsTo(Kelas::class); }

    public function rataRata(): float
    {
        return ($this->rating_materi + $this->rating_waktu + $this->rating_asisten + $this->rating_feedback) / 4;
    }
}
