<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Pengumpulan;

/** Statistik kelas untuk Monitoring (Asisten/Dosen) dan Dashboard Dosen. */
class KelasStatsService
{
    public function __construct(private NilaiService $nilai) {}

    public function monitoring(Kelas $kelas): array
    {
        $rekap = $this->nilai->rekapKelas($kelas);
        $n = $rekap->count();
        $tugas = $kelas->tugas()->get();
        $berjalan = $tugas->filter(fn ($t) => $t->sudahLewat());

        $hadir = $n ? round($rekap->avg(fn ($r) => $r['kehadiran']['persen']), 1) : null;
        $kumpul = $n && $tugas->count() ? round(Pengumpulan::whereIn('tugas_id', $tugas->pluck('id'))->count() / ($n * $tugas->count()) * 100) : null;
        $rataNilai = $n ? round($rekap->avg('akhir'), 1) : null;

        $grup = ['A' => 0, 'B' => 0, 'C' => 0, 'DE' => 0];
        foreach ($rekap as $r) {
            $g = $r['grade'];
            $grup[$g === 'A' ? 'A' : (in_array($g, ['A-', 'B+', 'B']) ? 'B' : (in_array($g, ['C+', 'C']) ? 'C' : 'DE'))]++;
        }

        // Praktikan perlu perhatian: kehadiran mendekati batas minimum (<= minimum + 5) atau >= 2 tugas lewat tenggat belum dikumpulkan.
        $risiko = $rekap->filter(function ($r) use ($berjalan) {
            $kosong = $berjalan->count() - Pengumpulan::where('user_id', $r['user']->id)->whereIn('tugas_id', $berjalan->pluck('id'))->count();
            $r['kosong'] = $kosong;

            return $r['kehadiran']['total'] > 0 && ($r['kehadiran']['persen'] <= config('lab.kehadiran_minimum') + 5 || $kosong >= 2);
        })->map(function ($r) use ($berjalan) {
            $r['kosong'] = $berjalan->count() - Pengumpulan::where('user_id', $r['user']->id)->whereIn('tugas_id', $berjalan->pluck('id'))->count();

            return $r;
        })->values();

        return [
            'rekap' => $rekap, 'jumlah' => $n, 'hadir' => $hadir, 'kumpul' => $kumpul, 'rataNilai' => $rataNilai,
            'tugasSelesai' => $berjalan->count(), 'tugasTotal' => $tugas->count(),
            'grup' => $grup, 'lulus' => $n ? round($rekap->where('lulus', true)->count() / $n * 100) : null, 'risiko' => $risiko,
        ];
    }

    /** Ringkasan evaluasi anonim untuk sekumpulan kelas. */
    public function evaluasi($kelasIds): array
    {
        $ev = \App\Models\Evaluasi::with('kelas.mataPraktikum')->whereIn('kelas_id', $kelasIds)->latest()->get();
        $aspek = [];
        foreach (['materi' => 'rating_materi', 'waktu' => 'rating_waktu', 'asisten' => 'rating_asisten', 'feedback' => 'rating_feedback'] as $k => $f) {
            $aspek[$k] = ['label' => config('lab.evaluasi')[$k], 'avg' => $ev->count() ? round($ev->avg($f), 2) : null];
        }
        $total = $ev->count() ? round($ev->avg(fn ($e) => $e->rataRata()), 2) : null;
        $sebaran = collect([5, 4, 3, 2, 1])->mapWithKeys(fn ($n) => [$n => $ev->filter(fn ($e) => (int) round($e->rataRata()) === $n)->count()]);

        return ['jumlah' => $ev->count(), 'aspek' => $aspek, 'total' => $total, 'sebaran' => $sebaran, 'masukan' => $ev->filter(fn ($e) => $e->pengalaman || $e->saran)->values()];
    }
}
