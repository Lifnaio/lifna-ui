@props(['label' => 'Sections', 'select' => false])
{{-- Links between views, so a nav with aria-current, not an ARIA tablist. On narrow screens the row scrolls sideways and keeps the current tab in view.
     With select, phones get a labelled dropdown of the same links instead of a row that runs off the screen; without JavaScript the row stays. --}}
<nav data-lifna-tabs @if ($select) data-lifna-tabs-select @endif {{ $attributes->merge(['class' => '-mx-4 flex items-center gap-5 overflow-x-auto overflow-y-hidden border-b border-line px-4 [scrollbar-width:thin] sm:mx-0 sm:px-0']) }} aria-label="{{ $label }}">
    {{ $slot }}
</nav>
<x-lifna::behaviours />
