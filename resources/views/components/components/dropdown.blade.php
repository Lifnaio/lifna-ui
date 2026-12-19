@props([
    'id',
    'label' => null, // visible button text
    'icon' => null,
    'ariaLabel' => null, // required when there is no visible label
    'align' => 'left', // left | right: preferred edge; it flips when the viewport has no room
    'width' => 'md', // sm 12rem | md 14rem | lg 18rem | xl 22rem | trigger (at least as wide as the trigger)
    'variant' => 'secondary', // secondary | ghost
    'size' => 'md',
    'loading' => false, // show a loading row instead of the items
    'loadingLabel' => 'Loading…',
    'emptyLabel' => 'No actions available',
    'open' => false, // render it open, for documentation and visual tests only
])
@php
    $widths = [
        'sm' => 'w-48',
        'md' => 'w-56',
        'lg' => 'w-72',
        'xl' => 'w-[22rem]',
        'trigger' => 'min-w-full w-max max-w-[22rem]',
    ];
@endphp
<div {{ $attributes->merge(['class' => 'relative inline-block text-left']) }}>
    @isset($trigger)
        {{-- A custom trigger must keep these attributes; see the showcase for the pattern. --}}
        {{ $trigger }}
    @else
        <x-lifna::button :variant="$variant" :size="$size" type="button" :icon="$icon" :iconRight="$label ? 'lucide:chevron-down' : null" :label="$label ? null : ($ariaLabel ?? 'More actions')"
            data-lifna-menu-button aria-haspopup="menu" :aria-expanded="$open ? 'true' : 'false'" aria-controls="{{ $id }}-menu" id="{{ $id }}-button">{{ $label }}</x-lifna::button>
    @endisset
    {{-- Placement is set by the shared script when the menu opens: it flips up or across when the viewport has no room. --}}
    <div id="{{ $id }}-menu" role="menu" data-lifna-menu aria-labelledby="{{ $id }}-button" @unless ($open) hidden @endunless data-align="{{ $align === 'right' ? 'end' : 'start' }}"
        @if ($loading) aria-busy="true" @endif
        @class([
            'absolute z-50 mt-1 max-h-[min(24rem,calc(100dvh-5rem))] max-w-[calc(100vw-2.5rem)] overflow-y-auto overscroll-contain rounded-card border border-line bg-surface p-1 shadow-overlay',
            'left-0 data-[align=end]:left-auto data-[align=end]:right-0',
            'data-[side=top]:bottom-full data-[side=top]:mb-1 data-[side=top]:mt-0',
            $widths[$width] ?? $widths['md'],
        ])>
        @isset($header)
            <div class="-m-1 mb-1 border-b border-line p-1">{{ $header }}</div>
        @endisset
        @if ($loading)
            {{-- A menu may only contain items, so the message is a disabled item: announced, but never chosen. --}}
            <div role="menuitem" aria-disabled="true" tabindex="-1" class="flex items-center gap-2 px-2.5 py-2 text-sm text-fg-muted">
                <iconify-icon icon="lucide:loader-circle" class="text-base motion-safe:animate-spin" aria-hidden="true"></iconify-icon>{{ $loadingLabel }}
            </div>
        @elseif ($slot->isEmpty())
            <div role="menuitem" aria-disabled="true" tabindex="-1" class="px-2.5 py-2 text-sm text-fg-muted">{{ $emptyLabel }}</div>
        @else
            {{ $slot }}
        @endif
        @isset($footer)
            <div class="-m-1 mt-1 border-t border-line p-1">{{ $footer }}</div>
        @endisset
    </div>
</div>
<x-lifna::behaviours />
