@props([
    'current' => 'cloud',
    // [['product' => 'cloud', 'href' => 'https://…', 'description' => 'Hosting'], …]
    'products' => [],
    'id' => 'product-switcher',
])
@use('Lifnaio\LifnaUi\Brand')
@php
    $items = collect($products)->map(fn ($p) => [
        'name' => Brand::NAMES[$p['product']] ?? $p['product'],
        'key' => $p['product'],
        'symbol' => Brand::SYMBOLS[$p['product']] ?? null,
        'href' => $p['href'],
        'description' => $p['description'] ?? null,
        'current' => $p['product'] === $current,
    ])->all();
@endphp
<x-lifna::product-switcher :id="$id" :items="$items" :wordmark="Brand::WORDMARK" {{ $attributes }} />
