<?php

namespace App\Http\Controllers\Asisten;

use App\Http\Controllers\Concerns\ResolvesKelas;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Modul;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TugasController extends Controller
{
    use ResolvesKelas;

    public function index(Request $request)
    {
        $daftar = $this->kelasSaya($request);
        $kelas = $this->kelasTerpilih($request, $daftar);
        $tugas = $kelas ? $kelas->tugas()->with('modul')->withCount(['pengumpulan', 'pengumpulan as dinilai_count' => fn ($q) => $q->whereNotNull('nilai')])->orderBy('created_at')->get() : collect();
        $total = $kelas ? $kelas->mahasiswa()->count() : 0;
        $nomor = $tugas->pluck('id')->flip();

        $semuaKelas = $daftar->pluck('id');
        $stat = [
            'aktif' => \App\Models\Tugas::whereIn('kelas_id', $semuaKelas)->count(),
            'menunggu' => \App\Models\Pengumpulan::whereNull('nilai')->whereHas('tugas', fn ($q) => $q->whereIn('kelas_id', $semuaKelas))->count(),
            'dinilai' => \App\Models\Pengumpulan::whereNotNull('nilai')->whereHas('tugas', fn ($q) => $q->whereIn('kelas_id', $semuaKelas))->count(),
            'terkumpul' => \App\Models\Pengumpulan::whereHas('tugas', fn ($q) => $q->whereIn('kelas_id', $semuaKelas))->count(),
        ];

        return view('asisten.tugas.index', compact('daftar', 'kelas', 'tugas', 'total', 'nomor', 'stat'));
    }

    public function create(Request $request)
    {
        Modul::ensureDefaultModules();
        $daftar = $this->kelasSaya($request);
        $modul = Modul::whereIn('mata_praktikum_id', $daftar->pluck('mata_praktikum_id'))->with('mataPraktikum')->orderBy('mata_praktikum_id')->orderBy('nomor')->get()->groupBy(fn ($m) => $m->mataPraktikum->nama);

        return view('asisten.tugas.create', compact('daftar', 'modul'));
    }

    public function store(Request $request)
    {
        $daftar = $this->kelasSaya($request);
        $data = $request->validate([
            'kelas' => ['required', 'integer', Rule::in($daftar->pluck('id'))],
            'modul' => ['required', 'integer', 'exists:modul,id'],
            'judul' => ['required', 'string', 'max:200'],
            'deadline' => ['required', 'date', 'after:now'],
            'max_size' => ['required', 'integer', Rule::in([5, 10, 20])],
            'format' => ['required', 'array', 'min:1'], 'format.*' => ['in:pdf,sql,zip'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'modul_file' => ['nullable', 'file', 'mimes:pdf,zip', 'max:20480'],
        ], ['deadline.after' => 'Tenggat harus berada di masa depan.', 'format.required' => 'Pilih minimal satu format berkas.', 'modul_file.mimes' => 'Lampiran modul harus PDF atau ZIP.']);

        $kelas = $daftar->firstWhere('id', (int) $data['kelas']);
        abort_unless(Modul::where('id', $data['modul'])->where('mata_praktikum_id', $kelas->mata_praktikum_id)->exists(), 422, 'Modul tidak sesuai dengan mata praktikum kelas.');

        $tugas = Tugas::create([
            'kelas_id' => $kelas->id, 'modul_id' => $data['modul'], 'judul' => $data['judul'], 'deskripsi' => $data['deskripsi'],
            'deadline' => $data['deadline'], 'max_size_mb' => $data['max_size'], 'allowed_formats' => array_values($data['format']),
            'lampiran_path' => $request->file('modul_file')?->store('lampiran-tugas', 'local'), 'created_by' => $request->user()->id,
        ]);
        ActivityLog::catat($request->user(), 'tugas', 'Tugas Modul Baru Diterbitkan', '"'.$tugas->judul.'" berhasil diterbitkan untuk '.$kelas->label().'.', $kelas->id);

        return redirect()->route('asisten.tugas', ['kelas' => $kelas->id])->with('success', 'Tugas "'.$tugas->judul.'" berhasil diterbitkan.');
    }
}
