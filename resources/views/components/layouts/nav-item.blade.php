@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'count' => null, // small number on the right, e.g. open tasks
    'countLabel' => null, // spoken meaning, e.g. "2 tasks need review"
    'shortcut' => null, // e.g. "G D", shown on hover and focus
])
<a href="{{ $href }}" data-nav-item @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'group relative flex min-h-9 items-center gap-2.5 rounded-control px-2.5 text-sm transition-colors focus-visible:outline-offset-0 md:min-h-8',
        'bg-subtle font-medium text-fg' => $active,
        'text-fg-muted hover:bg-subtle hover:text-fg' => !$active,
    ]) }}>
    {{-- The rail: Lifna marks "you are here" with a short accent bar, never with a filled colour block. --}}
    <span data-rail class="absolute bottom-2 left-0 top-2 w-[2px] rounded-r-full bg-accent forced-colors:bg-[Highlight] {{ $active ? '' : 'hidden' }}" aria-hidden="true"></span>
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" @class(['flex-shrink-0 text-base', 'text-fg' => $active, 'text-fg-muted group-hover:text-fg' => !$active]) aria-hidden="true"></iconify-icon>
    @endif
    <span data-sidebar-label class="min-w-0 flex-1 truncate">{{ $slot }}</span>
    @if ($count !== null)
        <span data-sidebar-hide class="font-mono text-xs tabular-nums text-fg-muted" @if ($countLabel) aria-hidden="true" @endif>{{ $count }}</span>
        @if ($countLabel)
            <span class="sr-only">, {{ $countLabel }}</span>
        @endif
    @endif
    @if ($shortcut)
        <span data-sidebar-hide class="hidden font-mono text-xs text-fg-muted group-hover:inline group-focus-visible:inline" aria-hidden="true">{{ $shortcut }}</span>
    @endif
</a>
