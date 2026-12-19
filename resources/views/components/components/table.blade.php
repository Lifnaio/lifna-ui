@props([
    'caption', // names the table for screen readers; shown when visibleCaption is true
    'visibleCaption' => false,
    'stack' => true, // below 640px, rows become labelled blocks (cells need data-label)
])
{{-- The scroll region is focusable and labelled, so a wide table can be scrolled from the keyboard. --}}
<div {{ $attributes->merge(['class' => 'overflow-x-auto rounded-card border border-line bg-surface shadow-surface']) }} role="region" aria-label="{{ $caption }}" tabindex="0">
    <table @class(['w-full text-sm', 'lifna-stack' => $stack])>
        <caption @class(['px-4 py-3 text-left text-sm font-semibold text-fg', 'sr-only' => !$visibleCaption])>{{ $caption }}</caption>
        {{ $slot }}
    </table>
</div>
