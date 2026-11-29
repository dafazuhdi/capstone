<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kendala extends Model
{
    protected $table = 'kendala';
    protected $fillable = ['user_id', 'judul', 'ruang', 'kategori', 'perangkat', 'deskripsi', 'foto_path', 'status', 'tindak_lanjut', 'ditangani_oleh'];

    public function pelapor(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function penangan(): BelongsTo { return $this->belongsTo(User::class, 'ditangani_oleh'); }

    public function badgeType(): string
    {
        return ['baru' => 'info', 'diproses' => 'warning', 'selesai' => 'success'][$this->status] ?? 'neutral';
    }

    public function statusLabel(): string { return config('lab.status_kendala')[$this->status] ?? $this->status; }

    public function ruangNama(): string
    {
        $alias = [
            'Lab 1' => 'Lab Teknologi Informasi',
            'Lab 2' => 'Lab Business Inteligence System',
            'Lab 3' => 'Lab Jaringan dan Inovasi',
            'Lab 4' => 'Lab Informatika Dasar',
        ];

        return $alias[$this->ruang] ?? (config('lab.ruang')[$this->ruang] ?? $this->ruang);
    }
}
