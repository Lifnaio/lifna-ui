@props([
    'variant' => 'primary', // primary | secondary | ghost | danger | warning | accent
    'size' => 'md', // sm | md | lg
    'icon' => null, // iconify name
    'iconRight' => null,
    'href' => null, // when set, renders as <a> not <button>
    'loading' => false,
    'loadingLabel' => 'Loading',
    'label' => null, // accessible name; required for icon-only buttons, which render square
    'pressed' => null, // bool for toggle buttons; sets aria-pressed
    'type' => 'submit',
])
@php
    $iconOnly = $slot->isEmpty() && ($icon || $loading);
    // Every variant has a border: transparent where none shows, so buttons stay outlined in Windows high-contrast mode
    // where backgrounds vanish. It lives in the variant, not the base, because border-transparent would override a
    // variant's border colour (Tailwind orders it after border-line-strong).
    $base =
        'relative inline-flex items-center justify-center gap-1.5 whitespace-nowrap rounded-control border font-medium transition-colors select-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent disabled:cursor-not-allowed disabled:opacity-60 aria-disabled:cursor-not-allowed aria-disabled:opacity-60';
    $sizes = $iconOnly
        ? ['sm' => 'h-7 w-7 text-xs', 'md' => 'h-8 w-8 text-sm', 'lg' => 'h-10 w-10 text-sm']
        : ['sm' => 'h-7 px-2.5 text-xs', 'md' => 'h-8 px-3 text-sm', 'lg' => 'h-10 px-4 text-sm'];
    // Hover and pressed backgrounds are tokens, never opacity: a translucent fill lets the surface show through and
    // can drop the text below 4.5:1 (light danger fell to 3.7:1 when pressed).
    // Primary is ink, not colour: the accent is kept for focus, selection and progress so it still means something.
    $variants = [
        'primary' => 'border-transparent bg-fg text-fg-inverse shadow-surface hover:bg-ink-hover active:bg-ink-active',
        'secondary' => 'border-line-strong bg-surface text-fg shadow-surface hover:bg-subtle active:bg-subtle-active aria-pressed:border-fg aria-pressed:bg-subtle',
        'ghost' => 'border-transparent text-fg-muted hover:bg-subtle hover:text-fg active:bg-subtle-active active:text-fg aria-pressed:bg-subtle aria-pressed:text-fg',
        'danger' => 'border-transparent bg-danger-solid text-danger-on shadow-surface hover:bg-danger-solid-hover active:bg-danger-solid-active',
        'warning' => 'border-warning-line bg-warning-soft text-warning-fg hover:border-warning active:bg-warning-soft-active',
        'accent' => 'border-transparent bg-accent-solid text-accent-on shadow-surface hover:bg-accent-solid-hover active:bg-accent-solid-active',
    ];
    $classes = trim($base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']));
    $iconSize = $size === 'sm' ? 'text-sm' : 'text-base';
    $nudge = $iconOnly ? '' : '-ml-0.5';
    $a11y = $attributes->merge(['class' => $classes]);
    if ($label) {
        $a11y = $a11y->merge(['aria-label' => $label]);
    }
    if ($pressed !== null) {
        $a11y = $a11y->merge(['aria-pressed' => $pressed ? 'true' : 'false']);
    }
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $a11y }}>
        @if ($icon)
            <iconify-icon icon="{{ $icon }}" class="{{ $iconSize }} {{ $nudge }}" aria-hidden="true"></iconify-icon>
        @endif
        {{ $slot }}
        @if ($iconRight)
            <iconify-icon icon="{{ $iconRight }}" class="{{ $iconSize }} -mr-0.5" aria-hidden="true"></iconify-icon>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $a11y }} @if ($loading) disabled aria-busy="true" @endif>
        @if ($loading)
            {{-- The spinner takes the icon's place so the button keeps its width. --}}
            <iconify-icon icon="lucide:loader-circle" class="{{ $iconSize }} {{ $nudge }} motion-safe:animate-spin" aria-hidden="true"></iconify-icon>
            @if ($iconOnly || $slot->isEmpty())
                <span class="sr-only">{{ $loadingLabel }}</span>
            @endif
        @elseif($icon)
            <iconify-icon icon="{{ $icon }}" class="{{ $iconSize }} {{ $nudge }}" aria-hidden="true"></iconify-icon>
        @endif
        {{ $slot }}
        @if ($iconRight && !$loading)
            <iconify-icon icon="{{ $iconRight }}" class="{{ $iconSize }} -mr-0.5" aria-hidden="true"></iconify-icon>
        @endif
    </button>
@endif
