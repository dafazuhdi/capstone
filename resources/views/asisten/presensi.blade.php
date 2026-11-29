@extends('layouts.app', [
    'role' => 'asisten',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'asisten.presensi'
])

@section('content')
<div class="space-y-6">
    <!-- Page Header (Figma node 7:1017) -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">
                PENGELOLAAN AKADEMIK
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">
                Presensi Praktikan
            </h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">
                Catat kehadiran praktikan secara manual atau bagikan kode check-in sesi berjalan.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="document.querySelectorAll('[data-status=hadir]').forEach(b => b.click())"
                    class="px-3.5 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-xs font-bold text-[#172033] shadow-sm transition">
                Tandai Semua Hadir
            </button>
            <button type="submit" form="presensiForm"
                    class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                <span>Simpan Presensi</span>
            </button>
        </div>
    </div>

    <!-- Active Token & Session Control Box -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Token Check-in Generator -->
        <div class="md:col-span-1 p-5 rounded-2xl bg-gradient-to-br from-[#12358d] to-[#1d4ed8] text-white shadow-sm flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#bfcef8]">Kode Check-In Mahasiswa</span>
                <div class="flex items-center gap-3 mt-1">
                    <span id="tokenKode" class="text-3xl font-mono font-black tracking-widest text-[#facc15]">{{ $pertemuan?->tokenAktif() ? $pertemuan->token : '------' }}</span>
                    <button type="button" onclick="navigator.clipboard && navigator.clipboard.writeText(document.getElementById('tokenKode').textContent.trim())" @disabled(! $pertemuan?->tokenAktif()) class="p-1.5 rounded-lg bg-white/20 hover:bg-white/30 text-white transition text-xs font-bold" title="Salin">
                        Salin
                    </button>
                </div>
                <p class="text-[11px] text-[#dbe7ff] mt-2">
                    @if($pertemuan?->tokenAktif()) Bagikan kode ini ke praktikan di {{ $kelas->ruang }}. Berlaku {{ config('lab.token_menit') }} menit sejak dibuat. @else Belum ada kode aktif. Buat kode untuk membuka check-in mandiri praktikan. @endif
                </p>
            </div>
            <div class="mt-4 pt-3 border-t border-white/20 flex items-center justify-between text-xs text-[#bfcef8]">
                <span>Status Token:</span>
                @if($pertemuan?->tokenAktif())
                    <span class="text-emerald-300 font-bold flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>Aktif ({{ max(1, (int) now()->diffInMinutes($pertemuan->token_expires_at, true)) }} mnt)</span>
                @else
                    <span class="text-amber-300 font-bold flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Tidak aktif</span>
                @endif
                @if($pertemuan)
                    <form method="POST" action="{{ route('asisten.presensi.token') }}">@csrf<input type="hidden" name="pertemuan_id" value="{{ $pertemuan->id }}"><button type="submit" class="px-2.5 py-1 rounded-lg bg-white/20 hover:bg-white/30 text-white font-bold">{{ $pertemuan->tokenAktif() ? 'Buat Ulang' : 'Buat Kode' }}</button></form>
                @endif
            </div>
        </div>

        <!-- Session & Class Selectors -->
        <div class="md:col-span-2 p-5 rounded-2xl bg-white border border-[#e2e8f0] shadow-sm flex flex-col justify-between">
            <form method="GET" action="{{ route('asisten.presensi') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">Mata Praktikum & Kelas</label>
                    <select name="kelas" onchange="this.form.pertemuan && (this.form.pertemuan.value=''); this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-[#dce2ea] text-xs font-bold text-[#172033] bg-white focus:outline-none focus:border-[#1d4ed8]">
                        @foreach($daftar as $k)
                            <option value="{{ $k->id }}" @selected($kelas && $kelas->id === $k->id)>{{ $k->label() }} ({{ $k->hariNama() }}, {{ $k->jamLabel() }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">Sesi Pertemuan</label>
                    <select name="pertemuan" onchange="this.form.submit()" class="w-full py-2 px-3 rounded-xl border border-[#dce2ea] text-xs font-bold text-[#172033] bg-white focus:outline-none focus:border-[#1d4ed8]">
                        @foreach($pertemuanList as $pt)
                            <option value="{{ $pt->id }}" @selected($pertemuan && $pertemuan->id === $pt->id)>Pertemuan {{ $pt->nomor }} ({{ $pt->tanggal->translatedFormat('d M Y') }}){{ $pt->modul ? ' - Modul '.$pt->modul->nomor.': '.\Illuminate\Support\Str::limit($pt->modul->judul, 22) : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <!-- Attendance Counter Stats -->
            <div class="mt-4 pt-3 border-t border-[#f1f5f9] flex flex-wrap items-center justify-between gap-2 text-xs">
                <span class="text-[#758197]">Total Mahasiswa: <strong class="text-[#172033]">{{ $mahasiswa->count() }}</strong></span>
                <div class="flex items-center gap-3">
                    <span class="text-emerald-600 font-bold">Hadir: {{ $hitung['hadir'] }}</span>
                    <span class="text-amber-600 font-bold">Izin: {{ $hitung['izin'] }}</span>
                    <span class="text-blue-600 font-bold">Sakit: {{ $hitung['sakit'] }}</span>
                    <span class="text-rose-600 font-bold">Alpha: {{ $hitung['alpha'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Sheet Table (Figma node 7:1040) -->
    <form id="presensiForm" method="POST" action="{{ route('asisten.presensi.simpan') }}">
    @csrf
    <input type="hidden" name="pertemuan_id" value="{{ $pertemuan?->id }}">
    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <div class="p-5 border-b border-[#f1f5f9] flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#172033]">Daftar Absensi Praktikan (Pertemuan {{ $pertemuan?->nomor }})</h3>
            <span class="text-xs text-[#758197]">Laboratorium 2 · Dosen: Dr. Siti Nur Aini</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                        <th class="py-3 px-4 w-12">No</th>
                        <th class="py-3 px-4">NIM</th>
                        <th class="py-3 px-4">Nama Praktikan</th>
                        <th class="py-3 px-4">Waktu Check-In</th>
                        <th class="py-3 px-4 text-center">Status Kehadiran</th>
                        <th class="py-3 px-4 text-right">Catatan Asisten</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($mahasiswa as $m)
                        @php $pr = $presensi->get($m->id); @endphp
                        <tr class="hover:bg-[#f8fafc] transition" x-data="{ s: '{{ $pr?->status ?? 'alpha' }}' }">
                            <td class="py-3 px-4 text-[#758197] font-medium">{{ $loop->iteration }}</td>
                            <td class="py-3 px-4 font-mono font-bold text-[#1d4ed8]">{{ $m->identifier }}</td>
                            <td class="py-3 px-4 font-bold text-[#172033]">{{ $m->name }}</td>
                            <td class="py-3 px-4 text-[#64748b]">{{ $pr?->checkin_at ? $pr->checkin_at->format('H.i').' WIB' : '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                <input type="hidden" name="status[{{ $m->id }}]" :value="s">
                                <div class="inline-flex items-center gap-1.5 p-1 rounded-xl bg-[#f8fafc] border border-[#e2e8f0]">
                                    @foreach(['hadir' => ['Hadir', 'bg-[#059669]'], 'izin' => ['Izin', 'bg-[#d97706]'], 'sakit' => ['Sakit', 'bg-[#3b82f6]'], 'alpha' => ['Alpha', 'bg-[#e11d48]']] as $kode => [$label, $warna])
                                        <button type="button" data-status="{{ $kode }}" @click="s = '{{ $kode }}'" :class="s === '{{ $kode }}' ? '{{ $warna }} text-white shadow-sm' : 'text-[#64748b] hover:bg-[#e2e8f0]'" class="px-2 py-0.5 rounded-lg text-[10px] font-bold">{{ $label }}</button>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right text-[#758197]">
                                <input type="text" name="catatan[{{ $m->id }}]" value="{{ $pr?->catatan }}" maxlength="255" placeholder="Tambah catatan..."
                                       class="px-2 py-1 text-xs border border-transparent hover:border-[#e2e8f0] focus:border-[#1d4ed8] rounded-lg focus:outline-none bg-transparent text-right w-40" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-xs text-[#8994a6]">Belum ada praktikan di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-[#f1f5f9] flex items-center justify-between text-xs text-[#758197]">
            <span>Menampilkan {{ $mahasiswa->count() }} praktikan {{ $kelas?->label() }}</span>
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-bold transition shadow-sm">
                Simpan & Rekap Presensi
            </button>
        </div>
    </div>
</form>
</div>
@endsection
