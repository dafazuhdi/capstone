@extends('layouts.app', [
    'role' => 'laboran',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'laboran.masukan'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 159:992) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">Masukan Pengguna</h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Pengalaman dan saran anonim praktikan, termasuk saran terkait fasilitas laboratorium.</p>
        </div>
        <form method="GET" action="{{ route('laboran.masukan') }}">
            <select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                <option value="">Semua Kelas & Lab</option>
                @foreach($kelas as $k)<option value="{{ $k->id }}" @selected($kelasId === $k->id)>{{ $k->label() }} ({{ $k->ruangNama() }})</option>@endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Total Masukan" :value="$e['masukan']->count()" :subtitle="$e['jumlah'].' evaluasi masuk'" color="blue" />
        <x-stat-card title="Rata-rata Kepuasan" :value="$e['total'] !== null ? number_format($e['total'], 2, ',', '.').' / 5' : '-'" subtitle="Seluruh aspek" color="amber" />
        <x-stat-card title="Kecukupan Waktu" :value="$e['aspek']['waktu']['avg'] !== null ? number_format($e['aspek']['waktu']['avg'], 2, ',', '.').' / 5' : '-'" subtitle="Waktu praktikum" color="emerald" />
    </div>

    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172033]">Daftar Masukan</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($e['masukan'] as $m)
                <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs">
                    <div class="flex justify-between text-[11px] text-[#94a3b8] mb-1"><span>{{ $m->kelas->label() }} · <strong class="text-[#1d4ed8]">{{ $m->kelas->ruangNama() }}</strong></span><span>{{ $m->created_at->translatedFormat('d M Y') }} · {{ number_format($m->rataRata(), 1, ',', '.') }} / 5</span></div>
                    @if($m->pengalaman)<p class="text-[#334155]">"{{ $m->pengalaman }}"</p>@endif
                    @if($m->saran)<p class="text-[#64748b] mt-1"><span class="font-bold">Saran:</span> {{ $m->saran }}</p>@endif
                </div>
            @empty
                <p class="text-xs text-[#8994a6]">Belum ada masukan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
