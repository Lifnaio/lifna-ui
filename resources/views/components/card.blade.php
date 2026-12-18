@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-5',
    'tone' => 'default', // default | accent | warning | danger | success
])
@php
    $border = match ($tone) {
        'accent' => 'border-accent-line',
        'warning' => 'border-warning-line',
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
                    <h3 class="text-sm font-semibold text-fg">{{ $title }}</h3>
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
