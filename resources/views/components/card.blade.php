@props([
    'title' => null,
    'subtitle' => null,
    'badge' => null,
    'badgeType' => 'blue'
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-[#e2e8f0] shadow-sm overflow-hidden']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-[#f1f5f9] flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172033]">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-xs text-[#758197] mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if($badge)
                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full border bg-blue-50 text-blue-700 border-blue-200">
                    {{ $badge }}
                </span>
            @endif
        </div>
    @endif
    <div class="p-6">
        {{ $slot }}
    </div>
</div>
