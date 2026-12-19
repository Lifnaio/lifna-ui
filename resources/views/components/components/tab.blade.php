@props([
    'href' => '#',
    'active' => false,
    'icon' => null,
    'count' => null,
    'countLabel' => null, // spoken meaning of the count, e.g. "148 deployments"
])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'relative -mb-px flex h-10 flex-shrink-0 items-center gap-1.5 whitespace-nowrap border-b-2 text-sm transition-colors focus-visible:outline-offset-[-2px]',
        'border-fg font-medium text-fg' => $active,
        'border-transparent text-fg-muted hover:border-line-control hover:text-fg' => !$active,
    ]) }}>
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" class="text-base {{ $active ? 'text-fg' : 'text-fg-muted' }}" aria-hidden="true"></iconify-icon>
    @endif
    {{ $slot }}
    @if ($count !== null)
        <span class="rounded-full bg-subtle px-1.5 font-mono text-xs tabular-nums text-fg-muted" @if ($countLabel) aria-hidden="true" @endif>{{ $count }}</span>
        @if ($countLabel)
            <span class="sr-only">, {{ $countLabel }}</span>
        @endif
    @endif
</a>
