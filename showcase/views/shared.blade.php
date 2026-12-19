<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="pinfold-pottery" subtitle="Shared hosting · Drupal 11" :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'Sites', 'url' => '#shared'], ['label' => 'pinfold-pottery']]">
        <x-slot:meta>
            <span class="flex items-center gap-1.5"><x-lifna::status-dot tone="warning" label="Needs attention" />1 thing needs attention</span>
            <x-lifna::link href="#shared" :subtle="true" class="font-mono text-xs">pinfold-pottery.lifna.site</x-lifna::link>
        </x-slot:meta>
        <x-slot:actions>
            <x-lifna::button variant="secondary" icon="lucide:external-link" href="#shared">Visit site</x-lifna::button>
            <x-lifna::button icon="lucide:rocket" type="button">Deploy</x-lifna::button>
        </x-slot:actions>
    </x-lifna::page-header>

    <p class="mb-4 max-w-2xl text-sm text-fg-muted">On shared hosting Lifna looks after the servers, so this page talks about the website and the services it uses, not the machines behind them.</p>

    <x-lifna::health-summary title="Service health" class="mb-6" :items="[
        ['name' => 'Website', 'icon' => 'lucide:globe', 'status' => 'success', 'state' => 'Up', 'detail' => '99.99% · 212 ms p95'],
        ['name' => 'SSL certificate', 'icon' => 'lucide:lock', 'status' => 'success', 'state' => 'Valid', 'detail' => 'Renews 14 Feb 2027'],
        ['name' => 'Database', 'icon' => 'lucide:database', 'status' => 'success', 'state' => 'Healthy', 'detail' => '640 MB of 1 GB'],
        ['name' => 'Backups', 'icon' => 'lucide:archive', 'status' => 'success', 'state' => 'On schedule', 'detail' => 'Last 03:00 today'],
        ['name' => 'Email sending', 'icon' => 'lucide:mail', 'status' => 'warning', 'state' => 'Not verified', 'detail' => 'pinfoldpottery.co.uk', 'note' => 'Add the DKIM record to your DNS so order emails stop landing in spam.', 'href' => '#shared'],
        ['name' => 'Security updates', 'icon' => 'lucide:shield-check', 'status' => 'success', 'state' => 'Up to date', 'detail' => 'Checked 2 hours ago'],
    ]" />

    <h2 class="mb-3 text-sm font-semibold text-fg">Usage this month</h2>
    <div class="grid gap-5 rounded-card border border-line bg-surface p-4 shadow-surface sm:grid-cols-3">
        <x-lifna::usage-meter label="Storage" :used="3.1" :quota="10" unit="GB" />
        <x-lifna::usage-meter label="Bandwidth" :used="82" :quota="100" unit="GB" :decimals="0" />
        <x-lifna::usage-meter label="Build minutes" :used="140" :quota="500" unit="min" :decimals="0" />
    </div>
</div>
