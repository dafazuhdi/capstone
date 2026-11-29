@extends('layouts.app', [
    'role' => $role ?? 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => ($role ?? 'asisten').'.riwayat'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 7:2830) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                AUDIT LOG
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Riwayat Kegiatan Praktikum
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Jejak aktivitas pencatatan presensi, pengubahan nilai, dan pembuatan modul tugas.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route(($role ?? 'asisten').'.riwayat.unduh', request()->query()) }}"
                    class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-xs font-bold text-[#475569] shadow-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                <span>Unduh Log Aktivitas</span>
            </a>
        </div>
    </div>

    <!-- Filter Tabs (Figma node 7:2840) -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5">
            @foreach([null => 'Semua Aktivitas', 'presensi' => 'Presensi', 'penilaian' => 'Penilaian', 'tugas' => 'Tugas Modul'] as $kode => $label)
                <a href="{{ route(($role ?? 'asisten').'.riwayat', array_filter(['tipe' => $kode, 'periode' => $periode])) }}" class="px-3.5 py-1.5 rounded-xl {{ $tipe === $kode ? 'bg-[#1d4ed8] text-white font-bold' : 'hover:bg-[#f1f5f9] text-[#64748b] font-semibold' }} text-xs transition">{{ $label }}</a>
            @endforeach
        </div>

        <div>
            <form method="GET" action="{{ route(($role ?? 'asisten').'.riwayat') }}"><input type="hidden" name="tipe" value="{{ $tipe }}"><select name="periode" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-[#dce2ea] text-xs font-semibold text-[#172033] bg-[#f8fafc] focus:outline-none">
                @foreach($periodeList as $k => $label)
                    <option value="{{ $k }}" @selected($periode === (string) $k)>{{ $label }}</option>
                @endforeach
            </select></form>
        </div>
    </div>

    <!-- Timeline Activity List (Figma node 7:2850) -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6 sm:p-8">
        <div class="relative pl-6 space-y-8 before:absolute before:left-2.5 before:top-3 before:bottom-3 before:w-0.5 before:bg-[#e2e8f0]">
            
            @forelse($logs as $l)
                @php
                    $gaya = ['presensi' => ['bg-[#ecfdf5] border-emerald-500 text-emerald-600', '<polyline points="20 6 9 17 4 12"/>'],
                             'penilaian' => ['bg-amber-50 border-amber-500 text-amber-600', '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>'],
                             'tugas' => ['bg-blue-50 border-[#1d4ed8] text-[#1d4ed8]', '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>'],
                             'data' => ['bg-slate-50 border-slate-400 text-slate-600', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>']][$l->tipe] ?? ['bg-slate-50 border-slate-400 text-slate-600', '<circle cx="12" cy="12" r="3"/>'];
                    $peran = ['asisten' => 'Asisten Lab', 'mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen Pengampu', 'laboran' => 'Laboran'][$l->user?->role] ?? '';
                    $waktu = $l->created_at->isToday() ? 'Hari ini' : ($l->created_at->isYesterday() ? 'Kemarin' : $l->created_at->translatedFormat('d M Y'));
                @endphp
                <div class="relative flex items-start gap-4">
                    <div class="absolute -left-6 top-1 w-6 h-6 rounded-full {{ $gaya[0] }} border-2 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">{!! $gaya[1] !!}</svg>
                    </div>
                    <div class="flex-1 bg-[#f8fafc] rounded-2xl p-4 border border-[#e2e8f0]">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-[#172033]">{{ $l->judul }}</span>
                            <span class="text-[11px] font-semibold text-[#94a3b8]">{{ $waktu }}, {{ $l->created_at->format('H.i') }} WIB</span>
                        </div>
                        <p class="text-xs text-[#64748b]">{{ $l->deskripsi }}</p>
                        <div class="mt-2 text-[11px] text-[#1d4ed8] font-semibold">Oleh: {{ $l->user?->name ?? 'Sistem' }}{{ $peran ? ' ('.$peran.')' : '' }}</div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-[#8994a6] -ml-6 text-center">Belum ada aktivitas pada rentang ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
