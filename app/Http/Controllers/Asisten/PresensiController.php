<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pertemuan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PresensiController extends Controller
{
    use ResolvesKelas;

    public function index(Request $request)
    {
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasTerpilih($request, $daftar);
        $pertemuanList = $kelas ? $kelas->pertemuan()->with('modul')->get() : collect();
        $pertemuan = null;
        if ($pertemuanList->isNotEmpty()) {
            $pertemuan = $request->query('pertemuan')
                ? $pertemuanList->firstWhere('id', (int) $request->query('pertemuan'))
                : ($pertemuanList->first(fn ($p) => $p->tokenAktif()) ?? $pertemuanList->filter(fn ($p) => $p->tanggal->lte(today()))->last() ?? $pertemuanList->first());
            abort_if(! $pertemuan, 403);
        }

        $mahasiswa = $kelas ? $kelas->mahasiswa()->orderBy('name')->get() : collect();
        $presensi = $pertemuan ? Presensi::where('pertemuan_id', $pertemuan->id)->get()->keyBy('user_id') : collect();
        $hitung = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
        foreach ($mahasiswa as $m) {
            $hitung[$presensi->get($m->id)?->status ?? 'alpha']++;
        }

        return view('asisten.presensi', compact('daftar', 'kelas', 'pertemuanList', 'pertemuan', 'mahasiswa', 'presensi', 'hitung'));
    }

    public function token(Request $request)
    {
        $pertemuan = $this->pertemuanMilikku($request, (int) $request->input('pertemuan_id'));
        $abjad = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $kode = collect(range(1, 6))->map(fn () => $abjad[random_int(0, strlen($abjad) - 1)])->implode('');
        } while (Pertemuan::where('token', $kode)->where('token_expires_at', '>', now())->exists());

        $pertemuan->update(['token' => $kode, 'token_expires_at' => now()->addMinutes(config('lab.token_menit'))]);
        ActivityLog::catat($request->user(), 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan '.$pertemuan->nomor.' dibuat untuk '.$pertemuan->kelas->label().'.', $pertemuan->kelas_id);

        return redirect()->route('asisten.presensi', ['kelas' => $pertemuan->kelas_id, 'pertemuan' => $pertemuan->id])->with('success', 'Kode check-in baru aktif '.config('lab.token_menit').' menit.');
    }

    public function simpan(Request $request)
    {
        $pertemuan = $this->pertemuanMilikku($request, (int) $request->input('pertemuan_id'));
        $request->validate(['status' => ['required', 'array'], 'status.*' => ['in:hadir,izin,sakit,alpha'], 'catatan' => ['nullable', 'array'], 'catatan.*' => ['nullable', 'string', 'max:255']]);

        $anggota = $pertemuan->kelas->mahasiswa()->pluck('users.id');
        $disimpan = 0;
        foreach ($request->input('status') as $uid => $status) {
            if (! $anggota->contains((int) $uid)) {
                continue;
            }
            $catatan = trim((string) ($request->input('catatan')[$uid] ?? '')) ?: null;
            $ada = Presensi::where('pertemuan_id', $pertemuan->id)->where('user_id', $uid)->first();
            Presensi::updateOrCreate(['pertemuan_id' => $pertemuan->id, 'user_id' => (int) $uid], [
                'status' => $status, 'catatan' => $catatan, 'verifikator_id' => $request->user()->id,
                'checkin_at' => $status === 'hadir' ? ($ada?->checkin_at ?? now()) : null,
            ]);
            $disimpan++;
        }
        ActivityLog::catat($request->user(), 'presensi', 'Presensi Pertemuan '.$pertemuan->nomor.' Disimpan', $disimpan.' data kehadiran '.$pertemuan->kelas->label().' berhasil diverifikasi dan disimpan ke sistem.', $pertemuan->kelas_id);

        return redirect()->route('asisten.presensi', ['kelas' => $pertemuan->kelas_id, 'pertemuan' => $pertemuan->id])->with('success', "Presensi pertemuan {$pertemuan->nomor} tersimpan ($disimpan praktikan).");
    }

    private function pertemuanMilikku(Request $request, int $id): Pertemuan
    {
        $p = Pertemuan::with('kelas.mataPraktikum')->findOrFail($id);
        abort_unless($request->user()->kelasAsisten()->where('id', $p->kelas_id)->exists(), 403, 'Pertemuan ini bukan milik kelas yang Anda ampu.');

        return $p;
    }
}
