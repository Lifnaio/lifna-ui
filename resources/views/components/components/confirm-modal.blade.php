@props([
    'id',
    'title' => 'Are you sure?',
    'message' => 'This action cannot be undone.',
    'confirmLabel' => 'Confirm',
    'confirmTone' => 'danger', // danger | warning | primary
    'cancelLabel' => 'Cancel',
    'action', // form action URL
    'method' => 'POST',
])
@php
    $variant = match ($confirmTone) {
        'warning' => 'warning',
        'primary' => 'primary',
        default => 'danger',
    };
    $glyph = ['danger' => ['lucide:triangle-alert', 'bg-danger-soft text-danger-fg'], 'warning' => ['lucide:circle-alert', 'bg-warning-soft text-warning-fg']][$confirmTone] ?? null;
@endphp
{{-- Opened with openConfirmModal(id) or any element with data-lifna-open="{{ $id }}". Focus starts on Cancel, the safe choice. --}}
<dialog id="{{ $id }}" data-lifna-dialog aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-message" role="alertdialog"
    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-md overflow-y-auto rounded-card border border-line bg-surface p-0 text-fg shadow-overlay backdrop:bg-black/40 dark:backdrop:bg-black/60">
    <div class="flex items-start gap-3 p-5">
        @if ($glyph)
            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full {{ $glyph[1] }}">
                <iconify-icon icon="{{ $glyph[0] }}" class="text-base" aria-hidden="true"></iconify-icon>
            </div>
        @endif
        <div class="min-w-0 {{ $glyph ? 'pt-1' : '' }}">
            <h2 id="{{ $id }}-title" class="text-base font-semibold text-fg">{{ $title }}</h2>
            <p id="{{ $id }}-message" class="mt-1 text-sm text-fg-muted">{{ $message }}</p>
            @isset($extra)
                <div class="mt-3 text-sm">{{ $extra }}</div>
            @endisset
        </div>
    </div>
    <form method="POST" action="{{ $action }}" class="flex flex-wrap justify-end gap-2 border-t border-line bg-subtle/60 px-5 py-3">
        @csrf
        @if (strtoupper($method) !== 'POST')
            @method($method)
        @endif
        {{ $form ?? '' }}
        <x-lifna::button variant="secondary" type="button" data-confirm-cancel="{{ $id }}" data-lifna-initial-focus>{{ $cancelLabel }}</x-lifna::button>
        <x-lifna::button :variant="$variant" type="submit">{{ $confirmLabel }}</x-lifna::button>
    </form>
</dialog>
<x-lifna::behaviours />
