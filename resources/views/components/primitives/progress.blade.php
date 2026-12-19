@props([
    'label',
    'value' => null, // null = indeterminate
    'max' => 100,
    'showValue' => true,
    'tone' => 'ink', // ink | accent | success | warning | danger
])
@php
    $bar = ['ink' => 'bg-fg', 'accent' => 'bg-accent', 'success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger'][$tone] ?? 'bg-fg';
    $pct = $value === null ? null : ($max > 0 ? max(0, min(100, $value / $max * 100)) : 0);
@endphp
<div {{ $attributes }}>
    <div class="mb-1.5 flex items-center justify-between gap-3 text-xs">
        <span class="font-medium text-fg">{{ $label }}</span>
        @if ($showValue && $pct !== null)
            <span class="font-mono tabular-nums text-fg-muted">{{ round($pct) }}%</span>
        @endif
    </div>
    <div class="relative h-1.5 overflow-hidden rounded-full bg-subtle forced-colors:border forced-colors:border-[CanvasText]" role="progressbar" aria-label="{{ $label }}"
        @if ($pct !== null) aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($pct) }}" @endif>
        @if ($pct === null)
            {{-- Indeterminate: a short bar that slides; with reduced motion it sits still at a third. --}}
            <div class="absolute inset-y-0 left-0 w-1/3 rounded-full {{ $bar }} motion-safe:animate-indeterminate"></div>
        @else
            <div class="h-full rounded-full {{ $bar }} transition-[width] forced-colors:bg-[CanvasText]" style="width: {{ $pct }}%"></div>
        @endif
    </div>
</div>
