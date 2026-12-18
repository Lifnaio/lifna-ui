@props([
    'variant' => 'primary', // primary | secondary | ghost | danger | warning | accent
    'size' => 'md', // sm | md | lg
    'icon' => null, // iconify name
    'iconRight' => null,
    'href' => null, // when set, renders as <a> not <button>
    'loading' => false,
    'type' => 'submit',
])
@php
    $base =
        'inline-flex items-center justify-center gap-1.5 whitespace-nowrap font-medium rounded-control transition-colors disabled:opacity-50 disabled:cursor-not-allowed focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
    $sizes = [
        'sm' => 'h-7 px-2.5 text-xs',
        'md' => 'h-8 px-3 text-sm',
        'lg' => 'h-10 px-4 text-sm',
    ];
    // Primary is ink, not colour: the accent is kept for focus, selection and progress so it still means something.
    $variants = [
        'primary' => 'bg-fg text-fg-inverse hover:bg-fg/85 shadow-surface',
        'secondary' => 'bg-surface text-fg border border-line-strong hover:bg-subtle shadow-surface',
        'ghost' => 'text-fg-muted hover:text-fg hover:bg-subtle',
        'danger' => 'bg-danger text-white hover:bg-danger/90 shadow-surface',
        'warning' => 'bg-warning-soft text-warning-fg border border-warning-line hover:bg-warning-soft/60',
        'accent' => 'bg-accent text-white hover:bg-accent/90 shadow-surface',
    ];
    $classes = trim($base . ' ' . ($sizes[$size] ?? $sizes['md']) . ' ' . ($variants[$variant] ?? $variants['primary']));
    $iconSize = $size === 'sm' ? 'text-sm' : 'text-base';
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <iconify-icon icon="{{ $icon }}" class="{{ $iconSize }} -ml-0.5"></iconify-icon>
        @endif
        {{ $slot }}
        @if ($iconRight)
            <iconify-icon icon="{{ $iconRight }}" class="{{ $iconSize }} -mr-0.5"></iconify-icon>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes . ($loading ? ' relative' : '')]) }}
        @if ($loading) disabled aria-busy="true" @endif>
        @if ($loading)
            {{-- The spinner takes the icon's place so the button keeps its width. --}}
            <iconify-icon icon="lucide:loader-circle" class="{{ $iconSize }} -ml-0.5 animate-spin"></iconify-icon>
        @elseif($icon)
            <iconify-icon icon="{{ $icon }}" class="{{ $iconSize }} -ml-0.5"></iconify-icon>
        @endif
        {{ $slot }}
        @if ($iconRight && !$loading)
            <iconify-icon icon="{{ $iconRight }}" class="{{ $iconSize }} -mr-0.5"></iconify-icon>
        @endif
    </button>
@endif
