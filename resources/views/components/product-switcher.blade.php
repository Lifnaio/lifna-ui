@props([
    'current' => 'cloud',
    // [['product' => 'cloud', 'href' => 'https://…', 'description' => 'Hosting'], …]
    'products' => [],
    'id' => 'product-switcher',
])
@php $names = ['cloud' => 'Cloud', 'pilot' => 'Pilot', 'energy' => 'Energy']; @endphp
<x-lifna::dropdown :id="$id" {{ $attributes }}>
    <x-slot:trigger>
        <button type="button" id="{{ $id }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-menu"
            class="-mx-1.5 flex min-h-9 items-center gap-1 rounded-control px-1.5 transition-colors hover:bg-subtle">
            <x-lifna::logo :product="$current" />
            <iconify-icon icon="lucide:chevrons-up-down" data-sidebar-hide class="text-sm text-fg-muted" aria-hidden="true"></iconify-icon>
            <span class="sr-only">, switch product</span>
        </button>
    </x-slot:trigger>
    @foreach ($products as $p)
        <x-lifna::dropdown-item :href="$p['href']" :checked="$p['product'] === $current">
            <span class="flex items-center gap-2.5">
                <x-lifna::product-icon :product="$p['product']" size="md" aria-hidden="true" />
                <span class="min-w-0">
                    <span class="block font-medium">{{ $names[$p['product']] ?? $p['product'] }}</span>
                    @if (!empty($p['description']))
                        <span class="block truncate text-xs text-fg-muted">{{ $p['description'] }}</span>
                    @endif
                </span>
            </span>
        </x-lifna::dropdown-item>
    @endforeach
</x-lifna::dropdown>
