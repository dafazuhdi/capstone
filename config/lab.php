<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Domain Laboratorium Praktikum
|--------------------------------------------------------------------------
| Seluruh nilai di sini diturunkan dari prototype/Figma (lihat DOKUMENTASI.md)
| dan dapat disesuaikan tanpa mengubah kode.
*/

return [
    'semester' => env('LAB_SEMESTER', 'Ganjil 2026'),
    'tahun_akademik' => env('LAB_TAHUN_AKADEMIK', '2026/2027'),

    // Bobot komponen nilai akhir (total 100) - dari halaman "Nilai Praktikum".
    'bobot' => [
        'kehadiran' => 10,
        'tugas' => 35,
        'kuis' => 15,
        'proyek' => 20,
        'ujian' => 20,
    ],
    'komponen_label' => [
        'kehadiran' => 'Kehadiran & Partisipasi Aktif',
        'tugas' => 'Tugas & Laporan Praktikum',
        'kuis' => 'Kuis & Evaluasi Modul Mingguan',
        'proyek' => 'Proyek Akhir Praktikum',
        'ujian' => 'Ujian Responsi / Praktik Akhir',
    ],
    // Komponen yang dinilai manual oleh asisten (selain tugas).
    'komponen_manual' => ['kuis' => 'Kuis 1: Teori & Desain Basis Data', 'proyek' => 'Proyek Akhir Praktikum', 'ujian' => 'Ujian Responsi / Praktik Akhir'],

    // Skala predikat: batas bawah => huruf (urut menurun).
    'grade' => [85 => 'A', 84 => 'A-', 80 => 'B+', 70 => 'B', 65 => 'C+', 55 => 'C', 40 => 'D', 0 => 'E'],
    'predikat' => ['A' => 'Sangat Baik', 'A-' => 'Sangat Baik', 'B+' => 'Baik', 'B' => 'Baik', 'C+' => 'Cukup', 'C' => 'Cukup', 'D' => 'Kurang', 'E' => 'Sangat Kurang'],
    'nilai_lulus' => 55,          // minimal predikat C
    'nilai_target' => 70,         // "Target Nilai Minimum" pada halaman nilai mahasiswa
    'kehadiran_minimum' => 75,    // batas minimal kehadiran (%) - tata tertib praktikan

    'token_menit' => 30,          // masa berlaku kode check-in presensi
    'pertemuan_per_semester' => 8,

    'ruang' => [
        'Lab Teknologi Informasi' => 'Lab Teknologi Informasi',
        'Lab Business Inteligence System' => 'Lab Business Inteligence System',
        'Lab Informatika Dasar' => 'Lab Informatika Dasar',
        'Lab Jaringan dan Inovasi' => 'Lab Jaringan dan Inovasi',
    ],
    'kategori_kendala' => [
        'Komputer' => 'Komputer / PC / Monitor',
        'Jaringan' => 'Jaringan LAN / Internet',
        'AC' => 'Pendingin Ruangan (AC)',
        'Proyektor' => 'Proyektor / Kabel HDMI / Audio',
        'Software' => 'Software DBMS / Compiler / OS',
    ],
    'status_kendala' => ['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'],

    'evaluasi' => [
        'materi' => 'Kejelasan penyampaian materi dan instruksi modul praktikum',
        'waktu' => 'Kecukupan waktu praktikum untuk menyelesaikan tugas modul',
        'asisten' => 'Kesigapan asisten dalam membantu kendala teknis saat sesi lab',
        'feedback' => 'Kecepatan dan keterbukaan dalam memberikan feedback nilai',
    ],
];
