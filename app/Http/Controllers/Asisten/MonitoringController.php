<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Services\KelasStatsService;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    use ResolvesKelas;

    /** Dipakai bersama oleh Asisten dan Dosen (view yang sama, data dibatasi per role). */
    public function index(Request $request, KelasStatsService $stats, string $role = 'asisten')
    {
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasTerpilih($request, $daftar);
        $data = $kelas ? $stats->monitoring($kelas) : null;

        return view('asisten.monitoring', compact('daftar', 'kelas', 'data', 'role'));
    }
}
