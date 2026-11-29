@props(['role' => 'mahasiswa', 'title' => 'Sistem Informasi Laboratorium Praktikum'])

@php
    $userData = [
        'mahasiswa' => [
            'name' => 'Nadia Putri Ramadhani',
            'code' => 'NP',
            'nim' => '220441100089',
            'badge' => 'Mahasiswa',
            'badge_bg' => 'bg-blue-100 text-blue-800 border-blue-200',
            'avatar_bg' => 'bg-[#1d4ed8] text-white',
        ],
        'asisten' => [
            'name' => 'Ahmad Rizky Pratama',
            'code' => 'AR',
            'nim' => '210441100012',
            'badge' => 'Asisten',
            'badge_bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'avatar_bg' => 'bg-[#059669] text-white',
        ],
        'dosen' => [
            'name' => 'Dr. Siti Nur Aini, S.Kom., M.Kom.',
            'code' => 'DS',
            'nim' => '198204122008122001',
            'badge' => 'Dosen Pengampu',
            'badge_bg' => 'bg-purple-100 text-purple-800 border-purple-200',
            'avatar_bg' => 'bg-[#7c3aed] text-white',
        ],
        'laboran' => [
            'name' => 'Budi Santoso, S.Kom.',
            'code' => 'BS',
            'nim' => '198506152010121003',
            'badge' => 'Pengelola Lab',
            'badge_bg' => 'bg-amber-100 text-amber-800 border-amber-200',
            'avatar_bg' => 'bg-[#d97706] text-white',
        ]
    ];

    $u = $userData[$role] ?? $userData['mahasiswa'];
    if ($authUser = auth()->user()) {
        $u['name'] = $authUser->name;
        $u['code'] = $authUser->initials();
        $u['nim'] = $authUser->identifier;
    }
@endphp

<!-- Topbar Header (Figma node 7:7) -->
<header class="h-[72px] bg-white border-b border-[#e2e8f0] px-6 sm:px-8 flex items-center justify-between shrink-0 z-10">
    <button type="button" @click="nav = true" class="lg:hidden mr-3 p-2 rounded-lg hover:bg-[#f1f5f9] text-[#475569]" aria-label="Buka menu">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <!-- Left Section: Title & Semester Subtitle -->
    <div>
        <h2 class="text-sm sm:text-base font-bold text-[#172033] tracking-tight">
            {{ $title }}
        </h2>
        <div class="flex items-center gap-2 mt-0.5">
            <span class="text-xs text-[#758197] font-medium">Semester Ganjil 2026</span>
            <span class="w-1 h-1 rounded-full bg-[#cbd5e1]"></span>
            <span class="text-xs text-[#1d4ed8] font-semibold">Teknik Informatika / SI · UTM</span>
        </div>
    </div>

    <!-- Right Section: Filters & User Profile -->
    <div class="flex items-center gap-3 sm:gap-4">
        <!-- Semester Badge / Filter -->
        <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg border border-[#e2e8f0] bg-[#f8fafc] text-xs font-medium text-[#475569]">
            <svg class="w-3.5 h-3.5 text-[#64748b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                <line x1="16" x2="16" y1="2" y2="6"/>
                <line x1="8" x2="8" y1="2" y2="6"/>
                <line x1="3" x2="21" y1="10" y2="10"/>
            </svg>
            <span>Ganjil 2026</span>
        </div>

        <!-- User Profile Dropdown (Figma node 7:22) -->
        <div class="relative pl-2 sm:pl-3 border-l border-[#e2e8f0]" x-data="{ open: false }">
            <button type="button"
                    @click="open = !open"
                    @keydown.escape.window="open = false"
                    class="flex items-center gap-2.5 sm:gap-3 p-1.5 rounded-2xl hover:bg-[#f8fafc] border border-transparent hover:border-[#e2e8f0] transition text-left group focus:outline-none focus:ring-2 focus:ring-[#1d4ed8]/20"
                    id="user-menu-button"
                    aria-expanded="false"
                    aria-haspopup="true">
                <!-- Initials Avatar -->
                <div class="w-9 h-9 rounded-xl {{ $u['avatar_bg'] }} font-bold text-xs flex items-center justify-center shadow-sm group-hover:scale-105 transition">
                    {{ $u['code'] }}
                </div>
                
                <div class="hidden sm:block text-left">
                    <div class="text-xs font-bold text-[#172033] group-hover:text-[#1d4ed8] transition leading-tight">
                        {{ $u['name'] }}
                    </div>
                    <div class="mt-0.5">
                        <span class="inline-block text-[10px] font-semibold px-2 py-0.5 rounded-md border {{ $u['badge_bg'] }}">
                            {{ $u['badge'] }}
                        </span>
                    </div>
                </div>

                <!-- Chevron Down Icon -->
                <div class="p-1 text-[#94a3b8] group-hover:text-[#172033] transition">
                    <svg class="w-4 h-4 transition-transform duration-200"
                         :class="open ? 'rotate-180 text-[#1d4ed8]' : ''"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </div>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open"
                 x-cloak
                 @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="transform opacity-0 scale-95 -translate-y-1"
                 x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="transform opacity-0 scale-95 -translate-y-1"
                 class="absolute right-0 mt-2 w-64 rounded-2xl bg-white shadow-xl shadow-blue-900/10 border border-[#e2e8f0] py-2 z-50 text-xs">
                
                <!-- User Header Inside Dropdown -->
                <div class="px-4 py-3 border-b border-[#f1f5f9] bg-[#f8fafc]/50 rounded-t-2xl">
                    <div class="font-bold text-[#172033] truncate text-[13px]">{{ $u['name'] }}</div>
                    <div class="text-[11px] text-[#758197] mt-0.5 flex items-center gap-1.5">
                        <span class="font-semibold text-[#1d4ed8]">{{ $u['nim'] }}</span>
                        <span>·</span>
                        <span>{{ $u['badge'] }}</span>
                    </div>
                </div>

                <!-- Menu Links -->
                <div class="p-1.5 space-y-0.5">
                    <a href="{{ route('profil') }}"
                       @click.prevent="open = false; $dispatch('open-profile-modal')"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[#303b50] hover:bg-blue-50 hover:text-[#1d4ed8] font-bold transition group cursor-pointer">
                        <div class="w-7 h-7 rounded-lg bg-blue-100 text-[#1d4ed8] flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div>Profil & Biodata</div>
                            <div class="text-[10px] text-[#94a3b8] font-normal">Informasi akun & ganti password</div>
                        </div>
                    </a>
                </div>

                <!-- Divider & Logout -->
                <div class="border-t border-[#f1f5f9] p-1.5 pt-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 font-bold transition text-left group">
                            <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 group-hover:bg-rose-100 transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" x2="9" y1="12" y2="12"/>
                                </svg>
                            </div>
                            <span>Keluar dari Akun</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
