@props([
    'href' => '#',
    'active' => false,
    'icon' => null,
    'count' => null,
])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'relative -mb-px flex h-10 flex-shrink-0 items-center gap-1.5 border-b-2 text-sm transition-colors',
        'border-fg font-medium text-fg' => $active,
        'border-transparent text-fg-muted hover:text-fg' => !$active,
    ]) }}>
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" class="text-base {{ $active ? 'text-fg' : 'text-fg-subtle' }}"></iconify-icon>
    @endif
    {{ $slot }}
    @if ($count !== null)
        <span class="rounded-full bg-subtle px-1.5 font-mono text-2xs tabular-nums text-fg-muted">{{ $count }}</span>
    @endif
</a>
