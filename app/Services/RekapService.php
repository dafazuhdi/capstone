<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Evaluasi;
use App\Models\Kelas;
use App\Models\Pengumpulan;
use App\Models\Presensi;

/** Menyusun data laporan rekap (presensi/nilai/evaluasi/audit) untuk pratinjau, cetak, dan ekspor. */
class RekapService
{
    public const JENIS = [
        'presensi' => 'Rekapitulasi Presensi & Nilai Akhir Lengkap',
        'nilai' => 'Laporan Rincian Nilai per Komponen Tugas',
        'evaluasi' => 'Laporan Hasil Survei Evaluasi & Kepuasan',
        'audit' => 'Log Riwayat Aktivitas & Presensi',
    ];

    public function __construct(private NilaiService $nilai) {}

    public function sesi(Kelas $kelas, string $session)
    {
        $p = $this->nilai->pertemuanBerjalan($kelas);
        $tengah = intdiv(config('lab.pertemuan_per_semester'), 2);

        return match ($session) {
            'mid' => $p->filter(fn ($x) => $x->nomor <= $tengah)->values(),
            'last' => $p->filter(fn ($x) => $x->nomor > $tengah)->values(),
            default => $p,
        };
    }

    public function sesiLabel(Kelas $kelas, string $session): string
    {
        $p = $this->sesi($kelas, $session);

        return $p->isEmpty() ? 'Belum ada pertemuan' : ($session === 'full' ? 'Seluruh Semester' : ($session === 'mid' ? 'Tengah Semester' : 'Akhir Semester')).' (Pertemuan '.$p->first()->nomor.' sampai '.$p->last()->nomor.')';
    }

    public function build(Kelas $kelas, string $type, string $session): array
    {
        return match ($type) {
            'nilai' => $this->nilaiTugas($kelas),
            'evaluasi' => $this->evaluasi($kelas),
            'audit' => $this->audit($kelas),
            default => $this->presensi($kelas, $session),
        };
    }

    private function presensi(Kelas $kelas, string $session): array
    {
        $pertemuan = $this->sesi($kelas, $session);
        $mhs = $kelas->mahasiswa()->orderBy('name')->get();
        $pres = Presensi::whereIn('pertemuan_id', $pertemuan->pluck('id'))->get()->groupBy('user_id');
        $b = config('lab.bobot');
        $kolom = array_merge(['No', 'NIM', 'Nama Praktikan'], $pertemuan->map(fn ($p) => 'P'.$p->nomor)->all(), ['% Hadir', 'Tugas ('.$b['tugas'].'%)', 'Kuis ('.$b['kuis'].'%)', 'Proyek ('.$b['proyek'].'%)', 'Ujian ('.$b['ujian'].'%)', 'Akhir', 'Grade']);
        $baris = [];
        foreach ($mhs as $i => $m) {
            $r = $this->nilai->rincian($kelas, $m);
            $map = ['hadir' => 'V', 'izin' => 'I', 'sakit' => 'S', 'alpha' => 'A'];
            $stat = $pertemuan->map(fn ($p) => $map[optional($pres->get($m->id))->firstWhere('pertemuan_id', $p->id)->status ?? 'alpha'])->all();
            $f = fn ($v) => $v === null ? '-' : number_format($v, 1, ',', '.');
            $baris[] = array_merge([$i + 1, $m->identifier, $m->name], $stat, [$f($r['kehadiran']['persen']).'%', $f($r['komponen']['tugas']['nilai']), $f($r['komponen']['kuis']['nilai']), $f($r['komponen']['proyek']['nilai']), $f($r['komponen']['ujian']['nilai']), number_format($r['akhir'], 1, ',', '.'), $r['grade']]);
        }

        return ['type' => 'presensi', 'judul' => 'Rekapitulasi Presensi & Nilai Akhir Praktikum', 'kolom' => $kolom, 'baris' => $baris, 'statusDari' => 3, 'statusSampai' => 3 + $pertemuan->count(), 'sorot' => count($kolom) - 2, 'sheet' => 'Presensi & Nilai', 'periode' => $this->sesiLabel($kelas, $session), 'catatan' => 'V = Hadir, I = Izin, S = Sakit, A = Alpha.'];
    }

    private function nilaiTugas(Kelas $kelas): array
    {
        $tugas = $kelas->tugas()->orderBy('created_at')->get();
        $mhs = $kelas->mahasiswa()->orderBy('name')->get();
        $subs = Pengumpulan::whereIn('tugas_id', $tugas->pluck('id'))->get()->groupBy('user_id');
        $kolom = array_merge(['No', 'NIM', 'Nama Praktikan'], $tugas->map(fn ($t, $i) => 'Tugas '.($i + 1))->all(), ['Rata-rata Tugas', 'Kuis', 'Proyek', 'Ujian']);
        $baris = [];
        foreach ($mhs as $i => $m) {
            $r = $this->nilai->rincian($kelas, $m);
            $nilaiTugas = $tugas->map(function ($t) use ($subs, $m) {
                $s = optional($subs->get($m->id))->firstWhere('tugas_id', $t->id);

                return $s ? ($s->nilai !== null ? number_format($s->nilai, 1, ',', '.') : 'Belum dinilai') : '-';
            })->all();
            $f = fn ($v) => $v === null ? '-' : number_format($v, 1, ',', '.');
            $baris[] = array_merge([$i + 1, $m->identifier, $m->name], $nilaiTugas, [$f($r['komponen']['tugas']['nilai']), $f($r['komponen']['kuis']['nilai']), $f($r['komponen']['proyek']['nilai']), $f($r['komponen']['ujian']['nilai'])]);
        }

        return ['type' => 'nilai', 'judul' => 'Rincian Nilai per Komponen Tugas Praktikum', 'kolom' => $kolom, 'baris' => $baris, 'statusDari' => null, 'statusSampai' => null, 'sorot' => null, 'sheet' => 'Rincian Nilai', 'periode' => 'Seluruh Semester', 'catatan' => 'Tanda "-" berarti belum mengumpulkan.'];
    }

    private function evaluasi(Kelas $kelas): array
    {
        $ev = Evaluasi::where('kelas_id', $kelas->id)->get();
        $kolom = ['No', 'Aspek Penilaian', 'Rata-rata (1-5)', 'Jumlah Responden'];
        $baris = [];
        foreach (['materi' => 'rating_materi', 'waktu' => 'rating_waktu', 'asisten' => 'rating_asisten', 'feedback' => 'rating_feedback'] as $k => $f) {
            $baris[] = [count($baris) + 1, config('lab.evaluasi')[$k], $ev->count() ? number_format($ev->avg($f), 2, ',', '.') : '-', $ev->count()];
        }
        foreach ($ev->filter(fn ($e) => $e->pengalaman || $e->saran) as $e) {
            $baris[] = ['', 'Masukan: '.trim(($e->pengalaman ? $e->pengalaman.' ' : '').($e->saran ? '| Saran: '.$e->saran : '')), '', ''];
        }

        return ['type' => 'evaluasi', 'judul' => 'Hasil Survei Evaluasi & Kepuasan Praktikum', 'kolom' => $kolom, 'baris' => $baris, 'statusDari' => null, 'statusSampai' => null, 'sorot' => null, 'sheet' => 'Evaluasi', 'periode' => 'Seluruh Semester', 'catatan' => 'Jawaban evaluasi bersifat anonim.'];
    }

    private function audit(Kelas $kelas): array
    {
        $logs = ActivityLog::with('user')->where('kelas_id', $kelas->id)->latest()->get();
        $baris = $logs->map(fn ($l, $i) => [$i + 1, $l->created_at->translatedFormat('d M Y H.i'), ucfirst($l->tipe), $l->judul.($l->deskripsi ? ' — '.$l->deskripsi : ''), $l->user?->name ?? 'Sistem'])->all();

        return ['type' => 'audit', 'judul' => 'Log Riwayat Aktivitas & Presensi', 'kolom' => ['No', 'Waktu', 'Jenis', 'Aktivitas', 'Oleh'], 'baris' => $baris, 'statusDari' => null, 'statusSampai' => null, 'sorot' => null, 'sheet' => 'Log Aktivitas', 'periode' => 'Seluruh Semester', 'catatan' => ''];
    }
}
