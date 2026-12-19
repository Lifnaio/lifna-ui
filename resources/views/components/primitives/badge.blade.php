@props([
    'tone' => 'neutral', // neutral | success | warning | danger | info | accent (purple is an alias)
    'icon' => null,
    'pulse' => false,
])
@php
    $tones = [
        'neutral' => 'bg-subtle text-fg-muted border-line',
        'success' => 'bg-success-soft text-success-fg border-success-line',
        'warning' => 'bg-warning-soft text-warning-fg border-warning-line',
        'danger' => 'bg-danger-soft text-danger-fg border-danger-line',
        'info' => 'bg-info-soft text-info-fg border-info-line',
        'accent' => 'bg-accent-soft text-accent-fg border-accent-line',
    ];
    $tones['purple'] = $tones['accent'];
    $cls = $tones[$tone] ?? $tones['neutral'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex h-5 items-center gap-1 whitespace-nowrap rounded-full border px-2 text-xs font-medium {$cls}"]) }}>
    @if ($pulse)
        <span class="relative flex h-1.5 w-1.5" aria-hidden="true"><span class="motion-safe:animate-ping absolute inline-flex h-full w-full rounded-full bg-current opacity-60"></span><span
                class="relative inline-flex rounded-full h-1.5 w-1.5 bg-current"></span></span>
    @endif
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" class="text-xs" aria-hidden="true"></iconify-icon>
    @endif
    {{ $slot }}
</span>
