@props([
    'items' => [], // [['label' => 'Acme', 'url' => '/teams/acme'], ['label' => 'Production', 'items' => [['label', 'url', 'meta', 'icon', 'active']]]]
    'id' => null,
    'label' => 'Breadcrumb',
])
@php $id ??= 'crumb-' . substr(md5(json_encode($items)), 0, 6); @endphp
{{-- The trail is the app's to build; the last crumb is the current page, and a crumb with items becomes a switcher. --}}
<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ol class="flex flex-wrap items-center gap-x-1.5 gap-y-1 text-sm text-fg-muted">
        @foreach ($items as $i => $crumb)
            @php $last = $i === count($items) - 1; @endphp
            <li class="flex min-w-0 items-center gap-1.5">
                @if ($i > 0)
                    <iconify-icon icon="lucide:slash" class="-rotate-12 text-xs text-line-control" aria-hidden="true"></iconify-icon>
                @endif
                @if (!empty($crumb['items']))
                    <x-lifna::dropdown :id="$id . '-' . $i">
                        <x-slot:trigger>
                            <button type="button" id="{{ $id }}-{{ $i }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-{{ $i }}-menu"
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
