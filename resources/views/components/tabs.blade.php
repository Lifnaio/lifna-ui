@props(['label' => 'Sections'])
<nav {{ $attributes->merge(['class' => 'flex items-center gap-5 overflow-x-auto border-b border-line']) }} aria-label="{{ $label }}">
    {{ $slot }}
</nav>
