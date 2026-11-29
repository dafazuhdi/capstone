@extends('layouts.app', [
    'role' => 'mahasiswa',
    'title' => 'Sistem Informasi Laboratorium Praktikum',
    'active' => 'mahasiswa.kendala'
])

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb / Back Navigation -->
    <div>
        <a href="{{ route('mahasiswa.kendala') }}"
           class="inline-flex items-center gap-2 text-xs font-bold text-[#1d4ed8] hover:underline mb-3">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            <span>Kembali ke Riwayat Kendala</span>
        </a>
        <h1 class="text-2xl font-extrabold text-[#172033] tracking-tight">
            Laporkan Kendala Fasilitas Laboratorium
        </h1>
        <p class="text-xs sm:text-sm text-[#758197] mt-1">
            Lengkapi formulir di bawah ini agar petugas laboran dan teknisi dapat segera melakukan perbaikan.
        </p>
    </div>

    <!-- Form Card (Figma node 36:1086) -->
    <div class="bg-white rounded-3xl border border-[#e2e8f0] p-6 sm:p-8 shadow-sm">
        <form action="{{ route('mahasiswa.kendala.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Judul Kendala -->
            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                    Judul Kendala <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Proyektor mati saat presentasi"
                       class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] rounded-xl border border-[#dce2ea] placeholder-[#9aa3b2] focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Lokasi / Ruang -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Lokasi / Ruang Lab <span class="text-rose-500">*</span>
                    </label>
                    <select name="ruang" required class="w-full py-2.5 px-3.5 text-xs font-bold text-[#172033] rounded-xl border border-[#dce2ea] bg-white focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">
                        @foreach(config('lab.ruang') as $k => $label)
                            <option value="{{ $k }}" @selected(old('ruang', 'Lab Teknologi Informasi') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kategori Kendala -->
                <div>
                    <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                        Kategori Fasilitas <span class="text-rose-500">*</span>
                    </label>
                    <select name="kategori" required class="w-full py-2.5 px-3.5 text-xs font-bold text-[#172033] rounded-xl border border-[#dce2ea] bg-white focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">
                        @foreach(config('lab.kategori_kendala') as $k => $label)
                            <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Nomor PC atau Identitas Perangkat -->
            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                    Nomor PC / Meja (Opsional)
                </label>
                <input type="text" name="perangkat" value="{{ old('perangkat') }}" placeholder="Contoh: PC-12 atau Meja 05 sisi kanan"
                       class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] rounded-xl border border-[#dce2ea] placeholder-[#9aa3b2] focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition" />
            </div>

            <!-- Deskripsi Detail -->
            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                    Deskripsi Rinci Kendala <span class="text-rose-500">*</span>
                </label>
                <textarea name="deskripsi" rows="4" required placeholder="Jelaskan kendala secara rinci, kronologi kejadian, dan gejala kerusakan yang terlihat..."
                          class="w-full p-3.5 text-xs font-medium text-[#172033] rounded-xl border border-[#dce2ea] placeholder-[#9aa3b2] focus:outline-none focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Unggah Foto Bukti -->
            <div>
                <label class="block text-xs font-bold text-[#303b50] mb-2">
                    Foto Bukti Kerusakan (Opsional)
                </label>
                <div class="border-2 border-dashed border-[#cbd5e1] hover:border-[#1d4ed8] rounded-2xl p-6 text-center bg-[#f8fafc] hover:bg-[#f1f5f9] transition cursor-pointer relative group">
                    <input type="file" name="foto" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" />
                    
                    <div class="w-10 h-10 rounded-xl bg-[#eaf1ff] text-[#1d4ed8] flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                            <circle cx="9" cy="9" r="2"/>
                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                        </svg>
                    </div>

                    <div class="text-xs font-bold text-[#172033]">
                        Unggah foto atau tangkapan layar bukti kendala
                    </div>
                    <p class="text-[11px] text-[#758197] mt-0.5">
                        Format PNG, JPG, JPEG maks. 5 MB
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#f1f5f9]">
                <a href="{{ route('mahasiswa.kendala') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#e2e8f0] bg-white hover:bg-[#f8fafc] text-xs font-bold text-[#64748b] transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold transition shadow-md shadow-blue-600/20 flex items-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"/>
                        <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                    </svg>
                    <span>Kirim Laporan Kendala</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
