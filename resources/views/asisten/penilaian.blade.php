@extends('layouts.app', [
    'role' => 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'asisten.penilaian'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 7:1963) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                AKADEMIK
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Penilaian Praktikan
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Koreksi berkas laporan dan masukkan nilai praktikan secara real-time.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('asisten.penilaian.export', ['kelas' => $kelas?->id, 'komponen' => $komponen]) }}"
                    class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-xs font-bold text-[#475569] shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Export Excel</span>
            </a>
            <button type="submit" form="gradeForm"
                    class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <span>Simpan Semua Nilai</span>
            </button>
        </div>
    </div>

    <!-- Filter & Penugasan Selection Banner -->
    <div class="p-6 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm space-y-4">
        <form method="GET" action="{{ route('asisten.penilaian') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">Pilih Kelas Praktikum</label>
                <select name="kelas" onchange="this.form.komponen.value=''; this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-[#dce2ea] text-xs font-bold text-[#172033] bg-white focus:outline-none focus:border-[#1d4ed8]">
                        @foreach($daftar as $k)
                            <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->label() }}</option>
                        @endforeach
                    </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">Komponen Penugasan</label>
                <select name="komponen" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-[#dce2ea] text-xs font-bold text-[#172033] bg-white focus:outline-none focus:border-[#1d4ed8]">
                        @foreach($opsi as $kode => $label)
                            <option value="{{ $kode }}" @selected($komponen === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">Bobot Nilai</label>
                <div class="py-2 px-3.5 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs font-bold text-[#1d4ed8]">
                    {{ $bobot }}% dari Nilai Akhir ({{ str_starts_with((string) $komponen, 'tugas:') ? 'Tugas Modul' : ($opsi[$komponen] ?? '-') }})
                </div>
            </div>
        </form>

        <div class="pt-3 border-t border-[#f1f5f9] flex flex-wrap items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-4">
                <span>{{ $tugas ? 'Terkumpul' : 'Praktikan' }}: <strong class="text-[#172033]">{{ $baris->count() }}{{ $tugas ? ' / '.$kelas->mahasiswa()->count().' Berkas' : '' }}</strong></span>
                <span>•</span>
                <span>Sudah Dinilai: <strong class="text-emerald-600">{{ $dinilai }}</strong></span>
                <span>•</span>
                <span>Menunggu Koreksi: <strong class="text-amber-600">{{ $baris->count() - $dinilai }}</strong></span>
            </div>
            <div class="text-[11px] text-[#758197]">
                Nilai masuk ke rekapitulasi semester setelah Anda menekan Simpan.
            </div>
        </div>
    </div>

    <!-- Grading Table (Figma node 7:1980) -->
    <form id="gradeForm" method="POST" action="{{ route('asisten.penilaian.simpan') }}">
    @csrf
    <input type="hidden" name="kelas" value="{{ $kelas?->id }}"><input type="hidden" name="komponen" value="{{ $komponen }}">
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                        <th class="py-3 px-4 w-12">No</th>
                        <th class="py-3 px-4">NIM</th>
                        <th class="py-3 px-4">Nama Praktikan</th>
                        <th class="py-3 px-4">Berkas Tugas</th>
                        <th class="py-3 px-4 text-center w-28">Nilai (0-100)</th>
                        <th class="py-3 px-4">Catatan Feedback untuk Mahasiswa</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($baris as $r)
                        <tr class="hover:bg-[#f8fafc] transition {{ $r->nilai === null ? 'bg-amber-50/20' : '' }}">
                            <td class="py-3 px-4 text-[#758197] font-medium">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-[#1d4ed8]">{{ $r->user->identifier }}</td>
                            <td class="py-3 px-4 font-bold text-[#172033]">{{ $r->user->name }}</td>
                            <td class="py-3 px-4">
                                @if($r->sub)
                                    <a href="{{ route('asisten.penilaian.berkas', $r->sub) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1d4ed8] hover:underline">
                                        <span>{{ $r->sub->file_name }}</span>
                                        @if($r->sub->terlambat())<span class="text-[10px] text-rose-600 font-bold">(terlambat)</span>@endif
                                    </a>
                                @else
                                    <span class="text-[#94a3b8]">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" step="0.01" min="0" max="100" name="nilai[{{ $r->user->id }}]" value="{{ old('nilai.'.$r->user->id, $r->nilai !== null ? (float) $r->nilai : '') }}" placeholder="0-100"
                                       class="w-20 py-1 px-2 text-xs font-bold text-center rounded-lg border {{ $r->nilai !== null ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'border-[#cbd5e1]' }} focus:border-[#1d4ed8] focus:ring-1 focus:ring-[#1d4ed8] focus:outline-none" />
                            </td>
                            <td class="py-3 px-4">
                                <input type="text" name="feedback[{{ $r->user->id }}]" maxlength="1000" value="{{ old('feedback.'.$r->user->id, $r->feedback) }}" placeholder="Tuliskan catatan evaluasi..."
                                       class="w-full py-1 px-2.5 text-xs text-[#334155] rounded-lg border border-transparent hover:border-[#cbd5e1] focus:border-[#1d4ed8] focus:bg-white focus:outline-none bg-transparent" />
                            </td>
                            <td class="py-3 px-4 text-center">
                                <x-badge :type="$r->nilai !== null ? 'success' : 'warning'">{{ $r->nilai !== null ? 'Dinilai' : 'Belum' }}</x-badge>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-xs text-[#8994a6]">Belum ada berkas atau praktikan untuk dinilai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#f1f5f9] flex items-center justify-between text-xs text-[#758197]">
            <span>Menampilkan {{ $baris->count() }} {{ $tugas ? 'mahasiswa yang mengumpulkan' : 'praktikan' }}</span>
            <button type="submit"
                    class="px-5 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-bold transition shadow-sm">
                Simpan Penilaian
            </button>
        </div>
    </div>
    </form>
</div>
@endsection