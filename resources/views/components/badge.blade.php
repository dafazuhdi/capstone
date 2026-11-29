@props(['type' => 'info'])

@php
    $types = [
        'success' => 'bg-[#ecfdf5] text-[#047857] border-[#a7f3d0]',
        'warning' => 'bg-[#fffbeb] text-[#b45309] border-[#fde68a]',
        'danger' => 'bg-[#fef2f2] text-[#b91c1c] border-[#fecaca]',
        'info' => 'bg-[#eff6ff] text-[#1d4ed8] border-[#bfdbfe]',
        'neutral' => 'bg-[#f8fafc] text-[#64748b] border-[#e2e8f0]',
    ];

    $classes = $types[$type] ?? $types['info'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border $classes"]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $slot }}
</span>
