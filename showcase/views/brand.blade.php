@php
    $brandDir = dirname((new \ReflectionClass(\Lifnaio\LifnaUi\Brand::class))->getFileName(), 2) . '/brand/';
    $dataUri = fn (string $file) => 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($brandDir . $file));
    $products = ['cloud' => 'Cloud', 'pilot' => 'Pilot', 'energy' => 'Energy'];
    // Explorations only: not in src/Brand.php until one is approved. Same 24-unit grid and 2-unit stroke as the product symbols.
    $explorations = [
        'midnight-sun' => [
            'name' => 'Midnight sun',
            'note' => 'A sun resting on the horizon, with its reflection below. The long light of a Nordic summer: calm and open.',
            'svg' => '<path d="M3 15h18M6 15a6 6 0 0 1 12 0M8.5 19h7"/>',
        ],
        'fjord' => [
            'name' => 'Fjord',
            'note' => 'Two peaks meeting still water: structure and depth, the most architectural of the three.',
            'svg' => '<path d="M3 16l5-7 4 5.5 3-3.5 6 5"/><path d="M6 20h12"/>',
        ],
        'sprout' => [
            'name' => 'Sprout',
            'note' => 'Old Norse and Icelandic dictionaries give lifna as "to come to life". New growth from one stem: warm, but the most familiar shape.',
            'svg' => '<path d="M12 21v-9"/><path d="M12 14c0-3.9-3.1-7-7-7 0 3.9 3.1 7 7 7z"/><path d="M12 12c0-3.9 3.1-7 7-7 0 3.9-3.1 7-7 7z"/>',
        ],
    ];
@endphp
<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Brand" subtitle="The lifna wordmark, product logos and icons, and how to use them. Official marks live in the optional lifna-brand namespace; the generic components never include them." />

    <nav aria-label="On this page" class="mb-8 flex flex-wrap gap-x-4 gap-y-2 text-sm">
        @foreach (['Wordmark', 'Product logos', 'Product icons', 'Backgrounds', 'Monochrome', 'Favicons and app icons', 'Size and clear space', 'Usage', 'Product switcher', 'Symbol explorations'] as $section)
            <a href="#ex-{{ \Illuminate\Support\Str::slug($section) }}" class="text-fg-muted underline-offset-4 hover:text-fg hover:underline">{{ $section }}</a>
        @endforeach
    </nav>

    <div>
    <x-sc::example title="Wordmark" description="Lowercase lifna in Inter semibold, tracked in by 3.5%. It is always set in the text colour, never purple, and never with a mark or dot of its own." :compare="true">
        <x-slot:code>@verbatim<x-lifna-brand::logo />
<x-lifna-brand::logo size="lg" />@endverbatim</x-slot:code>
        <div class="flex flex-wrap items-end gap-x-8 gap-y-4">
            @foreach (['sm', 'md', 'lg'] as $s)
                <div class="flex flex-col gap-2">
                    <x-lifna-brand::logo :size="$s" />
                    <span class="font-mono text-xs text-fg-muted">{{ $s }}</span>
                </div>
            @endforeach
            <div class="flex flex-col gap-2">
                <span class="text-4xl font-semibold leading-none tracking-[-0.035em] text-fg" aria-hidden="true">lifna</span>
                <span class="font-mono text-xs text-fg-muted">display</span>
            </div>
        </div>
    </x-sc::example>

    <x-sc::example title="Product logos" description="The product tile, the wordmark, and the product name in neutral text. Horizontal for headers and navigation; stacked for sign-in pages, splash screens and print." :compare="true">
        <x-slot:code>@verbatim<x-lifna-brand::logo product="cloud" />
<x-lifna-brand::logo product="pilot" layout="stacked" size="lg" />
<x-lifna-brand::logo product="energy" :wordmark="false" />  {{-- tile alone --}}@endverbatim</x-slot:code>
        <div class="space-y-6">
            <div>
                <p class="mb-3 text-xs text-fg-muted">Horizontal</p>
                <div class="flex flex-col items-start gap-4">
                    @foreach ($products as $p => $name)
                        <x-lifna-brand::logo :product="$p" size="lg" />
                    @endforeach
                </div>
            </div>
            <div>
                <p class="mb-3 text-xs text-fg-muted">Stacked</p>
                <div class="flex flex-wrap items-end gap-x-8 gap-y-4">
                    @foreach ($products as $p => $name)
                        <x-lifna-brand::logo :product="$p" layout="stacked" size="lg" />
                    @endforeach
                </div>
            </div>
        </div>
    </x-sc::example>

    <x-sc::example title="Product icons" description="Brand purple tile, white symbol at 60% of the tile, 22% corner radius, one stroke weight. Layers for Cloud, sparkle for Pilot, lightning for Energy.">
        <x-slot:code>@verbatim<x-lifna-brand::product-icon product="cloud" size="lg" />
<x-lifna-brand::product-icon product="pilot" :size="64" />@endverbatim</x-slot:code>
        <div class="grid gap-6 sm:grid-cols-3">
            @foreach ($products as $p => $name)
                <div class="flex flex-col gap-3">
                    <div class="flex items-end gap-2">
                        @foreach ([16, 20, 24, 32, 48, 64] as $s)
                            <x-lifna-brand::product-icon :product="$p" :size="$s" />
                        @endforeach
                    </div>
                    <p class="text-xs text-fg-muted">{{ $name }} · 16 to 64px</p>
                </div>
            @endforeach
        </div>
    </x-sc::example>

    <x-sc::example title="Backgrounds" description="The full-colour logo on the light and dark canvas and on ink. On brand purple, or on photographs and busy colour, switch to the one-colour outline version in white so the tile doesn't disappear." :pad="false">
        <div class="grid gap-px overflow-hidden rounded-card bg-line sm:grid-cols-2">
            <div data-theme="light" class="flex min-h-32 flex-col justify-between gap-6 bg-canvas p-5 text-fg">
                <span class="text-xs text-fg-muted">Light canvas</span>
                <x-lifna-brand::logo product="cloud" size="lg" />
            </div>
            <div data-theme="dark" class="flex min-h-32 flex-col justify-between gap-6 bg-canvas p-5 text-fg">
                <span class="text-xs text-fg-muted">Dark canvas</span>
                <x-lifna-brand::logo product="pilot" size="lg" />
            </div>
            <div data-theme="dark" class="flex min-h-32 flex-col justify-between gap-6 bg-[#000] p-5 text-fg">
                <span class="text-xs text-fg-muted">Black, as on a video or slide</span>
                <x-lifna-brand::logo product="energy" size="lg" />
            </div>
            <div class="flex min-h-32 flex-col justify-between gap-6 bg-[#6d28d9] p-5 text-[#fff]">
                <span class="text-xs">Brand purple: outline in white</span>
                <x-lifna-brand::logo product="cloud" size="lg" tone="outline" class="!text-[#fff] [&_span]:!text-[#fff]" />
            </div>
        </div>
    </x-sc::example>

    <x-sc::example title="Monochrome" description="For one-colour print, embossing and documents. Mono is an ink tile that inverts with the theme; outline follows the text colour, so it works on any single colour." :compare="true">
        <x-slot:code>@verbatim<x-lifna-brand::logo product="pilot" tone="mono" />
<x-lifna-brand::product-icon product="cloud" tone="outline" size="lg" />@endverbatim</x-slot:code>
        <div class="space-y-5">
            @foreach (['mono' => 'Mono', 'outline' => 'Outline'] as $tone => $label)
                <div>
                    <p class="mb-3 text-xs text-fg-muted">{{ $label }}</p>
                    <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                        @foreach ($products as $p => $name)
                            <x-lifna-brand::logo :product="$p" :tone="$tone" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </x-sc::example>

    @php
        $logos = \Lifnaio\LifnaUi\BrandLogos::class;
        $brandGroups = [
            'Git hosts' => ['github', 'gitlab', 'bitbucket'],
            'Tickets' => ['jira', 'linear', 'atlassian'],
            'Design' => ['figma'],
            'AI and sign-in' => ['anthropic', 'claude', 'openai', 'google-gemini', 'google'],
            'Hosting' => ['hetzner', 'digitalocean', 'aws', 'google-cloud', 'azure', 'vultr', 'linode'],
            'Services' => ['cloudflare', 'bunny', 'resend', 'logzio', 'newrelic', 'redis', 'valkey', 'meilisearch', 'rabbitmq', 'stripe'],
            'Frameworks' => ['drupal', 'laravel'],
            'Lifna' => ['lifna', 'lifna-cloud', 'lifna-pilot'],
        ];
    @endphp
    <x-sc::example title="Brand logos" description="Every brand in the registry, bundled with the package and never fetched. Each mark sits in the same square, in the colours its owner allows. A two-letter monogram means the owner asks for permission before its logo is used, so none is bundled yet. A plug means the brand isn't in the registry." :compare="true">
        <x-slot:code>@verbatim<x-lifna::brand-logo brand="github" size="sm" />
<x-lifna::brand-logo brand="jira" size="lg" label="Jira" />   {{-- named, when no text sits beside it --}}
<x-lifna::brand-logo brand="lifna-cloud" />@endverbatim</x-slot:code>
        <dl class="space-y-4">
            @foreach ($brandGroups as $group => $keys)
                <div class="grid gap-x-4 gap-y-2 sm:grid-cols-[7rem_1fr]">
                    <dt class="text-xs leading-6 text-fg-muted">{{ $group }}</dt>
                    <dd class="flex flex-wrap items-center gap-x-5 gap-y-2.5">
                        @foreach ($keys as $b)
                            <span class="inline-flex h-6 items-center gap-2 text-sm text-fg"><x-lifna::brand-logo :brand="$b" />{{ $logos::BRANDS[$b]['name'] }}</span>
                        @endforeach
                    </dd>
                </div>
            @endforeach
            <div class="grid gap-x-4 gap-y-2 sm:grid-cols-[7rem_1fr]">
                <dt class="text-xs leading-6 text-fg-muted">Not registered</dt>
                <dd><span class="inline-flex h-6 items-center gap-2 text-sm text-fg"><x-lifna::brand-logo brand="Example host" />Example host</span></dd>
            </div>
        </dl>
    </x-sc::example>

    <x-sc::example title="Brand logo sizes" description="xs 14px, sm 16px, md 20px, lg 24px and xl 32px. Marks that fill their square are drawn slightly smaller, so solid and open shapes look the same size in a row." :compare="true">
        <x-slot:code>@verbatim<x-lifna::brand-logo brand="hetzner" size="xs" />@endverbatim</x-slot:code>
        <div class="space-y-4">
            @foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $s)
                <div class="flex flex-wrap items-center gap-3">
                    <span class="w-6 font-mono text-xs text-fg-muted">{{ $s }}</span>
                    @foreach (['github', 'jira', 'bitbucket', 'linear', 'openai', 'anthropic', 'hetzner', 'drupal', 'aws', 'lifna-pilot'] as $b)
                        <x-lifna::brand-logo :brand="$b" :size="$s" />
                    @endforeach
                </div>
            @endforeach
        </div>
    </x-sc::example>

    <x-sc::example title="Integration cards" description="Large mark, name, and the state in words. The card stays neutral: the logo is the only brand colour." :compare="true">
        <x-slot:code>@verbatim<x-lifna::card>
    <x-lifna::brand-logo brand="linear" size="lg" /> Linear …
</x-lifna::card>@endverbatim</x-slot:code>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ([['github', '12 repositories', 'success', 'Connected'], ['jira', 'Tickets and status changes', 'success', 'Connected'], ['linear', 'Issues and projects', 'neutral', 'Not connected'], ['logzio', 'Application logs', 'neutral', 'Not connected']] as [$b, $about, $tone, $state])
                <div class="flex items-start gap-3 rounded-card border border-line bg-surface p-4">
                    <x-lifna::brand-logo :brand="$b" size="lg" />
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium text-fg">{{ $logos::BRANDS[$b]['name'] }}</p>
                        <p class="text-xs text-fg-muted">{{ $about }}</p>
                        <x-lifna::badge :tone="$tone" class="mt-2">{{ $state }}</x-lifna::badge>
                    </div>
                </div>
            @endforeach
        </div>
    </x-sc::example>

    <x-sc::example title="Sign-in and connect buttons" description="Use provider-button for sign-in. In a primary button, mono makes a one-colour mark take the button's text colour; marks with their own colours keep them." :compare="true">
        <x-slot:code>@verbatim<x-lifna::provider-button provider="github" />
<x-lifna::button><x-lifna::brand-logo brand="github" size="sm" mono />Connect GitHub</x-lifna::button>@endverbatim</x-slot:code>
        <div class="max-w-xs space-y-3">
            @foreach (['github', 'google', 'bitbucket'] as $b)
                <x-lifna::provider-button :provider="$b" type="button" />
            @endforeach
            <x-lifna::button type="button"><x-lifna::brand-logo brand="github" size="sm" mono />Connect GitHub</x-lifna::button>
        </div>
    </x-sc::example>

    <x-sc::example title="Provider selector" description="choice-card takes a brand in place of an icon. Selected is still an ink border, never the brand's colour.">
        <x-slot:code>@verbatim<x-lifna::choice-card name="provider" value="hetzner" label="Hetzner" brand="hetzner" description="Germany, Finland, US" />@endverbatim</x-slot:code>
        <fieldset>
            <legend class="mb-2 text-sm font-medium text-fg">Where should this server run?</legend>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['hetzner' => 'Germany, Finland, US', 'digitalocean' => 'London, Amsterdam, New York', 'vultr' => 'London, Paris, Tokyo', 'aws' => 'Any AWS region'] as $b => $where)
                    <x-lifna::choice-card name="showcase_provider" :value="$b" :id="'showcase-provider-' . $b" :label="$logos::BRANDS[$b]['name']" :brand="$b" :description="$where" :checked="$b === 'hetzner'" />
                @endforeach
            </div>
        </fieldset>
    </x-sc::example>

    <x-sc::example title="Compact table rows" description="Size sm or xs before the name. When the logo is the only thing in a cell, give it a label." :pad="false">
        <x-slot:code>@verbatim<td data-label="Host"><x-lifna::brand-logo brand="github" size="sm" label="GitHub" /></td>@endverbatim</x-slot:code>
        <div class="grid gap-px bg-line xl:grid-cols-2">
            {{-- One panel per theme by hand rather than compare, because each table needs its own name. --}}
            @foreach (['light', 'dark'] as $mode)
                <div data-theme="{{ $mode }}" class="min-w-0 bg-canvas p-5 text-fg">
                    <p class="mb-3 text-xs font-medium text-fg-muted">{{ ucfirst($mode) }}</p>
                    <x-lifna::table :caption="'Repositories and where they run, ' . $mode" :stack="false">
                        <thead><tr class="border-b border-line text-left text-xs text-fg-muted"><th scope="col" class="px-3 py-2 font-medium">Repository</th><th scope="col" class="px-3 py-2 font-medium">Host</th><th scope="col" class="px-3 py-2 font-medium">Server</th></tr></thead>
                        <tbody class="divide-y divide-line">
                            @foreach ([['storefront', 'github', 'hetzner'], ['billing-api', 'bitbucket', 'vultr'], ['docs', 'gitlab', 'digitalocean']] as [$repo, $git, $host])
                                <tr>
                                    <th scope="row" class="px-3 py-2 text-left font-medium text-fg">{{ $repo }}</th>
                                    <td class="px-3 py-2"><x-lifna::brand-logo :brand="$git" size="sm" :label="true" /></td>
                                    <td class="px-3 py-2 text-fg"><span class="inline-flex items-center gap-1.5"><x-lifna::brand-logo :brand="$host" size="xs" />{{ $logos::BRANDS[$host]['name'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-lifna::table>
                </div>
            @endforeach
        </div>
    </x-sc::example>

    <x-sc::example title="Favicons and app icons" description="Generated from the components by npm run build:brand, so files never drift from the code. Favicons keep the rounded tile. App icons are full squares because iOS, Android and desktop launchers apply their own mask; the symbol sits inside the 80% safe circle.">
        <x-slot:code>@verbatim<link rel="icon" href="/vendor/lifna-ui/brand/pilot.svg" type="image/svg+xml">
<link rel="icon" href="/vendor/lifna-ui/brand/pilot-32.png" sizes="32x32">
<link rel="apple-touch-icon" href="/vendor/lifna-ui/brand/app/pilot-180.png">
{{-- web app manifest --}}
"icons": [
  { "src": "/vendor/lifna-ui/brand/app/pilot-192.png", "sizes": "192x192", "type": "image/png", "purpose": "any maskable" },
  { "src": "/vendor/lifna-ui/brand/app/pilot-512.png", "sizes": "512x512", "type": "image/png", "purpose": "any maskable" }
]@endverbatim</x-slot:code>
        <div class="space-y-8">
            <div>
                <p class="mb-3 text-xs text-fg-muted">Browser tabs, light and dark</p>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (['light', 'dark'] as $mode)
                        <div data-theme="{{ $mode }}" class="flex flex-wrap gap-1 rounded-card bg-subtle p-2 pb-0">
                            @foreach ($products as $p => $name)
                                <div class="flex h-9 min-w-0 flex-1 items-center gap-2 rounded-t-control bg-surface px-3">
                                    <img src="{{ $dataUri($p . '.svg') }}" width="16" height="16" alt="">
                                    <span class="truncate text-xs text-fg">Lifna {{ $name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="grid gap-8 md:grid-cols-2">
                <div>
                    <p class="mb-3 text-xs text-fg-muted">Home screen, as a launcher masks it</p>
                    <div class="flex gap-5 rounded-card bg-[#1d1d24] p-5">
                        @foreach ($products as $p => $name)
                            <div class="flex w-16 flex-col items-center gap-1.5">
                                <img src="{{ $dataUri('app/' . $p . '.svg') }}" width="60" height="60" alt="" class="rounded-[22.5%]">
                                <span class="text-[0.6875rem] text-[#fff]">{{ $name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p class="mb-3 text-xs text-fg-muted">Maskable safe zone</p>
                    <div class="flex flex-wrap items-center gap-5">
                        <div class="relative h-24 w-24 flex-shrink-0">
                            <img src="{{ $dataUri('app/pilot.svg') }}" width="96" height="96" alt="">
                            <span class="absolute inset-[10%] rounded-full border border-dashed border-[#fff]" aria-hidden="true"></span>
                        </div>
                        <div class="relative h-24 w-24 flex-shrink-0 overflow-hidden rounded-full">
                            <img src="{{ $dataUri('app/pilot.svg') }}" width="96" height="96" alt="">
                        </div>
                        <p class="min-w-[12rem] flex-1 text-xs text-fg-muted">Symbol spans 50%; launchers may crop to the dashed circle (80%) and still show all of it.</p>
                    </div>
                </div>
            </div>
            <x-lifna::table caption="Generated brand files">
                <thead><tr class="border-b border-line text-left text-xs text-fg-muted"><th scope="col" class="px-4 py-2 font-medium">File</th><th scope="col" class="px-4 py-2 font-medium">Use</th></tr></thead>
                <tbody class="divide-y divide-line">
                @foreach ([
                    ['brand/{product}.svg', 'Favicon, every modern browser'],
                    ['brand/{product}-32.png', 'Favicon fallback for older browsers'],
                    ['brand/{product}-mono.svg', 'One-colour documents and print'],
                    ['brand/app/{product}-180.png', 'apple-touch-icon (iOS home screen)'],
                    ['brand/app/{product}-192.png, -512.png', 'Web app manifest, Android and desktop installs'],
                    ['brand/app/{product}.svg', 'Source for any other size'],
                ] as [$file, $use])
                    <tr><td data-label="File" class="px-4 py-2 font-mono text-xs [overflow-wrap:anywhere]">{{ $file }}</td><td data-label="Use" class="px-4 py-2 text-sm">{{ $use }}</td></tr>
                @endforeach
                </tbody>
            </x-lifna::table>
        </div>
    </x-sc::example>

    <x-sc::example title="Size and clear space" description="Keep clear space of half the tile's height on every side, so nothing crowds the logo. Below the minimum sizes the symbol and wordmark stop reading cleanly.">
        <div class="grid gap-8 md:grid-cols-2">
            <div class="flex flex-col items-start gap-3">
                <div class="bg-accent-soft p-4 outline-dashed outline-1 outline-offset-0 outline-accent" aria-hidden="true">
                    <div class="bg-canvas outline-dashed outline-1 outline-accent"><x-lifna-brand::logo product="cloud" size="lg" /></div>
                </div>
                <p class="text-xs text-fg-muted">Shaded area: clear space of ½ the tile height, 16px around a 32px tile.</p>
            </div>
            <dl class="grid grid-cols-[auto_1fr] items-center gap-x-4 gap-y-3 text-sm">
                <dt class="flex justify-center"><x-lifna-brand::product-icon product="pilot" :size="16" aria-hidden="true" /></dt>
                <dd><span class="font-mono text-xs">16px</span> <span class="text-fg-muted">icon minimum, favicons only</span></dd>
                <dt class="flex justify-center"><x-lifna-brand::product-icon product="pilot" :size="20" aria-hidden="true" /></dt>
                <dd><span class="font-mono text-xs">20px</span> <span class="text-fg-muted">icon minimum in interfaces</span></dd>
                <dt><x-lifna-brand::logo product="pilot" size="sm" /></dt>
                <dd><span class="font-mono text-xs">20px</span> <span class="text-fg-muted">tile height, horizontal logo minimum</span></dd>
                <dt><x-lifna-brand::logo product="pilot" layout="stacked" size="sm" /></dt>
                <dd><span class="font-mono text-xs">30px</span> <span class="text-fg-muted">tile height, stacked logo minimum</span></dd>
            </dl>
        </div>
    </x-sc::example>

    <x-sc::example title="Usage" description="The marks only work if they stay consistent. Use the components or the generated files rather than redrawing them.">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $rules = [
                    ['ok' => true, 'text' => 'Product name in neutral text beside the wordmark.', 'demo' => 'neutral'],
                    ['ok' => true, 'text' => 'One-colour outline on photos and brand purple.', 'demo' => 'outline'],
                    ['ok' => true, 'text' => 'The tile alone where space is tight, with an accessible name.', 'demo' => 'tile'],
                    ['ok' => false, 'text' => "Don't colour the product name or wordmark purple.", 'demo' => 'purple'],
                    ['ok' => false, 'text' => "Don't stretch, rotate or recolour the tile.", 'demo' => 'stretch'],
                    ['ok' => false, 'text' => "Don't add gradients, effects or extra marks.", 'demo' => 'gradient'],
                ];
            @endphp
            @foreach ($rules as $rule)
                <figure class="flex flex-col overflow-hidden rounded-card border border-line">
                    <div class="flex h-24 items-center justify-center {{ $rule['demo'] === 'outline' ? 'bg-[#6d28d9] text-[#fff]' : 'bg-surface' }}" aria-hidden="true">
                        @switch($rule['demo'])
                            @case('neutral') <x-lifna-brand::logo product="cloud" /> @break
                            @case('outline') <x-lifna-brand::logo product="cloud" tone="outline" class="!text-[#fff] [&_span]:!text-[#fff]" /> @break
                            @case('tile') <x-lifna-brand::product-icon product="energy" size="lg" /> @break
                            @case('purple')
                                <span class="inline-flex items-center gap-2"><x-lifna-brand::product-icon product="cloud" /><span class="text-[0.9375rem] font-semibold tracking-[-0.035em] text-accent-fg">lifna <span class="font-normal">Cloud</span></span></span>
                                @break
                            @case('stretch') <x-lifna-brand::product-icon product="pilot" size="lg" class="scale-x-150 -rotate-12" /> @break
                            @case('gradient')
                                <x-lifna-brand::product-icon product="cloud" size="lg" class="rounded-[22%] bg-gradient-to-br from-[#a855f7] to-[#4f46e5] [&_rect]:fill-transparent" />
                                @break
                        @endswitch
                    </div>
                    <figcaption class="flex items-start gap-2 border-t border-line p-3 text-sm">
                        <iconify-icon icon="{{ $rule['ok'] ? 'lucide:check' : 'lucide:x' }}" class="mt-0.5 flex-shrink-0 {{ $rule['ok'] ? 'text-success-fg' : 'text-danger-fg' }}" aria-hidden="true"></iconify-icon>
                        <span><span class="sr-only">{{ $rule['ok'] ? 'Do:' : "Don't:" }}</span> {{ $rule['text'] }}</span>
                    </figcaption>
                </figure>
            @endforeach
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

    <x-sc::example title="Symbol explorations" description="For review only, not part of the brand. Three subtle Nordic-inspired options for a standalone Lifna company symbol, drawn on the same grid and stroke as the product symbols. The product marks stay exactly as they are; a company symbol would only appear where no single product applies, such as the company website, documents and social avatars." :compare="true">
        <div class="space-y-6">
            @foreach ($explorations as $k => $x)
                <div class="grid gap-4 sm:grid-cols-[auto_1fr] sm:items-center">
                    <div class="flex items-end gap-3">
                        <x-lifna::product-icon :symbol="$x['svg']" size="xl" :label="$x['name'] . ' symbol'" :key="'explore-' . $k" />
                        <x-lifna::product-icon :symbol="$x['svg']" size="md" aria-hidden="true" />
                        <x-lifna::product-icon :symbol="$x['svg']" :size="16" aria-hidden="true" />
                        <x-lifna::product-icon :symbol="$x['svg']" size="md" tone="mono" aria-hidden="true" />
                    </div>
                    <div class="min-w-0">
                        <div class="mb-1 flex items-center gap-3">
                            <x-lifna::logo wordmark="lifna" :symbol="$x['svg']" :label="'lifna with ' . $x['name']" />
                            <span class="text-xs text-fg-muted">{{ $loop->iteration }}. {{ $x['name'] }}</span>
                        </div>
                        <p class="text-xs text-fg-muted">{{ $x['note'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </x-sc::example>
    </div>
</div>
