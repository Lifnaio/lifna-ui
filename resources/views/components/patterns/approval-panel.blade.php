@props([
    'level' => 3, // heading level, so it fits the page outline
    'title',
    'status' => 'pending', // a key of $states: pending | approved | changes | stale, or one the app adds
    'by' => null, // who decided, and when, e.g. "approved by Sam Reyes yesterday"
    'subject' => null, // what the decision is bound to, e.g. a revision or version; shown as a copyable value
    'subjectLabel' => 'For',
    'description' => null, // what the status means for this subject, in the app's words
    // Merged over the defaults: ['key' => ['label' => 'Waiting', 'icon' => 'lucide:…', 'tone' => 'neutral|success|warning|danger|info']]
    'states' => [],
])
@php
    $defaults = [
        'pending' => ['label' => 'Waiting for approval', 'icon' => 'lucide:circle-dot', 'tone' => 'neutral'],
        'approved' => ['label' => 'Approved', 'icon' => 'lucide:circle-check', 'tone' => 'success'],
        'changes' => ['label' => 'Changes requested', 'icon' => 'lucide:message-square-diff', 'tone' => 'warning'],
        'stale' => ['label' => 'Approval no longer applies', 'icon' => 'lucide:history', 'tone' => 'warning'],
    ];
    $all = array_replace_recursive($defaults, $states);
    $state = $all[$status] ?? $all['pending'];
    $tones = [
        'neutral' => ['text-fg-muted', 'border-line'],
        'success' => ['text-success-fg', 'border-success-line'],
        'warning' => ['text-warning-fg', 'border-warning-line'],
        'danger' => ['text-danger-fg', 'border-danger-line'],
        'info' => ['text-info-fg', 'border-info-line'],
    ];
    [$tone, $border] = $tones[$state['tone'] ?? 'neutral'] ?? $tones['neutral'];
    $h = 'h' . max(2, min(6, (int) $level));
@endphp
{{-- It shows a decision the app has already made or is waiting for; it never decides anything itself. --}}
<section {{ $attributes->merge(['class' => "overflow-hidden rounded-card border bg-surface shadow-surface {$border}"]) }} aria-label="{{ $title }}" data-approval-panel data-status="{{ $status }}">
    <div class="px-4 py-3.5">
        <p class="text-sm font-medium {{ $tone }}"><iconify-icon icon="{{ $state['icon'] ?? 'lucide:circle-dot' }}" class="mr-1.5 align-[-2px]" aria-hidden="true"></iconify-icon>{{ $state['label'] ?? ucfirst($status) }}@if ($by)<span class="font-normal text-fg-muted"> · {{ $by }}</span>@endif</p>
        <{{ $h }} class="mt-1 text-sm font-semibold text-fg">{{ $title }}</{{ $h }}>
        @if ($subject || $description)
            <p class="mt-0.5 text-xs text-fg-muted">
                @if ($subject){{ $subjectLabel }} <code class="rounded bg-subtle px-1 py-px font-mono text-fg">{{ $subject }}</code>.@endif
                {{ $description }}
            </p>
        @endif
    </div>
    @if (!$slot->isEmpty())
        <div class="border-t border-line px-4 py-3 text-sm text-fg-muted">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 border-t border-line bg-subtle/60 px-4 py-3">{{ $actions }}</div>
    @endisset
</section>
