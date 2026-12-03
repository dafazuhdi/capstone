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

    /**
     * Pastikan modul praktikum yang diperlukan tersedia di database (idempoten).
     */
    public static function ensureDefaultModules(): void
    {
        $catalog = [
            'basis_data' => [
                7 => 'Keamanan Basis Data, Hak Akses & Backup',
            ],
            'algoritma' => [
                1 => 'Pengenalan Algoritma, Flowchart & Tipe Data',
                2 => 'Percabangan (If-Else & Switch-Case)',
                3 => 'Perulangan (For, While & Do-While)',
                4 => 'Array & Manipulasi String',
                5 => 'Fungsi, Prosedur & Rekursi',
                7 => 'Pointer, Struct & Pengolahan File',
            ],
            'pemrograman_web' => [
                1 => 'HTML5 & Struktur Semantik Web',
                2 => 'CSS3, Flexbox, Grid & Responsive Design',
                3 => 'JavaScript Dasar & Manipulasi DOM',
                5 => 'Blade Template, Form & Validasi Request',
                6 => 'Eloquent ORM, Migration & CRUD Database',
                7 => 'Autentikasi, Session & REST API Dasar',
            ],
            'rpl' => [
                1 => 'Pengenalan SDLC & Model Proses Perangkat Lunak',
                2 => 'Analisis Kebutuhan & Software Requirement Specification',
                3 => 'Pemodelan Data & Data Flow Diagram (DFD)',
                4 => 'Use Case & Activity Diagram',
                5 => 'Class Diagram & Sequence Diagram (UML)',
                6 => 'Perancangan Arsitektur & Antarmuka Pengguna (UI/UX)',
                7 => 'Pengujian Perangkat Lunak (Black-Box & White-Box)',
            ],
        ];

        foreach (MataPraktikum::all() as $mp) {
            $nama = strtolower($mp->nama);
            $kode = strtolower($mp->kode);
            $modules = null;

            if (str_contains($nama, 'basis data')) {
                $modules = $catalog['basis_data'];
            } elseif (str_contains($nama, 'algoritma')) {
                $modules = $catalog['algoritma'];
            } elseif (str_contains($nama, 'pemrograman web')) {
                $modules = $catalog['pemrograman_web'];
            } elseif (str_contains($nama, 'rekayasa perangkat lunak') || trim($nama) === 'rpl' || str_contains($kode, 'rpl')) {
                $modules = $catalog['rpl'];
            }

            if ($modules !== null) {
                foreach ($modules as $nomor => $judul) {
                    static::firstOrCreate(
                        ['mata_praktikum_id' => $mp->id, 'nomor' => $nomor],
                        ['judul' => $judul]
                    );
                }
            }
        }
    }
}
