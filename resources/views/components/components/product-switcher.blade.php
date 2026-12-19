@props([
    'id' => null, // generated when omitted, so two switchers on one page never share ids
    // [['name' => 'Billing', 'href' => '/…', 'icon' => 'lucide:receipt' or 'symbol' => '<path …/>', 'description' => 'Invoices', 'current' => true, 'key' => 'billing'], …]
    'items' => [],
    'wordmark' => null, // shown before the current product's name in the trigger
    'switchLabel' => 'switch product', // spoken after the current product's name
])
@php $id ??= \Lifnaio\LifnaUi\Id::make('product-switcher'); $current = collect($items)->firstWhere('current', true) ?? ($items[0] ?? []); @endphp
<x-lifna::dropdown :id="$id" width="lg" {{ $attributes }}>
    <x-slot:trigger>
        <button type="button" id="{{ $id }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-menu"
            class="-mx-1.5 flex min-h-9 items-center gap-1 rounded-control px-1.5 transition-colors hover:bg-subtle">
            @isset($trigger)
                {{ $trigger }}
            @else
                <x-lifna::logo :wordmark="$wordmark" :product="$current['name'] ?? null" :icon="$current['icon'] ?? null" :symbol="$current['symbol'] ?? null" :key="$current['key'] ?? null" />
            @endisset
            <iconify-icon icon="lucide:chevrons-up-down" data-sidebar-hide class="text-sm text-fg-muted" aria-hidden="true"></iconify-icon>
            <span class="sr-only">, {{ $switchLabel }}</span>
        </button>
    </x-slot:trigger>
    @foreach ($items as $p)
        <x-lifna::dropdown-item :href="$p['href']" :checked="!empty($p['current'])">
            <span class="flex items-center gap-2.5">
                @if (!empty($p['icon']) || !empty($p['symbol']))
                    <x-lifna::product-icon :icon="$p['icon'] ?? null" :symbol="$p['symbol'] ?? null" :key="$p['key'] ?? null" size="lg" aria-hidden="true" />
                @endif
                <span class="min-w-0">
                    <span class="block font-medium">{{ $p['name'] }}</span>
                    @if (!empty($p['description']))
                        <span class="block text-xs font-normal text-fg-muted">{{ $p['description'] }}</span>
                    @endif
                </span>
            </span>
        </x-lifna::dropdown-item>
    @endforeach
</x-lifna::dropdown>
