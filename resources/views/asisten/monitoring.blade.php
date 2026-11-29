@extends('layouts.app', [
    'role' => $role ?? 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => ($role ?? 'asisten').'.monitoring'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 7:2319) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                ANALITIK
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Monitoring Perkembangan Praktikan
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Pantau perkembangan kehadiran, pengumpulan tugas, dan capaian kompetensi praktikan per kelas.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route(($role ?? 'asisten').'.monitoring') }}"><select name="kelas" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white text-xs font-bold text-[#172033] shadow-sm focus:outline-none">
                @foreach($daftar as $k)
                    <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->label() }} ({{ $k->mahasiswa()->count() }} Mahasiswa)</option>
                @endforeach
            </select></form>
        </div>
    </div>

    <!-- 3 Stat Cards (Figma node 7:2330) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-stat-card
            title="Rata-rata Kehadiran"
            :value="$data && $data['hadir'] !== null ? number_format($data['hadir'], 1, ',', '.').'%' : '-'"
            :subtitle="($data && $data['hadir'] !== null && $data['hadir'] >= config('lab.kehadiran_minimum') ? 'Di atas' : 'Di bawah').' batas aman kehadiran '.config('lab.kehadiran_minimum').'%'"
            icon="check-circle"
            color="emerald" />

        <x-stat-card
            title="Pengumpulan Tugas"
            :value="$data && $data['kumpul'] !== null ? $data['kumpul'].'%' : '-'"
            :subtitle="($data['tugasSelesai'] ?? 0).' dari '.($data['tugasTotal'] ?? 0).' tugas telah melewati tenggat'"
            icon="file-text"
            color="blue" />

        <x-stat-card
            title="Rata-rata Nilai Kelas"
            :value="$data && $data['rataNilai'] !== null ? number_format($data['rataNilai'], 1, ',', '.') : '-'"
            subtitle="Nilai akhir sementara seluruh praktikan"
            icon="award"
            color="amber" />
    </div>

    <div x-data="{ open: false }">
    <!-- Students at Risk Alert Notice -->
    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 mt-0.5 shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <h4 class="text-xs font-bold text-[#92400e]">Praktikan Perlu Perhatian Khusus ({{ $data ? $data['risiko']->count() : 0 }} Mahasiswa)</h4>
                <p class="text-xs text-[#b45309] mt-0.5">
                    Mahasiswa dengan persentase kehadiran mendekati batas {{ config('lab.kehadiran_minimum') }}% atau belum mengumpulkan 2+ tugas modul.
                </p>
            </div>
        </div>
        <button type="button" @click="open = !open" class="px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition shrink-0 shadow-sm">
            Lihat Mahasiswa
        </button>
    </div>
    <div x-show="open" x-cloak class="mt-3 p-4 rounded-2xl bg-white border border-amber-200 text-xs space-y-1.5">
        @forelse(($data['risiko'] ?? collect()) as $r)
            <div class="flex items-center justify-between"><span class="font-bold text-[#172033]">{{ $r['user']->name }} <span class="font-mono text-[10px] text-[#758197]">{{ $r['user']->identifier }}</span></span>
            <span class="text-[#b45309]">Kehadiran {{ number_format($r['kehadiran']['persen'], 1, ',', '.') }}%, {{ $r['kosong'] }} tugas belum dikumpulkan</span></div>
        @empty
            <p class="text-[#758197]">Tidak ada praktikan yang perlu perhatian khusus.</p>
        @endforelse
    </div>
    </div>

    <!-- Grade Distribution & Class Performance Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grade Distribution Chart -->
        <div class="bg-white rounded-2xl border border-[#e2e8f0] p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172033] pb-3 border-b border-[#f1f5f9]">
                    Distribusi Predikat Nilai Kelas
                </h3>
                
                <div class="mt-4 space-y-3">
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#172033]">Predikat A (Skor &gt; 85)</span>
                            <span class="text-emerald-600 font-bold">{{ $data['grup']['A'] ?? 0 }} Mhs ({{ ($data['jumlah'] ?? 0) ? round(($data['grup']['A'] ?? 0) / $data['jumlah'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]">
                            <div class="h-full bg-emerald-500 rounded-full" style="width: {{ ($data['jumlah'] ?? 0) ? round(($data['grup']['A'] ?? 0) / $data['jumlah'] * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#172033]">Predikat B (Skor 70–84)</span>
                            <span class="text-blue-600 font-bold">{{ $data['grup']['B'] ?? 0 }} Mhs ({{ ($data['jumlah'] ?? 0) ? round(($data['grup']['B'] ?? 0) / $data['jumlah'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]">
                            <div class="h-full bg-blue-600 rounded-full" style="width: {{ ($data['jumlah'] ?? 0) ? round(($data['grup']['B'] ?? 0) / $data['jumlah'] * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#172033]">Predikat C (Skor 55–69)</span>
                            <span class="text-amber-600 font-bold">{{ $data['grup']['C'] ?? 0 }} Mhs ({{ ($data['jumlah'] ?? 0) ? round(($data['grup']['C'] ?? 0) / $data['jumlah'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]">
                            <div class="h-full bg-amber-500 rounded-full" style="width: {{ ($data['jumlah'] ?? 0) ? round(($data['grup']['C'] ?? 0) / $data['jumlah'] * 100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#172033]">Predikat D / E (Skor &lt; 55)</span>
                            <span class="text-rose-600 font-bold">{{ $data['grup']['DE'] ?? 0 }} Mhs ({{ ($data['jumlah'] ?? 0) ? round(($data['grup']['DE'] ?? 0) / $data['jumlah'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="w-full h-2 rounded-full bg-[#f1f5f9]">
                            <div class="h-full bg-rose-500 rounded-full" style="width: {{ ($data['jumlah'] ?? 0) ? round(($data['grup']['DE'] ?? 0) / $data['jumlah'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#f1f5f9] mt-6 text-xs text-[#758197]">
                Tingkat Kelulusan Kelas: <strong class="text-emerald-600">{{ $data && $data['lulus'] !== null ? $data['lulus'].'%' : '-' }}</strong>
            </div>
        </div>

        <!-- Detailed Student Performance Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
            <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#172033]">Peringkat & Capaian Praktikan (Kelas {{ $kelas?->nama }})</h3>
                <span class="text-xs text-[#758197]">Diurutkan berdasarkan skor akhir</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                            <th class="py-3 px-4 w-12 text-center">Rank</th>
                            <th class="py-3 px-4">Nama Praktikan</th>
                            <th class="py-3 px-4 text-center">Kehadiran</th>
                            <th class="py-3 px-4 text-center">Rata-rata Tugas</th>
                            <th class="py-3 px-4 text-center">Skor Akhir</th>
                            <th class="py-3 px-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        

                        @forelse(($data['rekap'] ?? collect()) as $r)
                            <tr class="hover:bg-[#f8fafc] transition">
                                <td class="py-3 px-4 text-center">
                                    @if($loop->iteration === 1)
                                        <span class="w-6 h-6 rounded-full bg-[#facc15] text-[#12358d] font-black text-xs inline-flex items-center justify-center shadow-sm">1</span>
                                    @elseif($loop->iteration === 2)
                                        <span class="w-6 h-6 rounded-full bg-slate-200 text-slate-700 font-bold text-xs inline-flex items-center justify-center">2</span>
                                    @elseif($loop->iteration === 3)
                                        <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 font-bold text-xs inline-flex items-center justify-center">3</span>
                                    @else
                                        <span class="font-bold text-[#758197]">{{ $loop->iteration }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-[#172033]">{{ $r['user']->name }}</div>
                                    <div class="text-[10px] text-[#758197] font-mono">{{ $r['user']->identifier }}</div>
                                </td>
                                <td class="py-3 px-4 text-center font-bold text-emerald-600">{{ number_format($r['kehadiran']['persen'], 1, ',', '.') }}%</td>
                                <td class="py-3 px-4 text-center font-bold text-[#172033]">{{ $r['rata_tugas'] !== null ? number_format($r['rata_tugas'], 1, ',', '.') : '-' }}</td>
                                <td class="py-3 px-4 text-center font-extrabold text-[#1d4ed8] text-sm">{{ number_format($r['akhir'], 1, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right">
                                    <span class="px-2 py-0.5 rounded-md font-bold text-xs bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $r['grade'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-xs text-[#8994a6]">Belum ada praktikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
