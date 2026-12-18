@props([
    'level' => 3, // heading level, so it fits the page outline
    'title' => 'Approve this change',
    'revision', // the commit or task revision the approval binds to
    'status' => 'pending', // pending | approved | changes | stale
    'by' => null, // who approved or asked for changes
])
@php
    $states = [
        'pending' => ['lucide:circle-dot', 'text-fg-muted', 'Waiting for your approval', 'border-line'],
        'approved' => ['lucide:circle-check', 'text-success-fg', 'Approved', 'border-success-line'],
        'changes' => ['lucide:message-square-diff', 'text-warning-fg', 'Changes requested', 'border-warning-line'],
        'stale' => ['lucide:history', 'text-warning-fg', 'Approval no longer applies', 'border-warning-line'],
    ];
    [$icon, $tone, $word, $border] = $states[$status] ?? $states['pending'];
@endphp
{{-- An approval belongs to one revision: the panel always names it, and says when new commits have made it stale. --}}
<section {{ $attributes->merge(['class' => "overflow-hidden rounded-card border bg-surface shadow-surface {$border}"]) }} aria-label="{{ $title }}">
    <div class="flex flex-wrap items-start justify-between gap-3 px-4 py-3.5">
        <div class="min-w-0">
            <p class="text-sm font-medium {{ $tone }}"><iconify-icon icon="{{ $icon }}" class="mr-1.5 align-[-2px]" aria-hidden="true"></iconify-icon>{{ $word }}@if ($by)<span class="font-normal text-fg-muted"> · {{ $by }}</span>@endif</p>
            <h{{ $level }} class="mt-1 text-sm font-semibold text-fg">{{ $title }}</h{{ $level }}>
            <p class="mt-0.5 text-xs text-fg-muted">For revision <code class="rounded bg-subtle px-1 py-px font-mono text-fg">{{ $revision }}</code>.
                @if ($status === 'stale')
                    New commits arrived after it was approved, so it needs a fresh look.
                @else
                    New commits will need a fresh approval.
                @endif
            </p>
        </div>
    </div>
    @if (!$slot->isEmpty())
        <div class="border-t border-line px-4 py-3 text-sm text-fg-muted">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2 border-t border-line bg-subtle/60 px-4 py-3">{{ $actions }}</div>
    @endisset
</section>
