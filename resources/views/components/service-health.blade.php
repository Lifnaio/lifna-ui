@props([
    'title' => 'Service health',
    // [['name' => 'Website', 'icon' => 'lucide:globe', 'status' => 'success', 'state' => 'Up', 'detail' => '182 ms · acme.shop', 'note' => 'Shown when it needs attention', 'href' => null], …]
    'items' => [],
    'level' => 2,
])
@php
    $dot = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle'];
    $text = ['success' => 'text-success-fg', 'warning' => 'text-warning-fg', 'danger' => 'text-danger-fg', 'running' => 'text-accent-fg', 'neutral' => 'text-fg-muted', 'pending' => 'text-fg-muted'];
    $soft = ['warning' => 'bg-warning-soft', 'danger' => 'bg-danger-soft'];
    $attention = array_values(array_filter($items, fn ($i) => in_array($i['status'] ?? '', ['warning', 'danger'], true)));
    $h = 'h' . max(2, min(6, (int) $level));
    $id = 'health-' . substr(md5($title . json_encode($items)), 0, 6);
@endphp
{{-- Shared hosting: what a site owner needs to know, in their terms, without servers or containers. --}}
<section aria-labelledby="{{ $id }}" {{ $attributes->merge(['class' => 'overflow-hidden rounded-card border border-line bg-surface shadow-surface']) }} data-service-health>
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-b border-line px-4 py-3">
        <{{ $h }} id="{{ $id }}" class="text-sm font-semibold text-fg">{{ $title }}</{{ $h }}>
        @if ($attention)
            <span class="flex items-center gap-1.5 text-sm text-warning-fg"><iconify-icon icon="lucide:triangle-alert" aria-hidden="true"></iconify-icon>{{ count($attention) }} {{ count($attention) === 1 ? 'needs' : 'need' }} attention</span>
        @else
            <span class="flex items-center gap-1.5 text-sm text-success-fg"><iconify-icon icon="lucide:circle-check" aria-hidden="true"></iconify-icon>Everything is working</span>
        @endif
    </div>
    @foreach ($attention as $a)
        @if (!empty($a['note']))
            <div class="flex items-start gap-3 border-b border-line {{ $soft[$a['status']] }} px-4 py-2.5 text-sm">
                <span class="mt-1.5 h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$a['status']] }}" aria-hidden="true"></span>
                <p class="min-w-0 flex-1 text-fg"><span class="font-medium">{{ $a['name'] }}:</span> <span class="text-fg-muted">{{ $a['note'] }}</span></p>
                @if (!empty($a['href']))
                    <a href="{{ $a['href'] }}" class="flex-shrink-0 text-sm font-medium text-fg underline decoration-fg/30 underline-offset-[3px] hover:decoration-current">Review</a>
                @endif
            </div>
        @endif
    @endforeach
    <ul class="grid gap-px bg-line sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($items as $item)
            @php $status = $item['status'] ?? 'neutral'; $tag = !empty($item['href']) ? 'a' : 'div'; @endphp
            <li class="bg-surface">
                <{{ $tag }} @if ($tag === 'a') href="{{ $item['href'] }}" @endif class="flex h-full min-h-14 items-center gap-3 px-4 py-3 {{ $tag === 'a' ? 'transition-colors hover:bg-subtle focus-visible:outline-offset-[-2px]' : '' }}">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-control border border-line bg-subtle text-fg-muted" aria-hidden="true">
                        <iconify-icon icon="{{ $item['icon'] ?? 'lucide:circle' }}" class="text-base"></iconify-icon>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-medium text-fg">{{ $item['name'] }}</span>
                        @if (!empty($item['detail']))
                            <span class="block break-words font-mono text-xs text-fg-muted">{{ $item['detail'] }}</span>
                        @endif
                    </span>
                    <span class="flex flex-shrink-0 items-center gap-1.5 text-xs font-medium {{ $text[$status] ?? 'text-fg-muted' }}">
                        <span class="h-2 w-2 rounded-full {{ $dot[$status] ?? $dot['neutral'] }} forced-colors:bg-[CanvasText]" aria-hidden="true"></span>{{ $item['state'] ?? ucfirst($status) }}
                    </span>
                </{{ $tag }}>
            </li>
        @endforeach
    </ul>
</section>
