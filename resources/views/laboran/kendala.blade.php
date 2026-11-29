@extends('layouts.app', [
    'role' => 'laboran',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'laboran.kendala'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 159:740) -->
    <div>
        <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">Laporan Kendala Fasilitas</h1>
        <p class="text-xs sm:text-sm text-[#758197] mt-1">Tinjau laporan dari praktikan dan asisten, lalu perbarui status penanganan.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Laporan" :value="$hitung['total']" subtitle="Seluruh laporan" color="blue" />
        <x-stat-card title="Baru" :value="$hitung['baru']" subtitle="Menunggu ditinjau" color="rose" />
        <x-stat-card title="Diproses" :value="$hitung['diproses']" subtitle="Dalam penanganan" color="amber" />
        <x-stat-card title="Selesai" :value="$hitung['selesai']" subtitle="Telah ditangani" color="emerald" />
    </div>

    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <form method="GET" action="{{ route('laboran.kendala') }}" class="p-4 border-b border-[#f1f5f9] flex flex-wrap items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-[#dce2ea] text-xs font-semibold text-[#172033] bg-[#f8fafc]">
                <option value="">Semua Status</option>
                @foreach(config('lab.status_kendala') as $k => $label)<option value="{{ $k }}" @selected($status === $k)>{{ $label }}</option>@endforeach
            </select>
            <select name="ruang" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-[#dce2ea] text-xs font-semibold text-[#172033] bg-[#f8fafc]">
                <option value="">Semua Ruang</option>
                @foreach(config('lab.ruang') as $k => $label)<option value="{{ $k }}" @selected($ruang === $k)>{{ $label }}</option>@endforeach
            </select>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead><tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                    <th class="py-3 px-4">Tanggal</th><th class="py-3 px-4">Pelapor</th><th class="py-3 px-4">Ruang / Perangkat</th><th class="py-3 px-4">Deskripsi Kendala</th><th class="py-3 px-4">Status</th><th class="py-3 px-4">Tindak Lanjut</th>
                </tr></thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($laporan as $l)
                        <tr class="hover:bg-[#f8fafc] transition align-top">
                            <td class="py-3.5 px-4 text-[#64748b] whitespace-nowrap">{{ $l->created_at->translatedFormat('d M Y') }}</td>
                            <td class="py-3.5 px-4"><div class="font-bold text-[#172033]">{{ $l->pelapor->name }}</div><div class="text-[10px] text-[#94a3b8]">{{ $l->pelapor->roleTag() }}</div></td>
                            <td class="py-3.5 px-4 font-bold text-[#1d4ed8]">{{ $l->ruangNama() }}<div class="font-normal text-[#64748b]">{{ $l->perangkat ?: (config('lab.kategori_kendala')[$l->kategori] ?? $l->kategori) }}</div></td>
                            <td class="py-3.5 px-4 text-[#334155] max-w-xs"><div class="font-bold">{{ $l->judul }}</div>{{ $l->deskripsi }}@if($l->foto_path) <a href="{{ route('laboran.kendala.foto', $l) }}" target="_blank" class="block mt-1 font-bold text-[#1d4ed8] hover:underline">Lihat foto</a>@endif</td>
                            <td class="py-3.5 px-4" colspan="2">
                                <form method="POST" action="{{ route('laboran.kendala.update', $l) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="status" class="px-2 py-1.5 rounded-lg border border-[#dce2ea] text-xs font-semibold">
                                        @foreach(config('lab.status_kendala') as $k => $label)<option value="{{ $k }}" @selected($l->status === $k)>{{ $label }}</option>@endforeach
                                    </select>
                                    <input type="text" name="tindak_lanjut" maxlength="255" value="{{ $l->tindak_lanjut }}" placeholder="Tindak lanjut..." class="px-2 py-1.5 rounded-lg border border-[#dce2ea] text-xs w-44">
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-bold text-[11px]">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-[#8994a6]">Tidak ada laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-[#f1f5f9] text-xs">{{ $laporan->links() }}</div>
    </div>
</div>
@endsection
