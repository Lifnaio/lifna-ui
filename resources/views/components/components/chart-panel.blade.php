@props([
    'title' => null,
    'subtitle' => null,
    'icon' => null,
    'columns' => 2, // 1 | 2 | 3
])
@php
    $grid = match ((int) $columns) {
        1 => '',
        3 => 'sm:grid-cols-3',
        default => 'sm:grid-cols-2',
    };
@endphp
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-card border border-line bg-surface shadow-surface']) }} data-chart-panel>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-3">
            <div class="flex min-w-0 flex-wrap items-center gap-x-2 gap-y-0.5 text-sm">
                @if ($icon)
                    <iconify-icon icon="{{ $icon }}" class="text-fg-muted" aria-hidden="true"></iconify-icon>
                @endif
                @if ($title)
                    <h3 class="font-medium text-fg">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <span class="text-xs text-fg-muted">{{ $subtitle }}</span>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    {{-- Charts inside a panel share its border, so their own frame is dropped and the 1px gaps become dividers. --}}
    <div @class([
        'grid gap-px bg-line *:rounded-none *:border-0 *:shadow-none',
        $grid,
        'border-t border-line' => $title || isset($actions),
        'border-b border-line' => isset($footer),
    ])>
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 bg-subtle/50 px-4 py-2.5 font-mono text-xs text-fg-muted">{{ $footer }}</div>
    @endisset
</div>
