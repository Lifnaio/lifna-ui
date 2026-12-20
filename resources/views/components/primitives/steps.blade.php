@props([
    'steps', // list of labels, in order
    'current' => 0, // index of the step under way; pass count($steps) when every step is done
    'label' => 'Progress',
    'labels' => true, // false draws the bar alone, for tight spaces; the position is still spoken
])
@php
    $steps = array_values($steps);
    $current = max(0, min((int) $current, count($steps)));
    $position = $current >= count($steps) ? 'All '.count($steps).' steps done' : 'Step '.($current + 1).' of '.count($steps).': '.$steps[$current];
@endphp
{{-- A short, fixed sequence shown as segments. Colour is never the only signal: the current step is named in text and marked aria-current. --}}
<ol {{ $attributes->merge(['class' => 'flex gap-1.5']) }} aria-label="{{ $label }}. {{ $position }}" data-lifna-steps data-current="{{ $current }}">
    @foreach ($steps as $index => $step)
        @php $state = $index < $current ? 'done' : ($index === $current ? 'current' : 'upcoming'); @endphp
        <li class="min-w-0 flex-1" data-state="{{ $state }}" @if ($state === 'current') aria-current="step" @endif>
            <span @class([
                'block h-1 rounded-full forced-colors:border forced-colors:border-[CanvasText]',
                'bg-fg forced-colors:bg-[CanvasText]' => $state === 'done',
                'bg-accent forced-colors:bg-[Highlight]' => $state === 'current',
                'bg-line-strong' => $state === 'upcoming',
            ]) aria-hidden="true"></span>
            <span @class([
                'mt-1.5 block truncate text-xs',
                'sr-only' => ! $labels,
                'font-medium text-fg' => $state === 'current',
                'text-fg-muted' => $state !== 'current',
            ])>{{ $step }}@if ($state === 'done')<span class="sr-only"> (done)</span>@endif</span>
        </li>
    @endforeach
</ol>
