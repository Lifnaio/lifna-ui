@props([
    'href' => '#',
    'icon' => null,
    'active' => false,
    'count' => null, // small number on the right, e.g. open tasks
    'shortcut' => null, // e.g. "G D", shown on hover
])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'group relative flex h-8 items-center gap-2.5 rounded-control px-2.5 text-sm transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent',
        'bg-subtle font-medium text-fg' => $active,
        'text-fg-muted hover:bg-subtle hover:text-fg' => !$active,
    ]) }}>
    @if ($active)
        {{-- The rail: Lifna marks "you are here" with a short accent bar, never with a filled colour block. --}}
        <span class="absolute left-0 top-2 bottom-2 w-[2px] rounded-r-full bg-accent" aria-hidden="true"></span>
    @endif
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" @class(['flex-shrink-0 text-base', 'text-fg' => $active, 'text-fg-subtle group-hover:text-fg-muted' => !$active])></iconify-icon>
    @endif
    <span class="min-w-0 flex-1 truncate">{{ $slot }}</span>
    @if ($count !== null)
        <span class="font-mono text-2xs tabular-nums text-fg-subtle">{{ $count }}</span>
    @endif
    @if ($shortcut)
        <span class="hidden font-mono text-2xs text-fg-subtle group-hover:inline">{{ $shortcut }}</span>
    @endif
</a>
