@props([
    'title', // what happened, in a few words: "Read 12 files", "Ran the tests"
    'meta' => null, // a quiet detail on the right: a duration, a count
    'tone' => 'neutral', // neutral | success | warning | danger | running: the dot beside the title
    'icon' => null, // an Iconify name shown instead of the dot
    'open' => false,
])
{{-- Finished work in a conversation, folded to one line so decisions and failures stay the loudest things on the page.
     A native <details>, so it opens with the keyboard and without JavaScript. --}}
<details {{ $attributes->merge(['class' => 'group/activity border-t border-line first:border-t-0']) }} data-lifna-activity-summary @if ($open) open @endif>
    <summary class="flex min-h-9 cursor-pointer list-none items-center gap-2 rounded-control py-1.5 text-sm text-fg-muted hover:text-fg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent [&::-webkit-details-marker]:hidden [@media(pointer:coarse)]:min-h-11">
        @if ($icon)
            <iconify-icon icon="{{ $icon }}" class="flex-shrink-0 text-base" aria-hidden="true"></iconify-icon>
        @else
            <x-lifna::status-dot :tone="$tone" aria-hidden="true" />
        @endif
        <span class="min-w-0 flex-1 truncate">{{ $title }}</span>
        @if ($meta)
            <span class="flex-shrink-0 font-mono text-xs tabular-nums">{{ $meta }}</span>
        @endif
        <iconify-icon icon="lucide:chevron-right" class="flex-shrink-0 text-sm transition-transform group-open/activity:rotate-90" aria-hidden="true"></iconify-icon>
    </summary>
    <div class="pb-3 pl-4 pt-1 text-sm text-fg">{{ $slot }}</div>
</details>
