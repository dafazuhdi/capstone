<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pertemuan;
use App\Models\Presensi;
use App\Services\NilaiService;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    use ResolvesKelas;

    public function index(Request $request, NilaiService $nilai)
    {
        $user = $request->user();
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasTerpilih($request, $daftar);

        $sesiAktif = Pertemuan::with(['kelas.mataPraktikum', 'kelas.asisten', 'modul'])
            ->whereIn('kelas_id', $daftar->pluck('id'))->whereNotNull('token')->where('token_expires_at', '>', now())
            ->whereDoesntHave('presensi', fn ($q) => $q->where('user_id', $user->id))->first();

        $riwayat = collect();
        $ringkas = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'total' => 0, 'persen' => 0];
        if ($kelas) {
            $pertemuan = $nilai->pertemuanBerjalan($kelas);
            $presensi = Presensi::with('verifikator')->where('user_id', $user->id)->whereIn('pertemuan_id', $pertemuan->pluck('id'))->get()->keyBy('pertemuan_id');
            $riwayat = $pertemuan->map(fn ($p) => (object) ['pertemuan' => $p, 'presensi' => $presensi->get($p->id)]);
            foreach (['hadir', 'izin', 'sakit'] as $s) {
                $ringkas[$s] = $presensi->where('status', $s)->count();
            }
            $ringkas['alpha'] = $pertemuan->count() - $ringkas['hadir'] - $ringkas['izin'] - $ringkas['sakit'] + $presensi->where('status', 'alpha')->count();
            $ringkas['total'] = $pertemuan->count();
            $ringkas['persen'] = $ringkas['total'] ? round($ringkas['hadir'] / $ringkas['total'] * 100, 1) : 0;
        }

        return view('mahasiswa.presensi', compact('daftar', 'kelas', 'sesiAktif', 'riwayat', 'ringkas'));
    }

    public function checkin(Request $request)
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:6']], ['token.required' => 'Kode token wajib diisi.', 'token.size' => 'Kode token terdiri dari 6 karakter.']);
        $user = $request->user();

        $pertemuan = Pertemuan::whereIn('kelas_id', $user->kelasDiikuti()->pluck('kelas.id'))
            ->where('token', strtoupper($data['token']))->where('token_expires_at', '>', now())->first();

        if (! $pertemuan) {
            return back()->withInput()->with('error', 'Kode token tidak valid atau sudah kedaluwarsa.');
        }
        if (Presensi::where('pertemuan_id', $pertemuan->id)->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Anda sudah tercatat pada pertemuan ini.');
        }

        Presensi::create(['pertemuan_id' => $pertemuan->id, 'user_id' => $user->id, 'status' => 'hadir', 'checkin_at' => now(), 'verifikator_id' => $pertemuan->kelas->asisten_id]);
        ActivityLog::catat($user, 'presensi', 'Check-In Presensi', $user->name.' check-in pertemuan '.$pertemuan->nomor.'.', $pertemuan->kelas_id);

        return redirect()->route('mahasiswa.presensi', ['kelas' => $pertemuan->kelas_id])->with('success', 'Presensi pertemuan '.$pertemuan->nomor.' berhasil diverifikasi.');
    }
}
