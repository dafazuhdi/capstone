<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\LaporanArsip;
use App\Services\RekapService;
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RekapController extends Controller
{
    use ResolvesKelas;

    private function param(Request $request): array
    {
        $daftar = $this->kelasSaya($request);
        $type = array_key_exists($request->query('type'), RekapService::JENIS) ? $request->query('type') : 'presensi';
        $session = in_array($request->query('session'), ['full', 'mid', 'last'], true) ? $request->query('session') : 'full';
        $format = in_array($request->query('format'), ['pdf', 'xlsx', 'csv'], true) ? $request->query('format') : 'pdf';

        return [$daftar, $this->kelasTerpilih($request, $daftar), $type, $session, $format];
    }

    public function index(Request $request, string $role = 'asisten')
    {
        [$daftar] = $this->param($request);
        $arsip = LaporanArsip::with('kelas.mataPraktikum')->whereIn('kelas_id', $daftar->pluck('id'))->latest()->take(10)->get();

        return view('asisten.rekap', ['daftar' => $daftar, 'arsip' => $arsip, 'jenis' => RekapService::JENIS, 'role' => $role]);
    }

    public function hasil(Request $request, RekapService $svc, string $role = 'asisten')
    {
        [$daftar, $kelas, $type, $session, $format] = $this->param($request);
        abort_unless($kelas, 404, 'Belum ada kelas.');
        $laporan = $svc->build($kelas, $type, $session);

        if (! $request->boolean('buka')) {
            LaporanArsip::create(['user_id' => $request->user()->id, 'kelas_id' => $kelas->id, 'jenis' => $type, 'nama' => RekapService::JENIS[$type].' ('.$kelas->label().')', 'format' => $format, 'rentang' => $session]);
        }
        $kelas->loadMissing(['mataPraktikum', 'dosen', 'asisten']);

        return view('asisten.rekap-hasil', compact('kelas', 'laporan', 'type', 'session', 'format', 'role'));
    }

    public function unduh(Request $request, RekapService $svc)
    {
        [$daftar, $kelas, $type, $session, $format] = $this->param($request);
        abort_unless($kelas, 404);
        $laporan = $svc->build($kelas, $type, $session);
        $rows = array_merge([$laporan['kolom']], $laporan['baris']);
        $nama = Str::slug('rekap-'.$type.'-'.$kelas->label()).'-'.now()->format('Ymd');

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($rows) {
                $o = fopen('php://output', 'w');
                fwrite($o, "\xEF\xBB\xBF");
                foreach ($rows as $r) { fputcsv($o, $r); }
                fclose($o);
            }, $nama.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return response(Xlsx::write($rows, $laporan['sheet']), 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="'.$nama.'.xlsx"']);
    }
}
