@props(['provider' => 'github', 'label' => null])
@php
    $name = \Lifnaio\LifnaUi\BrandLogos::get($provider)['name'] ?? \Illuminate\Support\Str::headline($provider);
@endphp
{{-- "Continue with GitHub": a full-width secondary button with the provider's mark from the brand registry. Put it in the provider's
     own form; it submits that form. --}}
<x-lifna::button variant="secondary" {{ $attributes->class(['w-full !h-10']) }} data-lifna-provider="{{ $provider }}"><x-lifna::brand-logo :brand="$provider" size="sm" class="-ml-0.5" />{{ $label ?? 'Continue with '.$name }}</x-lifna::button>
