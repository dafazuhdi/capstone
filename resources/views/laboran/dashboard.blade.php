@extends('layouts.app', [
    'role' => 'laboran',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'laboran.dashboard'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 159:396) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">PENGELOLAAN FASILITAS</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">Dashboard Laboran</h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Ikhtisar laporan kendala fasilitas dan masukan pengguna laboratorium.</p>
        </div>
        <a href="{{ route('laboran.kendala') }}" class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm">Kelola Laporan Kendala</a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Laporan" :value="$hitung['total']" subtitle="Seluruh periode" color="blue" />
        <x-stat-card title="Laporan Baru" :value="$hitung['baru']" subtitle="Menunggu ditinjau" color="rose" />
        <x-stat-card title="Sedang Diproses" :value="$hitung['diproses']" subtitle="Dalam penanganan" color="amber" />
        <x-stat-card title="Selesai" :value="$hitung['selesai']" subtitle="Telah ditangani" color="emerald" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Laporan Terbaru -->
            <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#172033]">Laporan Terbaru</h3>
                    <a href="{{ route('laboran.kendala') }}" class="text-xs font-bold text-[#1d4ed8] hover:underline">Lihat semua &rarr;</a>
                </div>
                <div class="divide-y divide-[#f1f5f9]">
                    @forelse($terbaru as $l)
                        <div class="p-4 flex items-start justify-between gap-4 text-xs hover:bg-[#f8fafc]">
                            <div>
                                <div class="font-bold text-[#172033]">{{ $l->judul }}</div>
                                <div class="text-[#758197] mt-0.5">{{ $l->ruangNama() }} · {{ $l->perangkat ?: (config('lab.kategori_kendala')[$l->kategori] ?? $l->kategori) }} · oleh {{ $l->pelapor->name }} · {{ $l->created_at->translatedFormat('d M Y') }}</div>
                            </div>
                            <x-badge :type="$l->badgeType()">{{ $l->statusLabel() }}</x-badge>
                        </div>
                    @empty
                        <p class="p-6 text-xs text-[#8994a6] text-center">Belum ada laporan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Daftar 4 Laboratorium Aktif -->
            <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
                <div class="flex items-center justify-between pb-4 border-b border-[#f1f5f9]">
                    <div>
                        <h3 class="text-sm font-bold text-[#172033]">Daftar Laboratorium yang Dikelola</h3>
                        <p class="text-xs text-[#758197] mt-0.5">4 laboratorium operasional di bawah pengelolaan sarana & prasarana</p>
                    </div>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                        4 Lab Beroperasi
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-4">
                    @foreach($daftarLab as $lb)
                        <div class="p-4 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] flex flex-col justify-between hover:border-[#1d4ed8] transition group">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="w-6 h-6 rounded-lg bg-blue-100 text-[#1d4ed8] font-bold text-xs flex items-center justify-center">{{ $loop->iteration }}</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-white border border-[#e2e8f0] text-[#64748b]">{{ $lb['ruang'] }}</span>
                                </div>
                                <h4 class="text-xs font-bold text-[#172033] group-hover:text-[#1d4ed8] transition">{{ $lb['nama'] }}</h4>
                                <p class="text-[11px] text-[#758197] mt-1">{{ $lb['fokus'] }}</p>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-[#e2e8f0]/60 flex items-center justify-between">
                                <span class="text-[10px] font-semibold text-emerald-600 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siap Pakai
                                </span>
                                <a href="{{ route('laboran.kendala', ['ruang' => $lb['nama']]) }}" class="text-[11px] font-bold text-[#1d4ed8] hover:underline">Cek kendala &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
                <h3 class="text-sm font-bold text-[#172033]">Kendala Aktif per Ruang</h3>
                <p class="text-[11px] text-[#758197] mt-0.5">Pemetaan kendala pada 4 laboratorium</p>
                <div class="mt-4 space-y-3">
                    @php $maks = max(1, $perRuang->max('jml')); @endphp
                    @forelse($perRuang as $r)
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span class="text-[#172033] truncate max-w-[190px]" title="{{ $r->ruang }}">{{ $r->ruang }}</span>
                                <span class="text-[#1d4ed8] font-bold">{{ $r->jml }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#f1f5f9]">
                                <div class="h-full {{ $r->jml > 0 ? 'bg-amber-500' : 'bg-emerald-400' }} rounded-full" style="width: {{ $r->jml > 0 ? max(10, ($r->jml / $maks * 100)) : 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#8994a6]">Tidak ada kendala aktif.</p>
                    @endforelse
                </div>
            </div>
            <a href="{{ route('laboran.masukan') }}" class="block bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6 hover:shadow-md transition">
                <h3 class="text-sm font-bold text-[#172033]">Masukan Pengguna</h3>
                <p class="text-xs text-[#758197] mt-1">{{ $masukan }} evaluasi anonim dari praktikan.</p>
                <span class="text-xs font-bold text-[#1d4ed8] mt-3 inline-block">Buka masukan &rarr;</span>
            </a>
        </div>
    </div>
</div>
@endsection
