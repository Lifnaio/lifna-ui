@props([
    'product' => 'cloud', // cloud | pilot | energy
    'size' => 'md',
    'standalone' => false,
])
@use('Lifnaio\LifnaUi\Brand')
@php
    $key = Brand::key($product) ?? 'cloud';
@endphp
{{-- Lifna's official product tile: the generic product-icon with Lifna's symbol and name. --}}
<x-lifna::product-icon :symbol="Brand::SYMBOLS[$key]" :key="$key" :label="'Lifna ' . Brand::NAMES[$key]" :size="$size" :standalone="$standalone" {{ $attributes }} />
