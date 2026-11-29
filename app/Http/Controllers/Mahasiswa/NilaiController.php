<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\NilaiKomponen;
use App\Models\Pengumpulan;
use App\Services\NilaiService;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    use ResolvesKelas;

    /** Tanpa ?kelas, utamakan kelas yang sudah memiliki nilai. */
    private function kelasDefault(Request $request, $daftar)
    {
        if ($request->query('kelas')) {
            return $this->kelasTerpilih($request, $daftar);
        }
        $uid = $request->user()->id;

        return $daftar->first(fn ($k) => NilaiKomponen::where('kelas_id', $k->id)->where('user_id', $uid)->exists()
            || Pengumpulan::where('user_id', $uid)->whereNotNull('nilai')->whereIn('tugas_id', $k->tugas()->pluck('id'))->exists()) ?? $daftar->first();
    }

    public function nilai(Request $request, NilaiService $svc)
    {
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasDefault($request, $daftar);
        $rincian = $kelas ? $svc->rincian($kelas, $request->user()) : null;

        // Catatan feedback terbaru dari asisten (komponen manual atau tugas)
        $feedback = null;
        if ($kelas) {
            $fk = NilaiKomponen::where('kelas_id', $kelas->id)->where('user_id', $request->user()->id)->whereNotNull('feedback')->latest('updated_at')->first();
            $fp = Pengumpulan::whereIn('tugas_id', $kelas->tugas()->pluck('id'))->where('user_id', $request->user()->id)->whereNotNull('feedback')->latest('dinilai_at')->first();
            $feedback = $fk?->feedback ?? $fp?->feedback;
        }

        return view('mahasiswa.nilai', compact('daftar', 'kelas', 'rincian', 'feedback'));
    }

    public function perkembangan(Request $request, NilaiService $svc)
    {
        $user = $request->user();
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasDefault($request, $daftar);

        $modul = collect();
        $kehadiran = ['persen' => 0];
        $terkumpul = ['kumpul' => 0, 'total' => 0, 'persen' => 0];
        if ($kelas) {
            $kehadiran = $svc->kehadiran($kelas, $user);
            $tugas = $kelas->tugas()->with('modul')->orderBy('deadline')->get();
            $punya = Pengumpulan::where('user_id', $user->id)->whereIn('tugas_id', $tugas->pluck('id'))->get()->keyBy('tugas_id');
            $terkumpul = ['kumpul' => $punya->count(), 'total' => $tugas->count(), 'persen' => $tugas->count() ? round($punya->count() / $tugas->count() * 100) : 0];

            $modul = $tugas->filter(fn ($t) => $punya->get($t->id)?->nilai !== null)->groupBy(fn ($t) => $t->modul?->nomor ?? 0)->map(function ($g, $nomor) use ($punya) {
                $you = $g->avg(fn ($t) => $punya->get($t->id)->nilai);
                $avg = Pengumpulan::whereIn('tugas_id', $g->pluck('id'))->whereNotNull('nilai')->avg('nilai');
                $first = $g->first();

                return ['m' => $nomor ? 'Modul '.$nomor : 'Tugas', 'judul' => $first->modul?->judul ?? $first->judul, 'you' => round($you), 'avg' => round($avg)];
            })->sortKeys()->values();
        }
        $tren = $modul->count() > 1 ? $modul->last()['you'] - $modul->first()['you'] : 0;
        $rekomendasi = $modul->sortBy('you')->take(2)->values();

        return view('mahasiswa.perkembangan', compact('daftar', 'kelas', 'modul', 'kehadiran', 'terkumpul', 'tren', 'rekomendasi'));
    }
}
