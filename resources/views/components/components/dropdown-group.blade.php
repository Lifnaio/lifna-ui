@props([
    'label', // shown above the items and used as the group's name
    'id' => null,
])
@php $id ??= \Lifnaio\LifnaUi\Id::make('menu-group'); @endphp
<div role="group" aria-labelledby="{{ $id }}" {{ $attributes->merge(['class' => 'py-0.5 [&+&]:mt-1 [&+&]:border-t [&+&]:border-line [&+&]:pt-1.5']) }}>
    <p id="{{ $id }}" class="px-2.5 pb-1 pt-1 text-xs font-medium text-fg-muted" role="presentation">{{ $label }}</p>
    {{ $slot }}
</div>
