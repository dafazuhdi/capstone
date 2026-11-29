@extends('layouts.app', [
    'role' => 'laboran',
    'title' => $kelas ? 'Ubah Kelas Praktikum' : 'Tambah Kelas Praktikum',
    'active' => 'laboran.praktikum.index'
])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">PENGELOLAAN PRAKTIKUM</span>
            <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">
                {{ $kelas ? 'Ubah Kelas & Jadwal Praktikum' : 'Tambah Kelas & Jadwal Praktikum' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Isi detail mata praktikum, kelas, jadwal sesi, ruang lab, dan pengampu.</p>
        </div>
        <a href="{{ route('laboran.praktikum.index') }}" class="px-4 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-xs font-bold text-[#172033] transition">
            &larr; Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ $kelas ? route('laboran.praktikum.update', $kelas) : route('laboran.praktikum.store') }}"
          class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6 space-y-5">
        @csrf
        @if($kelas) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="mata_praktikum_id">Mata Praktikum <span class="text-rose-500">*</span></label>
                <select id="mata_praktikum_id" name="mata_praktikum_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
                    <option value="">-- Pilih Mata Praktikum --</option>
                    @foreach($mataPraktikumList as $mp)
                        <option value="{{ $mp->id }}" @selected((int) old('mata_praktikum_id', $kelas?->mata_praktikum_id) === $mp->id)>
                            {{ $mp->kode }} — {{ $mp->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="nama">Nama Kelas <span class="text-rose-500">*</span></label>
                <input id="nama" type="text" name="nama" required maxlength="20"
                       value="{{ old('nama', $kelas?->nama) }}" placeholder="Contoh: A, B, C"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="semester">Semester <span class="text-rose-500">*</span></label>
                <input id="semester" type="text" name="semester" required maxlength="30"
                       value="{{ old('semester', $kelas?->semester ?? $defaultSemester) }}" placeholder="Ganjil 2026"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="hari">Hari Pelaksanaan <span class="text-rose-500">*</span></label>
                <select id="hari" name="hari" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
                    @foreach($hariOptions as $num => $hariNama)
                        <option value="{{ $num }}" @selected((int) old('hari', $kelas?->hari ?? 1) === $num)>{{ $hariNama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="ruang">Ruang Laboratorium <span class="text-rose-500">*</span></label>
                <select id="ruang" name="ruang" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
                    <option value="">-- Pilih Ruang Lab --</option>
                    @foreach($ruangOptions as $key => $label)
                        <option value="{{ $key }}" @selected(old('ruang', $kelas?->ruang) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="jam_mulai">Jam Mulai <span class="text-rose-500">*</span></label>
                <input id="jam_mulai" type="time" name="jam_mulai" required
                       value="{{ old('jam_mulai', $kelas?->jam_mulai ? substr($kelas->jam_mulai, 0, 5) : '08:00') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="jam_selesai">Jam Selesai <span class="text-rose-500">*</span></label>
                <input id="jam_selesai" type="time" name="jam_selesai" required
                       value="{{ old('jam_selesai', $kelas?->jam_selesai ? substr($kelas->jam_selesai, 0, 5) : '10:00') }}"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="dosen_id">Dosen Pengampu</label>
                <select id="dosen_id" name="dosen_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($dosenList as $d)
                        <option value="{{ $d->id }}" @selected((int) old('dosen_id', $kelas?->dosen_id) === $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#172033] mb-1.5" for="asisten_id">Asisten Praktikum (Opsional)</label>
                <select id="asisten_id" name="asisten_id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]">
                    <option value="">-- Belum Ditugaskan --</option>
                    @foreach($asistenList as $a)
                        <option value="{{ $a->id }}" @selected((int) old('asisten_id', $kelas?->asisten_id) === $a->id)>{{ $a->name }} ({{ $a->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="pt-4 border-t border-[#f1f5f9] flex items-center justify-end gap-2">
            <a href="{{ route('laboran.praktikum.index') }}" class="px-4 py-2 rounded-xl border border-[#e2e8f0] text-xs font-bold text-[#64748b] hover:bg-[#f8fafc]">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm">
                {{ $kelas ? 'Simpan Perubahan' : 'Simpan Kelas Praktikum' }}
            </button>
        </div>
    </form>
</div>
@endsection
