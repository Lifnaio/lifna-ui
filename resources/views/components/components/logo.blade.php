@props([
    'wordmark' => null, // the company or family name, e.g. "acme"; shown as given
    'product' => null, // the product name beside it, shown neutral, e.g. "Billing"
    'label' => null, // accessible name when there is no visible text; defaults to wordmark and product
    'icon' => null, // Iconify name for the product tile
    'symbol' => null, // or trusted SVG markup for it (see product-icon)
    'key' => null, // passed to the tile's data-product-icon
    'layout' => 'horizontal', // horizontal | stacked
    'size' => 'md', // sm | md | lg
    'tone' => 'brand', // brand | mono | outline, passed to the tile
    'standalone' => false,
])
@php
    $iconPx = ['sm' => 20, 'md' => 24, 'lg' => 32][$size] ?? 24;
    $text = ['sm' => 'text-sm', 'md' => 'text-[0.9375rem]', 'lg' => 'text-lg'][$size] ?? 'text-[0.9375rem]';
    $stacked = $layout === 'stacked';
    $hasText = filled($wordmark) || filled($product);
    $label ??= trim($wordmark . ' ' . $product);
    $hasMark = $icon || $symbol || isset($mark);
@endphp
<span {{ $attributes->class(['inline-flex text-fg', 'flex-col items-center gap-1.5 text-center' => $stacked, 'items-center gap-2' => !$stacked]) }} @unless ($hasText) role="img" aria-label="{{ $label }}" @endunless>
    @isset($mark)
        {{ $mark }}
    @elseif ($hasMark)
        <x-lifna::product-icon :icon="$icon" :symbol="$symbol" :key="$key" :tone="$tone" :standalone="$standalone" :size="$stacked ? $iconPx * 1.5 : $iconPx" aria-hidden="true" />
    @endisset
    @if ($hasText)
        {{-- The wordmark is set tight and confident; the product name stays neutral, never brand-coloured. --}}
        <span data-sidebar-label class="{{ $text }} whitespace-nowrap leading-none">
            @if (filled($wordmark))<span class="font-semibold tracking-[-0.035em]">{{ $wordmark }}</span>@endif{{ filled($wordmark) && filled($product) ? ' ' : '' }}@if (filled($product))<span class="font-normal tracking-[-0.01em] text-fg-muted">{{ $product }}</span>@endif
        </span>
    @endif
</span>
