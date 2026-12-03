@extends('layouts.app', [
    'role' => $role ?? 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => ($role ?? 'asisten').'.rekap'
])

@section('content')
<style>
    @page {
        margin: 10mm 12mm;
    }
    @media print {
        html, body {
            height: auto !important;
            overflow: visible !important;
            background: #ffffff !important;
        }
        body > div,
        main {
            height: auto !important;
            overflow: visible !important;
            padding: 0 !important;
            margin: 0 !important;
            max-width: 100% !important;
        }
        aside, header, .print\:hidden {
            display: none !important;
        }
        #dokumen-laporan {
            max-width: 100% !important;
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
        }
        #dokumen-laporan .ttd-section {
            margin-top: 1.5rem !important;
            padding-top: 0.75rem !important;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        #dokumen-laporan .ttd-space {
            height: 3.5rem !important;
        }
        #dokumen-laporan .meta-box {
            break-inside: avoid;
            page-break-inside: avoid;
        }
    }
    @media print and (orientation: landscape) {
        #dokumen-laporan .kop-surat {
            padding-bottom: 0.5rem !important;
        }
        #dokumen-laporan .judul-laporan {
            margin-top: 0.75rem !important;
            margin-bottom: 0.75rem !important;
        }
        #dokumen-laporan .meta-box {
            margin-bottom: 0.75rem !important;
            padding: 0.625rem 0.875rem !important;
        }
        #dokumen-laporan .ttd-section {
            margin-top: 1rem !important;
            padding-top: 0.5rem !important;
        }
        #dokumen-laporan .ttd-space {
            height: 2.75rem !important;
        }
    }
</style>
<div class="space-y-6">
    <!-- Top Action Bar (Print & Export) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 print:hidden">
        <div>
            <a href="{{ route(($role ?? 'asisten').'.rekap') }}"
               class="inline-flex items-center gap-2 text-xs font-bold text-[#1d4ed8] hover:underline mb-1">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                <span>Kembali ke Konfigurasi Laporan</span>
            </a>
            <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">
                Pratinjau Dokumen {{ $laporan['judul'] }}
            </h1>
        </div>
        <div class="flex items-center gap-2.5">
            <button onclick="window.print();" id="btnCetak"
                    class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
                <span>Cetak / Cetak PDF</span>
            </button>
            <a href="{{ route(($role ?? 'asisten').'.rekap.unduh', ['type' => $type, 'kelas' => $kelas->id, 'session' => $session, 'format' => 'xlsx']) }}" class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-[#172033] text-xs font-bold transition flex items-center gap-1.5 shadow-sm">
                <span>Unduh Excel</span>
            </a>
        </div>
    </div>

    <!-- Official Paper Document (Figma node 44:1355) -->
    <div id="dokumen-laporan" class="bg-white rounded-3xl border border-[#e2e8f0] shadow-md p-8 sm:p-12 max-w-5xl mx-auto print:shadow-none print:border-none print:p-0">
        
        <!-- Kop Surat Resmi Kampus -->
        <div class="kop-surat text-center pb-4 border-b-4 border-double border-[#172033]">
            <div class="text-xs uppercase tracking-widest font-extrabold text-[#64748b]">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
            <div class="text-base sm:text-lg uppercase font-black text-[#172033] tracking-wide mt-0.5">Universitas Trunojoyo Madura · Fakultas Teknik</div>
            <div class="text-sm font-bold text-[#1d4ed8]">Program Studi Sistem Informasi — Laboratorium Praktikum Komputer</div>
            <div class="text-[10px] text-[#64748b] mt-1">Jl. Raya Telang PO. BOX 2 Kamal, Bangkalan, Jawa Timur 69162 · Web: lab.si.trunojoyo.ac.id</div>
        </div>

        <!-- Judul Laporan -->
        <div class="judul-laporan text-center my-6">
            <h2 class="text-base sm:text-lg font-black uppercase tracking-wider text-[#172033]">
                {{ $laporan['judul'] }}
            </h2>
            <div class="text-xs font-bold text-[#475569] mt-0.5">
                Semester {{ $kelas->semester }} Tahun Akademik {{ config('lab.tahun_akademik') }} · {{ $laporan['periode'] }}
            </div>
        </div>

        <!-- Metadata Tabel Info -->
        <div class="meta-box grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2 text-xs text-[#334155] mb-6 p-4 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
            <div>
                <div class="flex"><span class="w-32 font-bold">Mata Praktikum</span>: {{ $kelas->mataPraktikum->nama }} ({{ $kelas->mataPraktikum->kode }})</div>
                <div class="flex mt-1"><span class="w-32 font-bold">Kelas / Sesi</span>: Kelas {{ $kelas->nama }} ({{ $kelas->hariNama() }}, {{ $kelas->jamLabel() }} WIB)</div>
                <div class="flex mt-1"><span class="w-32 font-bold">Ruang Lab</span>: {{ config('lab.ruang')[$kelas->ruang] ?? $kelas->ruang }}</div>
            </div>
            <div>
                <div class="flex"><span class="w-36 font-bold">Dosen Pengampu</span>: {{ $kelas->dosen?->name }}</div>
                <div class="flex mt-1"><span class="w-36 font-bold">Asisten Lab</span>: {{ $kelas->asisten?->name }}</div>
                <div class="flex mt-1"><span class="w-36 font-bold">Tanggal Diterbitkan</span>: {{ now()->translatedFormat('j F Y') }}</div>
            </div>
        </div>

        <!-- Tabel Rekapitulasi Lengkap -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-[11px] border border-[#cbd5e1]">
                <thead>
                    <tr class="bg-[#f1f5f9] text-[#172033] text-center font-bold">
                        @foreach($laporan['kolom'] as $i => $kol)
                            <th class="py-2.5 px-2 border border-[#cbd5e1] {{ $i >= 1 && $i <= 2 ? 'text-left' : '' }} {{ $laporan['sorot'] === $i ? 'font-black bg-blue-50 text-[#1d4ed8]' : '' }}">{{ $kol }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#cbd5e1]">
                    @forelse($laporan['baris'] as $row)
                        <tr class="hover:bg-[#f8fafc] text-center">
                            @foreach($row as $i => $cell)
                                @php $status = $laporan['statusDari'] !== null && $i >= $laporan['statusDari'] && $i < $laporan['statusSampai']; @endphp
                                <td class="py-2 px-2 border border-[#cbd5e1] {{ $i === 1 ? 'font-mono font-bold text-[#1d4ed8] text-left' : ($i === 2 ? 'font-bold text-[#172033] text-left' : 'text-[#334155]') }} {{ $status ? 'font-bold text-[10px] '.['V' => 'text-emerald-600', 'I' => 'text-amber-600', 'S' => 'text-blue-600', 'A' => 'text-rose-600'][$cell] : '' }} {{ $laporan['sorot'] === $i ? 'font-black text-[#1d4ed8] bg-blue-50/40' : '' }}">{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($laporan['kolom']) }}" class="py-6 text-center text-[#8994a6]">Tidak ada data pada laporan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if($laporan['catatan'])<p class="mt-2 text-[10px] text-[#64748b]">Keterangan: {{ $laporan['catatan'] }}</p>@endif
        </div>

        <!-- Tanda Tangan Pengesahan -->
        <div class="ttd-section mt-12 pt-6 grid grid-cols-2 text-xs text-[#172033] text-center">
            <div>
                <div>Mengetahui,</div>
                <div class="font-bold">Dosen Pengampu Mata Kuliah</div>
                <div class="ttd-space h-20 flex items-center justify-center text-xs text-[#94a3b8] italic">
                    (Tanda Tangan & Cap Digital)
                </div>
                <div class="font-black text-sm text-[#172033] underline">{{ $kelas->dosen?->name }}</div>
                <div class="text-[#64748b]">NIP. {{ $kelas->dosen?->identifier }}</div>
            </div>

            <div>
                <div>Bangkalan, {{ now()->translatedFormat('j F Y') }}</div>
                <div class="font-bold">Asisten Laboratorium Praktikum</div>
                <div class="ttd-space h-20 flex items-center justify-center text-xs text-[#94a3b8] italic">
                    (Tanda Tangan Asisten)
                </div>
                <div class="font-black text-sm text-[#172033] underline">{{ $kelas->asisten?->name }}</div>
                <div class="text-[#64748b]">NIM. {{ $kelas->asisten?->identifier }}</div>
            </div>
        </div>
    </div>
</div>
@if($format === 'pdf' && request()->boolean('cetak'))<script>window.addEventListener('load', () => window.print());</script>@endif
@endsection
