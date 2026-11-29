<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Kendala;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendalaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $semua = Kendala::with('pelapor');
        $hitung = ['total' => (clone $semua)->count()] + collect(array_keys(config('lab.status_kendala')))->mapWithKeys(fn ($s) => [$s => (clone $semua)->where('status', $s)->count()])->all();
        $laporan = (clone $semua)->when(in_array($status, array_keys(config('lab.status_kendala'))), fn ($q) => $q->where('status', $status))->latest()->paginate(15)->withQueryString();

        return view('mahasiswa.kendala.index', compact('laporan', 'hitung', 'status'));
    }

    public function create()
    {
        return view('mahasiswa.kendala.create');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'ruang' => ['required', Rule::in(array_keys(config('lab.ruang')))],
            'kategori' => ['required', Rule::in(array_keys(config('lab.kategori_kendala')))],
            'perangkat' => ['nullable', 'string', 'max:60'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'foto' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ], ['foto.max' => 'Ukuran foto maksimal 5 MB.', 'foto.image' => 'Berkas harus berupa gambar PNG/JPG/JPEG.']);

        $foto = $request->file('foto')?->store('kendala', 'local');
        $kendala = Kendala::create([...collect($data)->except('foto')->all(), 'user_id' => $request->user()->id, 'foto_path' => $foto, 'status' => 'baru']);
        ActivityLog::catat($request->user(), 'data', 'Laporan Kendala Baru', $kendala->judul.' ('.$kendala->ruang.')');

        return redirect()->route('mahasiswa.kendala')->with('success', 'Laporan kendala berhasil dikirim ke laboran.');
    }
}
