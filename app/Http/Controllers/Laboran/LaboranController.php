<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Evaluasi;
use App\Models\Kelas;
use App\Models\Kendala;
use App\Models\MataPraktikum;
use App\Models\User;
use App\Services\KelasStatsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LaboranController extends Controller
{
    public function dashboard()
    {
        $hitung = ['total' => Kendala::count()] + collect(array_keys(config('lab.status_kendala')))
            ->mapWithKeys(fn ($s) => [$s => Kendala::where('status', $s)->count()])
            ->all();

        $aliasGroup = [
            'Lab Teknologi Informasi' => ['Lab Teknologi Informasi', 'Lab 1'],
            'Lab Business Inteligence System' => ['Lab Business Inteligence System', 'Lab 2'],
            'Lab Informatika Dasar' => ['Lab Informatika Dasar', 'Lab 4'],
            'Lab Jaringan dan Inovasi' => ['Lab Jaringan dan Inovasi', 'Lab 3'],
        ];

        $perRuang = collect(config('lab.ruang'))
            ->keys()
            ->map(function ($namaRuang) use ($aliasGroup) {
                $matching = $aliasGroup[$namaRuang] ?? [$namaRuang];
                $jml = Kendala::where('status', '!=', 'selesai')
                    ->whereIn('ruang', $matching)
                    ->count();
                return (object) ['ruang' => $namaRuang, 'jml' => $jml];
            })
            ->values();

        $terbaru = Kendala::with('pelapor')
            ->latest()
            ->take(5)
            ->get();
        $masukan = Evaluasi::count();

        $daftarLab = [
            ['nama' => 'Lab Teknologi Informasi', 'fokus' => 'Pemrograman Web, Rekayasa Perangkat Lunak, Basis Data C', 'ruang' => 'Lt. 1'],
            ['nama' => 'Lab Business Inteligence System', 'fokus' => 'Basis Data A & B, Analisis Data', 'ruang' => 'Lt. 2'],
            ['nama' => 'Lab Informatika Dasar', 'fokus' => 'Algoritma & Pemrograman', 'ruang' => 'Lt. 3'],
            ['nama' => 'Lab Jaringan dan Inovasi', 'fokus' => 'Jaringan Komputer, Hardware & Cloud', 'ruang' => 'Lt. 3'],
        ];

        return view('laboran.dashboard', compact('hitung', 'perRuang', 'terbaru', 'masukan', 'daftarLab'));
    }

    public function kendala(Request $request)
    {
        $status = $request->query('status');
        $ruang = $request->query('ruang');
        $hitung = ['total' => Kendala::count()] + collect(array_keys(config('lab.status_kendala')))
            ->mapWithKeys(fn ($s) => [$s => Kendala::where('status', $s)->count()])
            ->all();

        $aliasGroup = [
            'Lab Teknologi Informasi' => ['Lab Teknologi Informasi', 'Lab 1'],
            'Lab Business Inteligence System' => ['Lab Business Inteligence System', 'Lab 2'],
            'Lab Informatika Dasar' => ['Lab Informatika Dasar', 'Lab 4'],
            'Lab Jaringan dan Inovasi' => ['Lab Jaringan dan Inovasi', 'Lab 3'],
        ];

        $laporan = Kendala::with(['pelapor', 'penangan'])
            ->when(array_key_exists($status, config('lab.status_kendala')), fn ($q) => $q->where('status', $status))
            ->when($ruang && (array_key_exists($ruang, config('lab.ruang')) || isset($aliasGroup[$ruang])), function ($q) use ($ruang, $aliasGroup) {
                $targets = $aliasGroup[$ruang] ?? [$ruang];
                $q->whereIn('ruang', $targets);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('laboran.kendala', compact('laporan', 'hitung', 'status', 'ruang'));
    }

    public function updateKendala(Request $request, Kendala $kendala)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('lab.status_kendala')))],
            'tindak_lanjut' => ['nullable', 'string', 'max:255'],
        ], ['status.in' => 'Status tidak valid.']);
        $lama = $kendala->status;
        $kendala->update([
            'status' => $data['status'],
            'tindak_lanjut' => $data['tindak_lanjut'] ?: $kendala->tindak_lanjut,
            'ditangani_oleh' => $request->user()->id,
        ]);
        ActivityLog::catat($request->user(), 'data', 'Status Kendala Diperbarui', "{$kendala->judul}: " . config('lab.status_kendala')[$lama] . " → " . config('lab.status_kendala')[$data['status']] . ".");

        return back()->with('success', "Status laporan \"{$kendala->judul}\" diperbarui.");
    }

    public function foto(Kendala $kendala)
    {
        abort_unless($kendala->foto_path && Storage::disk('local')->exists($kendala->foto_path), 404);
        return Storage::disk('local')->response($kendala->foto_path);
    }

        /**
     * Show list of Asisten account submissions.
     */
    public function pengajuanAsisten(Request $request)
    {
        $status = $request->query('status'); // pending, active, rejected
        $query = User::where('role', 'asisten');
        if ($status) {
            $query->where('status', $status);
        }
        $pengajuan = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $hitung = [
            'total' => User::where('role', 'asisten')->count(),
            'pending' => User::where('role', 'asisten')->where('status', 'pending')->count(),
            'active' => User::where('role', 'asisten')->whereIn('status', ['active', 'aktif'])->count(),
            'rejected' => User::where('role', 'asisten')->where('status', 'rejected')->count(),
        ];

        return view('laboran.pengajuan-asisten', compact('pengajuan', 'hitung', 'status'));
    }

    public function masukan(Request $request, KelasStatsService $stats)
    {
        $kelas = Kelas::with('mataPraktikum')->get()->sortBy(fn ($k) => $k->mataPraktikum->nama . $k->nama)->values();
        $kelasId = (int) $request->query('kelas', 0);
        $ids = $kelasId && $kelas->contains('id', $kelasId) ? [$kelasId] : $kelas->pluck('id');
        return view('laboran.masukan', ['kelas' => $kelas, 'kelasId' => $kelasId, 'e' => $stats->evaluasi($ids)]);
    }

    /**
     * Show form & list to assign kelas to asisten.
     */
    public function showAssignKelas(Request $request)
    {
        $mataPraktikumId = (int) $request->query('mata_praktikum', 0);

        $asistens = User::where('role', 'asisten')
            ->whereIn('status', ['active', 'aktif'])
            ->with(['kelasAsisten' => fn ($q) => $q->with('mataPraktikum')->orderBy('hari')->orderBy('jam_mulai')])
            ->orderBy('name')
            ->get();

        $mataPraktikumList = MataPraktikum::orderBy('kode')->get();

        $kelasTersedia = Kelas::with(['mataPraktikum', 'dosen'])
            ->whereNull('asisten_id')
            ->when($mataPraktikumId, fn ($q) => $q->where('mata_praktikum_id', $mataPraktikumId))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        $kelasDitugaskan = Kelas::with(['mataPraktikum', 'asisten', 'dosen'])
            ->whereNotNull('asisten_id')
            ->when($mataPraktikumId, fn ($q) => $q->where('mata_praktikum_id', $mataPraktikumId))
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('laboran.assign-kelas', compact(
            'asistens',
            'mataPraktikumList',
            'mataPraktikumId',
            'kelasTersedia',
            'kelasDitugaskan'
        ));
    }

    /**
     * Assign selected kelas to an asisten.
     */
    public function assignKelas(Request $request)
    {
        $data = $request->validate([
            'asisten_id' => ['required', Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'asisten')->whereIn('status', ['active', 'aktif']))],
            'kelas_ids' => ['required', 'array', 'min:1'],
            'kelas_ids.*' => ['exists:kelas,id'],
        ], [
            'asisten_id.required' => 'Pilih asisten terlebih dahulu.',
            'kelas_ids.required' => 'Pilih minimal satu kelas praktikum.',
        ]);

        $asisten = User::findOrFail($data['asisten_id']);

        DB::transaction(function () use ($asisten, $data) {
            foreach ($data['kelas_ids'] as $kelasId) {
                $kelas = Kelas::where('id', $kelasId)->firstOrFail();
                $kelas->asisten_id = $asisten->id;
                $kelas->save();
            }
        });

        ActivityLog::catat($request->user(), 'data', 'Penugasan Kelas', "Laboran menugaskan " . count($data['kelas_ids']) . " kelas kepada asisten {$asisten->name} ({$asisten->email}).");
        return back()->with('success', "Kelas berhasil ditugaskan ke asisten {$asisten->name}.");
    }

    /**
     * Update assigned asisten for a kelas.
     */
    public function updateAssignKelas(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'asisten_id' => ['nullable', Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'asisten')->whereIn('status', ['active', 'aktif']))],
        ]);

        $kelas->load('mataPraktikum');
        $asistenId = $data['asisten_id'] ?: null;
        $kelas->asisten_id = $asistenId;
        $kelas->save();

        if ($asistenId) {
            $asisten = User::find($asistenId);
            ActivityLog::catat($request->user(), 'data', 'Perubahan Penugasan Kelas', "Penugasan {$kelas->label()} diubah ke asisten {$asisten->name}.", $kelas->id);
            return back()->with('success', "Penugasan {$kelas->label()} diperbarui ke {$asisten->name}.");
        }

        ActivityLog::catat($request->user(), 'data', 'Pembatalan Penugasan Kelas', "Penugasan {$kelas->label()} dibatalkan.", $kelas->id);
        return back()->with('success', "Penugasan {$kelas->label()} dibatalkan.");
    }

    /**
     * Unassign a kelas from its asisten.
     */
    public function unassignKelas(Request $request, Kelas $kelas)
    {
        abort_unless($kelas->asisten_id, 404);
        $kelas->load('mataPraktikum');
        $kelas->asisten_id = null;
        $kelas->save();
        ActivityLog::catat($request->user(), 'data', 'Pembatalan Penugasan Kelas', "Laboran membatalkan penugasan {$kelas->label()}.", $kelas->id);
        return back()->with('success', "Penugasan {$kelas->label()} dibatalkan.");
    }

    public function approveAsisten(Request $request, User $user)
    {
        abort_unless($user->role === 'asisten', 404);
        $user->update([
            'status' => 'active',
            'rejection_reason' => null,
        ]);
        ActivityLog::catat($request->user(), 'data', 'Pengajuan Asisten Disetujui', "Akun asisten {$user->name} ({$user->email}) disetujui.");
        return back()->with('success', "Pengajuan akun Asisten {$user->name} disetujui dan sekarang aktif.");
    }

    public function rejectAsisten(Request $request, User $user)
    {
        abort_unless($user->role === 'asisten', 404);
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);
        $user->update([
            'status' => 'rejected',
            'rejection_reason' => trim($data['rejection_reason']),
        ]);
        ActivityLog::catat($request->user(), 'data', 'Pengajuan Asisten Ditolak', "Akun asisten {$user->name} ({$user->email}) ditolak: {$data['rejection_reason']}");
        return back()->with('success', "Pengajuan akun Asisten {$user->name} ditolak.");
    }
}
