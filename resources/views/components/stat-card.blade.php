@props([
    'title' => '',
    'value' => '',
    'subtitle' => null,
    'icon' => 'activity',
    'color' => 'blue',
    'badge' => null,
    'badgeType' => 'success'
])

@php
    $colorMaps = [
        'blue' => ['bg' => 'bg-[#eff6ff]', 'text' => 'text-[#1d4ed8]', 'border' => 'border-[#bfdbfe]'],
        'emerald' => ['bg' => 'bg-[#ecfdf5]', 'text' => 'text-[#059669]', 'border' => 'border-[#a7f3d0]'],
        'amber' => ['bg' => 'bg-[#fffbeb]', 'text' => 'text-[#d97706]', 'border' => 'border-[#fde68a]'],
        'purple' => ['bg' => 'bg-[#faf5ff]', 'text' => 'text-[#7c3aed]', 'border' => 'border-[#e9d5ff]'],
        'rose' => ['bg' => 'bg-[#fff1f2]', 'text' => 'text-[#e11d48]', 'border' => 'border-[#fecdd3]'],
    ];

    $c = $colorMaps[$color] ?? $colorMaps['blue'];
@endphp

<div class="bg-white rounded-2xl border border-[#e2e8f0] p-5 shadow-sm hover:shadow-md transition">
    <div class="flex items-start justify-between">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#758197] block mb-1">
                {{ $title }}
            </span>
            <div class="text-2xl font-extrabold text-[#172033] tracking-tight">
                {{ $value }}
            </div>
            @if($subtitle)
                <div class="text-xs text-[#94a3b8] mt-1 flex items-center gap-1 font-medium">
                    {{ $subtitle }}
                </div>
            @endif
        </div>
        <div class="w-10 h-10 rounded-xl {{ $c['bg'] }} {{ $c['text'] }} flex items-center justify-center shrink-0">
            @if($icon === 'users')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            @elseif($icon === 'check-circle')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            @elseif($icon === 'file-text')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            @elseif($icon === 'award')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="6"/>
                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
            @elseif($icon === 'clock')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            @elseif($icon === 'alert-triangle')
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                    <line x1="12" y1="9" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            @else
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
            @endif
        </div>
    </div>
</div>
