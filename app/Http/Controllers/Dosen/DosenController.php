<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Asisten\MonitoringController;
use App\Http\Controllers\Asisten\RekapController;
use App\Http\Controllers\Asisten\RiwayatController;
use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\KelasStatsService;
use App\Services\NilaiService;
use App\Services\RekapService;
use Illuminate\Http\Request;

/** Dosen: akses baca-saja terhadap kelas yang diampu. Halaman monitoring/riwayat/rekap memakai view yang sama dengan Asisten. */
class DosenController extends Controller
{
    use ResolvesKelas;

    public function dashboard(Request $request, KelasStatsService $stats, NilaiService $nilai)
    {
        $daftar = $this->kelasSaya($request);
        $kelasId = (int) $request->query('kelas', 0);
        abort_if($kelasId && ! $daftar->contains('id', $kelasId), 403);
        $kelas = $kelasId ? $daftar->where('id', $kelasId)->values() : $daftar;

        $ringkas = $kelas->map(fn ($k) => ['kelas' => $k, 's' => $stats->monitoring($k)]);
        $praktikan = $ringkas->sum(fn ($r) => $r['s']['jumlah']);
        $rata = fn ($key) => ($v = $ringkas->filter(fn ($r) => $r['s'][$key] !== null)->map(fn ($r) => [$r['s'][$key], $r['s']['jumlah']])) && $v->sum(1) ? round($v->sum(fn ($x) => $x[0] * $x[1]) / max(1, $v->sum(1)), 1) : null;
        $bobot = fn ($key) => ($tot = $ringkas->filter(fn ($r) => $r['s'][$key] !== null)->sum(fn ($r) => $r['s']['jumlah'])) ? round($ringkas->filter(fn ($r) => $r['s'][$key] !== null)->sum(fn ($r) => $r['s'][$key] * $r['s']['jumlah']) / $tot, 1) : null;
        $hadir = $bobot('hadir');
        $rataNilai = $bobot('rataNilai');
        $lulus = $bobot('lulus');
        $grup = collect(['A', 'B', 'C', 'DE'])->mapWithKeys(fn ($g) => [$g => $ringkas->sum(fn ($r) => $r['s']['grup'][$g])]);

        // Tren kehadiran per nomor pertemuan (gabungan kelas terpilih)
        $tren = [];
        foreach ($kelas as $k) {
            $mhs = max(1, $k->mahasiswa()->count());
            foreach ($nilai->pertemuanBerjalan($k) as $p) {
                $tren[$p->nomor]['h'] = ($tren[$p->nomor]['h'] ?? 0) + $p->presensi()->where('status', 'hadir')->count();
                $tren[$p->nomor]['t'] = ($tren[$p->nomor]['t'] ?? 0) + $mhs;
            }
        }
        ksort($tren);
        $tren = collect($tren)->map(fn ($x) => round($x['h'] / $x['t'] * 100, 1));

        $evaluasi = $stats->evaluasi($kelas->pluck('id'));
        $log = ActivityLog::with('user')->whereIn('kelas_id', $kelas->pluck('id'))->latest()->take(4)->get();

        return view('dosen.dashboard', compact('daftar', 'kelasId', 'ringkas', 'praktikan', 'hadir', 'rataNilai', 'lulus', 'grup', 'tren', 'evaluasi', 'log'));
    }

    public function evaluasi(Request $request, KelasStatsService $stats)
    {
        $daftar = $this->kelasSaya($request);
        $kelasId = (int) $request->query('kelas', 0);
        abort_if($kelasId && ! $daftar->contains('id', $kelasId), 403);
        $ids = $kelasId ? [$kelasId] : $daftar->pluck('id');

        return view('dosen.evaluasi', ['daftar' => $daftar, 'kelasId' => $kelasId, 'e' => $stats->evaluasi($ids)]);
    }

    public function monitoring(Request $request, KelasStatsService $stats) { return app(MonitoringController::class)->index($request, $stats, 'dosen'); }
    public function riwayat(Request $request) { return app(RiwayatController::class)->index($request, 'dosen'); }
    public function riwayatUnduh(Request $request) { return app(RiwayatController::class)->unduh($request); }
    public function rekap(Request $request) { return app(RekapController::class)->index($request, 'dosen'); }
    public function rekapHasil(Request $request, RekapService $svc) { return app(RekapController::class)->hasil($request, $svc, 'dosen'); }
    public function rekapUnduh(Request $request, RekapService $svc) { return app(RekapController::class)->unduh($request, $svc); }
}
