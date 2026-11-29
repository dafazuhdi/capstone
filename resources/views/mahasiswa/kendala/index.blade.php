@extends('layouts.app', [
    'role' => 'mahasiswa',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'mahasiswa.kendala'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 36:803) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                FASILITAS
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Laporan Kendala Fasilitas Lab
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Laporkan kerusakan alat, software, atau sarana laboratorium agar segera ditindaklanjuti laboran.
            </p>
        </div>
        <div>
            <a href="{{ route('mahasiswa.kendala.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                <span>Buat Laporan Kendala</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="p-4 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm">
            <span class="text-[11px] font-bold text-[#758197] uppercase tracking-wider block">Total Laporan</span>
            <div class="text-2xl font-extrabold text-[#172033] mt-1">{{ $hitung['total'] }}</div>
            <span class="text-[10px] text-[#94a3b8]">Seluruh laporan</span>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm">
            <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider block">Baru Masuk</span>
            <div class="text-2xl font-extrabold text-blue-700 mt-1">{{ $hitung['baru'] }}</div>
            <span class="text-[10px] text-[#94a3b8]">Menunggu verifikasi laboran</span>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm">
            <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider block">Sedang Diproses</span>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $hitung['diproses'] }}</div>
            <span class="text-[10px] text-[#94a3b8]">Teknisi dalam penanganan</span>
        </div>
        <div class="p-4 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm">
            <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider block">Selesai Diperbaiki</span>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $hitung['selesai'] }}</div>
            <span class="text-[10px] text-[#94a3b8]">Kendala tuntas</span>
        </div>
    </div>

    <!-- Laporan Table (Figma node 36:810) -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172033]">Riwayat Laporan Kendala</h3>
                <p class="text-xs text-[#8994a6] mt-0.5">Daftar laporan kendala fasilitas yang dilaporkan.</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-[#758197]">Filter:</span>
                <form method="GET" action="{{ route('mahasiswa.kendala') }}"><select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-xs font-semibold text-[#172033] focus:outline-none">
                    <option value="">Semua Status</option>
                    @foreach(config('lab.status_kendala') as $k => $label)
                        <option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>
                    @endforeach
                </select></form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                        <th class="py-3 px-5">Tanggal</th>
                        <th class="py-3 px-5">Pelapor</th>
                        <th class="py-3 px-5">Ruang / Fasilitas</th>
                        <th class="py-3 px-5">Deskripsi Kendala</th>
                        <th class="py-3 px-5">Status</th>
                        <th class="py-3 px-5 text-right">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($laporan as $l)
                        <tr class="hover:bg-[#f8fafc] transition">
                            <td class="py-3.5 px-5 text-[#64748b]">{{ $l->created_at->translatedFormat('d M Y') }}</td>
                            <td class="py-3.5 px-5 font-bold text-[#172033]">{{ $l->pelapor->name }}{{ $l->user_id === auth()->id() ? ' (Anda)' : '' }}</td>
                            <td class="py-3.5 px-5 font-bold text-[#1d4ed8]">{{ $l->ruang }} · {{ $l->perangkat ?: (config('lab.kategori_kendala')[$l->kategori] ?? $l->kategori) }}</td>
                            <td class="py-3.5 px-5 text-[#334155]">{{ $l->deskripsi }}</td>
                            <td class="py-3.5 px-5"><x-badge :type="$l->badgeType()">{{ $l->statusLabel() }}</x-badge></td>
                            <td class="py-3.5 px-5 text-right text-[#758197]">{{ $l->tindak_lanjut ?: 'Menunggu tim teknisi' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-xs text-[#8994a6]">Belum ada laporan kendala.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
