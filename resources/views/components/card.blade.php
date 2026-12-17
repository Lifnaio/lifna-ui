@props([
    'title' => null,
    'subtitle' => null,
    'action' => null, // optional slot — but use named slots ($action) instead
    'padding' => 'p-5',
    'tone' => 'default', // default | accent | warning | danger | success
])
@php
    $border = match ($tone) {
        'accent' => 'border-purple-300 ring-1 ring-purple-100',
        'warning' => 'border-amber-200',
        'danger' => 'border-red-200',
        'success' => 'border-emerald-200',
        default => 'border-slate-200',
    };
@endphp
<div {{ $attributes->merge(['class' => "bg-white rounded-card border {$border} shadow-surface overflow-hidden"]) }}>
    @if ($title || $subtitle || isset($actions))
        <div class="flex items-center justify-between gap-4 px-5 py-3.5 {{ $slot->isEmpty() ? '' : 'border-b border-slate-100' }}">
            <div class="min-w-0">
                @if ($title)
                    <h3 class="text-sm font-semibold text-slate-900">{{ $title }}</h3>
                @endif
                @if ($subtitle)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex items-center gap-2 flex-shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif
    @if (!$slot->isEmpty())
        <div class="{{ $padding }}">{{ $slot }}</div>
    @endif
</div>
