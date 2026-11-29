@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8 bg-[#f5f7fb]">
    <!-- Container Card (1023px width as in Figma) -->
    <div class="w-full max-w-[1024px] min-h-[663px] bg-white rounded-3xl shadow-[0_20px_50px_rgba(18,53,141,0.12)] border border-[#e2e8f0] overflow-hidden grid grid-cols-1 lg:grid-cols-[537px_1fr]">
        
        <!-- Left Brand Section (Figma node 1:6) -->
        <div class="relative overflow-hidden p-8 sm:p-12 text-white flex flex-col justify-between"
             style="background: linear-gradient(139.16deg, #12358d 6.17%, #1d4ed8 54.38%, #2563eb 93.83%);">
            
            <!-- Ambient Background Concentric Rings (Figma node 1:7) -->
            <div class="absolute -top-36 -right-36 w-[500px] h-[500px] rounded-full border border-white/10 shadow-[0_0_0_70px_rgba(255,255,255,0.04),0_0_0_140px_rgba(255,255,255,0.02)] pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-blue-900/30 blur-2xl pointer-events-none"></div>

            <!-- Top Header in Left Panel -->
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-[42px] h-[42px] bg-[#facc15] rounded-xl flex items-center justify-center shadow-lg shadow-blue-900/30 text-[#12358d]">
                        <!-- Academic / Flask SVG Icon -->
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

            <!-- Middle Content in Left Panel -->
            <div class="relative z-10 my-8">
                <span class="inline-block text-[11px] font-extrabold tracking-[1.8px] text-[#8aaeff] uppercase mb-3">
                    Laboratorium Praktikum
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-[1.18] mb-4">
                    Praktikum lebih tertata,<br>
                    progres lebih terpantau.
                </h1>
                <p class="text-[15px] text-[#dbe7ff] leading-relaxed max-w-md font-normal">
                    Satu sistem untuk presensi, tugas, nilai, evaluasi, dan pengelolaan laboratorium Program Studi Sistem Informasi.
                </p>

                <!-- 3 Feature Chips (Figma node 1:37) -->
                <div class="flex flex-wrap gap-2.5 mt-8">
                    <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/15 backdrop-blur-sm text-xs font-semibold text-white">
                        <svg class="w-4 h-4 text-[#facc15]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <ellipse cx="12" cy="5" rx="9" ry="3"/>
                            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>
                            <path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>
                        </svg>
                        <span>Data terpusat</span>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/15 backdrop-blur-sm text-xs font-semibold text-white">
                        <svg class="w-4 h-4 text-[#facc15]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                        <span>Progres real-time</span>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/15 backdrop-blur-sm text-xs font-semibold text-white">
                        <svg class="w-4 h-4 text-[#facc15]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/>
                        </svg>
                        <span>Mudah digunakan</span>
                    </div>
                </div>
            </div>

            <!-- Footer in Left Panel -->
            <div class="relative z-10 flex items-center gap-2.5 pt-4 text-[12px] text-[#d5e2ff]">
                <svg class="w-4 h-4 shrink-0 text-[#8aaeff]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/>
                    <path d="M6 6h10"/>
                    <path d="M6 10h10"/>
                </svg>
                <span>Fakultas Teknik · Universitas Trunojoyo Madura</span>
            </div>
        </div>

        <!-- Right Form Section (Figma node 1:70) -->
        <div class="p-8 sm:p-10 flex flex-col justify-between bg-white">
            <div>
                <!-- Form Greeting -->
                <div class="mb-6">
                    <span class="text-[11px] font-extrabold tracking-[1.8px] text-[#1d4ed8] uppercase">
                        Selamat Datang
                    </span>
                    <h2 class="text-2xl sm:text-[28px] font-extrabold tracking-tight text-[#172033] mt-1">
                        Masuk ke akun Anda
                    </h2>
                    <p class="text-sm text-[#758197] mt-1">
                        Gunakan akun laboratorium yang telah terdaftar.
                    </p>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login.attempt') }}" method="POST" class="space-y-4" novalidate>
                    @csrf
                    @if(session('success'))
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs text-emerald-800" role="status">{{ session('success') }}</div>
                    @endif
                    @if(session('status'))
                        <div class="rounded-xl border border-blue-200 bg-blue-50 px-3.5 py-2.5 text-xs text-blue-800" role="status">{{ session('status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-700" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <!-- Email Field -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">Email</label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 transition bg-white">
                            <div class="pl-3.5 text-[#9aa3b2]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect width="20" height="16" x="2" y="4" rx="2"/>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                                </svg>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="nama@email.com"
                                   class="w-full py-2.5 pl-3 pr-4 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] focus:outline-none bg-transparent" />
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">Password</label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 transition bg-white"
                             x-data="{ show: false }">
                            <div class="pl-3.5 text-[#9aa3b2]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" autocomplete="current-password" required placeholder="Masukkan password"
                                   class="w-full py-2.5 pl-3 pr-10 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] focus:outline-none bg-transparent" />
                            <button type="button" @click="show = !show" class="absolute right-3 text-[#9aa3b2] hover:text-[#172033]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="w-3.5 h-3.5 rounded border-[#dce2ea] text-[#1d4ed8] focus:ring-[#1d4ed8]/20">
                            <span class="text-xs text-[#657087]">Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#1d4ed8] hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-[#1d4ed8] hover:bg-[#1e40af] text-white text-xs font-bold tracking-wide transition shadow-md shadow-blue-600/20 active:scale-[0.99] flex items-center justify-center gap-2">
                        <span>Masuk</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <!-- Register Link -->
                <div class="mt-5 pt-5 border-t border-[#e8ebf0] text-center text-xs text-[#657087]">
                    Belum punya akun mahasiswa?
                    <a href="{{ route('register') }}" class="font-bold text-[#1d4ed8] hover:underline ml-1">Daftar Akun</a>
                </div>
            </div>

            <!-- Footer Help Link -->
            <div class="text-center pt-5 text-[11px] text-[#8993a4]">
                Butuh bantuan? <a href="#" class="font-bold text-[#1d4ed8] hover:underline">Hubungi Admin Laboratorium</a>
            </div>
        </div>
    </div>
</div>
@endsection
