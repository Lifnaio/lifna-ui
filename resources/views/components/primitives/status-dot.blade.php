@props([
    'tone' => 'neutral', // neutral | success | warning | danger | running | info | pending | purple
    'size' => 'md', // sm | md | lg
    'pulse' => null, // null = auto (true for running), or override with bool
    'label' => null, // spoken status; defaults to the tone
])
@php
    // Pending is a hollow ring. Always put the status in visible words beside the dot too: colour alone isn't enough (WCAG 1.4.1).
    $tones = [
        'neutral' => 'bg-fg-subtle',
        'success' => 'bg-success',
        'warning' => 'bg-warning',
        'danger' => 'bg-danger',
        'running' => 'bg-accent',
        'info' => 'bg-info',
        'pending' => 'border-[1.5px] border-fg-subtle bg-transparent',
        'purple' => 'bg-accent',
    ];
    $sizes = [
        'sm' => 'h-1.5 w-1.5',
        'md' => 'h-2 w-2',
        'lg' => 'h-2.5 w-2.5',
    ];
    $cls = $tones[$tone] ?? $tones['neutral'];
    $sz = $sizes[$size] ?? $sizes['md'];
    $shouldPulse = $pulse ?? $tone === 'running';
@endphp
<span {{ $attributes->merge(['class' => 'relative inline-flex flex-shrink-0 ' . $sz]) }} role="img" aria-label="{{ $label ?? $tone }}">
    @if ($shouldPulse)
        <span class="absolute inline-flex h-full w-full rounded-full {{ $cls }} opacity-60 motion-safe:animate-ping"></span>
    @endif
    <span class="relative inline-flex rounded-full {{ $sz }} {{ $cls }} forced-colors:bg-[CanvasText]"></span>
</span>
