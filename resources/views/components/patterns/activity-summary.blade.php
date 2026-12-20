@props([
    'title', // what happened, in a few words: "Read 12 files", "Ran the tests"
    'meta' => null, // a quiet detail on the right: a duration, a count
    'tone' => 'neutral', // neutral | success | warning | danger | running: the mark beside the title
    'status' => null, // the status in words; defaults by tone ("Done", "Needs attention", "Failed", "In progress")
    'showStatus' => null, // show those words beside the title; defaults to true for warning and danger, which must not be missed
    'icon' => null, // an Iconify name shown instead of the tone's own mark
    'open' => false,
])
@php
    // Each tone has its own shape as well as its own colour, so the status reads without colour (WCAG 1.4.1).
    $marks = [
        'success' => ['lucide:check', 'text-success-fg', 'Done'],
        'warning' => ['lucide:triangle-alert', 'text-warning-fg', 'Needs attention'],
        'danger' => ['lucide:circle-x', 'text-danger-fg', 'Failed'],
        'running' => ['lucide:loader-circle', 'text-accent-fg motion-safe:animate-spin', 'In progress'],
    ];
    [$mark, $markClass, $defaultStatus] = $marks[$tone] ?? [null, '', null];
    $status ??= $defaultStatus;
    $showStatus ??= in_array($tone, ['warning', 'danger'], true);
@endphp
{{-- Finished work in a conversation, folded to one line so decisions and failures stay the loudest things on the page.
     A native <details>, so it opens with the keyboard and without JavaScript. --}}
<details {{ $attributes->merge(['class' => 'group/activity border-t border-line first:border-t-0']) }} data-lifna-activity-summary data-tone="{{ $tone }}" @if ($open) open @endif>
    <summary class="flex min-h-9 cursor-pointer list-none items-center gap-2 rounded-control py-1.5 text-sm text-fg-muted hover:text-fg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent [&::-webkit-details-marker]:hidden [@media(pointer:coarse)]:min-h-11">
        @if ($icon)
            <iconify-icon icon="{{ $icon }}" class="flex-shrink-0 text-base" aria-hidden="true"></iconify-icon>
        @elseif ($mark)
            <iconify-icon icon="{{ $mark }}" class="flex-shrink-0 text-base {{ $markClass }}" aria-hidden="true" data-lifna-activity-mark></iconify-icon>
        @else
            <span class="mx-1 inline-flex h-2 w-2 flex-shrink-0 rounded-full bg-fg-subtle forced-colors:bg-[CanvasText]" aria-hidden="true" data-lifna-activity-mark></span>
        @endif
        {{-- The words wrap as a group, so a long title or large text moves the status under it instead of off the edge. --}}
        <span class="flex min-w-0 flex-1 flex-wrap items-center gap-x-2 gap-y-0.5">
            <span class="min-w-[min(100%,8rem)] flex-1 [overflow-wrap:anywhere]">{{ $title }}</span>
            @if ($status)
                <span @class(['text-xs font-medium', 'sr-only' => ! $showStatus, 'text-danger-fg' => $showStatus && $tone === 'danger', 'text-warning-fg' => $showStatus && $tone === 'warning']) data-lifna-activity-status>{{ $status }}</span>
            @endif
            @if ($meta)
                <span class="font-mono text-xs tabular-nums">{{ $meta }}</span>
            @endif
        </span>
        <iconify-icon icon="lucide:chevron-right" class="flex-shrink-0 text-sm transition-transform group-open/activity:rotate-90 motion-reduce:transition-none" aria-hidden="true"></iconify-icon>
    </summary>
    <div class="pb-3 pl-6 pt-1 text-sm text-fg">{{ $slot }}</div>
</details>
