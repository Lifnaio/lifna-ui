<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="States" subtitle="Loading, empty, success and error, designed rather than left to chance." />
    <div>
        <x-sc::example title="Loading" description="Skeletons shaped like the content they replace, plus a line saying what's happening once it takes more than a second. With reduced motion the shimmer stops." :compare="true">
            <div class="rounded-card border border-line bg-surface p-4 shadow-surface">
                <div class="flex items-center gap-3">
                    <x-lifna::skeleton class="h-8 w-8 rounded-full" />
                    <div class="flex-1 space-y-2"><x-lifna::skeleton class="h-3 w-2/5" /><x-lifna::skeleton class="h-2.5 w-3/5" /></div>
                </div>
                <x-lifna::skeleton class="mt-4 h-20" label="Loading metrics" />
                <p class="mt-3 flex items-center gap-2 text-xs text-fg-muted"><iconify-icon icon="lucide:loader-circle" class="text-accent motion-safe:animate-spin" aria-hidden="true"></iconify-icon>Fetching metrics from fsn1…</p>
            </div>
        </x-sc::example>

        <x-sc::example title="Empty" description="Say what will appear, why it's empty, and offer the next step." :compare="true">
            <div class="rounded-card border border-line bg-surface shadow-surface">
                <x-lifna::empty-state icon="lucide:rocket" title="No deployments yet" description="Push to main or deploy by hand. Each deployment is built in isolation and kept for 30 days." :level="3">
                    <x-slot:action>
                        <x-lifna::button variant="secondary" size="sm" icon="lucide:book-open" href="#states">Read the guide</x-lifna::button>
                        <x-lifna::button size="sm" icon="lucide:rocket" type="button">Deploy now</x-lifna::button>
                    </x-slot:action>
                </x-lifna::empty-state>
            </div>
        </x-sc::example>

        <x-sc::example title="Not yet known" description="Health only reads as working when every item has reported healthy. Before that it says it's waiting, and with nothing to report it says so rather than guessing. Apps can also pass their own verdict.">
            <x-slot:code>@verbatim<x-lifna::health-summary title="Store services" :items="$items" />
<x-lifna::health-summary title="Store services" :items="$items" summary="unknown" />@endverbatim</x-slot:code>
            <div class="grid gap-4 lg:grid-cols-2">
                <x-lifna::health-summary title="Store services" :level="3" :items="[
                    ['name' => 'Checkout', 'icon' => 'lucide:shopping-cart', 'status' => 'success', 'state' => 'Working'],
                    ['name' => 'Stock sync', 'icon' => 'lucide:refresh-cw', 'status' => 'pending', 'state' => 'Checking'],
                    ['name' => 'Reviews', 'icon' => 'lucide:star'],
                ]" />
                <x-lifna::health-summary title="New store" :level="3" :items="[]" />
            </div>
        </x-sc::example>

        <x-sc::example title="Success and error" description="A toast for things that happened elsewhere; an inline alert for things on this page. Success toasts leave after six seconds, paused while hovered, focused or the tab is hidden. Errors stay until dismissed and are announced straight away.">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-2">
                    <x-lifna::toast tone="success" :auto-dismiss-ms="0" :announce="false">Deployment <span class="font-mono text-xs">9c41d07</span> is live.</x-lifna::toast>
                    <x-lifna::toast tone="error" :announce="false">Couldn't reach the shell. Check your connection and try again.</x-lifna::toast>
                    <div class="flex flex-wrap gap-2">
                        <x-lifna::button variant="secondary" size="sm" type="button" data-demo-toast>Show a success toast</x-lifna::button>
                        <x-lifna::button variant="secondary" size="sm" type="button" data-demo-toast="error">Show an error toast</x-lifna::button>
                    </div>
                </div>
                <x-lifna::alert tone="danger" title="We couldn't save these settings" :live="false">The contact email isn't valid. Fix the highlighted field and save again.</x-lifna::alert>
            </div>
        </x-sc::example>

        <x-sc::example title="Long content" description="Long names, branches and domains wrap or truncate with the full value still available; nothing pushes the page sideways.">
            <div class="space-y-3">
                <x-lifna::task-item href="#states" title="Investigate intermittent 502 responses from the image proxy when the CDN cache is cold after a deployment to production" status="danger" meta="PIL-501 · acme-storefront-eu-replatform" time="2d" />
                <x-lifna::alert tone="neutral" title="Branch" :live="false"><span class="break-all font-mono text-xs">feature/PIL-501-investigate-intermittent-502-responses-from-image-proxy-cold-cache</span></x-lifna::alert>
            </div>
        </x-sc::example>
    </div>
</div>
