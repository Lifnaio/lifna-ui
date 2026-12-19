@props([
    'product' => null, // cloud | pilot | energy, or a display name such as "Lifna Cloud"; null shows the wordmark alone
    'layout' => 'horizontal',
    'size' => 'md',
    'icon' => true, // show the product tile
    'wordmark' => true,
    'tone' => 'brand', // brand | mono | outline: one-colour versions for print, embossing and photos
])
@use('Lifnaio\LifnaUi\Brand')
@php
    $key = Brand::key($product);
@endphp
{{-- Lifna's official logo: violet tile and white Lucide symbol, lowercase "lifna", neutral product name. Never an L mark or a dot. --}}
<x-lifna::logo
    :wordmark="$wordmark ? Brand::WORDMARK : null"
    :product="$wordmark && $key ? Brand::NAMES[$key] : null"
    :label="'Lifna' . ($key ? ' ' . Brand::NAMES[$key] : '')"
    :symbol="$icon && $key ? Brand::SYMBOLS[$key] : null"
    :key="$key"
    :layout="$layout"
    :size="$size"
    :tone="$tone"
    {{ $attributes }} />
