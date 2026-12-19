@props([
    'href' => '#',
    'title',
    'status' => 'neutral', // a key of $states
    'state' => null, // spoken and shown status for this item only, e.g. "Needs review"
    // Merged over the defaults below, so an app can add or rename states: ['blocked' => ['label' => 'Blocked', 'tone' => 'danger']]
    // Tones: neutral | running | success | warning | danger | info | pending
    'states' => [],
    'meta' => null, // a copyable reference, e.g. "OPS-482"
    'time' => null, // e.g. "4m"
    'active' => false,
    'unread' => false,
])
@php
    $tones = ['neutral' => 'bg-fg-subtle', 'running' => 'bg-accent', 'success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'info' => 'bg-info', 'pending' => 'border-[1.5px] border-fg-subtle bg-transparent'];
    $all = array_replace_recursive([
        'neutral' => ['label' => 'Idle', 'tone' => 'neutral'],
        'running' => ['label' => 'Working', 'tone' => 'running'],
        'success' => ['label' => 'Done', 'tone' => 'success'],
        'warning' => ['label' => 'Needs attention', 'tone' => 'warning'],
        'danger' => ['label' => 'Failed', 'tone' => 'danger'],
        'review' => ['label' => 'Needs review', 'tone' => 'info'],
        'pending' => ['label' => 'Queued', 'tone' => 'pending'],
    ], $states);
    $current = $all[$status] ?? ['label' => ucfirst($status), 'tone' => 'neutral'];
    $dotClass = $tones[$current['tone'] ?? 'neutral'] ?? $tones['neutral'];
@endphp
{{-- Status is a dot plus a word, and running work shows no motion here: a sidebar of busy tasks should stay calm. --}}
<a href="{{ $href }}" data-task-item @if ($active) aria-current="page" @endif
    {{ $attributes->class([
        'group relative flex min-h-11 gap-2.5 rounded-control px-2.5 py-2 transition-colors focus-visible:outline-offset-0',
        'bg-subtle' => $active,
        'hover:bg-subtle' => !$active,
    ]) }}>
    @if ($active)
        <span class="absolute bottom-2 left-0 top-2 w-[2px] rounded-r-full bg-accent forced-colors:bg-[Highlight]" aria-hidden="true"></span>
    @endif
    <span class="mt-[7px] h-2 w-2 flex-shrink-0 rounded-full {{ $dotClass }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
    <span data-sidebar-label class="min-w-0 flex-1">
        <span class="flex items-baseline gap-2">
            <span class="line-clamp-2 min-w-0 flex-1 break-words text-sm {{ $active || $unread ? 'font-medium text-fg' : 'text-fg' }}">{{ $title }}</span>
            @if ($time)
                <span class="flex-shrink-0 font-mono text-xs tabular-nums text-fg-muted">{{ $time }}</span>
            @endif
        </span>
        <span class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-fg-muted">
            <span>{{ $state ?? ($current['label'] ?? '') }}</span>
            @if ($meta)
                <span class="min-w-0 truncate font-mono">{{ $meta }}</span>
            @endif
            @if ($unread)
                <span class="sr-only">, unread</span>
            @endif
        </span>
    </span>
    @if ($unread)
        <span data-sidebar-hide class="mt-2 h-1.5 w-1.5 flex-shrink-0 rounded-full bg-accent" aria-hidden="true"></span>
    @endif
</a>
