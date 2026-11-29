@php
    $authUser = auth()->user();
    $roleStyles = [
        'mahasiswa' => [
            'avatar_bg' => 'bg-[#1d4ed8]',
            'badge_bg' => 'bg-blue-100 text-blue-800 border-blue-200',
            'label_id' => 'NIM',
        ],
        'asisten' => [
            'avatar_bg' => 'bg-[#059669]',
            'badge_bg' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'label_id' => 'NIM / ID Asisten',
        ],
        'dosen' => [
            'avatar_bg' => 'bg-[#7c3aed]',
            'badge_bg' => 'bg-purple-100 text-purple-800 border-purple-200',
            'label_id' => 'NIP',
        ],
        'laboran' => [
            'avatar_bg' => 'bg-[#d97706]',
            'badge_bg' => 'bg-amber-100 text-amber-800 border-amber-200',
            'label_id' => 'ID Laboran',
        ],
    ];
    $st = $roleStyles[$authUser->role ?? 'mahasiswa'] ?? $roleStyles['mahasiswa'];
    $hasPasswordError = $errors->has('current_password') || $errors->has('password');
    $hasProfileError = $errors->has('name') || $errors->has('email') || $errors->has('phone');
    $autoOpen = $hasPasswordError || $hasProfileError;
    $initialTab = $hasPasswordError ? 'password' : 'bio';
@endphp

@if($authUser)
<div x-data="{
        showModal: {{ $autoOpen ? 'true' : 'false' }},
        tab: '{{ $initialTab }}',
        showCurrentPass: false,
        showNewPass: false,
        showConfirmPass: false
     }"
     @open-profile-modal.window="showModal = true"
     @keydown.escape.window="showModal = false"
     x-cloak>
    
    <!-- Backdrop Overlay -->
    <div x-show="showModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto"
         @click.self="showModal = false">

        <!-- Modal Dialog Box (Theme aligned with Figma SI Laboratorium) -->
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-2"
             class="relative w-full max-w-lg bg-white rounded-2xl shadow-[0_20px_50px_rgba(18,53,141,0.12)] border border-[#e2e8f0] overflow-hidden my-8"
             @click.stop>

            <!-- Modal Header -->
            <div class="px-6 py-5 border-b border-[#f1f5f9] bg-[#f8fafc] flex items-center justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-12 h-12 rounded-xl {{ $st['avatar_bg'] }} text-white font-bold text-sm flex items-center justify-center shadow-sm shrink-0">
                        {{ $authUser->initials() }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-bold text-[#172033] leading-tight truncate">{{ $authUser->name }}</h3>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md border shrink-0 {{ $st['badge_bg'] }}">
                                {{ $authUser->roleTag() }}
                            </span>
                        </div>
                        <div class="text-xs text-[#758197] mt-1 flex items-center gap-1.5">
                            <span>{{ $st['label_id'] }}:</span>
                            <span class="font-bold text-[#172033]">{{ $authUser->identifier }}</span>
                        </div>
                    </div>
                </div>

                <!-- Close Button -->
                <button type="button"
                        @click="showModal = false"
                        class="w-8 h-8 rounded-lg border border-[#e2e8f0] bg-white text-[#758197] hover:text-[#172033] hover:bg-[#f1f5f9] flex items-center justify-center transition shadow-xs shrink-0"
                        aria-label="Tutup">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <!-- Segmented Control Tabs (Figma Theme) -->
            <div class="px-6 pt-5">
                <div class="flex p-1 bg-[#f1f5f9] rounded-xl text-xs font-bold border border-[#e2e8f0]">
                    <button type="button"
                            @click="tab = 'bio'"
                            :class="tab === 'bio' ? 'bg-white text-[#1d4ed8] shadow-sm border border-[#e2e8f0]' : 'text-[#64748b] hover:text-[#172033]'"
                            class="flex-1 py-2 rounded-lg transition text-center flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>Biodata Pribadi</span>
                    </button>
                    <button type="button"
                            @click="tab = 'password'"
                            :class="tab === 'password' ? 'bg-white text-[#1d4ed8] shadow-sm border border-[#e2e8f0]' : 'text-[#64748b] hover:text-[#172033]'"
                            class="flex-1 py-2 rounded-lg transition text-center flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>Ganti Password</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Biodata Pribadi -->
            <div x-show="tab === 'bio'" class="p-6 pt-4">
                <form action="{{ route('profil.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Nomor Identitas (Readonly) -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            {{ $st['label_id'] }} (Nomor Identitas Resmi)
                        </label>
                        <div class="relative flex items-center rounded-xl border border-[#e2e8f0] bg-[#f8fafc] text-[#64748b]">
                            <div class="pl-3.5 text-[#9aa3b2]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect width="18" height="18" x="3" y="3" rx="2"/>
                                    <path d="M9 3v18"/>
                                </svg>
                            </div>
                            <input type="text" value="{{ $authUser->identifier }}" disabled readonly
                                   class="w-full py-2.5 pl-3 pr-4 text-xs font-semibold text-[#475569] bg-transparent cursor-not-allowed" />
                            <span class="mr-3 text-[10px] font-semibold text-[#94a3b8] px-2 py-0.5 rounded bg-white border border-[#e2e8f0]">Terkunci</span>
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $authUser->name) }}" required
                               class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-white rounded-xl border border-[#dce2ea] focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition" />
                        @error('name')
                            <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" name="email" value="{{ old('email', $authUser->email) }}" required
                               class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-white rounded-xl border border-[#dce2ea] focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition" />
                        @error('email')
                            <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- WhatsApp / HP -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            WhatsApp / No. Telepon
                        </label>
                        <input type="text" name="phone" value="{{ old('phone', $authUser->phone) }}" placeholder="Contoh: 081234567890"
                               class="w-full py-2.5 px-3.5 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-white rounded-xl border border-[#dce2ea] focus:border-[#1d4ed8] focus:ring-2 focus:ring-[#1d4ed8]/10 transition" />
                        @error('phone')
                            <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-[#f1f5f9]">
                        <button type="button" @click="showModal = false"
                                class="px-4 py-2.5 text-xs font-bold text-[#64748b] hover:text-[#172033] hover:bg-[#f1f5f9] rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-sm transition active:scale-[0.99] flex items-center gap-2">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                <polyline points="17 21 17 13 7 13 7 21"/>
                                <polyline points="7 3 7 8 15 8"/>
                            </svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tab 2: Ganti Password -->
            <div x-show="tab === 'password'" class="p-6 pt-4">
                <form action="{{ route('profil.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Password Saat Ini -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            Password Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 bg-white transition">
                            <input :type="showCurrentPass ? 'text' : 'password'" name="current_password" required placeholder="Masukkan password saat ini"
                                   class="w-full py-2.5 pl-3.5 pr-10 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-transparent focus:outline-none" />
                            <button type="button" @click="showCurrentPass = !showCurrentPass" class="absolute right-3 text-[#9aa3b2] hover:text-[#172033] transition" tabindex="-1">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Baru -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            Password Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 bg-white transition">
                            <input :type="showNewPass ? 'text' : 'password'" name="password" required placeholder="Minimal 6 karakter"
                                   class="w-full py-2.5 pl-3.5 pr-10 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-transparent focus:outline-none" />
                            <button type="button" @click="showNewPass = !showNewPass" class="absolute right-3 text-[#9aa3b2] hover:text-[#172033] transition" tabindex="-1">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-rose-600 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div>
                        <label class="block text-xs font-bold text-[#303b50] mb-1.5">
                            Ulangi Password Baru <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative flex items-center rounded-xl border border-[#dce2ea] focus-within:border-[#1d4ed8] focus-within:ring-2 focus-within:ring-[#1d4ed8]/10 bg-white transition">
                            <input :type="showConfirmPass ? 'text' : 'password'" name="password_confirmation" required placeholder="Ketik ulang password baru"
                                   class="w-full py-2.5 pl-3.5 pr-10 text-xs font-medium text-[#172033] placeholder-[#9aa3b2] bg-transparent focus:outline-none" />
                            <button type="button" @click="showConfirmPass = !showConfirmPass" class="absolute right-3 text-[#9aa3b2] hover:text-[#172033] transition" tabindex="-1">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-[#f1f5f9]">
                        <button type="button" @click="showModal = false"
                                class="px-4 py-2.5 text-xs font-bold text-[#64748b] hover:text-[#172033] hover:bg-[#f1f5f9] rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 text-xs font-bold text-white bg-[#1d4ed8] hover:bg-[#1e40af] rounded-xl shadow-sm transition active:scale-[0.99] flex items-center gap-2">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                            </svg>
                            <span>Perbarui Password</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endif
