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
    $btnTone = match ($confirmTone) {
        'warning' => 'bg-warning-soft text-warning-fg border border-warning-line hover:bg-warning-soft/60',
        'primary' => 'bg-fg text-fg-inverse hover:bg-fg/85',
        default => 'bg-danger text-white hover:bg-danger/90',
    };
@endphp
<div id="{{ $id }}" class="hidden fixed inset-0 z-50 bg-black/40 dark:bg-black/60 flex items-center justify-center p-4" role="dialog"
    aria-modal="true" aria-labelledby="{{ $id }}-title" data-confirm-backdrop>
    <div class="bg-surface border border-line rounded-card shadow-overlay max-w-md w-full">
        <div class="p-5">
            <div class="flex items-start gap-3">
                @if ($confirmTone === 'danger')
                    <div class="w-8 h-8 rounded-full bg-danger-soft flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="lucide:triangle-alert" class="text-danger-fg text-base"></iconify-icon>
                    </div>
                @elseif($confirmTone === 'warning')
                    <div class="w-8 h-8 rounded-full bg-warning-soft flex items-center justify-center flex-shrink-0">
                        <iconify-icon icon="lucide:circle-alert" class="text-warning-fg text-base"></iconify-icon>
                    </div>
                @endif
                <div>
                    <h3 id="{{ $id }}-title" class="text-sm font-semibold text-fg {{ in_array($confirmTone, ['danger', 'warning'], true) ? 'pt-1.5' : '' }}">{{ $title }}</h3>
                    <p class="text-sm text-fg-muted mt-1">{{ $message }}</p>
                    @isset($extra)
                        <div class="mt-3">{{ $extra }}</div>
                    @endisset
                </div>
            </div>
        </div>
        <div class="px-5 py-3 border-t border-line bg-subtle flex justify-end gap-2">
            <button type="button" data-confirm-cancel="{{ $id }}" class="h-8 px-3 text-sm font-medium text-fg border border-line-strong bg-surface hover:bg-subtle rounded-control">
                {{ $cancelLabel }}
            </button>
            <form method="POST" action="{{ $action }}" class="inline">
                @csrf
                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif
                {{ $form ?? '' }}
                <button type="submit" class="h-8 px-3 text-sm font-medium {{ $btnTone }} rounded-control">
                    {{ $confirmLabel }}
                </button>
            </form>
        </div>
    </div>
</div>
@once
    <script>
        window.openConfirmModal = function(id) {
            const m = document.getElementById(id);
            if (!m) return;
            m.classList.remove('hidden');
            // Move focus to the cancel button so keyboard users land in the dialog.
            const cancelBtn = m.querySelector('[data-confirm-cancel]');
            if (cancelBtn) setTimeout(() => cancelBtn.focus(), 0);
        };
        document.addEventListener('click', function(e) {
            const cancelId = e.target.closest?.('[data-confirm-cancel]')?.dataset?.confirmCancel;
            if (cancelId) {
                document.getElementById(cancelId)?.classList.add('hidden');
                return;
            }
            // Click on the backdrop (the data-confirm-backdrop element itself, not its children) closes.
            if (e.target.matches?.('[data-confirm-backdrop]')) {
                e.target.classList.add('hidden');
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') document.querySelectorAll('[data-confirm-backdrop]:not(.hidden)').forEach(m => m.classList.add('hidden'));
        });
    </script>
@endonce
