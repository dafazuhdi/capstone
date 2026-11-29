@extends('layouts.app', [
    'role' => 'dosen',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'dosen.evaluasi'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 43:481) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">Evaluasi & Kepuasan Praktikan</h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Hasil survei evaluasi anonim praktikan terhadap materi, waktu, asisten, dan umpan balik nilai.</p>
        </div>
        <form method="GET" action="{{ route('dosen.evaluasi') }}">
            <select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                <option value="">Semua Kelas Diampu</option>
                @foreach($daftar as $k)
                    <option value="{{ $k->id }}" @selected($kelasId === $k->id)>{{ $k->label() }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card title="Rata-rata Kepuasan" :value="$e['total'] !== null ? number_format($e['total'], 2, ',', '.').' / 5' : '-'" subtitle="Rata-rata seluruh aspek" color="amber" />
        <x-stat-card title="Total Responden" :value="$e['jumlah']" subtitle="Evaluasi yang masuk" color="blue" />
        <x-stat-card title="Aspek Tertinggi" :value="collect($e['aspek'])->filter(fn ($a) => $a['avg'] !== null)->sortByDesc('avg')->keys()->map(fn ($k) => ucfirst($k))->first() ?? '-'" subtitle="Berdasarkan rata-rata bintang" color="emerald" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172033]">Penilaian per Aspek</h3>
            <div class="mt-4 space-y-4">
                @foreach($e['aspek'] as $a)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1"><span class="text-[#172033] pr-4">{{ $a['label'] }}</span><span class="text-[#1d4ed8] font-bold shrink-0">{{ $a['avg'] !== null ? number_format($a['avg'], 2, ',', '.') : '-' }}</span></div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]"><div class="h-full bg-[#1d4ed8] rounded-full" style="width: {{ ($a['avg'] ?? 0) / 5 * 100 }}%"></div></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172033]">Sebaran Peringkat Bintang</h3>
            <div class="mt-4 space-y-3">
                @foreach($e['sebaran'] as $bintang => $jml)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-14 font-bold text-[#475569]">{{ $bintang }} bintang</span>
                        <div class="flex-1 h-2 rounded-full bg-[#f1f5f9]"><div class="h-full bg-amber-400 rounded-full" style="width: {{ $e['jumlah'] ? $jml / $e['jumlah'] * 100 : 0 }}%"></div></div>
                        <span class="w-8 text-right font-bold text-[#172033]">{{ $jml }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-5 text-[11px] text-[#94a3b8]">Identitas pengisi tidak disimpan bersama jawaban evaluasi.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172033]">Masukan Praktikan (Anonim)</h3>
        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($e['masukan'] as $m)
                <div class="p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs">
                    <div class="flex justify-between text-[11px] text-[#94a3b8] mb-1"><span>{{ $m->kelas->label() }}</span><span>{{ number_format($m->rataRata(), 1, ',', '.') }} / 5</span></div>
                    @if($m->pengalaman)<p class="text-[#334155]">"{{ $m->pengalaman }}"</p>@endif
                    @if($m->saran)<p class="text-[#64748b] mt-1">Saran: {{ $m->saran }}</p>@endif
                </div>
            @empty
                <p class="text-xs text-[#8994a6]">Belum ada masukan tertulis.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
