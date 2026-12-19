@props([
    'title',
    'status' => 'pending', // done | current | pending | failed | warning | skipped
    'label' => null, // spoken status word, overriding the default for the status, e.g. "Passed"
    'time' => null,
    'last' => false,
])
@php
    $marks = [
        'done' => ['lucide:check', 'bg-fg text-fg-inverse', 'Done'],
        'current' => ['lucide:loader-circle', 'bg-accent-solid text-accent-on', 'In progress'],
        'pending' => [null, 'border border-line-control bg-surface', 'Not started'],
        'failed' => ['lucide:x', 'bg-danger-solid text-danger-on', 'Failed'],
        'warning' => ['!', 'bg-warning-solid text-warning-on', 'Needs attention'],
        'skipped' => ['lucide:minus', 'border border-line-control bg-subtle text-fg-muted', 'Skipped'],
    ];
    [$glyph, $cls, $word] = $marks[$status] ?? $marks['pending'];
    $word = $label ?? $word;
@endphp
<li {{ $attributes->merge(['class' => 'relative flex gap-3 pb-5 last:pb-0']) }} @if ($status === 'current') aria-current="step" @endif>
    @unless ($last)
        <span class="absolute bottom-0 left-[9px] top-6 w-px {{ $status === 'done' ? 'bg-fg/40' : 'bg-line-strong' }}" aria-hidden="true"></span>
    @endunless
    <span class="relative mt-0.5 flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full {{ $cls }} forced-colors:border forced-colors:border-[CanvasText]" aria-hidden="true">
        @if ($glyph === '!')
            <span class="text-xs font-bold leading-none">!</span>
        @elseif ($glyph)
            <iconify-icon icon="{{ $glyph }}" class="text-xs {{ $status === 'current' ? 'motion-safe:animate-spin' : '' }}"></iconify-icon>
        @endif
    </span>
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-baseline justify-between gap-x-3">
            <p class="text-sm {{ $status === 'pending' || $status === 'skipped' ? 'text-fg-muted' : 'font-medium text-fg' }}"><span class="sr-only">{{ $word }}: </span>{{ $title }}</p>
            @if ($time)
                <span class="font-mono text-xs tabular-nums text-fg-muted">{{ $time }}</span>
            @endif
        </div>
        @if (!$slot->isEmpty())
            <div class="mt-1 text-sm text-fg-muted">{{ $slot }}</div>
        @endif
    </div>
</li>
