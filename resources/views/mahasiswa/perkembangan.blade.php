@extends('layouts.app', [
    'role' => 'mahasiswa',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'mahasiswa.perkembangan'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 36:266) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                ANALITIK
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Perkembangan Saya
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Pantau perkembangan kehadiran, pengumpulan tugas, dan capaian kompetensi praktikum.
            </p>
        </div>
        <div>
            <form method="GET" action="{{ route('mahasiswa.perkembangan') }}"><select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                @foreach($daftar as $k)
                    <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->label() }}</option>
                @endforeach
            </select></form>
        </div>
    </div>

    <!-- 3 Stat Cards (Figma node 36:275) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card
            title="Rata-rata Kehadiran"
            :value="number_format($kehadiran['persen'], 1, ',', '.').'%'"
            :subtitle="$kehadiran['persen'] >= config('lab.kehadiran_minimum') ? 'Memenuhi syarat kehadiran minimum' : 'Di bawah batas kehadiran minimum'"
            icon="check-circle"
            color="emerald" />

        <x-stat-card
            title="Tugas Terkumpul"
            :value="$terkumpul['persen'].'%'"
            :subtitle="$terkumpul['kumpul'].' dari '.$terkumpul['total'].' tugas terkumpul'"
            icon="file-text"
            color="blue" />

        <x-stat-card
            title="Tren Peningkatan Nilai"
            :value="($tren > 0 ? '+' : '').number_format($tren, 1, ',', '.')"
            subtitle="Selisih nilai modul awal ke terbaru"
            icon="award"
            color="amber" />
    </div>

    <!-- Main Comparison Chart Card (Figma node 36:290) -->
    <div class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-[#f1f5f9]">
            <div>
                <h3 class="text-sm font-bold text-[#172033]">Tren Nilai per Modul & Pertemuan</h3>
                <p class="text-xs text-[#8994a6] mt-0.5">Perbandingan capaian Anda terhadap rata-rata nilai kelas.</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5 font-bold text-[#1d4ed8]">
                    <span class="w-3 h-3 rounded bg-[#1d4ed8]"></span>
                    Nilai Anda
                </span>
                <span class="flex items-center gap-1.5 font-semibold text-[#94a3b8]">
                    <span class="w-3 h-3 rounded bg-[#e2e8f0]"></span>
                    Rata-rata Kelas
                </span>
            </div>
        </div>

        <!-- Comparative Chart Bars -->
        <div class="pt-6">
            <div class="h-64 relative flex items-end justify-between px-4 pb-8 pt-4 border-b border-[#e2e8f0]">
                <!-- Grid Lines -->
                <div class="absolute inset-x-0 top-8 border-b border-dashed border-[#e2e8f0]"></div>
                <div class="absolute inset-x-0 top-24 border-b border-dashed border-[#e2e8f0]"></div>
                <div class="absolute inset-x-0 top-40 border-b border-dashed border-[#e2e8f0]"></div>

                

                @forelse($modul as $m)
                    <div class="relative z-10 flex flex-col items-center gap-2 flex-1">
                        <div class="flex items-end gap-1.5">
                            <!-- User Bar -->
                            <div class="w-6 sm:w-8 bg-[#1d4ed8] rounded-t-md flex items-end justify-center pb-1 text-[10px] font-bold text-white shadow-sm"
                                 style="height: {{ ($m['you'] / 100) * 190 }}px;">
                                {{ $m['you'] }}
                            </div>
                            <!-- Average Bar -->
                            <div class="w-6 sm:w-8 bg-[#e2e8f0] rounded-t-md flex items-end justify-center pb-1 text-[10px] font-bold text-[#64748b]"
                                 style="height: {{ ($m['avg'] / 100) * 190 }}px;">
                                {{ $m['avg'] }}
                            </div>
                        </div>
                        <span class="text-[11px] font-bold text-[#303b50] block mt-1">{{ $m['m'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-[#8994a6] mx-auto self-center">Belum ada tugas yang dinilai.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Competency Mastery Progress Bars -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm">
            <h3 class="text-sm font-bold text-[#172033] mb-4">Penguasaan Kompetensi Praktikum</h3>
            
            <div class="space-y-4">
                @forelse($modul as $m)
                    @php $nilaiM = $m['you']; $warna = $nilaiM >= 85 ? ['text-[#059669]', 'bg-emerald-500', 'Sangat Baik'] : ($nilaiM >= 70 ? ['text-[#1d4ed8]', 'bg-blue-600', 'Baik'] : ['text-amber-600', 'bg-amber-500', 'Cukup']); @endphp
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#172033]">{{ $m['judul'] }}</span>
                            <span class="{{ $warna[0] }} font-bold">{{ $nilaiM }}% ({{ $warna[2] }})</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-[#f1f5f9] overflow-hidden">
                            <div class="h-full {{ $warna[1] }} rounded-full" style="width: {{ $nilaiM }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[#8994a6]">Belum ada nilai tugas untuk dihitung.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172033] mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1d4ed8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    Rekomendasi Pembelajaran Mandiri
                </h3>
                <p class="text-xs text-[#64748b] leading-relaxed mb-4">
                    Berdasarkan nilai tugas per modul, berikut materi yang disarankan untuk dipelajari lebih lanjut guna persiapan ujian responsi akhir:
                </p>

                <div class="space-y-2.5 text-xs">
                    @forelse($rekomendasi as $r)
                        <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                            <div class="font-bold text-[#172033]">{{ $loop->iteration }}. {{ $r['judul'] }}</div>
                            <div class="text-[#758197] text-[11px] mt-0.5">Capaian Anda {{ $r['you'] }} (rata-rata kelas {{ $r['avg'] }}). Tinjau kembali materi {{ $r['m'] }}.</div>
                        </div>
                    @empty
                        <p class="text-[#8994a6]">Belum ada data untuk rekomendasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-[#f1f5f9] mt-4 flex items-center justify-between">
                <span class="text-xs text-[#758197]">Konsultasi dengan Asisten:</span>
                <a href="{{ route('mahasiswa.tugas') }}" class="text-xs font-bold text-[#1d4ed8] hover:underline">
                    Lihat Tugas &rarr;
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
