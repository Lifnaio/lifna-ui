{{-- Put this first in <head>: it sets data-theme before the first paint so a dark page never flashes white. --}}
<script>
    (function() {
        var media = window.matchMedia('(prefers-color-scheme: dark)');
        var apply = function() {
            var saved = null;
            try { saved = localStorage.getItem('lifna-theme'); } catch (e) {}
            var mode = saved === 'light' || saved === 'dark' ? saved : 'system';
            document.documentElement.dataset.theme = mode === 'system' ? (media.matches ? 'dark' : 'light') : mode;
            document.documentElement.dataset.themePreference = mode;
        };
        window.lifnaSetTheme = function(mode) {
            try {
                if (mode === 'light' || mode === 'dark') localStorage.setItem('lifna-theme', mode);
                else localStorage.removeItem('lifna-theme');
            } catch (e) {}
            apply();
        };
        media.addEventListener('change', apply);
        apply();
    })();
</script>
