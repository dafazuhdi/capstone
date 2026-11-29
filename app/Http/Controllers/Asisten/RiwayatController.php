<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    use ResolvesKelas;

    private const PERIODE = ['7' => '7 Hari Terakhir', 'hari' => 'Hari Ini', 'bulan' => 'Bulan Ini', 'semester' => 'Seluruh Semester'];

    private function query(Request $request)
    {
        $kelasIds = $this->kelasSaya($request)->pluck('id');
        $tipe = in_array($request->query('tipe'), ['presensi', 'penilaian', 'tugas'], true) ? $request->query('tipe') : null;
        $periode = array_key_exists($request->query('periode'), self::PERIODE) ? $request->query('periode') : '7';

        $q = ActivityLog::with('user')->whereIn('kelas_id', $kelasIds)->when($tipe, fn ($x) => $x->where('tipe', $tipe));
        $q->when($periode === '7', fn ($x) => $x->where('created_at', '>=', now()->subDays(7)->startOfDay()))
            ->when($periode === 'hari', fn ($x) => $x->whereDate('created_at', today()))
            ->when($periode === 'bulan', fn ($x) => $x->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month));

        return [$q->latest(), $tipe, $periode];
    }

    public function index(Request $request, string $role = 'asisten')
    {
        [$q, $tipe, $periode] = $this->query($request);
        $logs = $q->paginate(20)->withQueryString();
        $periodeList = self::PERIODE;

        return view('asisten.riwayat', compact('logs', 'tipe', 'periode', 'periodeList', 'role'));
    }

    public function unduh(Request $request)
    {
        [$q] = $this->query($request);
        $baris = $q->get();

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Waktu', 'Jenis', 'Aktivitas', 'Keterangan', 'Oleh']);
            foreach ($baris as $l) {
                fputcsv($out, [$l->created_at->format('Y-m-d H:i'), $l->tipe, $l->judul, $l->deskripsi, $l->user?->name]);
            }
            fclose($out);
        }, 'log-aktivitas-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
