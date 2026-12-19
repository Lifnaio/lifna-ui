@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [], // [['label' => 'Site', 'url' => '/sites/x'], ['label' => 'Production', 'items' => [['label', 'url', 'meta', 'icon', 'active']]]]
    'icon' => null,
])
@php $crumbId = 'crumb-' . substr(md5($title . json_encode($breadcrumbs)), 0, 6); @endphp
<header {{ $attributes->merge(['class' => 'mb-6']) }}>
    @if (count($breadcrumbs) > 0)
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="flex flex-wrap items-center gap-x-1.5 gap-y-1 text-sm text-fg-muted">
                @foreach ($breadcrumbs as $i => $crumb)
                    @php $last = $i === count($breadcrumbs) - 1; @endphp
                    <li class="flex min-w-0 items-center gap-1.5">
                        @if ($i > 0)
                            <iconify-icon icon="lucide:slash" class="-rotate-12 text-xs text-line-control" aria-hidden="true"></iconify-icon>
                        @endif
                        @if (!empty($crumb['items']))
                            <x-lifna::dropdown :id="$crumbId . '-' . $i">
                                <x-slot:trigger>
                                    <button type="button" id="{{ $crumbId }}-{{ $i }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $crumbId }}-{{ $i }}-menu"
                                        @if ($last) aria-current="page" @endif
                                        class="-mx-1 inline-flex min-h-6 items-center gap-1 rounded-control px-1 text-fg transition-colors hover:bg-subtle">
                                        <span class="max-w-[14rem] truncate">{{ $crumb['label'] }}</span>
                                        <iconify-icon icon="lucide:chevrons-up-down" class="flex-shrink-0 text-xs text-fg-muted" aria-hidden="true"></iconify-icon>
                                        <span class="sr-only">, switch</span>
                                    </button>
                                </x-slot:trigger>
                                @foreach ($crumb['items'] as $item)
                                    <x-lifna::dropdown-item :href="$item['url']" :icon="$item['icon'] ?? null" :checked="!empty($item['active'])">
                                        <span class="block truncate font-medium">{{ $item['label'] }}</span>
                                        @if (!empty($item['meta']))
                                            <span class="block truncate font-mono text-xs text-fg-muted">{{ $item['meta'] }}</span>
                                        @endif
                                    </x-lifna::dropdown-item>
                                @endforeach
                            </x-lifna::dropdown>
                        @elseif (!empty($crumb['url']) && !$last)
                            <a href="{{ $crumb['url'] }}" class="truncate rounded-sm transition-colors hover:text-fg hover:underline hover:underline-offset-4">{{ $crumb['label'] }}</a>
                        @else
                            <span class="truncate text-fg" @if ($last) aria-current="page" @endif>{{ $crumb['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif
    {{-- The title keeps at least 20rem; when it can't, the actions wrap under it instead of crushing it (long titles, 200% text). --}}
    <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-4">
        <div class="min-w-0 flex-[1_1_20rem]">
            <div class="flex items-center gap-3">
                @if ($icon)
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-control border border-line bg-surface shadow-surface" aria-hidden="true">
                        <iconify-icon icon="{{ $icon }}" class="text-lg text-fg-muted"></iconify-icon>
                    </div>
                @endif
                <div class="min-w-0">
                    {{-- Long project names wrap instead of disappearing behind an ellipsis. --}}
                    <h1 class="break-words text-xl font-semibold leading-7 tracking-[-0.015em] text-fg [overflow-wrap:anywhere]">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="mt-0.5 text-sm text-fg-muted">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($meta)
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm text-fg-muted">{{ $meta }}</div>
            @endisset
        </div>
        @isset($actions)
            <div class="flex flex-shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</header>
