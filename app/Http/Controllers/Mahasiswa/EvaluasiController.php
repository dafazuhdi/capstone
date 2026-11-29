<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Evaluasi;
use App\Models\EvaluasiPeserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluasiController extends Controller
{
    use ResolvesKelas;

    public function index(Request $request)
    {
        $daftar = $this->kelasSaya($request);
        $sudah = EvaluasiPeserta::where('user_id', $request->user()->id)->pluck('kelas_id')->all();

        return view('mahasiswa.evaluasi', compact('daftar', 'sudah'));
    }

    public function simpan(Request $request)
    {
        $user = $request->user();
        $rule = ['required', 'integer', 'between:1,5'];
        $data = $request->validate([
            'kelas' => ['required', 'integer'],
            'rating_materi' => $rule, 'rating_waktu' => $rule, 'rating_asisten' => $rule, 'rating_feedback' => $rule,
            'pengalaman' => ['nullable', 'string', 'max:3000'],
            'saran' => ['nullable', 'string', 'max:3000'],
        ], ['kelas.required' => 'Pilih kelas praktikum yang dievaluasi.', 'rating_*.required' => 'Seluruh penilaian bintang wajib diisi.']);

        abort_unless($user->kelasDiikuti()->where('kelas.id', $data['kelas'])->exists(), 403, 'Anda bukan peserta kelas tersebut.');
        if (EvaluasiPeserta::where('kelas_id', $data['kelas'])->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Anda sudah mengirim evaluasi untuk kelas ini.');
        }

        // Jawaban disimpan TANPA user_id (anonim); pengisi dicatat terpisah hanya untuk mencegah pengisian ganda.
        DB::transaction(function () use ($data, $user) {
            Evaluasi::create(['kelas_id' => $data['kelas'], 'rating_materi' => $data['rating_materi'], 'rating_waktu' => $data['rating_waktu'],
                'rating_asisten' => $data['rating_asisten'], 'rating_feedback' => $data['rating_feedback'], 'pengalaman' => $data['pengalaman'] ?? null, 'saran' => $data['saran'] ?? null]);
            EvaluasiPeserta::create(['kelas_id' => $data['kelas'], 'user_id' => $user->id]);
        });

        return redirect()->route('mahasiswa.evaluasi')->with('success', 'Terima kasih! Evaluasi Anda terkirim secara anonim.');
    }
}
