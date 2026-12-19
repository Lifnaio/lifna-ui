@php
    $neutrals = ['canvas', 'surface', 'subtle', 'line', 'line-strong', 'line-control', 'fg-subtle', 'fg-muted', 'fg'];
    $uses = [
        'canvas' => 'Page background', 'surface' => 'Panels and fields', 'subtle' => 'Hover, sunken areas', 'line' => 'Hairlines',
        'line-strong' => 'Secondary button borders', 'line-control' => 'Field and switch borders, 3:1', 'fg-subtle' => 'Placeholders and quiet meta, 4.5:1',
        'fg-muted' => 'Secondary text', 'fg' => 'Primary text and actions',
    ];
    $lum = function ($hex) {
        $c = array_map(fn ($i) => hexdec(substr($hex, $i, 2)) / 255, [1, 3, 5]);
        $c = array_map(fn ($v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4, $c);
        return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
    };
    $ratio = function ($a, $b) use ($lum) {
        [$x, $y] = [$lum($a), $lum($b)];
        return round((max($x, $y) + 0.05) / (min($x, $y) + 0.05), 1);
    };
@endphp
<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Foundations" subtitle="Ink and signal: a monochrome product where colour always means something." />

    <div>
        <x-sc::example title="Neutrals" description="Nine neutrals carry the interface. Ratios are measured against surface in each theme." :pad="false">
            <x-lifna::table caption="Neutral tokens with contrast against surface" :stack="false" class="rounded-none border-0 shadow-none">
                <thead>
                    <tr class="border-b border-line text-left text-xs text-fg-muted">
                        <th scope="col" class="px-4 py-2 font-medium">Token</th>
                        <th scope="col" class="px-4 py-2 font-medium">Used for</th>
                        <th scope="col" class="px-4 py-2 font-medium">Light</th>
                        <th scope="col" class="px-4 py-2 font-medium">Dark</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($neutrals as $n)
                        <tr>
                            <th scope="row" class="px-4 py-2 text-left font-mono text-xs font-normal text-fg">{{ $n }}</th>
                            <td class="px-4 py-2 text-fg-muted">{{ $uses[$n] }}</td>
                            @foreach (['light', 'dark'] as $m)
                                <td class="px-4 py-2">
                                    <span class="flex items-center gap-2 whitespace-nowrap font-mono text-xs text-fg-muted">
                                        <span class="h-5 w-5 flex-shrink-0 rounded-[4px] border border-line-strong" style="background: {{ $tokens['theme'][$m][$n] }}" aria-hidden="true"></span>
                                        {{ $tokens['theme'][$m][$n] }}
                                        @if (str_starts_with($n, 'fg') || $n === 'line-control')
                                            <span class="text-fg">{{ $ratio($tokens['theme'][$m][$n], $tokens['theme'][$m]['surface']) }}:1</span>
                                        @endif
                                    </span>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </x-lifna::table>
        </x-sc::example>

        <x-sc::example title="Signal colours" description="Each tone has a dot or stroke colour, a text colour, a soft tint with its border, and a solid fill with its own text colour. White is never assumed: dark-mode warning and success fills take dark text." :compare="true">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                @foreach (['accent' => 'Focus, current place, running', 'success' => 'Healthy, live, done', 'warning' => 'Needs attention', 'danger' => 'Failed, destructive', 'info' => 'Neutral notice, review'] as $tone => $use)
                    <div class="flex items-center gap-2 rounded-control border border-line bg-surface p-2">
                        <span @class(['flex h-7 min-w-14 items-center justify-center rounded-[4px] px-2 text-xs font-medium',
                            'bg-accent-solid text-accent-on' => $tone === 'accent', 'bg-success-solid text-success-on' => $tone === 'success',
                            'bg-warning-solid text-warning-on' => $tone === 'warning', 'bg-danger-solid text-danger-on' => $tone === 'danger', 'bg-info-solid text-info-on' => $tone === 'info'])>Aa</span>
                        <span @class(['flex h-7 min-w-14 items-center justify-center rounded-[4px] border px-2 text-xs font-medium',
                            'border-accent-line bg-accent-soft text-accent-fg' => $tone === 'accent', 'border-success-line bg-success-soft text-success-fg' => $tone === 'success',
                            'border-warning-line bg-warning-soft text-warning-fg' => $tone === 'warning', 'border-danger-line bg-danger-soft text-danger-fg' => $tone === 'danger', 'border-info-line bg-info-soft text-info-fg' => $tone === 'info'])>Aa</span>
                        <span class="min-w-0">
                            <span class="block font-mono text-xs text-fg">{{ $tone }}</span>
                            <span class="block text-xs text-fg-muted">{{ $use }}</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </x-sc::example>

        <x-sc::example title="Type" description="Inter for people. JetBrains Mono only for machine facts: commits, hosts, regions, durations, sizes and figures you compare. Nothing below 12px except chart axes (11px).">
            <div class="divide-y divide-line rounded-card border border-line bg-surface shadow-surface">
                @foreach ([['text-xl font-semibold tracking-[-0.015em]', 'Page title', '20/28 semibold'], ['text-base font-semibold', 'Dialog title', '16/24 semibold'], ['text-sm font-semibold', 'Section heading', '14/20 semibold'], ['text-sm', 'Body text explains what a setting does and why it matters.', '14/20 regular'], ['text-xs text-fg-muted', 'Helper and meta text', '12/16 regular'], ['font-mono text-[0.8125rem]', 'a3f9e21 · fsn1 · 1m 52s', 'mono 13 technical'], ['font-mono text-lg font-medium tracking-tight', '8.42M · 174 ms', 'mono 18 metric']] as [$cls, $sample, $spec])
                    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 px-4 py-3">
                        <span class="{{ $cls }} min-w-0 break-words">{{ $sample }}</span>
                        <span class="flex-shrink-0 font-mono text-xs text-fg-muted">{{ $spec }}</span>
                    </div>
                @endforeach
            </div>
        </x-sc::example>

        <x-sc::example title="Spacing and sizes" description="A 4px grid. Controls are 32px on desktop and 40px on phones; menu rows and touch targets are at least 36px; nothing interactive is under 24px.">
            <div class="flex flex-wrap items-end gap-4">
                @foreach ([1, 2, 3, 4, 5, 6, 8, 10, 12] as $n)
                    <div class="flex flex-col items-center gap-1.5">
                        <span class="block bg-fg" style="width: {{ $n * 4 }}px; height: {{ $n * 4 }}px" aria-hidden="true"></span>
                        <span class="font-mono text-xs text-fg-muted">{{ $n * 4 }}</span>
                    </div>
                @endforeach
            </div>
        </x-sc::example>

        <x-sc::example title="Shape and depth" description="6px controls, 10px panels. Hairlines separate; shadows are kept for what floats.">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="flex h-24 items-end rounded-control border border-line-control bg-surface p-3 font-mono text-xs text-fg-muted">control · 6px</div>
                <div class="flex h-24 items-end rounded-card border border-line bg-surface p-3 font-mono text-xs text-fg-muted shadow-surface">panel · 10px</div>
                <div class="flex h-24 items-end rounded-card border border-line bg-surface p-3 font-mono text-xs text-fg-muted shadow-overlay">overlay · menus, dialogs</div>
            </div>
        </x-sc::example>

        <x-sc::example title="Iconography" description="Lucide at 16px (text-base) with a 2px stroke, always in a neutral colour unless it carries status. Decorative icons are hidden from screen readers; icon-only buttons have a label.">
            <div class="flex flex-wrap gap-4 text-fg-muted">
                @foreach (['rocket', 'terminal', 'archive', 'database', 'server', 'globe', 'git-branch', 'activity', 'settings-2', 'search', 'bell', 'lock', 'circle-check', 'triangle-alert', 'circle-x', 'info'] as $i)
                    <span class="flex h-10 w-10 items-center justify-center rounded-control border border-line bg-surface" title="{{ $i }}"><iconify-icon icon="lucide:{{ $i }}" class="text-base" aria-hidden="true"></iconify-icon></span>
                @endforeach
            </div>
        </x-sc::example>
    </div>
</div>
