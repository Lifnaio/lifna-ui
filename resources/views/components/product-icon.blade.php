@props([
    'product' => 'cloud', // cloud | pilot | energy
    'size' => 'md', // xs 16 | sm 20 | md 24 | lg 32 | xl 48, or a number of pixels
    'standalone' => false, // literal colours instead of theme classes, for favicons and exported files
])
@php
    // Lucide symbols (ISC licence) on one 24-unit grid, so every product shares the same stroke weight and optical size.
    $symbols = [
        'cloud' => '<path d="M13 13.74a2 2 0 0 1-2 0L2.5 8.87a1 1 0 0 1 0-1.74L11 2.26a2 2 0 0 1 2 0l8.5 4.87a1 1 0 0 1 0 1.74zm7 .545l1.5.845a1 1 0 0 1 0 1.74L13 21.74a2 2 0 0 1-2 0l-8.5-4.87a1 1 0 0 1 0-1.74l1.5-.845"/>',
        'pilot' => '<path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594zM20 2v4m2-2h-4"/><circle cx="4" cy="20" r="2"/>',
        'energy' => '<path d="M15.914 4a1.5 1.5 0 0 0-2.474-1.561l-9 9A1.5 1.5 0 0 0 5.5 14h4.002a.5.5 0 0 1 .471.666L8.086 20a1.5 1.5 0 0 0 2.475 1.56l9-9A1.5 1.5 0 0 0 18.5 10h-3.997a.5.5 0 0 1-.472-.667z"/>',
    ];
    $names = ['cloud' => 'Cloud', 'pilot' => 'Pilot', 'energy' => 'Energy'];
    $product = array_key_exists($product, $symbols) ? $product : 'cloud';
    $px = is_numeric($size) ? (int) $size : (['xs' => 16, 'sm' => 20, 'md' => 24, 'lg' => 32, 'xl' => 48][$size] ?? 24);
@endphp
{{-- Brand purple tile, white symbol at 60% of the tile, 22% corner radius: identical for every product. --}}
<svg width="{{ $px }}" height="{{ $px }}" viewBox="0 0 32 32" {{ $attributes->merge(['class' => 'flex-shrink-0']) }} role="img" aria-label="Lifna {{ $names[$product] }}" data-product-icon="{{ $product }}" @if ($standalone) xmlns="http://www.w3.org/2000/svg" @endif>
    <rect width="32" height="32" rx="7" @if ($standalone) fill="#6d28d9" @else class="fill-brand forced-colors:fill-[CanvasText]" @endif />
    <g transform="translate(6.4 6.4) scale(0.8)" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" @if ($standalone) stroke="#ffffff" @else class="stroke-brand-on forced-colors:stroke-[Canvas]" @endif>{!! $symbols[$product] !!}</g>
</svg>
