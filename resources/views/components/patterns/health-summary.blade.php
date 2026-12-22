@props([
    'title' => 'Health',
    // [['name' => 'Website', 'icon' => 'lucide:globe', 'status' => 'success', 'state' => 'Up', 'detail' => '182 ms', 'note' => 'Shown when it needs attention', 'href' => null], …]
    'items' => [],
    'level' => 2,
    'attention' => ['warning', 'danger'], // statuses that count as needing attention
    'healthy' => ['success'], // statuses that count as healthy; anything else (pending, running, missing) is not yet healthy
    'summary' => null, // the app's own verdict: healthy | attention | pending | unknown; otherwise worked out from the items
    'healthyLabel' => 'Everything is working',
    'pendingLabel' => 'Waiting for some checks',
    'unknownLabel' => 'Status unknown',
    'attentionLabel' => null, // e.g. ':count need attention'; :count is replaced
    'reviewLabel' => 'Review', // link text for a note's href
    'columns' => null, // 2 | 3 | 4 cells per row from 64em; left out, it picks the one that leaves no empty cells (2 or 4 items: 2, otherwise 3)
])
@php
    $dot = ['success' => 'bg-success', 'warning' => 'bg-warning', 'danger' => 'bg-danger', 'running' => 'bg-accent', 'neutral' => 'bg-fg-subtle', 'pending' => 'border-[1.5px] border-fg-subtle', 'unknown' => 'border-[1.5px] border-dashed border-fg-subtle'];
    $text = ['success' => 'text-success-fg', 'warning' => 'text-warning-fg', 'danger' => 'text-danger-fg', 'running' => 'text-accent-fg', 'neutral' => 'text-fg-muted', 'pending' => 'text-fg-muted'];
    // Warnings sit on the quiet surface and let the dot carry the tone; only danger is tinted, so it stands out.
    $soft = ['danger' => 'bg-danger-soft'];
    $flagged = array_values(array_filter($items, fn ($i) => in_array($i['status'] ?? '', $attention, true)));
    // Only report healthy when there is something to report and every item is explicitly healthy.
    $verdict = $summary ?? match (true) {
        $flagged !== [] => 'attention',
        $items === [] => 'unknown',
        collect($items)->every(fn ($i) => in_array($i['status'] ?? null, $healthy, true)) => 'healthy',
        default => 'pending',
    };
    $h = 'h' . max(2, min(6, (int) $level));
    $count = count($flagged);
    $attentionText = $attentionLabel !== null
        ? str_replace(':count', (string) $count, $attentionLabel)
        : $count . ' ' . ($count === 1 ? 'needs' : 'need') . ' attention';
    $id = \Lifnaio\LifnaUi\Id::make('health');
@endphp
{{-- A compact health list: each thing someone depends on, its state in words, and what needs attention first. --}}
<section aria-labelledby="{{ $id }}" {{ $attributes->merge(['class' => 'overflow-hidden rounded-card border border-line bg-surface shadow-surface']) }} data-health-summary>
    <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1 border-b border-line px-4 py-3">
        <{{ $h }} id="{{ $id }}" class="text-sm font-semibold text-fg">{{ $title }}</{{ $h }}>
        @switch($verdict)
            @case('attention')
                <span class="flex items-center gap-1.5 text-sm text-warning-fg" data-health-verdict="attention"><iconify-icon icon="lucide:triangle-alert" aria-hidden="true"></iconify-icon>{{ $attentionText }}</span>
                @break
            @case('healthy')
                <span class="flex items-center gap-1.5 text-sm text-success-fg" data-health-verdict="healthy"><iconify-icon icon="lucide:circle-check" aria-hidden="true"></iconify-icon>{{ $healthyLabel }}</span>
                @break
            @case('pending')
                <span class="flex items-center gap-1.5 text-sm text-fg-muted" data-health-verdict="pending"><iconify-icon icon="lucide:circle-dashed" aria-hidden="true"></iconify-icon>{{ $pendingLabel }}</span>
                @break
            @default
                <span class="flex items-center gap-1.5 text-sm text-fg-muted" data-health-verdict="unknown"><iconify-icon icon="lucide:circle-help" aria-hidden="true"></iconify-icon>{{ $unknownLabel }}</span>
        @endswitch
    </div>
    @foreach ($flagged as $a)
        @if (!empty($a['note']))
            <div class="flex items-start gap-3 border-b border-line {{ $soft[$a['status']] ?? 'bg-subtle' }} px-4 py-2.5 text-sm">
                <span class="mt-1.5 h-2 w-2 flex-shrink-0 rounded-full {{ $dot[$a['status']] ?? $dot['neutral'] }}" aria-hidden="true"></span>
                <p class="min-w-0 flex-1 text-fg"><span class="font-medium">{{ $a['name'] }}:</span> <span class="text-fg-muted">{{ $a['note'] }}</span></p>
                @if (!empty($a['href']))
                    <a href="{{ $a['href'] }}" class="flex-shrink-0 text-sm font-medium text-fg underline decoration-fg/30 underline-offset-[3px] hover:decoration-current">{{ $reviewLabel }}<span class="sr-only">: {{ $a['name'] }}</span></a>
                @endif
            </div>
        @endif
    @endforeach
    @php
        $count = count($items);
        $columns = in_array((int) $columns, [2, 3, 4], true) ? (int) $columns : (in_array($count, [2, 4], true) ? 2 : 3);
    @endphp
    <ul @class(['grid gap-px bg-line sm:grid-cols-2', 'lg:grid-cols-3' => $columns === 3, 'lg:grid-cols-4' => $columns === 4])>
        @foreach ($items as $item)
            @php $status = $item['status'] ?? 'unknown'; $tag = !empty($item['href']) ? 'a' : 'div'; @endphp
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
        {{-- Fill the last row, so an uneven count does not leave a cell showing the divider colour. --}}
        @if ($count % 2 === 1)
            <li @class(['hidden bg-surface sm:block', 'lg:hidden' => $columns !== 2]) aria-hidden="true"></li>
        @endif
        @if ($columns !== 2)
            @for ($i = 0; $i < ($columns - ($count % $columns)) % $columns; $i++)
                <li class="hidden bg-surface lg:block" aria-hidden="true"></li>
            @endfor
        @endif
    </ul>
</section>
