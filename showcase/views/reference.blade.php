@php
    $layerInfo = [
        'foundations' => ['Foundations', 'Page-level plumbing. Tokens, type, spacing, elevation and motion live in tokens/ and css/; see Foundations.'],
        'primitives' => ['Primitives', 'One control or mark each.'],
        'components' => ['Components', 'Self-contained widgets built from primitives.'],
        'patterns' => ['Patterns', 'Recurring compositions that take generic data and labels. See Patterns for them in use.'],
        'layouts' => ['Layouts', 'Shells and navigation.'],
        'brand' => ['Lifna brand (opt-in)', 'Lifna\'s own logo, product icons and switcher. They wrap the generic versions; nothing else in the package uses them.'],
    ];
    $total = collect($reference)->flatten(1)->count();
@endphp
<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="API reference" :subtitle="$total . ' components, generated from each component\'s @props so it always matches the code.'" />
    <p class="-mt-2 mb-6 max-w-2xl text-sm text-fg-muted">Tags stay flat whatever the layer: <code class="font-mono text-xs text-fg">&lt;x-lifna::button&gt;</code>, never <code class="font-mono text-xs text-fg">&lt;x-lifna::primitives.button&gt;</code>. Props are written in kebab case in tags.</p>

    <nav aria-label="Layers" class="mb-8 flex flex-wrap gap-x-4 gap-y-1 text-sm">
        @foreach ($layerInfo as $key => [$title])
            <a href="#ref-{{ $key }}" class="text-fg-muted underline decoration-line-control underline-offset-4 hover:text-fg hover:decoration-current">{{ $title }} <span class="font-mono text-xs">{{ count($reference[$key] ?? []) }}</span></a>
        @endforeach
    </nav>

    @foreach ($layerInfo as $key => [$title, $about])
        <section id="ref-{{ $key }}" aria-labelledby="ref-{{ $key }}-title" class="scroll-mt-20 border-t border-line py-8 first:border-t-0 first:pt-0">
            <h2 id="ref-{{ $key }}-title" class="text-base font-semibold text-fg">{{ $title }}</h2>
            <p class="mt-1 max-w-2xl text-sm text-fg-muted">{{ $about }}</p>

            <div class="mt-5 space-y-6">
                @foreach ($reference[$key] ?? [] as $c)
                    <article id="ref-{{ $key }}-{{ $c['name'] }}" aria-labelledby="ref-{{ $key }}-{{ $c['name'] }}-title" class="scroll-mt-20">
                        <h3 id="ref-{{ $key }}-{{ $c['name'] }}-title" class="font-mono text-sm font-medium text-fg">{{ $c['tag'] }}</h3>
                        @if ($c['summary'])
                            <p class="mt-1 max-w-2xl text-sm text-fg-muted">{{ $c['summary'] }}</p>
                        @endif
                        @if ($c['props'])
                            <x-lifna::table :caption="$c['tag'] . ' props'" class="mt-3">
                                <thead>
                                    <tr class="border-b border-line text-left text-xs text-fg-muted">
                                        <th scope="col" class="px-4 py-2 font-medium">Prop</th>
                                        <th scope="col" class="px-4 py-2 font-medium">Default</th>
                                        <th scope="col" class="px-4 py-2 font-medium">Notes</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-line">
                                    @foreach ($c['props'] as $p)
                                        <tr class="align-top">
                                            <td data-label="Prop" data-primary class="whitespace-nowrap px-4 py-2 font-mono text-xs text-fg">{{ \Illuminate\Support\Str::kebab($p['name']) }}</td>
                                            <td data-label="Default" class="px-4 py-2 font-mono text-xs text-fg-muted">
                                                @if ($p['required'])<span class="font-sans text-fg">Required</span>@else<span class="break-all">{{ $p['default'] }}</span>@endif
                                            </td>
                                            <td data-label="Notes" class="px-4 py-2 text-sm text-fg-muted">
                                                {{ $p['note'] }}
                                                @if ($p['shape'])
                                                    <code class="mt-1 block break-all font-mono text-xs text-fg-muted">{{ $p['shape'] }}</code>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </x-lifna::table>
                        @endif
                        @if ($c['body'] || $c['slots'])
                            <p class="mt-2 text-xs text-fg-muted">
                                Slots:
                                @if ($c['body'])<code class="font-mono text-fg">default</code>@endif
                                @foreach ($c['slots'] as $s)<code class="ml-1.5 font-mono text-fg">{{ $s }}</code>@endforeach
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
