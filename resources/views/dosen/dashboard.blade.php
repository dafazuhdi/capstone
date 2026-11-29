@extends('layouts.app', [
    'role' => 'dosen',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'dosen.dashboard'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 22:2) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">RINGKASAN AKADEMIK</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">Dashboard Dosen Pengampu</h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Pantau capaian praktikum, kehadiran, dan kepuasan pada kelas yang Anda ampu — Semester {{ config('lab.semester') }}.</p>
        </div>
        <form method="GET" action="{{ route('dosen.dashboard') }}">
            <select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                <option value="">Semua Kelas Diampu</option>
                @foreach($daftar as $k)
                    <option value="{{ $k->id }}" @selected($kelasId === $k->id)>{{ $k->label() }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat-card title="Total Praktikan" :value="$praktikan" :subtitle="$ringkas->count().' kelas diampu'" color="blue" />
        <x-stat-card title="Rata-rata Kehadiran" :value="$hadir !== null ? number_format($hadir, 1, ',', '.').'%' : '-'" :subtitle="'Batas minimum '.config('lab.kehadiran_minimum').'%'" color="emerald" />
        <x-stat-card title="Rata-rata Nilai" :value="$rataNilai !== null ? number_format($rataNilai, 1, ',', '.') : '-'" subtitle="Nilai akhir sementara" color="purple" />
        <x-stat-card title="Tingkat Kelulusan" :value="$lulus !== null ? number_format($lulus, 0).'%' : '-'" :subtitle="'Nilai minimal '.config('lab.nilai_lulus')" color="amber" />
        <x-stat-card title="Kepuasan Praktikan" :value="$evaluasi['total'] !== null ? number_format($evaluasi['total'], 2, ',', '.').' / 5' : '-'" :subtitle="$evaluasi['jumlah'].' responden'" color="rose" />
        <x-stat-card title="Kelas Diampu" :value="$ringkas->count()" subtitle="Semester berjalan" color="blue" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tren kehadiran -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172033]">Tren Kehadiran per Pertemuan</h3>
            <p class="text-xs text-[#8994a6] mt-0.5">Persentase praktikan hadir pada tiap pertemuan.</p>
            @if($tren->count())
                @php
                    $n = $tren->count(); $w = 560; $h = 170;
                    $pts = $tren->values()->map(fn ($v, $i) => [round(20 + ($n > 1 ? $i * ($w - 40) / ($n - 1) : ($w - 40) / 2), 1), round($h - 15 - $v / 100 * ($h - 30), 1)]);
                @endphp
                <svg viewBox="0 0 {{ $w }} {{ $h + 20 }}" class="w-full mt-4">
                    @foreach([0, 50, 100] as $g)
                        <line x1="20" x2="{{ $w - 20 }}" y1="{{ $h - 15 - $g / 100 * ($h - 30) }}" y2="{{ $h - 15 - $g / 100 * ($h - 30) }}" stroke="#e2e8f0" stroke-dasharray="4"/>
                        <text x="0" y="{{ $h - 11 - $g / 100 * ($h - 30) }}" font-size="9" fill="#94a3b8">{{ $g }}</text>
                    @endforeach
                    <polyline fill="none" stroke="#1d4ed8" stroke-width="2.5" points="{{ $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ') }}"/>
                    @foreach($pts as $i => $p)
                        <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4" fill="#1d4ed8"/>
                        <text x="{{ $p[0] }}" y="{{ $h + 8 }}" font-size="10" text-anchor="middle" fill="#64748b">P{{ $tren->keys()[$i] }}</text>
                        <text x="{{ $p[0] }}" y="{{ $p[1] - 8 }}" font-size="9" text-anchor="middle" fill="#172033" font-weight="bold">{{ number_format($tren->values()[$i], 0) }}%</text>
                    @endforeach
                </svg>
            @else
                <p class="text-xs text-[#8994a6] py-10 text-center">Belum ada data kehadiran.</p>
            @endif
        </div>

        <!-- Distribusi predikat -->
        <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172033]">Distribusi Predikat Nilai</h3>
            @php $tot = max(1, $grup->sum()); $palet = ['A' => ['Predikat A', 'bg-emerald-500', 'text-emerald-600'], 'B' => ['Predikat B (A-, B+, B)', 'bg-blue-600', 'text-blue-600'], 'C' => ['Predikat C', 'bg-amber-500', 'text-amber-600'], 'DE' => ['Predikat D / E', 'bg-rose-500', 'text-rose-600']]; @endphp
            <div class="mt-4 space-y-3">
                @foreach($palet as $g => [$label, $bar, $txt])
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1"><span class="text-[#172033]">{{ $label }}</span><span class="{{ $txt }} font-bold">{{ $grup[$g] }} Mhs ({{ round($grup[$g] / $tot * 100) }}%)</span></div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]"><div class="h-full {{ $bar }} rounded-full" style="width: {{ round($grup[$g] / $tot * 100) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Ringkasan per kelas -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#172033]">Ringkasan per Kelas</h3>
            <a href="{{ route('dosen.monitoring') }}" class="text-xs font-bold text-[#1d4ed8] hover:underline">Monitoring lengkap &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead><tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                    <th class="py-3 px-4">Kelas</th><th class="py-3 px-4">Asisten</th><th class="py-3 px-4 text-center">Praktikan</th><th class="py-3 px-4 text-center">Kehadiran</th><th class="py-3 px-4 text-center">Rata-rata Nilai</th><th class="py-3 px-4 text-center">Kelulusan</th><th class="py-3 px-4 text-right">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($ringkas as $r)
                        <tr class="hover:bg-[#f8fafc] transition">
                            <td class="py-3 px-4 font-bold text-[#172033]">{{ $r['kelas']->label() }}</td>
                            <td class="py-3 px-4 text-[#64748b]">{{ $r['kelas']->asisten?->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $r['s']['jumlah'] }}</td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-600">{{ $r['s']['hadir'] !== null ? number_format($r['s']['hadir'], 1, ',', '.').'%' : '-' }}</td>
                            <td class="py-3 px-4 text-center font-bold text-[#1d4ed8]">{{ $r['s']['rataNilai'] !== null ? number_format($r['s']['rataNilai'], 1, ',', '.') : '-' }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $r['s']['lulus'] !== null ? $r['s']['lulus'].'%' : '-' }}</td>
                            <td class="py-3 px-4 text-right"><a href="{{ route('dosen.monitoring', ['kelas' => $r['kelas']->id]) }}" class="font-bold text-[#1d4ed8] hover:underline">Detail &rarr;</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-[#8994a6]">Belum ada kelas yang Anda ampu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Aktivitas terbaru -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold text-[#172033]">Aktivitas Terbaru</h3>
            <a href="{{ route('dosen.riwayat') }}" class="text-xs font-bold text-[#1d4ed8] hover:underline">Lihat semua &rarr;</a>
        </div>
        <div class="space-y-2.5">
            @forelse($log as $l)
                <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs">
                    <div class="flex justify-between"><span class="font-bold text-[#172033]">{{ $l->judul }}</span><span class="text-[#94a3b8]">{{ $l->created_at->translatedFormat('d M Y, H.i') }}</span></div>
                    <p class="text-[#64748b] mt-0.5">{{ $l->deskripsi }}</p>
                </div>
            @empty
                <p class="text-xs text-[#8994a6]">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
