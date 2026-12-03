<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Pertemuan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
            $pertemuan = ($request->query('pertemuan') ? $pertemuanList->firstWhere('id', (int) $request->query('pertemuan')) : null)
                ?? $pertemuanList->first(fn ($p) => $p->tokenAktif())
                ?? $pertemuanList->filter(fn ($p) => $p->tanggal && $p->tanggal->lte(today()))->last()
                ?? $pertemuanList->first();
        }

        $mahasiswa = $kelas ? $kelas->mahasiswa()->orderBy('name')->get() : collect();
        $presensi = $pertemuan ? Presensi::where('pertemuan_id', $pertemuan->id)->get()->keyBy('user_id') : collect();
        $hitung = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
        foreach ($mahasiswa as $m) {
            $hitung[$presensi->get($m->id)?->status ?? 'alpha']++;
        }

        $modulList = $kelas && $kelas->mataPraktikum ? $kelas->mataPraktikum->modul : collect();
        $nomorBerikutnya = $pertemuanList->isNotEmpty() ? ($pertemuanList->max('nomor') + 1) : 1;

        return view('asisten.presensi', compact('daftar', 'kelas', 'pertemuanList', 'pertemuan', 'mahasiswa', 'presensi', 'hitung', 'modulList', 'nomorBerikutnya'));
    }

    public function token(Request $request)
    {
        $pertemuan = $this->pertemuanMilikku($request, (int) $request->input('pertemuan_id'));

        if ($request->boolean('tutup')) {
            $pertemuan->update(['token' => null, 'token_expires_at' => null]);
            ActivityLog::catat($request->user(), 'presensi', 'Kode Check-In Ditutup', 'Kode check-in pertemuan '.$pertemuan->nomor.' ditutup untuk '.$pertemuan->kelas->label().'.', $pertemuan->kelas_id);

            return redirect()->route('asisten.presensi', ['kelas' => $pertemuan->kelas_id, 'pertemuan' => $pertemuan->id])->with('success', "Sesi check-in mandiri pertemuan {$pertemuan->nomor} telah ditutup.");
        }

        $abjad = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $kode = collect(range(1, 6))->map(fn () => $abjad[random_int(0, strlen($abjad) - 1)])->implode('');
        } while (Pertemuan::where('token', $kode)->where('token_expires_at', '>', now())->exists());

        $pertemuan->update(['token' => $kode, 'token_expires_at' => now()->addMinutes(config('lab.token_menit'))]);

        // Reset presensi pertemuan ini saat kode check-in baru dibuat agar mahasiswa tidak otomatis hadir
        Presensi::where('pertemuan_id', $pertemuan->id)->delete();

        ActivityLog::catat($request->user(), 'presensi', 'Kode Check-In Dibuat', 'Kode check-in pertemuan '.$pertemuan->nomor.' dibuat untuk '.$pertemuan->kelas->label().'.', $pertemuan->kelas_id);

        return redirect()->route('asisten.presensi', ['kelas' => $pertemuan->kelas_id, 'pertemuan' => $pertemuan->id])->with('success', "Kode check-in ({$kode}) aktif selama ".config('lab.token_menit').' menit. Data kehadiran sesi ini direset agar praktikan dapat check-in mandiri.');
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

    public function storePertemuan(Request $request)
    {
        $daftar = $this->kelasSaya($request);
        $data = $request->validate([
            'kelas_id' => ['required', 'integer', Rule::in($daftar->pluck('id'))],
            'nomor' => ['required', 'integer', 'min:1', 'max:50'],
            'tanggal' => ['required', 'date'],
            'materi' => ['nullable', 'string', 'max:255'],
            'modul_id' => ['nullable', 'integer', 'exists:modul,id'],
        ], [
            'kelas_id.required' => 'Kelas praktikum wajib dipilih.',
            'kelas_id.in' => 'Anda tidak memiliki akses ke kelas ini.',
            'nomor.required' => 'Nomor sesi pertemuan wajib diisi.',
            'nomor.integer' => 'Nomor sesi pertemuan harus berupa angka.',
            'tanggal.required' => 'Tanggal pelaksanaan sesi wajib diisi.',
            'tanggal.date' => 'Format tanggal pelaksanaan tidak valid.',
        ]);

        $kelas = $daftar->firstWhere('id', (int) $data['kelas_id']);

        $duplikat = Pertemuan::where('kelas_id', $kelas->id)->where('nomor', (int) $data['nomor'])->exists();
        if ($duplikat) {
            return back()->withInput()->with('error', "Pertemuan ke-{$data['nomor']} pada {$kelas->label()} sudah terdaftar.");
        }

        $pertemuan = Pertemuan::create([
            'kelas_id' => $kelas->id,
            'nomor' => (int) $data['nomor'],
            'tanggal' => $data['tanggal'],
            'materi' => $data['materi'] ? trim($data['materi']) : null,
            'modul_id' => ! empty($data['modul_id']) ? (int) $data['modul_id'] : null,
        ]);

        ActivityLog::catat(
            $request->user(),
            'presensi',
            'Sesi Pertemuan Ditambahkan',
            "Sesi pertemuan {$pertemuan->nomor} ({$pertemuan->tanggal->format('d/m/Y')}) berhasil ditambahkan ke {$kelas->label()}.",
            $kelas->id
        );

        return redirect()->route('asisten.presensi', ['kelas' => $kelas->id, 'pertemuan' => $pertemuan->id])
            ->with('success', "Sesi Pertemuan {$pertemuan->nomor} ({$pertemuan->tanggal->translatedFormat('d M Y')}) berhasil ditambahkan.");
    }

    public function updatePertemuan(Request $request, Pertemuan $pertemuan)
    {
        abort_unless($request->user()->kelasAsisten()->where('id', $pertemuan->kelas_id)->exists(), 403, 'Pertemuan ini bukan milik kelas yang Anda ampu.');

        $data = $request->validate([
            'nomor' => ['required', 'integer', 'min:1', 'max:50'],
            'tanggal' => ['required', 'date'],
            'materi' => ['nullable', 'string', 'max:255'],
            'modul_id' => ['nullable', 'integer', 'exists:modul,id'],
        ], [
            'nomor.required' => 'Nomor sesi pertemuan wajib diisi.',
            'nomor.integer' => 'Nomor sesi pertemuan harus berupa angka.',
            'tanggal.required' => 'Tanggal pelaksanaan sesi wajib diisi.',
            'tanggal.date' => 'Format tanggal pelaksanaan tidak valid.',
        ]);

        $duplikat = Pertemuan::where('kelas_id', $pertemuan->kelas_id)
            ->where('nomor', (int) $data['nomor'])
            ->where('id', '!=', $pertemuan->id)
            ->exists();
        if ($duplikat) {
            return back()->withInput()->with('error', "Nomor pertemuan {$data['nomor']} sudah digunakan pada kelas ini.");
        }

        $pertemuan->update([
            'nomor' => (int) $data['nomor'],
            'tanggal' => $data['tanggal'],
            'materi' => $data['materi'] ? trim($data['materi']) : null,
            'modul_id' => ! empty($data['modul_id']) ? (int) $data['modul_id'] : null,
        ]);

        ActivityLog::catat(
            $request->user(),
            'presensi',
            'Sesi Pertemuan Diperbarui',
            "Sesi pertemuan {$pertemuan->nomor} diperbarui pada {$pertemuan->kelas->label()}.",
            $pertemuan->kelas_id
        );

        return redirect()->route('asisten.presensi', ['kelas' => $pertemuan->kelas_id, 'pertemuan' => $pertemuan->id])
            ->with('success', "Sesi Pertemuan {$pertemuan->nomor} berhasil diperbarui.");
    }

    public function destroyPertemuan(Request $request, Pertemuan $pertemuan)
    {
        abort_unless($request->user()->kelasAsisten()->where('id', $pertemuan->kelas_id)->exists(), 403, 'Pertemuan ini bukan milik kelas yang Anda ampu.');

        $kelasId = $pertemuan->kelas_id;
        $nomor = $pertemuan->nomor;

        $pertemuan->presensi()->delete();
        $pertemuan->delete();

        ActivityLog::catat(
            $request->user(),
            'presensi',
            'Sesi Pertemuan Dihapus',
            "Sesi pertemuan {$nomor} berhasil dihapus dari sistem.",
            $kelasId
        );

        return redirect()->route('asisten.presensi', ['kelas' => $kelasId])
            ->with('success', "Sesi Pertemuan {$nomor} berhasil dihapus.");
    }

    private function pertemuanMilikku(Request $request, int $id): Pertemuan
    {
        $p = Pertemuan::with('kelas.mataPraktikum')->findOrFail($id);
        abort_unless($request->user()->kelasAsisten()->where('id', $p->kelas_id)->exists(), 403, 'Pertemuan ini bukan milik kelas yang Anda ampu.');

        return $p;
    }
}
