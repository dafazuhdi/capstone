@extends('layouts.app', [
    'role' => 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'asisten.dashboard'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 7:37) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                RINGKASAN UTAMA
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Dashboard Asisten
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Ikhtisar aktivitas Laboratorium Praktikum Sistem Informasi Semester Ganjil 2026.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('asisten.dashboard') }}"><select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                <option value="">Semua Kelas Diampu</option>
                @foreach($daftar as $k)
                    <option value="{{ $k->id }}" @selected($kelasId === $k->id)>{{ $k->label() }}</option>
                @endforeach
            </select></form>
            <a href="{{ route('asisten.presensi') }}"
               class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span>Buka Presensi Sesi</span>
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards (Figma node 7:50) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card
            title="Total Praktikan"
            :value="$totalPraktikan"
            :subtitle="$kelas->count().' kelas aktif diampu'"
            icon="users"
            color="blue" />

        <x-stat-card
            title="Rata-rata Hadir"
            :value="$rataHadir !== null ? number_format($rataHadir, 1, ',', '.').'%' : '-'"
            subtitle="Kehadiran seluruh pertemuan"
            icon="check-circle"
            color="emerald" />

        <x-stat-card
            title="Tugas Menunggu Nilai"
            :value="$menunggu"
            :subtitle="$tugasMenunggu && $menunggu ? 'Tugas '.$nomorTugas.' '.$tugasMenunggu->kelas->mataPraktikum->nama : 'Semua sudah dinilai'"
            icon="file-text"
            color="amber" />

        <x-stat-card
            title="Modul Berjalan"
            :value="$berjalan ? 'Modul '.$berjalan->nomor : '-'"
            :subtitle="$berjalan ? $berjalan->judul : 'Belum ada modul'"
            icon="clock"
            color="purple" />
    </div>

    <!-- Main Grid: Jadwal Sesi Mengajar & Quick Tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Jadwal Asistensi & Praktikum Minggu Ini -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm">
            <div class="flex items-center justify-between pb-4 border-b border-[#f1f5f9]">
                <div>
                    <h3 class="text-sm font-bold text-[#172033]">Jadwal Sesi Praktikum yang Diampu</h3>
                    <p class="text-xs text-[#8994a6] mt-0.5">Pantau kesiapan ruang lab dan asisten pendamping.</p>
                </div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-[#1d4ed8] border border-blue-200">
                    Ganjil 2026
                </span>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                            <th class="py-3 px-4">Hari & Waktu</th>
                            <th class="py-3 px-4">Ruang Lab</th>
                            <th class="py-3 px-4">Mata Praktikum & Modul</th>
                            <th class="py-3 px-4">Kelas</th>
                            <th class="py-3 px-4">Praktikan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        @forelse($sesi as $x)
                            <tr class="hover:bg-[#f8fafc] {{ $loop->first ? 'bg-blue-50/30' : '' }} transition">
                                <td class="py-3.5 px-4">
                                    <span class="font-bold {{ $loop->first ? 'text-[#1d4ed8]' : 'text-[#475569]' }}">{{ $x->kelas->hariNama() }}, {{ $x->kelas->jamLabel() }}</span>
                                    @if($loop->first)<span class="block text-[10px] text-emerald-600 font-semibold">Sesi Berikutnya</span>@endif
                                </td>
                                <td class="py-3.5 px-4 font-bold text-[#172033]">{{ $x->kelas->ruang }}</td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-[#172033]">{{ $x->kelas->mataPraktikum->nama }}</div>
                                    @if($x->pertemuan)<div class="text-[11px] text-[#758197]">{{ $x->pertemuan->modul ? $x->pertemuan->modul->label() : $x->pertemuan->materi }}</div>@endif
                                </td>
                                <td class="py-3.5 px-4 font-bold text-[#1d4ed8]">Kelas {{ $x->kelas->nama }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#475569]">{{ $x->jumlah }} Mhs</td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('asisten.presensi', ['kelas' => $x->kelas->id]) }}"
                                       class="px-3 py-1.5 rounded-lg bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-bold text-[11px] transition inline-block">
                                        Presensi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-xs text-[#8994a6]">Belum Ada Kelas Praktikum</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Aksi Cepat & Notifikasi Tugas -->
        <div class="space-y-4">
            <!-- Quick Action Card -->
            <div class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm">
                <h3 class="text-sm font-bold text-[#172033] pb-3 border-b border-[#f1f5f9]">
                    Menu Aksi Cepat
                </h3>
                <div class="mt-4 space-y-2.5">
                    <a href="{{ route('asisten.praktikan.tambah') }}"
                       class="p-3 rounded-xl border border-[#e2e8f0] hover:border-[#1d4ed8] hover:bg-[#f8fafc] transition flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#eff6ff] text-[#1d4ed8] flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <line x1="19" y1="8" x2="19" y2="14"/>
                                    <line x1="22" y1="11" x2="16" y2="11"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#172033] group-hover:text-[#1d4ed8]">Tambah Praktikan</span>
                        </div>
                        <svg class="w-4 h-4 text-[#94a3b8] group-hover:text-[#1d4ed8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>

                    <a href="{{ route('asisten.tugas.create') }}"
                       class="p-3 rounded-xl border border-[#e2e8f0] hover:border-[#059669] hover:bg-[#f0fdf4] transition flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#ecfdf5] text-[#059669] flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="12" y1="5" x2="12" y2="19"/>
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#172033] group-hover:text-[#059669]">Buat Tugas Modul Baru</span>
                        </div>
                        <svg class="w-4 h-4 text-[#94a3b8] group-hover:text-[#059669]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>

                    <a href="{{ route('asisten.penilaian') }}"
                       class="p-3 rounded-xl border border-[#e2e8f0] hover:border-amber-500 hover:bg-[#fffbeb] transition flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#fef3c7] text-[#d97706] flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="8" r="6"/>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#172033] group-hover:text-amber-600">Input Nilai Mahasiswa</span>
                        </div>
                        <svg class="w-4 h-4 text-[#94a3b8] group-hover:text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>

                    <a href="{{ route('asisten.rekap') }}"
                       class="p-3 rounded-xl border border-[#e2e8f0] hover:border-purple-500 hover:bg-[#faf5ff] transition flex items-center justify-between group">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-[#f3e8ff] text-[#7c3aed] flex items-center justify-center">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="6 9 6 2 18 2 18 9"/>
                                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                    <rect width="12" height="8" x="6" y="14"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-[#172033] group-hover:text-purple-600">Cetak Rekap Nilai</span>
                        </div>
                        <svg class="w-4 h-4 text-[#94a3b8] group-hover:text-purple-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Pending Review Card -->
            <div class="p-5 rounded-2xl bg-amber-50/70 border border-amber-200">
                <div class="flex items-center gap-2 text-xs font-bold text-amber-800">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>{{ $menunggu }} Berkas Menunggu Koreksi</span>
                </div>
                <p class="text-xs text-amber-700 mt-1">
                    @if($tugasMenunggu && $menunggu)Tugas {{ $nomorTugas }}: {{ $tugasMenunggu->judul }} ({{ $tugasMenunggu->kelas->label() }}) memiliki {{ $tugasMenunggu->menunggu_count }} berkas yang belum dinilai.@else Seluruh berkas yang terkumpul sudah dinilai.@endif
                </p>
                <div class="mt-3">
                    <a href="{{ $tugasMenunggu && $menunggu ? route('asisten.penilaian', ['kelas' => $tugasMenunggu->kelas_id, 'komponen' => 'tugas:'.$tugasMenunggu->id]) : route('asisten.penilaian') }}" class="text-xs font-bold text-[#1d4ed8] hover:underline">
                        {{ $tugasMenunggu && $menunggu ? 'Buka Penilaian Tugas '.$nomorTugas : 'Buka Penilaian' }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
