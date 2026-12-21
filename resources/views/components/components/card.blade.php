@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-5',
    'tone' => 'default', // default | accent | warning | danger | success
    'level' => 3, // heading level, to fit the page outline
])
@php
    $h = 'h' . max(2, min(6, (int) $level));
    $border = match ($tone) {
        'accent' => 'border-accent-line',
        // Warning cards keep the neutral border: a yellow outline reads as decoration, and the content says why.
        'warning' => 'border-line',
        'danger' => 'border-danger-line',
        'success' => 'border-success-line',
        default => 'border-line',
    };
@endphp
<div {{ $attributes->merge(['class' => "bg-surface rounded-card border {$border} shadow-surface overflow-hidden"]) }}>
    @if ($title || $subtitle || isset($actions))
        <div class="flex items-start justify-between gap-4 px-5 pt-4 {{ $slot->isEmpty() ? 'pb-4' : 'pb-0' }}">
            <div class="min-w-0">
                @if ($title)
                    <{{ $h }} class="text-sm font-semibold text-fg">{{ $title }}</{{ $h }}>
                @endif
                @if ($subtitle)
                    <p class="text-sm text-fg-muted mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex items-center gap-2 flex-shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    @if (!$slot->isEmpty())
        <div class="{{ $padding }} {{ $title || $subtitle ? 'pt-3' : '' }}">{{ $slot }}</div>
    @endif
</div>
