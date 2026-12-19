@props([
    'listLabel' => 'List', // names the list region, e.g. "Deployments"
    'listWidth' => 'md', // sm 16rem | md 20rem | lg 24rem
    'detail' => false, // true when an item is open: on small screens only one pane shows at a time
    'backHref' => null, // where the small-screen Back link goes, usually the list's own URL
    'backLabel' => 'Back to list',
])
@php $widths = ['sm' => '16rem', 'md' => '20rem', 'lg' => '24rem']; @endphp
{{--
    Master-detail: a list beside the item it opens. Which item is open is the app's state (usually the URL), so this
    needs no script: from 64em both panes show and the list scrolls on its own; below that the app's `detail` flag
    picks the pane, and the detail gets a Back link.
--}}
<div data-lifna-split {{ $attributes->class(['flex min-h-0 flex-1']) }} style="--lifna-split-width: {{ $widths[$listWidth] ?? $listWidth }}">
    <section aria-label="{{ $listLabel }}" @class([
        'w-full flex-shrink-0 border-line bg-canvas lg:sticky lg:top-[var(--lifna-shell-top,0px)] lg:h-[calc(100dvh-var(--lifna-shell-top,0px))] lg:w-[var(--lifna-split-width)] lg:overflow-y-auto lg:border-r',
        'max-lg:hidden' => $detail,
    ])>
        {{ $list }}
    </section>
    <div @class(['min-w-0 flex-1', 'max-lg:hidden' => !$detail])>
        @if ($backHref && $detail)
            <a href="{{ $backHref }}" class="flex min-h-11 items-center gap-1.5 border-b border-line px-4 text-sm font-medium text-fg hover:bg-subtle lg:hidden">
                <iconify-icon icon="lucide:arrow-left" class="text-base text-fg-muted" aria-hidden="true"></iconify-icon>{{ $backLabel }}
            </a>
        @endif
        @if ($slot->isNotEmpty())
            {{ $slot }}
        @elseif (isset($empty))
            <div class="flex h-full min-h-64 items-center justify-center p-8">{{ $empty }}</div>
        @endif
    </div>
</div>
