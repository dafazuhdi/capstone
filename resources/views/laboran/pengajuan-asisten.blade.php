@extends('layouts.app', [
    'role' => 'laboran',
    'title' => 'Pengajuan Akun Asisten',
    'active' => 'laboran.pengajuan-asisten'
])

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">Pengajuan Akun Asisten</h1>
        <p class="text-xs sm:text-sm text-[#758197] mt-1">Tinjau pengajuan akun Asisten, lalu setujui atau tolak beserta alasannya.</p>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat-card title="Total Asisten" :value="$hitung['total']" subtitle="Seluruh akun asisten" color="blue" />
        <x-stat-card title="Pending" :value="$hitung['pending']" subtitle="Menunggu persetujuan" color="amber" />
        <x-stat-card title="Aktif" :value="$hitung['active']" subtitle="Disetujui & aktif" color="emerald" />
        <x-stat-card title="Ditolak" :value="$hitung['rejected']" subtitle="Pengajuan ditolak" color="rose" />
    </div>

    <div class="bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden">
        <form method="GET" action="{{ route('laboran.pengajuan-asisten') }}" class="p-4 border-b border-[#f1f5f9] flex flex-wrap items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 rounded-xl border border-[#dce2ea] text-xs font-semibold text-[#172033] bg-[#f8fafc]">
                <option value="">Semua Status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="active" @selected($status === 'active')>Aktif</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-[#e2e8f0] bg-[#f8fafc] text-[11px] font-bold text-[#758197] uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Nama & NIM</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi / Alasan Penolakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#f1f5f9]">
                    @forelse($pengajuan as $u)
                        <tr class="hover:bg-[#f8fafc] transition align-top">
                            <td class="py-3.5 px-4 text-[#64748b] whitespace-nowrap">{{ $u->created_at?->translatedFormat('d M Y') }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#172033]">{{ $u->name }}</div>
                                <div class="text-[11px] text-[#64748b]">NIM: {{ $u->identifier ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-[#334155]">{{ $u->email }}</td>
                            <td class="py-3.5 px-4">
                                @if($u->isPending())
                                    <x-badge type="warning">Pending</x-badge>
                                @elseif($u->isRejected())
                                    <x-badge type="danger">Ditolak</x-badge>
                                    @if($u->rejection_reason)
                                        <div class="text-[11px] text-rose-700 mt-1 max-w-xs">{{ $u->rejection_reason }}</div>
                                    @endif
                                @else
                                    <x-badge type="success">Aktif</x-badge>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                @if($u->isPending() || $u->isRejected())
                                    <div class="flex flex-wrap items-center gap-2">
                                        <form method="POST" action="{{ route('laboran.pengajuan-asisten.approve', $u) }}">
                                            @csrf @method('PUT')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#059669] hover:bg-emerald-700 text-white font-bold text-[11px]">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('laboran.pengajuan-asisten.reject', $u) }}" class="flex flex-wrap items-center gap-1.5">
                                            @csrf @method('PUT')
                                            <input type="text" name="rejection_reason" required maxlength="255" value="{{ old('rejection_reason', $u->rejection_reason) }}"
                                                   placeholder="Alasan penolakan..." class="px-2.5 py-1.5 rounded-lg border border-[#dce2ea] text-xs w-44">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px]">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[#94a3b8]">Akun sudah aktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-[#8994a6]">Belum ada data pengajuan akun asisten.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuan->hasPages())
            <div class="p-4 border-t border-[#f1f5f9]">{{ $pengajuan->links() }}</div>
        @endif
    </div>
</div>
@endsection
