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
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-sm shadow-slate-200/50']) }} data-chart-panel>
    @if ($title || isset($actions))
        <div class="flex items-center justify-between gap-4 px-4 py-2.5">
            <div class="flex min-w-0 items-center gap-2 text-sm">
                @if ($icon)
                    <iconify-icon icon="{{ $icon }}" class="text-slate-400"></iconify-icon>
                @endif
                @if ($title)
                    <h3 class="truncate font-medium text-slate-900">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <span class="truncate text-slate-500">{{ $subtitle }}</span>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    {{-- Charts inside a panel share its border, so their own frame is dropped and the 1px gaps become dividers. --}}
    <div @class([
        'grid gap-px bg-slate-200 *:rounded-none *:border-0 *:shadow-none',
        $grid,
        'border-t border-slate-200' => $title || isset($actions),
        'border-b border-slate-200' => isset($footer),
    ])>
        {{ $slot }}
    </div>
    @isset($footer)
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 px-4 py-2.5 text-xs text-slate-500">{{ $footer }}</div>
    @endisset
</div>
