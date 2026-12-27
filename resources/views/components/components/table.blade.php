@props([
    'caption', // names the table for screen readers; shown when visibleCaption is true
    'visibleCaption' => false,
    'stack' => true, // below 640px, rows become labelled blocks (cells need data-label)
])
{{-- A labelled region, focusable so a wide table can be scrolled from the keyboard. Where nothing is cut off, the shared
     behaviours take it out of the tab order, so a table that fits never shows a focus outline around itself. --}}
<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-card border border-line bg-surface shadow-surface']) }} role="region" aria-label="{{ $caption }}" tabindex="0" data-lifna-table>
    <table @class(['w-full text-sm', 'lifna-stack' => $stack])>
        <caption @class(['px-4 py-3 text-left text-sm font-semibold text-fg', 'sr-only' => !$visibleCaption])>{{ $caption }}</caption>
        {{ $slot }}
    </table>
</div>
<x-lifna::behaviours />
