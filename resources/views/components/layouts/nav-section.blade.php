@props(['title' => null, 'id' => null])
@php $id ??= $title ? \Lifnaio\LifnaUi\Id::make('nav-section') : null; @endphp
<div data-nav-section {{ $attributes->merge(['class' => 'space-y-px']) }} @if ($id) role="group" aria-labelledby="{{ $id }}" @endif>
    @if ($title)
        <p id="{{ $id }}" data-sidebar-label class="truncate px-2.5 pb-1.5 pt-4 text-xs font-medium text-fg-muted">{{ $title }}</p>
    @endif
    {{ $slot }}
</div>
