@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-[#f5f7fb]">
    <div class="w-full max-w-[1024px] min-h-[663px] bg-white rounded-3xl shadow-[0_20px_50px_rgba(18,53,141,0.12)] border border-[#e2e8f0] overflow-hidden grid grid-cols-1 lg:grid-cols-[537px_1fr]">
        
        <!-- Left Brand Section -->
        <div class="relative overflow-hidden p-8 sm:p-12 text-white flex flex-col justify-between"
             style="background: linear-gradient(139.16deg, #12358d 6.17%, #1d4ed8 54.38%, #2563eb 93.83%);">
            <div class="absolute -top-36 -right-36 w-[500px] h-[500px] rounded-full border border-white/10 shadow-[0_0_0_70px_rgba(255,255,255,0.04),0_0_0_140px_rgba(255,255,255,0.02)] pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-blue-900/30 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-[42px] h-[42px] bg-[#facc15] rounded-xl flex items-center justify-center shadow-lg shadow-blue-900/30 text-[#12358d]">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/>
                            <path d="M8.5 2h7"/>
                            <path d="M7 16h10"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-[15px] font-bold tracking-tight text-white leading-tight">SI Laboratorium</div>
                        <div class="text-[11px] text-[#bfcef8] leading-tight">Sistem Informasi · UTM</div>
                    </div>
                </div>
                <div class="bg-[#fff5d8] px-2.5 py-1 rounded-full">
                    <span class="text-[10px] font-bold text-[#a66a05] tracking-wide">Semester Ganjil 2026</span>
                </div>
            </div>

            <div class="relative z-10 my-8">
                <span class="inline-block text-[11px] font-extrabold tracking-[1.8px] text-[#8aaeff] uppercase mb-3">
                    Registrasi & Pengajuan
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-[1.18] mb-4">
                    Bergabung ke ekosistem<br>
                    praktikum terpadu.
                </h1>
                <p class="text-[15px] text-[#dbe7ff] leading-relaxed max-w-md font-normal">
                    Mahasiswa dapat mendaftar dan langsung masuk. Calon Asisten dapat mengajukan akun yang akan diverifikasi oleh Laboran.
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-2.5 pt-4 text-[12px] text-[#d5e2ff]">
                <svg class="w-4 h-4 shrink-0 text-[#8aaeff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                    <path d="M6 6h10"/>
                    <path d="M6 10h10"/>
                </svg>
                <span>Fakultas Teknik · Universitas Trunojoyo Madura</span>
            </div>
        </div>

        <!-- Right Form Section -->
        <div class="p-8 sm:p-10 flex flex-col justify-between bg-white" x-data="{ accountType: '{{ old('account_type', 'mahasiswa') }}' }">
            <div>
                <div class="mb-5">
                    <span class="text-[11px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase">
                        Pendaftaran Akun
                    </span>
                    <h2 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-[#172033] mt-1">
                        Daftar / Ajukan Akun
                    </h2>
                    <p class="text-xs text-[#758197] mt-1" x-show="accountType === 'mahasiswa'">
                        Akun Mahasiswa langsung aktif dan dapat digunakan untuk masuk tanpa verifikasi email.
                    </p>
                    <p class="text-xs text-[#b45309] mt-1" x-show="accountType === 'asisten'" x-cloak>
                        Pengajuan akun Asisten berstatus pending hingga disetujui oleh Laboran.
                    </p>
                </div>

                <form action="{{ route('register.attempt') }}" method="POST" class="space-y-3.5" novalidate>
                    @csrf
                    @if($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <!-- Jenis Pendaftaran: Mahasiswa vs Pengajuan Asisten -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">Jenis Pendaftaran</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="account_type" value="mahasiswa" x-model="accountType" class="sr-only">
                                <div :class="accountType === 'mahasiswa' ? 'border-[#1d4ed8] bg-[#eff6ff] text-[#1d4ed8]' : 'border-[#dce2ea] bg-white text-[#64748b] hover:bg-[#f8fafc]'"
                                     class="px-3 py-2.5 rounded-xl border text-xs font-bold text-center transition">
                                    Mahasiswa
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="account_type" value="asisten" x-model="accountType" class="sr-only">
                                <div :class="accountType === 'asisten' ? 'border-[#059669] bg-[#ecfdf5] text-[#059669]' : 'border-[#dce2ea] bg-white text-[#64748b] hover:bg-[#f8fafc]'"
                                     class="px-3 py-2.5 rounded-xl border text-xs font-bold text-center transition">
                                    Ajukan Asisten
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Nama & NIM -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#303b50] mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" autofocus required placeholder="Nama lengkap"
                                   class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] rounded-xl border border-[#dce2ea] focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 bg-white" />
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#303b50] mb-1.5">NIM</label>
                            <input type="text" name="identifier" value="{{ old('identifier') }}" required placeholder="Contoh: 240441100199"
                                   class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] rounded-xl border border-[#dce2ea] focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 bg-white" />
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">Email</label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 transition bg-white">
                            <div class="pl-3.5 text-[#9aa3b2]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required placeholder="nama@email.com"
                                   class="w-full py-2.5 pl-3 pr-4 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] focus:outline-none bg-transparent" />
                        </div>
                    </div>

                    <!-- Password & Konfirmasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-[#303b50] mb-1.5">Password</label>
                            <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 transition bg-white"
                                 x-data="{ show: false }">
                                <input :type="show ? 'text' : 'password'" name="password" autocomplete="new-password" required placeholder="Min. 6 karakter"
                                       class="w-full py-2.5 pl-3.5 pr-9 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] focus:outline-none bg-transparent" />
                                <button type="button" @click="show = !show" class="absolute right-2.5 text-[#9aa3b2] hover:text-[#172033]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#303b50] mb-1.5">Konfirmasi Password</label>
                            <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 transition bg-white"
                                 x-data="{ show: false }">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" autocomplete="new-password" required placeholder="Ulangi password"
                                       class="w-full py-2.5 pl-3.5 pr-9 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] focus:outline-none bg-transparent" />
                                <button type="button" @click="show = !show" class="absolute right-2.5 text-[#9aa3b2] hover:text-[#172033]">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold tracking-wide transition shadow-md shadow-blue-600/20 active:scale-[0.99] flex items-center justify-center gap-2">
                        <span x-text="accountType === 'asisten' ? 'Kirim Pengajuan Asisten' : 'Daftar Akun Mahasiswa'">Daftar Akun</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t border-[#e8ebf0] text-center text-xs text-[#657087]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#1d4ed8] hover:underline ml-1">Masuk di sini</a>
                </div>
            </div>

            <div class="text-center pt-4 text-[11px] text-[#8993a4]">
                Akun Dosen dan Laboran dibuat oleh Admin, bukan melalui registrasi publik.
            </div>
        </div>
    </div>
</div>
@endsection
