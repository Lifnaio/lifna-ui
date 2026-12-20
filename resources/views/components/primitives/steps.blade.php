@props([
    'steps', // list of labels, in order
    'current' => 0, // index of the step under way; pass count($steps) when every step is done
    'failed' => false, // true when the current step failed and the sequence has stopped there
    'label' => 'Progress',
    'labels' => true, // false draws the bar alone, for tight spaces; the position is still spoken
])
@php
    $steps = array_values($steps);
    $total = count($steps);
    $current = max(0, min((int) $current, $total));
    $failed = $failed && $current < $total;
    $position = $current >= $total
        ? "All {$total} steps done"
        : 'Step '.($current + 1)." of {$total}".($failed ? ' failed' : '').': '.$steps[$current];
@endphp
{{-- A short, fixed sequence shown as segments. Colour is never the only signal: a done segment is solid, the current one is
     taller, an upcoming one is an outline and a failed one is dashed; with labels on, each state also has its own mark,
     and the position is always spoken. --}}
<ol {{ $attributes->merge(['class' => 'flex gap-1.5']) }} aria-label="{{ $label }}. {{ $position }}" data-lifna-steps data-current="{{ $current }}" @if ($failed) data-failed @endif>
    @foreach ($steps as $index => $step)
        @php $state = $index < $current ? 'done' : ($index === $current ? ($failed ? 'failed' : 'current') : 'upcoming'); @endphp
        <li class="min-w-0 flex-1" data-state="{{ $state }}" @if ($index === $current) aria-current="step" @endif>
            <span class="flex h-1.5 items-center" aria-hidden="true">
                <span @class([
                    'block w-full rounded-full forced-colors:border forced-colors:border-[CanvasText]',
                    'h-1 bg-fg forced-colors:bg-[CanvasText]' => $state === 'done',
                    'h-1.5 bg-accent forced-colors:bg-[Highlight]' => $state === 'current',
                    'h-1.5 border-2 border-dashed border-danger bg-transparent forced-colors:border-[CanvasText]' => $state === 'failed',
                    'h-1 border border-line-strong bg-transparent' => $state === 'upcoming',
                ]) data-lifna-step-bar></span>
            </span>
            <span @class([
                'mt-1.5 flex items-start gap-1 text-xs',
                'sr-only' => ! $labels,
                'font-medium text-fg' => $state === 'current',
                'font-medium text-danger-fg' => $state === 'failed',
                'text-fg-muted' => in_array($state, ['done', 'upcoming'], true),
            ])>
                @if ($state === 'done')
                    <iconify-icon icon="lucide:check" class="mt-px flex-shrink-0 text-xs" aria-hidden="true"></iconify-icon>
                @elseif ($state === 'failed')
                    <iconify-icon icon="lucide:x" class="mt-px flex-shrink-0 text-xs" aria-hidden="true"></iconify-icon>
                @endif
                {{-- Long labels wrap, and a long single word breaks, rather than being cut short. --}}
                <span class="min-w-0 [overflow-wrap:anywhere]">{{ $step }}@if ($state === 'done')<span class="sr-only"> (done)</span>@elseif ($state === 'failed')<span class="sr-only"> (failed)</span>@elseif ($state === 'current')<span class="sr-only"> (current)</span>@endif</span>
            </span>
        </li>
    @endforeach
</ol>
