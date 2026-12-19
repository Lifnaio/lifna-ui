<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Brand" subtitle="Product icons, wordmarks and favicons. The main Lifna company logo is a separate decision and isn't shown here." />

    <div>
    <x-sc::example title="Product icons" description="Brand purple tile, white symbol at 60% of the tile, 22% corner radius, one stroke weight. Layers for Cloud, sparkle for Pilot, lightning for Energy." :compare="true">
        <x-slot:code>@verbatim<x-lifna-brand::product-icon product="cloud" size="lg" />
<x-lifna-brand::product-icon product="pilot" size="lg" />
<x-lifna-brand::product-icon product="energy" size="lg" />@endverbatim</x-slot:code>
        <div class="flex flex-wrap items-end gap-6">
            @foreach (['cloud', 'pilot', 'energy'] as $p)
                <div class="flex flex-col items-center gap-2">
                    <div class="flex items-end gap-2">
                        @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $s)
                            <x-lifna-brand::product-icon :product="$p" :size="$s" />
                        @endforeach
                    </div>
                    <span class="text-xs text-fg-muted">{{ ucfirst($p) }} · 16 to 48px</span>
                </div>
            @endforeach
        </div>
    </x-sc::example>

    <x-sc::example title="Wordmarks" description="Lowercase lifna, set tight in Inter semibold. Product names are neutral, never purple." :compare="true">
        <x-slot:code>@verbatim<x-lifna-brand::logo product="cloud" />
<x-lifna-brand::logo product="pilot" layout="stacked" size="lg" />
<x-lifna-brand::logo />@endverbatim</x-slot:code>
        <div class="space-y-6">
            <div class="flex flex-wrap items-center gap-x-8 gap-y-4">
                <x-lifna-brand::logo product="cloud" />
                <x-lifna-brand::logo product="pilot" />
                <x-lifna-brand::logo product="energy" />
                <x-lifna-brand::logo />
            </div>
            <div class="flex flex-wrap items-end gap-x-10 gap-y-4">
                <x-lifna-brand::logo product="cloud" layout="stacked" size="lg" />
                <x-lifna-brand::logo product="pilot" layout="stacked" size="lg" />
                <x-lifna-brand::logo product="energy" layout="stacked" size="lg" />
            </div>
        </div>
    </x-sc::example>

    <x-sc::example title="Product switcher" description="A menu button: arrow keys move, Enter opens, Escape returns to the button. The current product is checked.">
        <x-slot:code>@verbatim<x-lifna-brand::product-switcher current="cloud" :products="[
    ['product' => 'cloud', 'href' => '/cloud', 'description' => 'Hosting'],
    ['product' => 'pilot', 'href' => '/pilot'],
]" />@endverbatim</x-slot:code>
        <x-lifna-brand::product-switcher id="brand-switcher" current="pilot" :products="[
            ['product' => 'cloud', 'href' => '#brand', 'description' => 'Hosting for Drupal and Laravel'],
            ['product' => 'pilot', 'href' => '#brand', 'description' => 'Development tasks to pull requests'],
            ['product' => 'energy', 'href' => '#brand', 'description' => 'Coming later'],
        ]" />
    </x-sc::example>

    <x-sc::example title="Favicons" description="Generated from the same component into brand/*.svg, so the browser tab matches the app. Link them as an SVG icon in the page head.">
        <x-slot:code>@verbatim<link rel="icon" href="/vendor/lifna-ui/brand/pilot.svg" type="image/svg+xml">@endverbatim</x-slot:code>
        <div class="flex flex-wrap items-center gap-3">
            @foreach (['cloud', 'pilot', 'energy'] as $p)
                <div class="flex h-9 max-w-[14rem] items-center gap-2 rounded-t-card border border-b-0 border-line bg-surface px-3 shadow-surface">
                    <x-lifna-brand::product-icon :product="$p" size="xs" aria-hidden="true" />
                    <span class="truncate text-xs text-fg">Lifna {{ ucfirst($p) }}</span>
                    <iconify-icon icon="lucide:x" class="text-xs text-fg-muted" aria-hidden="true"></iconify-icon>
                </div>
            @endforeach
        </div>
    </x-sc::example>
    </div>
</div>
