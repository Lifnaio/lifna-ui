@props([
    'label' => null, // accessible name; leave null only when the icon sits beside visible text and you pass aria-hidden
    'icon' => null, // an Iconify name, e.g. "lucide:layers"
    'symbol' => null, // trusted SVG markup on a 24-unit grid, drawn with strokes; wins over icon
    'size' => 'md', // xs 16 | sm 20 | md 24 | lg 32 | xl 48, or a number of pixels
    'standalone' => false, // literal colours instead of theme classes, for favicons and exported files (symbol only)
    'key' => null, // optional identifier written to data-product-icon, for styling and tests
])
@php
    $px = is_numeric($size) ? (int) $size : (['xs' => 16, 'sm' => 20, 'md' => 24, 'lg' => 32, 'xl' => 48][$size] ?? 24);
    $named = $label ? ['role' => 'img', 'aria-label' => $label] : [];
@endphp
{{-- Brand tile, white symbol at 60% of the tile, 22% corner radius: the same for every product, whoever the brand is. --}}
@if ($symbol || !$icon)
    <svg width="{{ $px }}" height="{{ $px }}" viewBox="0 0 32 32" {{ $attributes->merge(['class' => 'flex-shrink-0'] + $named) }} @if ($key) data-product-icon="{{ $key }}" @endif @if ($standalone) xmlns="http://www.w3.org/2000/svg" @endif>
        <rect width="32" height="32" rx="7" @if ($standalone) fill="#6d28d9" @else class="fill-brand forced-colors:fill-[CanvasText]" @endif />
        <g transform="translate(6.4 6.4) scale(0.8)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @if ($standalone) stroke="#ffffff" @else class="stroke-brand-on forced-colors:stroke-[Canvas]" @endif>{!! $symbol ?? $slot !!}</g>
    </svg>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex flex-shrink-0 items-center justify-center rounded-[22%] bg-brand text-brand-on forced-colors:border forced-colors:border-[CanvasText]'] + $named) }}
        style="width: {{ $px }}px; height: {{ $px }}px" @if ($key) data-product-icon="{{ $key }}" @endif>
        <iconify-icon icon="{{ $icon }}" aria-hidden="true" style="font-size: {{ round($px * 0.6) }}px"></iconify-icon>
    </span>
@endif
