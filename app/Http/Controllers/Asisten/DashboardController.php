<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Services\AsistenService;
use App\Services\MahasiswaService;
use App\Services\NilaiService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ResolvesKelas;

    public function index(Request $request, AsistenService $as, NilaiService $nilai, MahasiswaService $mhs)
    {
        $user = $request->user();
        // Asisten hanya melihat kelas yang sudah ditugaskan oleh Laboran
        $daftar = $this->kelasSaya($request);
        $kelasId = (int) $request->query('kelas', 0);
        if ($kelasId) {
            abort_unless($daftar->contains('id', $kelasId), 403);
        }
        $kelas = $kelasId ? $daftar->where('id', $kelasId)->values() : $daftar;

        $totalPraktikan = \DB::table('kelas_mahasiswa')->whereIn('kelas_id', $kelas->pluck('id'))->distinct()->count('user_id');
        $rataHadir = $as->rataHadir($kelas, $nilai);
        $menunggu = $as->menungguNilai($kelas)->count();

        $sesi = $kelas->map(function ($k) use ($mhs) {
            $waktu = $mhs->sesiBerikutnya($k);

            return (object) ['kelas' => $k, 'waktu' => $waktu, 'pertemuan' => $mhs->pertemuanPada($k, $waktu), 'jumlah' => $k->mahasiswa()->count()];
        })->sortBy('waktu')->values();

        // "Modul berjalan": modul dari pertemuan terakhir yang sudah berlangsung pada kelas terdekat
        $berjalan = null;
        if ($sesi->first()) {
            $berjalan = $sesi->first()->kelas->pertemuan()->with('modul')->whereDate('tanggal', '<=', today())->whereNotNull('modul_id')->orderByDesc('nomor')->first()?->modul;
        }
        $tugasMenunggu = $as->tugasTerbanyakMenunggu($kelas);
        $nomorTugas = $tugasMenunggu && $tugasMenunggu->menunggu_count ? $as->nomorTugas($tugasMenunggu) : null;

        return view('asisten.dashboard', compact('daftar', 'kelasId', 'kelas', 'totalPraktikan', 'rataHadir', 'menunggu', 'sesi', 'berjalan', 'tugasMenunggu', 'nomorTugas'));
    }
}
