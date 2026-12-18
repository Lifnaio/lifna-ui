@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [], // [['label' => 'Site', 'url' => '/sites/x'], …]
    'icon' => null,
])
<header class="mb-6">
    @if (count($breadcrumbs) > 0)
        <nav class="flex items-center gap-1.5 text-sm text-fg-muted mb-3" aria-label="Breadcrumb">
            @foreach ($breadcrumbs as $i => $crumb)
                @if ($i > 0)
                    <iconify-icon icon="lucide:slash" class="text-xs text-line-strong -rotate-12" aria-hidden="true"></iconify-icon>
                @endif
                @if (!empty($crumb['url']))
                    <a href="{{ $crumb['url'] }}" class="hover:text-fg transition-colors">{{ $crumb['label'] }}</a>
                @elseif (!empty($crumb['items']))
                    <details data-breadcrumb-menu class="group relative">
                        <summary
                            class="inline-flex cursor-pointer list-none items-center gap-1 rounded-control px-1 py-0.5 text-fg transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/40 [&::-webkit-details-marker]:hidden">
                            {{ $crumb['label'] }}
                            <iconify-icon icon="lucide:chevron-down" class="text-xs transition-transform group-open:rotate-180"></iconify-icon>
                        </summary>
                        <div class="absolute left-0 top-full z-50 mt-1.5 w-72 rounded-card border border-line bg-surface p-1 shadow-overlay">
                            @foreach ($crumb['items'] as $item)
                                <a href="{{ $item['url'] }}" @if (!empty($item['active'])) aria-current="page" @endif
                                    class="flex w-full items-center gap-2 rounded-control px-2.5 py-1.5 text-left text-sm font-medium transition-colors hover:bg-subtle focus:outline-none focus-visible:ring-2 focus-visible:ring-accent/40 {{ !empty($item['active']) ? 'text-fg' : 'text-fg-muted hover:text-fg' }}">
                                    @if (!empty($item['icon']))
                                        <iconify-icon icon="{{ $item['icon'] }}"
                                            class="text-base {{ !empty($item['active']) ? 'text-fg' : 'text-fg-subtle' }}"></iconify-icon>
                                    @endif
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate">{{ $item['label'] }}</span>
                                        @if (!empty($item['meta']))
                                            <span
                                                class="block truncate font-mono text-2xs font-normal text-fg-subtle">{{ $item['meta'] }}</span>
                                        @endif
                                    </span>
                                    @if (!empty($item['active']))
                                        <iconify-icon icon="lucide:check" class="text-base text-accent-fg"></iconify-icon>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <span class="text-fg">{{ $crumb['label'] }}</span>
                @endif
            @endforeach
        </nav>
        <script>
            if (!window.lifnaBreadcrumbMenuReady) {
                window.lifnaBreadcrumbMenuReady = true;

                document.addEventListener('DOMContentLoaded', () => {
                    const menus = Array.from(document.querySelectorAll('[data-breadcrumb-menu]'));
                    if (menus.length === 0) return;

                    const closeAll = except => {
                        menus.forEach(menu => {
                            if (menu !== except) menu.open = false;
                        });
                    };

                    menus.forEach(menu => {
                        menu.addEventListener('toggle', () => {
                            if (menu.open) closeAll(menu);
                        });
                    });

                    document.addEventListener('click', event => {
                        if (!menus.some(menu => menu.contains(event.target))) closeAll();
                    });

                    document.addEventListener('keydown', event => {
                        if (event.key === 'Escape') closeAll();
                    });
                });
            }
        </script>
    @endif
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <div class="flex items-center gap-3">
                @if ($icon)
                    <div class="w-9 h-9 rounded-control border border-line bg-surface shadow-surface flex items-center justify-center flex-shrink-0"><iconify-icon icon="{{ $icon }}"
                            class="text-fg-muted text-lg"></iconify-icon></div>
                @endif
                <div class="min-w-0">
                    <h1 class="text-xl leading-7 font-semibold tracking-[-0.015em] text-fg truncate">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="text-sm text-fg-muted mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($meta)
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-fg-muted">{{ $meta }}</div>
            @endisset
        </div>
        @isset($actions)
            <div class="flex flex-wrap items-center gap-2 flex-shrink-0">{{ $actions }}</div>
        @endisset
    </div>
</header>
