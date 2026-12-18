@props(['label' => 'Progress'])
<ol {{ $attributes->merge(['class' => 'relative']) }} aria-label="{{ $label }}">
    {{ $slot }}
</ol>
