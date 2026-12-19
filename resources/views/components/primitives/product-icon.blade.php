@props([
    'label' => null, // accessible name; leave null only when the icon sits beside visible text and you pass aria-hidden
    'icon' => null, // an Iconify name, e.g. "lucide:layers"
    'symbol' => null, // trusted SVG markup on a 24-unit grid, drawn with strokes; wins over icon
    'size' => 'md', // xs 16 | sm 20 | md 24 | lg 32 | xl 48, or a number of pixels
    'tone' => 'brand', // brand | mono (ink tile, inverts with the theme) | outline (one colour, follows currentColor)
    'standalone' => false, // literal colours instead of theme classes, for favicons and exported files (symbol only)
    'key' => null, // optional identifier written to data-product-icon, for styling and tests
])
@php
    $px = is_numeric($size) ? (int) $size : (['xs' => 16, 'sm' => 20, 'md' => 24, 'lg' => 32, 'xl' => 48][$size] ?? 24);
    $named = $label ? ['role' => 'img', 'aria-label' => $label] : [];
    $tone = in_array($tone, ['brand', 'mono', 'outline'], true) ? $tone : 'brand';
    // Exported files can't read theme variables, so each tone has fixed colours; outline keeps currentColor so it sits on anything.
    [$fill, $stroke] = [
        'brand' => ['#6d28d9', '#ffffff'],
        'mono' => ['#17171c', '#ffffff'],
        'outline' => ['none', 'currentColor'],
    ][$tone];
    $tileClass = ['brand' => 'fill-brand', 'mono' => 'fill-fg', 'outline' => 'fill-none stroke-current'][$tone];
    $symbolClass = ['brand' => 'stroke-brand-on', 'mono' => 'stroke-fg-inverse', 'outline' => 'stroke-current'][$tone];
    $spanClass = [
        'brand' => 'bg-brand text-brand-on',
        'mono' => 'bg-fg text-fg-inverse',
        'outline' => 'border-[1.5px] border-current text-current',
    ][$tone];
@endphp
{{-- Brand tile, white symbol at 60% of the tile, 22% corner radius: the same for every product, whoever the brand is. --}}
@if ($symbol || !$icon)
    <svg width="{{ $px }}" height="{{ $px }}" viewBox="0 0 32 32" {{ $attributes->merge(['class' => 'flex-shrink-0'] + $named) }} @if ($key) data-product-icon="{{ $key }}" @endif data-tone="{{ $tone }}" @if ($standalone) xmlns="http://www.w3.org/2000/svg" @endif>
        @if ($tone === 'outline')
            <rect x="1" y="1" width="30" height="30" rx="6.25" stroke-width="2" @if ($standalone) fill="none" stroke="{{ $stroke }}" @else class="{{ $tileClass }}" @endif />
        @else
            <rect width="32" height="32" rx="7" @if ($standalone) fill="{{ $fill }}" @else class="{{ $tileClass }} forced-colors:fill-[CanvasText]" @endif />
        @endif
        <g transform="translate(6.4 6.4) scale(0.8)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @if ($standalone) stroke="{{ $stroke }}" @else class="{{ $symbolClass }} {{ $tone === 'outline' ? '' : 'forced-colors:stroke-[Canvas]' }}" @endif>{!! $symbol ?? $slot !!}</g>
    </svg>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex flex-shrink-0 items-center justify-center rounded-[22%] ' . $spanClass . ' forced-colors:border forced-colors:border-[CanvasText]'] + $named) }}
        style="width: {{ $px }}px; height: {{ $px }}px" @if ($key) data-product-icon="{{ $key }}" @endif data-tone="{{ $tone }}">
        <iconify-icon icon="{{ $icon }}" aria-hidden="true" style="font-size: {{ round($px * 0.6) }}px"></iconify-icon>
    </span>
@endif
