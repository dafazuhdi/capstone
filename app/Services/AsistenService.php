<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Pengumpulan;
use App\Models\Presensi;
use Illuminate\Support\Collection;

class AsistenService
{
    /** Tingkat kehadiran gabungan (hadir / total catatan yang seharusnya) untuk sekumpulan kelas. */
    public function rataHadir(Collection $kelas, NilaiService $nilai): ?float
    {
        $hadir = $total = 0;
        foreach ($kelas as $k) {
            $p = $nilai->pertemuanBerjalan($k);
            $mhs = $k->mahasiswa()->count();
            $total += $p->count() * $mhs;
            $hadir += Presensi::whereIn('pertemuan_id', $p->pluck('id'))->where('status', 'hadir')->count();
        }

        return $total ? round($hadir / $total * 100, 1) : null;
    }

    /** Berkas yang sudah dikumpulkan tetapi belum dinilai. */
    public function menungguNilai(Collection $kelas)
    {
        return Pengumpulan::whereNull('nilai')->whereHas('tugas', fn ($q) => $q->whereIn('kelas_id', $kelas->pluck('id')));
    }

    /** Tugas dengan berkas belum dinilai terbanyak. */
    public function tugasTerbanyakMenunggu(Collection $kelas)
    {
        return \App\Models\Tugas::with('kelas.mataPraktikum')->whereIn('kelas_id', $kelas->pluck('id'))
            ->withCount(['pengumpulan as menunggu_count' => fn ($q) => $q->whereNull('nilai')])->orderByDesc('menunggu_count')->first();
    }

    /** Nomor urut tugas dalam kelasnya (berdasarkan waktu pembuatan). */
    public function nomorTugas(\App\Models\Tugas $tugas): int
    {
        return \App\Models\Tugas::where('kelas_id', $tugas->kelas_id)->where('id', '<=', $tugas->id)->count();
    }
}
