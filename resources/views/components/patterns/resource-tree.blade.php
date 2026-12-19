@props([
    /*
     * Three levels: groups hold items; each item has children and may have resources its children share.
     * [[
     *   'name' => 'eu-central-1', 'href' => null, 'icon' => 'lucide:server', 'mono' => true, 'tag' => 'Dedicated',
     *   'status' => 'success', 'state' => 'Healthy', 'meta' => ['Frankfurt', ['4 vCPU · 16 GB', 'mono' => true]],
     *   'metrics' => [['label' => 'CPU', 'value' => 38], …],   // percentages
     *   'itemsLabel' => 'Projects on eu-central-1',            // spoken name of the item list
     *   'items' => [[
     *     'name' => 'storefront', 'href' => null, 'detail' => 'shop.example.com',
     *     'childrenLabel' => 'Environments',
     *     'children' => [['name' => 'Production', 'status' => 'success', 'state' => 'Live', 'meta' => ['main', '2 workers'], 'href' => null], …],
     *     'resourcesLabel' => 'Shared by these environments',
     *     'resources' => [['name' => 'Database', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success', 'state' => 'Up'], …],
     *   ], …],
     * ], …]
     */
    'groups' => [],
    'level' => 2,
    'warnAt' => 75, // metric percentage that turns the bar amber
    'dangerAt' => 90, // and red
    'columns' => null, // child cards per row from 640px: null fits as many as there's room for, or 1 | 2 | 3
    'density' => 'comfortable', // comfortable | compact
])
@php
    $dot = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'info' => 'bg-info', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle'];
    $text = ['success' => 'text-success-fg', 'warning' => 'text-warning-fg', 'danger' => 'text-danger-fg', 'running' => 'text-accent-fg', 'info' => 'text-info-fg', 'neutral' => 'text-fg-muted', 'pending' => 'text-fg-muted'];
    $h = (int) max(2, min(5, (int) $level));
    // A meta entry is a string, or ['text', 'mono' => true] for a value people copy or compare.
    $metaText = fn ($m) => is_array($m) ? ($m[0] ?? $m['text'] ?? '') : $m;
    $metaMono = fn ($m) => is_array($m) && !empty($m['mono']);
    // Full width on phones; from 640px a steady grid, so cards line up instead of sizing to their text.
    $grid = [
        null => 'sm:grid-cols-[repeat(auto-fill,minmax(11rem,1fr))]',
        1 => '',
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-2 xl:grid-cols-3',
    ][$columns] ?? 'sm:grid-cols-[repeat(auto-fill,minmax(11rem,1fr))]';
    $compact = $density === 'compact';
    $rowPad = $compact ? 'px-4 py-2.5' : 'px-4 py-3.5';
    $cardPad = $compact ? 'min-h-10 px-2.5 py-1' : 'min-h-11 px-3 py-2';
@endphp
{{--
    Any nested inventory: servers and the projects on them, clusters and services, accounts and workspaces.
    It reads as nested lists, so it makes sense to a screen reader and folds into a single column on a phone.
--}}
<div {{ $attributes->merge(['class' => 'space-y-4']) }} data-resource-tree>
    @foreach ($groups as $g => $group)
        @php $gid = \Lifnaio\LifnaUi\Id::make('rt'); $status = $group['status'] ?? 'neutral'; @endphp
        <section aria-labelledby="{{ $gid }}" class="overflow-hidden rounded-card border border-line bg-surface shadow-surface">
            <div class="flex flex-col gap-3 border-b border-line bg-subtle/60 px-4 py-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex min-w-0 items-center gap-3">
                    @if (!empty($group['icon']))
                        <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-control border border-line-strong bg-surface text-fg" aria-hidden="true">
                            <iconify-icon icon="{{ $group['icon'] }}" class="text-base"></iconify-icon>
                        </span>
                    @endif
                    <div class="min-w-0">
                        <h{{ $h }} id="{{ $gid }}" class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm font-semibold text-fg">
                            @if (!empty($group['href']))
                                <a href="{{ $group['href'] }}" @class(['inline-flex min-h-6 items-center break-all hover:underline hover:underline-offset-4', 'font-mono' => !empty($group['mono'])])>{{ $group['name'] }}</a>
                            @else
                                <span @class(['break-all', 'font-mono' => !empty($group['mono'])])>{{ $group['name'] }}</span>
                            @endif
                            @if (!empty($group['tag']))
                                <x-lifna::badge>{{ $group['tag'] }}</x-lifna::badge>
                            @endif
                        </h{{ $h }}>
                        <p class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-fg-muted">
                            @if (isset($group['status']) || isset($group['state']))
                                <span class="flex items-center gap-1.5 font-medium {{ $text[$status] ?? '' }}"><span class="h-2 w-2 rounded-full {{ $dot[$status] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>{{ $group['state'] ?? ucfirst($status) }}</span>
                            @endif
                            @foreach ((array) ($group['meta'] ?? []) as $m)
                                <span @class(['font-mono' => $metaMono($m)])>{{ $metaText($m) }}</span>
                            @endforeach
                        </p>
                    </div>
                </div>
                @if (!empty($group['metrics']))
                    <dl class="grid grid-cols-3 gap-4 lg:w-80">
                        @foreach ($group['metrics'] as $u)
                            @php $v = (float) $u['value']; $bar = $v >= $dangerAt ? 'bg-danger' : ($v >= $warnAt ? 'bg-warning' : 'bg-fg'); @endphp
                            <div class="min-w-0">
                                <dt class="flex items-baseline justify-between gap-1 text-xs text-fg-muted">{{ $u['label'] }}<span class="font-mono tabular-nums text-fg">{{ round($v) }}%</span></dt>
                                <dd class="mt-1 h-1 overflow-hidden rounded-full bg-line forced-colors:border forced-colors:border-[CanvasText]" aria-hidden="true"><div class="h-full {{ $bar }}" style="width: {{ min(100, $v) }}%"></div></dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <ul class="divide-y divide-line" aria-label="{{ $group['itemsLabel'] ?? 'Contents of ' . $group['name'] }}">
                @foreach ($group['items'] ?? [] as $item)
                    <li class="grid gap-3 {{ $rowPad }} lg:grid-cols-[minmax(0,12rem)_minmax(0,1fr)_minmax(0,14rem)] lg:gap-6">
                        <div class="min-w-0">
                            <h{{ $h + 1 }} class="break-words text-sm font-medium text-fg">
                                @if (!empty($item['href']))
                                    <a href="{{ $item['href'] }}" class="hover:underline hover:underline-offset-4">{{ $item['name'] }}</a>
                                @else
                                    {{ $item['name'] }}
                                @endif
                            </h{{ $h + 1 }}>
                            @if (!empty($item['detail']))
                                <p class="break-all font-mono text-xs text-fg-muted">{{ $item['detail'] }}</p>
                            @endif
                        </div>

                        <div class="min-w-0">
                            @if (!empty($item['children']))
                                @php $childrenLabel = $item['childrenLabel'] ?? 'Parts'; @endphp
                                <p class="mb-1.5 text-xs text-fg-muted lg:sr-only">{{ $childrenLabel }}</p>
                                <ul class="grid grid-cols-1 gap-2 {{ $grid }}" aria-label="{{ $childrenLabel }}">
                                    @foreach ($item['children'] as $child)
                                        @php $cs = $child['status'] ?? 'neutral'; $tag = !empty($child['href']) ? 'a' : 'div'; @endphp
                                        <li class="min-w-0">
                                            {{-- The whole card is the link when it leads somewhere; the chevron says so without colour. --}}
                                            <{{ $tag }} @if ($tag === 'a') href="{{ $child['href'] }}" @endif
                                                @class([
                                                    'flex h-full w-full items-center gap-2.5 rounded-control border border-line bg-surface',
                                                    $cardPad,
                                                    'transition-colors hover:border-line-control hover:bg-subtle active:bg-subtle-active' => $tag === 'a',
                                                ])>
                                                <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$cs] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
                                                <span class="min-w-0 flex-1">
                                                    <span class="flex items-baseline justify-between gap-2">
                                                        <span class="line-clamp-2 min-w-0 text-sm text-fg [overflow-wrap:anywhere]">{{ $child['name'] }}<span class="sr-only">, {{ $child['state'] ?? ucfirst($cs) }}</span></span>
                                                        {{-- Anything but healthy always shows its word, so the dot's colour is never the only signal. --}}
                                                        @if (!empty($child['state']) || !in_array($cs, ['success', 'neutral'], true))
                                                            <span class="flex-shrink-0 text-xs {{ $text[$cs] ?? 'text-fg-muted' }}" aria-hidden="true">{{ $child['state'] ?? ucfirst($cs) }}</span>
                                                        @endif
                                                    </span>
                                                    @if (!empty($child['meta']))
                                                        <span class="block break-words font-mono text-xs text-fg-muted">{{ collect((array) $child['meta'])->map($metaText)->implode(' · ') }}</span>
                                                    @endif
                                                </span>
                                                @if ($tag === 'a')
                                                    <iconify-icon icon="lucide:chevron-right" class="-mr-1 flex-shrink-0 text-sm text-fg-subtle" aria-hidden="true"></iconify-icon>
                                                @endif
                                            </{{ $tag }}>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        @if (!empty($item['resources']))
                            @php $resourcesLabel = $item['resourcesLabel'] ?? 'Shared resources'; @endphp
                            <div class="min-w-0 lg:border-l lg:border-dashed lg:border-line-strong lg:pl-6">
                                <p class="mb-1.5 text-xs text-fg-muted">{{ $resourcesLabel }}</p>
                                <ul class="space-y-1" aria-label="{{ $resourcesLabel }}">
                                    @foreach ($item['resources'] as $res)
                                        @php $rs = $res['status'] ?? 'neutral'; @endphp
                                        <li class="flex items-center gap-2 text-sm">
                                            <iconify-icon icon="{{ $res['icon'] ?? 'lucide:box' }}" class="flex-shrink-0 text-fg-muted" aria-hidden="true"></iconify-icon>
                                            <span class="min-w-0 flex-1 truncate text-fg">{{ $res['name'] }}</span>
                                            @if (!empty($res['meta']))<span class="font-mono text-xs text-fg-muted">{{ $res['meta'] }}</span>@endif
                                            @if (in_array($rs, ['success', 'neutral'], true))
                                                <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$rs] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" role="img" aria-label="{{ $res['state'] ?? ucfirst($rs) }}"></span>
                                            @else
                                                {{-- Anything that isn't fine says so in words. --}}
                                                <span class="flex flex-shrink-0 items-center gap-1.5 text-xs {{ $text[$rs] ?? 'text-fg-muted' }}"><span class="h-2 w-2 rounded-full {{ $dot[$rs] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>{{ $res['state'] ?? ucfirst($rs) }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endforeach
</div>
