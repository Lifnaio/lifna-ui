@props([
    'author',
    'role' => 'person', // person | agent | system
    'time' => null,
    'initials' => null,
])
@php $initials ??= collect(explode(' ', $author))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''); @endphp
{{-- Conversation turns are rows on the page, not chat bubbles: long plans and code stay full width and easy to scan. --}}
<article {{ $attributes->merge(['class' => 'flex gap-3']) }} aria-label="{{ $author }}{{ $time ? ', '.$time : '' }}">
    <div class="flex-shrink-0 pt-0.5" aria-hidden="true">
        @if ($role === 'agent')
            <x-lifna::product-icon product="pilot" size="lg" />
        @elseif ($role === 'system')
            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-line bg-subtle text-fg-muted"><iconify-icon icon="lucide:info" class="text-sm"></iconify-icon></span>
        @else
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-subtle text-xs font-medium text-fg-muted">{{ $initials }}</span>
        @endif
    </div>
    <div class="min-w-0 flex-1">
        <p class="flex flex-wrap items-baseline gap-x-2 text-sm">
            <span class="font-medium text-fg">{{ $author }}</span>
            @if ($time)
                <span class="text-xs text-fg-muted">{{ $time }}</span>
            @endif
        </p>
        <div class="lifna-prose mt-1 space-y-2 break-words text-sm leading-6 text-fg">{{ $slot }}</div>
    </div>
</article>
