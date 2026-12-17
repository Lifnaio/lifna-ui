@props([
    'tone' => 'neutral', // neutral | success | warning | danger | info | purple
    'icon' => null,
    'pulse' => false,
])
@php
    $tones = [
        'neutral' => 'border-slate-200 bg-white text-slate-600',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-700',
        'danger' => 'border-red-200 bg-red-50 text-red-700',
        'info' => 'border-cyan-200 bg-cyan-50 text-cyan-700',
        'purple' => 'border-purple-200 bg-purple-50 text-purple-700',
    ];
    $cls = $tones[$tone] ?? $tones['neutral'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex h-5 items-center gap-1 whitespace-nowrap rounded-md border px-1.5 text-xs font-medium {$cls}"]) }}>
    @if ($pulse)
        <span class="relative flex h-1.5 w-1.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-current opacity-60"></span><span
                class="relative inline-flex rounded-full h-1.5 w-1.5 bg-current"></span></span>
    @endif
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" class="text-[13px]"></iconify-icon>
    @endif
    {{ $slot }}
</span>
