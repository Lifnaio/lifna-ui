@props([
    'title' => 'Servers',
    /*
     * [[
     *   'name' => 'pod-fsn1-2', 'region' => 'fsn1 · Falkenstein', 'pool' => 'Dedicated', 'specs' => 'CCX23 · 4 vCPU · 16 GB',
     *   'status' => 'success', 'state' => 'Healthy', 'href' => null,
     *   'usage' => [['label' => 'CPU', 'value' => 38], ['label' => 'Memory', 'value' => 61], ['label' => 'Disk', 'value' => 44]],
     *   'sites' => [[
     *     'name' => 'acme-storefront', 'domain' => 'acme.shop', 'href' => null,
     *     'environments' => [['name' => 'Production', 'branch' => 'main', 'status' => 'success', 'state' => 'Live', 'workers' => 2, 'href' => null], …],
     *     'services' => [['name' => 'MySQL 8.4', 'icon' => 'lucide:database', 'meta' => '4.2 GB', 'status' => 'success'], …],
     *   ], …],
     * ], …]
     */
    'servers' => [],
    'level' => 2,
])
@php
    $dot = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle'];
    $text = ['success' => 'text-success-fg', 'warning' => 'text-warning-fg', 'danger' => 'text-danger-fg', 'running' => 'text-accent-fg', 'neutral' => 'text-fg-muted', 'pending' => 'text-fg-muted'];
    $h = (int) max(2, min(5, (int) $level));
@endphp
{{--
    Dedicated hosting, drawn the way Lifna actually runs: a Pod server holds sites; each site has its environments
    (one container each, with their workers) and the services those environments share (the site's database and Redis).
    It reads as nested lists, so it makes sense to a screen reader and folds into a single column on a phone.
--}}
<div {{ $attributes->merge(['class' => 'space-y-4']) }} data-pod-map>
    @foreach ($servers as $s => $server)
        @php $sid = 'pod-' . \Illuminate\Support\Str::slug($server['name']) . '-' . $s; $status = $server['status'] ?? 'neutral'; @endphp
        <section aria-labelledby="{{ $sid }}" class="overflow-hidden rounded-card border border-line bg-surface shadow-surface">
            {{-- The server strip: identity on the left, live capacity on the right. --}}
            <div class="flex flex-col gap-3 border-b border-line bg-subtle/60 px-4 py-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-control border border-line-strong bg-surface text-fg" aria-hidden="true">
                        <iconify-icon icon="lucide:server" class="text-base"></iconify-icon>
                    </span>
                    <div class="min-w-0">
                        <h{{ $h }} id="{{ $sid }}" class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm font-semibold text-fg">
                            @if (!empty($server['href']))
                                <a href="{{ $server['href'] }}" class="inline-flex min-h-6 items-center break-all font-mono hover:underline hover:underline-offset-4">{{ $server['name'] }}</a>
                            @else
                                <span class="break-all font-mono">{{ $server['name'] }}</span>
                            @endif
                            @if (!empty($server['pool']))
                                <x-lifna::badge>{{ $server['pool'] }}</x-lifna::badge>
                            @endif
                        </h{{ $h }}>
                        <p class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-xs text-fg-muted">
                            <span class="flex items-center gap-1.5 font-medium {{ $text[$status] ?? '' }}"><span class="h-2 w-2 rounded-full {{ $dot[$status] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>{{ $server['state'] ?? ucfirst($status) }}</span>
                            @if (!empty($server['region']))<span>{{ $server['region'] }}</span>@endif
                            @if (!empty($server['specs']))<span class="font-mono">{{ $server['specs'] }}</span>@endif
                        </p>
                    </div>
                </div>
                @if (!empty($server['usage']))
                    <dl class="grid grid-cols-3 gap-4 lg:w-80">
                        @foreach ($server['usage'] as $u)
                            @php $v = (float) $u['value']; $bar = $v >= 90 ? 'bg-danger' : ($v >= 75 ? 'bg-warning' : 'bg-fg'); @endphp
                            <div class="min-w-0">
                                <dt class="flex items-baseline justify-between gap-1 text-xs text-fg-muted">{{ $u['label'] }}<span class="font-mono tabular-nums text-fg">{{ round($v) }}%</span></dt>
                                <dd class="mt-1 h-1 overflow-hidden rounded-full bg-line forced-colors:border forced-colors:border-[CanvasText]" aria-hidden="true"><div class="h-full {{ $bar }}" style="width: {{ min(100, $v) }}%"></div></dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <ul class="divide-y divide-line" aria-label="Sites on {{ $server['name'] }}">
                @foreach ($server['sites'] ?? [] as $site)
                    <li class="grid gap-3 px-4 py-3.5 lg:grid-cols-[minmax(0,13rem)_minmax(0,1fr)_minmax(0,15rem)] lg:gap-6">
                        <div class="min-w-0">
                            <h{{ $h + 1 }} class="break-words text-sm font-medium text-fg">
                                @if (!empty($site['href']))
                                    <a href="{{ $site['href'] }}" class="hover:underline hover:underline-offset-4">{{ $site['name'] }}</a>
                                @else
                                    {{ $site['name'] }}
                                @endif
                            </h{{ $h + 1 }}>
                            @if (!empty($site['domain']))
                                <p class="break-all font-mono text-xs text-fg-muted">{{ $site['domain'] }}</p>
                            @endif
                        </div>

                        <div class="min-w-0">
                            <p class="mb-1.5 text-xs text-fg-muted lg:sr-only">Environments</p>
                            <ul class="flex flex-wrap gap-2" aria-label="Environments">
                                @foreach ($site['environments'] ?? [] as $env)
                                    @php $es = $env['status'] ?? 'neutral'; $tag = !empty($env['href']) ? 'a' : 'div'; @endphp
                                    <li class="min-w-0">
                                        <{{ $tag }} @if ($tag === 'a') href="{{ $env['href'] }}" @endif
                                            class="flex min-h-11 items-center gap-2.5 rounded-control border border-line bg-surface px-2.5 py-1.5 sm:min-h-0 {{ $tag === 'a' ? 'transition-colors hover:border-line-control' : '' }}">
                                            <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$es] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
                                            <span class="min-w-0">
                                                <span class="block text-sm text-fg">{{ $env['name'] }} <span class="sr-only">, {{ $env['state'] ?? ucfirst($es) }}</span></span>
                                                <span class="flex flex-wrap gap-x-2 font-mono text-xs text-fg-muted">
                                                    @if (!empty($env['branch']))<span class="break-all">{{ $env['branch'] }}</span>@endif
                                                    @if (!empty($env['workers']))<span>{{ $env['workers'] }} {{ $env['workers'] === 1 ? 'worker' : 'workers' }}</span>@endif
                                                </span>
                                            </span>
                                            <span class="ml-1 text-xs {{ $text[$es] ?? 'text-fg-muted' }}" aria-hidden="true">{{ $env['state'] ?? '' }}</span>
                                        </{{ $tag }}>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        @if (!empty($site['services']))
                            <div class="min-w-0 lg:border-l lg:border-dashed lg:border-line-strong lg:pl-6">
                                <p class="mb-1.5 text-xs text-fg-muted">Shared by these environments</p>
                                <ul class="space-y-1" aria-label="Services">
                                    @foreach ($site['services'] as $svc)
                                        @php $ss = $svc['status'] ?? 'neutral'; @endphp
                                        <li class="flex items-center gap-2 text-sm">
                                            <iconify-icon icon="{{ $svc['icon'] ?? 'lucide:box' }}" class="flex-shrink-0 text-fg-muted" aria-hidden="true"></iconify-icon>
                                            <span class="min-w-0 flex-1 truncate text-fg">{{ $svc['name'] }}</span>
                                            @if (!empty($svc['meta']))<span class="font-mono text-xs text-fg-muted">{{ $svc['meta'] }}</span>@endif
                                            <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$ss] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" role="img" aria-label="{{ $svc['state'] ?? ucfirst($ss) }}"></span>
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
