@extends('layouts.app', [
    'role' => $role ?? 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => ($role ?? 'asisten').'.rekap'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 24:3065) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                DOKUMEN RESMI
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Rekap & Laporan Praktikum
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Buat, pratinjau, dan unduh laporan presensi serta rekapitulasi nilai mahasiswa.
            </p>
        </div>
        <div>
            <a href="{{ route(($role ?? 'asisten').'.rekap.hasil') }}"
               class="px-4 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
                <span>Buka Pratinjau Laporan</span>
            </a>
        </div>
    </div>

    <!-- Filter Generator Card (Figma node 24:3075) -->
    <div class="bg-white rounded-3xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm">
        <h3 class="text-sm font-bold text-[#172033] pb-4 border-b border-[#f1f5f9] flex items-center gap-2">
            <svg class="w-4 h-4 text-[#1d4ed8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
            <span>Konfigurasi Laporan Praktikum</span>
        </h3>

        <form action="{{ route(($role ?? 'asisten').'.rekap.hasil') }}" method="GET" class="mt-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Jenis Laporan -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Jenis Laporan yang Dibuat <span class="text-rose-500">*</span>
                    </label>
                    <select name="type" required class="w-full py-2.5 px-3.5 text-xs font-bold text-[#172033] rounded-xl border border-[#dce2ea] bg-white focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">
                        @foreach($jenis as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kelas Praktikum -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Mata Praktikum & Kelas <span class="text-rose-500">*</span>
                    </label>
                    <select name="kelas" required class="w-full py-2.5 px-3.5 text-xs font-bold text-[#172033] rounded-xl border border-[#dce2ea] bg-white focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">
                        @foreach($daftar as $k)
                            <option value="{{ $k->id }}">{{ $k->label() }} (Dosen: {{ $k->dosen?->name ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Periode Semester -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Rentang Waktu / Sesi Pertemuan <span class="text-rose-500">*</span>
                    </label>
                    <select name="session" required class="w-full py-2.5 px-3.5 text-xs font-semibold text-[#172033] rounded-xl border border-[#dce2ea] bg-white focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">
                        <option value="full" selected>Seluruh Semester</option>
                        <option value="mid">Tengah Semester (Pertemuan 1 sampai {{ intdiv(config('lab.pertemuan_per_semester'), 2) }})</option>
                        <option value="last">Akhir Semester (Pertemuan {{ intdiv(config('lab.pertemuan_per_semester'), 2) + 1 }} dan seterusnya)</option>
                    </select>
                </div>

                <!-- Format Output -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Format Dokumen Hasil Cetak <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="p-2 rounded-xl border border-[#dce2ea] text-center text-xs font-bold cursor-pointer hover:bg-[#f8fafc] flex items-center justify-center gap-1.5">
                            <input type="radio" name="format" value="pdf" checked class="text-[#1d4ed8]">
                            <span>PDF</span>
                        </label>
                        <label class="p-2 rounded-xl border border-[#dce2ea] text-center text-xs font-bold cursor-pointer hover:bg-[#f8fafc] flex items-center justify-center gap-1.5">
                            <input type="radio" name="format" value="xlsx" class="text-[#1d4ed8]">
                            <span>Excel</span>
                        </label>
                        <label class="p-2 rounded-xl border border-[#dce2ea] text-center text-xs font-bold cursor-pointer hover:bg-[#f8fafc] flex items-center justify-center gap-1.5">
                            <input type="radio" name="format" value="csv" class="text-[#1d4ed8]">
                            <span>CSV</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#f1f5f9] flex items-center justify-end">
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-md shadow-blue-600/20 flex items-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 6 2 18 2 18 9"/>
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                        <rect width="12" height="8" x="6" y="14"/>
                    </svg>
                    <span>Generate & Pratinjau Laporan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Riwayat Dokumen Yang Telah Dibuat (Figma node 24:3090) -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#172033]">Arsip Laporan yang Pernah Diterbitkan</h3>
            <span class="text-xs text-[#758197]">Tersimpan di server lab</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                        <th class="py-3 px-4">Nama Dokumen Laporan</th>
                        <th class="py-3 px-4">Mata Praktikum / Kelas</th>
                        <th class="py-3 px-4">Tanggal Dibuat</th>
                        <th class="py-3 px-4">Format</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($arsip as $a)
                        <tr class="hover:bg-[#f8fafc] transition">
                            <td class="py-3.5 px-4 font-bold text-[#172033]">{{ $a->nama }}</td>
                            <td class="py-3.5 px-4 text-[#475569]">{{ $a->kelas?->label() }}</td>
                            <td class="py-3.5 px-4 text-[#758197]">{{ $a->created_at->translatedFormat('d M Y, H.i') }}</td>
                            <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md font-bold text-[10px] border {{ ['pdf' => 'bg-rose-50 text-rose-700 border-rose-200', 'xlsx' => 'bg-emerald-50 text-emerald-700 border-emerald-200'][$a->format] ?? 'bg-slate-50 text-slate-700 border-slate-200' }}">{{ strtoupper($a->format) }}</span></td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route(($role ?? 'asisten').'.rekap.hasil', ['type' => $a->jenis, 'kelas' => $a->kelas_id, 'session' => $a->rentang, 'format' => $a->format, 'buka' => 1]) }}" class="font-bold text-[#1d4ed8] hover:underline">Buka &rarr;</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-xs text-[#8994a6]">Belum ada laporan yang diterbitkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
