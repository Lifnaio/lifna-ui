{{-- Needs <x-lifna::theme-script /> in the page head. --}}
<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-px rounded-control border border-line bg-subtle p-0.5']) }} role="group" aria-label="Theme" data-theme-toggle>
    @foreach (['light' => ['lucide:sun', 'Light'], 'dark' => ['lucide:moon', 'Dark'], 'system' => ['lucide:monitor', 'System']] as $mode => [$icon, $label])
        <button type="button" data-theme-choice="{{ $mode }}" title="{{ $label }}" aria-label="{{ $label }} theme" aria-pressed="false"
            class="flex h-7 w-8 items-center justify-center rounded-[4px] text-fg-muted transition-colors hover:text-fg aria-pressed:bg-surface aria-pressed:text-fg aria-pressed:shadow-surface forced-colors:aria-pressed:outline forced-colors:aria-pressed:outline-1">
            <iconify-icon icon="{{ $icon }}" class="text-sm" aria-hidden="true"></iconify-icon>
        </button>
    @endforeach
</div>
@once
    <script @if (\Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" @endif>
        (function() {
            var sync = function() {
                var mode = document.documentElement.dataset.themePreference || 'system';
                document.querySelectorAll('[data-theme-choice]').forEach(function(b) {
                    b.setAttribute('aria-pressed', b.dataset.themeChoice === mode ? 'true' : 'false');
                });
            };
            document.addEventListener('click', function(e) {
                var b = e.target.closest && e.target.closest('[data-theme-choice]');
                if (!b || !window.lifnaSetTheme) return;
                window.lifnaSetTheme(b.dataset.themeChoice);
                sync();
            });
            document.addEventListener('DOMContentLoaded', sync);
            sync();
        })();
    </script>
@endonce
