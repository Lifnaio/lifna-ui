@props([
    // [['label' => 'Edge', 'nodes' => [['name' => 'Traefik', 'icon' => 'lucide:globe', 'meta' => '2 routes', 'status' => 'success', 'href' => null], …]], …]
    'tiers' => [],
    'label' => 'Infrastructure',
])
@php
    $dot = [
        'success' => 'bg-success',
        'warning' => 'bg-warning',
        'danger' => 'bg-danger',
        'running' => 'bg-accent',
        'neutral' => 'bg-fg-subtle',
        'pending' => 'border-[1.5px] border-fg-subtle',
    ];
@endphp
{{-- Requests flow left to right, one column per tier, so the picture reads like the path a request takes. --}}
<figure {{ $attributes->merge(['class' => 'overflow-x-auto rounded-card border border-line bg-canvas bg-[radial-gradient(rgb(var(--lifna-line-strong)/0.7)_1px,transparent_1px)] [background-size:16px_16px] p-5']) }} aria-label="{{ $label }}" data-topology>
    <div class="flex min-w-max flex-col items-stretch gap-2 md:flex-row md:items-stretch">
        @foreach ($tiers as $t => $tier)
            @if ($t > 0)
                <div class="flex flex-col items-center justify-center text-fg-subtle md:w-10 md:flex-row md:pt-5" aria-hidden="true">
                    <span class="h-4 w-px bg-line-strong md:h-px md:w-full"></span>
                    <iconify-icon icon="lucide:chevron-down" class="-mt-1.5 text-xs md:hidden"></iconify-icon>
                    <iconify-icon icon="lucide:chevron-right" class="-ml-1.5 hidden text-xs md:inline-block"></iconify-icon>
                </div>
            @endif
            <div class="flex flex-col gap-2 md:w-52" data-topology-tier>
                <p class="font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">{{ $tier['label'] }}</p>
                @foreach ($tier['nodes'] ?? [] as $node)
                    @php($tag = !empty($node['href']) ? 'a' : 'div')
                    <{{ $tag }} @if ($tag === 'a') href="{{ $node['href'] }}" @endif
                        class="group flex items-center gap-2.5 rounded-control border border-line bg-surface px-2.5 py-2 shadow-surface transition-colors {{ $tag === 'a' ? 'hover:border-line-strong' : '' }}"
                        data-topology-node>
                        <span class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-[5px] border border-line bg-subtle text-fg-muted">
                            <iconify-icon icon="{{ $node['icon'] ?? 'lucide:box' }}" class="text-sm"></iconify-icon>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium text-fg">{{ $node['name'] }}</span>
                            @if (!empty($node['meta']))
                                <span class="block truncate font-mono text-2xs text-fg-subtle">{{ $node['meta'] }}</span>
                            @endif
                        </span>
                        @if (!empty($node['status']))
                            <span class="h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$node['status']] ?? $dot['neutral'] }}" role="img" aria-label="{{ $node['status'] }}"></span>
                        @endif
                    </{{ $tag }}>
                @endforeach
            </div>
        @endforeach
    </div>
</figure>
