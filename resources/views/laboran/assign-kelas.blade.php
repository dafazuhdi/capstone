@extends('layouts.app', [
    'role' => 'laboran',
    'title' => 'Penugasan Praktikum Asisten',
    'active' => 'laboran.assign.kelas'
])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase block mb-1">MANAJEMEN ASISTEN</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#172033] tracking-tight">Penugasan Praktikum Asisten</h1>
            <p class="text-xs sm:text-sm text-[#758197] mt-1">Tetapkan satu atau beberapa kelas praktikum kepada Asisten aktif, ubah, atau batalkan penugasan.</p>
        </div>
        <a href="{{ route('laboran.praktikum.index') }}" class="px-4 py-2 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-[#172033] text-xs font-bold transition shadow-sm">
            Kelola Praktikum & Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div>• {{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Penugasan Baru -->
        <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm p-6 space-y-4">
            <div>
                <h2 class="text-sm font-bold text-[#172033]">Tugaskan Kelas ke Asisten</h2>
                <p class="text-xs text-[#758197] mt-0.5">Pilih asisten aktif dan satu atau lebih kelas. Kelas yang sudah memiliki asisten akan dialihkan ke asisten yang dipilih.</p>
            </div>

            <form method="GET" action="{{ route('laboran.assign.kelas') }}" class="pt-1">
                <label class="block text-[11px] font-bold text-[#64748b] mb-1">Filter Mata Praktikum</label>
                <select name="mata_praktikum" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc]">
                    <option value="">Semua Mata Praktikum</option>
                    @foreach($mataPraktikumList as $mp)
                        <option value="{{ $mp->id }}" @selected($mataPraktikumId === $mp->id)>{{ $mp->kode }} — {{ $mp->nama }}</option>
                    @endforeach
                </select>
            </form>

            <form method="POST" action="{{ route('laboran.assign.kelas.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#172033] mb-1.5" for="asisten_id">Pilih Asisten Aktif</label>
                    <select name="asisten_id" id="asisten_id" class="w-full px-3 py-2.5 rounded-xl border border-[#dce2ea] text-xs bg-[#f8fafc] focus:bg-white focus:outline-none focus:border-[#1d4ed8]" required>
                        <option value="" disabled selected>-- Pilih Asisten --</option>
                        @foreach($asistens as $asisten)
                            <option value="{{ $asisten->id }}">{{ $asisten->name }} ({{ $asisten->identifier ?? $asisten->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#172033] mb-1.5">Pilih Kelas Praktikum</label>
                    @if($kelasTersedia->isEmpty())
                        <div class="p-3 rounded-xl bg-[#f8fafc] border border-[#e2e8f0] text-xs text-[#758197]">
                            Belum ada kelas praktikum tersedia.
                        </div>
                    @else
                        <div class="max-h-64 overflow-y-auto space-y-2 border border-[#e2e8f0] rounded-xl p-3 bg-[#f8fafc]">
                            @foreach($kelasTersedia as $k)
                                <label class="flex items-start gap-2.5 p-2 rounded-lg bg-white border border-[#e2e8f0] hover:border-[#1d4ed8] cursor-pointer transition">
                                    <input type="checkbox" name="kelas_ids[]" value="{{ $k->id }}" class="mt-0.5 rounded border-[#cbd5e1] text-[#1d4ed8]">
                                    <div class="text-xs flex-1">
                                        <div class="font-bold text-[#172033]">{{ $k->label() }}</div>
                                        <div class="text-[11px] text-[#64748b]">{{ $k->hariNama() }}, {{ $k->jamLabel() }} · {{ $k->ruangNama() }}</div>
                                        @if($k->asisten)
                                            <div class="text-[11px] text-amber-600 mt-0.5">⚠ Saat ini: {{ $k->asisten->name }}</div>
                                        @else
                                            <div class="text-[11px] text-emerald-600 mt-0.5">✓ Belum ada asisten</div>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                <button type="submit" @disabled($asistens->isEmpty())
                        class="w-full px-4 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] disabled:bg-[#94a3b8] text-white text-xs font-bold transition shadow-sm">
                    Tugaskan Kelas ke Asisten
                </button>
            </form>
        </div>

        <!-- Daftar Asisten Aktif & Kelas Diampu -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#f1f5f9]">
                    <h2 class="text-sm font-bold text-[#172033]">Daftar Asisten Aktif & Beban Penugasan</h2>
                    <p class="text-xs text-[#758197] mt-0.5">Asisten yang belum mendapat penugasan berstatus "Belum Ditugaskan".</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                                <th class="py-3 px-4">Asisten</th>
                                <th class="py-3 px-4">Status Penugasan</th>
                                <th class="py-3 px-4">Kelas & Jadwal Diampu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9]">
                            @forelse($asistens as $a)
                                <tr class="hover:bg-[#f8fafc] transition align-top">
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-[#172033]">{{ $a->name }}</div>
                                        <div class="text-[11px] text-[#64748b]">{{ $a->identifier ?? '-' }} · {{ $a->email }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if($a->kelasAsisten->isEmpty())
                                            <x-badge type="warning">Belum Ditugaskan</x-badge>
                                        @else
                                            <x-badge type="success">{{ $a->kelasAsisten->count() }} Kelas</x-badge>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @forelse($a->kelasAsisten as $ka)
                                            <div class="mb-1 last:mb-0">
                                                <span class="font-semibold text-[#172033]">{{ $ka->label() }}</span>
                                                <span class="text-[11px] text-[#64748b]">({{ $ka->hariNama() }}, {{ $ka->jamLabel() }})</span>
                                            </div>
                                        @empty
                                            <span class="text-[#94a3b8]">Belum ada kelas praktikum</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-center text-[#8994a6]">Belum ada asisten aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kelola Penugasan (Ubah / Hapus) -->
            <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
                <div class="p-5 border-b border-[#f1f5f9]">
                    <h2 class="text-sm font-bold text-[#172033]">Kelas yang Sudah Ditugaskan</h2>
                    <p class="text-xs text-[#758197] mt-0.5">Ubah asisten pengampu atau batalkan penugasan kelas secara langsung.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                                <th class="py-3 px-4">Kelas & Jadwal</th>
                                <th class="py-3 px-4">Asisten Saat Ini / Ubah Asisten</th>
                                <th class="py-3 px-4 text-right">Hapus Penugasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9]">
                            @forelse($kelasDitugaskan as $k)
                                <tr class="hover:bg-[#f8fafc] transition">
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-[#172033]">{{ $k->label() }}</div>
                                        <div class="text-[11px] text-[#64748b]">{{ $k->hariNama() }}, {{ $k->jamLabel() }} · {{ $k->ruangNama() }}</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <form method="POST" action="{{ route('laboran.assign.kelas.update', $k) }}" class="flex items-center gap-2">
                                            @csrf @method('PUT')
                                            <select name="asisten_id" class="px-2.5 py-1.5 rounded-lg border border-[#dce2ea] text-xs bg-white">
                                                @foreach($asistens as $a)
                                                    <option value="{{ $a->id }}" @selected($k->asisten_id === $a->id)>{{ $a->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#1d4ed8] hover:bg-[#1e40af] text-white font-bold text-[11px]">
                                                Ubah
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <form method="POST" action="{{ route('laboran.assign.kelas.unassign', $k) }}" onsubmit="return confirm('Batalkan penugasan {{ $k->label() }}?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px]">
                                                Batalkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-[#8994a6]">Belum ada kelas yang ditugaskan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
