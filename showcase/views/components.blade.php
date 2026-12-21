<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Components" subtitle="Every shared component with its states. Open Usage under an example for the Blade that produced it." />

    <nav aria-label="Components on this page" class="mb-8 flex flex-wrap gap-x-4 gap-y-1 text-sm">
        @foreach (['Buttons', 'Form fields', 'Choices', 'Menus', 'Tabs', 'Dialogs', 'Tooltips', 'Badges and status', 'Alerts', 'Progress', 'Steps', 'Charts', 'Tables', 'Code'] as $c)
            <a href="#ex-{{ \Illuminate\Support\Str::slug($c) }}" class="text-fg-muted underline decoration-line-control underline-offset-4 hover:text-fg hover:decoration-current">{{ $c }}</a>
        @endforeach
    </nav>

    <x-sc::example title="Buttons" description="One ink primary per view. Hover darkens, press darkens further, focus shows the accent ring, disabled and loading stop interaction. Icon-only buttons take a label." :compare="true">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <x-lifna::button type="button">Primary</x-lifna::button>
                <x-lifna::button variant="secondary" type="button">Secondary</x-lifna::button>
                <x-lifna::button variant="ghost" type="button">Ghost</x-lifna::button>
                <x-lifna::button variant="accent" type="button" icon="lucide:sparkles">Accent</x-lifna::button>
                <x-lifna::button variant="danger" type="button">Delete</x-lifna::button>
                <x-lifna::button variant="warning" type="button">Reboot</x-lifna::button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-lifna::button :loading="true" type="button">Deploying</x-lifna::button>
                <x-lifna::button variant="secondary" type="button" disabled>Disabled</x-lifna::button>
                <x-lifna::button variant="secondary" type="button" :pressed="true" icon="lucide:bell">Watching</x-lifna::button>
                <x-lifna::button variant="secondary" size="sm" type="button">Small</x-lifna::button>
                <x-lifna::button variant="secondary" size="lg" type="button">Large</x-lifna::button>
                <x-lifna::button variant="ghost" icon="lucide:settings-2" label="Settings" type="button" />
                <x-lifna::button variant="secondary" icon="lucide:refresh-cw" label="Refresh" type="button" />
            </div>
        </div>
        <x-slot:code>@verbatim<x-lifna::button>Deploy</x-lifna::button>
<x-lifna::button variant="secondary" icon="lucide:archive">Back up</x-lifna::button>
<x-lifna::button :loading="true">Deploying</x-lifna::button>
<x-lifna::button variant="ghost" icon="lucide:settings-2" label="Settings" />
<x-lifna::button variant="secondary" :pressed="$watching">Watching</x-lifna::button>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Form fields" description="Labels sit above fields; hints and errors are linked with aria-describedby automatically when the field has an id. Errors carry an icon, not just red. Fields are 40px tall with 16px text on phones.">
        <div class="grid gap-4 sm:grid-cols-2">
            <div><x-lifna::label for="f-name">Project name</x-lifna::label><x-lifna::input placeholder="my-project" hint="Lowercase letters and hyphens." id="f-name" /></div>
            <div><x-lifna::label for="f-mail" :optional="true">Billing email</x-lifna::label><x-lifna::input type="email" value="accounts@" error="Enter a full email address." id="f-mail" /></div>
            <div><x-lifna::label>Region</x-lifna::label><x-lifna::select aria-label="Region"><option>fsn1 · Falkenstein</option><option>hel1 · Helsinki</option></x-lifna::select></div>
            <div><x-lifna::label>Read-only</x-lifna::label><x-lifna::input value="pod-fsn1-2" readonly aria-label="Server" class="font-mono" /></div>
            <div><x-lifna::label>Disabled</x-lifna::label><x-lifna::input value="Managed by your agency" disabled aria-label="Disabled example" /></div>
            <div><x-lifna::label>Search</x-lifna::label><x-lifna::search-input label="Search sites" shortcut="/" /></div>
            <div class="sm:col-span-2"><x-lifna::label>Environment variables</x-lifna::label><x-lifna::textarea :mono="true" rows="3" aria-label="Environment variables">APP_ENV=production
CACHE_DRIVER=redis</x-lifna::textarea></div>
        </div>
        <x-slot:code>@verbatim<x-lifna::label for="email" :optional="true">Billing email</x-lifna::label>
<x-lifna::input id="email" name="email" type="email" hint="Invoices go here." :error="$errors->get('email')" />

<x-lifna::select id="region" name="region" hint="Moving region needs a short maintenance window.">…</x-lifna::select>
<x-lifna::textarea id="env" :mono="true" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Choices" description="Native checkboxes, radios and a switch: Space toggles, arrow keys move between radios, and the whole row is the target." :compare="true">
        <div class="grid gap-6 sm:grid-cols-3">
            <fieldset><legend class="mb-1 text-sm font-medium text-fg">Checkboxes</legend>
                <x-lifna::checkbox label="Failed deployments" checked />
                <x-lifna::checkbox label="Weekly summary" description="Sent on Mondays." />
                <x-lifna::checkbox label="Billing (owners only)" disabled />
            </fieldset>
            <fieldset><legend class="mb-1 text-sm font-medium text-fg">Radios</legend>
                <x-lifna::radio name="demo-radio-x" label="Everyone" checked />
                <x-lifna::radio name="demo-radio-x" label="Owners" />
                <x-lifna::radio name="demo-radio-x" label="Nobody" disabled />
            </fieldset>
            <div class="space-y-3"><p class="text-sm font-medium text-fg">Switches</p>
                <div class="flex items-center gap-3"><x-lifna::toggle label="Deploy on push" checked /><span class="text-sm text-fg">On</span></div>
                <div class="flex items-center gap-3"><x-lifna::toggle label="Previews" /><span class="text-sm text-fg">Off</span></div>
                <div class="flex items-center gap-3"><x-lifna::toggle label="Locked" disabled checked /><span class="text-sm text-fg-muted">Locked by policy</span></div>
            </div>
        </div>
        <x-slot:code>@verbatim<x-lifna::checkbox id="n1" name="notify[]" value="failed" label="Failed deployments" checked />
<x-lifna::radio id="r1" name="alerts" value="team" label="Everyone" />
<x-lifna::toggle id="auto" name="auto" label="Deploy on push" checked />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Menus" description="Menu button pattern: Enter, Space or Down opens and focuses the first item; arrows and Home/End move; letters jump; Escape closes and returns focus. Disabled items stay visible, are skipped, and do nothing however they are activated. A menu with nothing to choose still opens and says so.">
        <div class="flex flex-wrap items-start gap-3">
            <x-lifna::dropdown id="demo-menu" label="Actions">
                <x-lifna::dropdown-item icon="lucide:terminal" meta="S">Open a shell</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:archive" meta="B">Back up now</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:rotate-ccw" :disabled="true" data-demo-must-not-run>Redeploy (in progress)</x-lifna::dropdown-item>
                <x-lifna::dropdown-separator />
                <x-lifna::dropdown-item icon="lucide:trash-2" :danger="true">Delete environment</x-lifna::dropdown-item>
            </x-lifna::dropdown>
            <x-lifna::dropdown id="demo-menu-2" icon="lucide:ellipsis" ariaLabel="More actions for pod-fsn1-2" variant="ghost">
                <x-lifna::dropdown-item icon="lucide:refresh-cw">Restart the Pod agent</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:power">Reboot</x-lifna::dropdown-item>
            </x-lifna::dropdown>
            <x-lifna::dropdown id="demo-menu-locked" label="Bulk actions">
                <x-lifna::dropdown-item icon="lucide:play" :disabled="true" data-demo-must-not-run>Start selected</x-lifna::dropdown-item>
                <x-lifna::dropdown-item icon="lucide:square" :disabled="true" data-demo-must-not-run>Stop selected</x-lifna::dropdown-item>
            </x-lifna::dropdown>
            <x-lifna::dropdown id="demo-menu-empty" label="Saved filters" />
        </div>
        <x-slot:code>@verbatim<x-lifna::dropdown id="env-actions" label="Actions">
    <x-lifna::dropdown-item icon="lucide:terminal" href="/shell">Open a shell</x-lifna::dropdown-item>
    <x-lifna::dropdown-item icon="lucide:rotate-ccw" :disabled="$deploying">Redeploy</x-lifna::dropdown-item>
    <x-lifna::dropdown-separator />
    <x-lifna::dropdown-item icon="lucide:trash-2" :danger="true" data-lifna-open="confirm-delete">Delete</x-lifna::dropdown-item>
</x-lifna::dropdown>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Tabs" description="Links between views of one object, marked with aria-current. On narrow screens the row scrolls sideways and keeps the current tab in view; counts carry a spoken label.">
        <x-lifna::tabs label="Example sections">
            <x-lifna::tab href="#ex-tabs" :active="true" icon="lucide:layout-grid">Overview</x-lifna::tab>
            <x-lifna::tab href="#ex-tabs" count="148" countLabel="148 deployments">Deployments</x-lifna::tab>
            <x-lifna::tab href="#ex-tabs">Logs</x-lifna::tab>
            <x-lifna::tab href="#ex-tabs">Environment variables</x-lifna::tab>
            <x-lifna::tab href="#ex-tabs">Domains and certificates</x-lifna::tab>
            <x-lifna::tab href="#ex-tabs">Workers</x-lifna::tab>
        </x-lifna::tabs>
        <x-slot:code>@verbatim<x-lifna::tabs label="Environment">
    <x-lifna::tab :href="route('env.show', $env)" :active="true">Overview</x-lifna::tab>
    <x-lifna::tab :href="route('env.deployments', $env)" :count="$count" :countLabel="$count.' deployments'">Deployments</x-lifna::tab>
</x-lifna::tabs>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Dialogs" description="Native modal dialogs: focus moves in, stays in, Escape or the backdrop closes, and focus returns to the button that opened it. Confirmations start on Cancel. Drawers are the same dialog pinned to the edge, and a confirmation can open on top of one: Escape closes only the top dialog and focus steps back down.">
        <div class="flex flex-wrap gap-2">
            <x-lifna::button variant="secondary" type="button" data-lifna-open="demo-dialog">Open dialog</x-lifna::button>
            <x-lifna::button variant="secondary" type="button" data-lifna-open="demo-drawer">Open drawer</x-lifna::button>
            <x-lifna::button variant="danger" type="button" data-lifna-open="demo-confirm">Delete backup…</x-lifna::button>
        </div>
        <x-lifna::dialog id="demo-dialog" title="Add a domain" description="Point the domain at Lifna, then we issue a certificate.">
            <x-lifna::label for="demo-domain">Domain</x-lifna::label>
            <x-lifna::input id="demo-domain" placeholder="shop.example.com" hint="Without https:// or a path." autofocus />
            <x-slot:footer>
                <x-lifna::button variant="secondary" type="button" data-lifna-close>Cancel</x-lifna::button>
                <x-lifna::button type="button" data-lifna-close>Add domain</x-lifna::button>
            </x-slot:footer>
        </x-lifna::dialog>
        <x-lifna::dialog id="demo-drawer" title="Deployment a3f9e21" :drawer="true">
            <x-lifna::timeline label="Deployment steps">
                <x-lifna::timeline-item title="Build image" status="done" time="0:38" />
                <x-lifna::timeline-item title="Run release hook" status="done" time="0:12" />
                <x-lifna::timeline-item title="Switch traffic" status="current" />
                <x-lifna::timeline-item title="Warm caches" status="pending" :last="true" />
            </x-lifna::timeline>
            <x-slot:footer>
                <x-lifna::button variant="danger" type="button" data-lifna-open="demo-nested-confirm">Cancel deployment…</x-lifna::button>
            </x-slot:footer>
        </x-lifna::dialog>
        <x-lifna::confirm-modal id="demo-nested-confirm" action="#ex-dialogs" title="Cancel this deployment?" message="Traffic stays on the current release. You can deploy a3f9e21 again later." confirmLabel="Cancel deployment" cancelLabel="Keep deploying" />
        <x-lifna::confirm-modal id="demo-confirm" action="#ex-dialogs" title="Delete this backup?" message="The backup from 18 Dec 03:00 is removed for good. Other backups are kept." confirmLabel="Delete backup" />
        <x-slot:code>@verbatim<x-lifna::button variant="secondary" data-lifna-open="add-domain">Add domain</x-lifna::button>
<x-lifna::dialog id="add-domain" title="Add a domain">
    …
    <x-slot:footer>
        <x-lifna::button variant="secondary" type="button" data-lifna-close>Cancel</x-lifna::button>
        <x-lifna::button>Add domain</x-lifna::button>
    </x-slot:footer>
</x-lifna::dialog>

<x-lifna::confirm-modal id="delete-backup" :action="route('backups.destroy', $backup)" method="DELETE" title="Delete this backup?" confirmLabel="Delete backup" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Tooltips" description="For short extra detail on something already labelled. They appear on hover and keyboard focus, stay while you move onto them, and Escape hides them.">
        <div class="flex flex-wrap items-center gap-4">
            <x-lifna::tooltip text="Copies the SSH command to your clipboard"><x-lifna::button variant="secondary" icon="lucide:copy" type="button">Copy SSH command</x-lifna::button></x-lifna::tooltip>
            <x-lifna::tooltip text="Last checked 2 minutes ago" side="bottom"><x-lifna::button variant="ghost" icon="lucide:refresh-cw" label="Refresh status" type="button" /></x-lifna::tooltip>
        </div>
        <x-slot:code>@verbatim<x-lifna::tooltip text="Last checked 2 minutes ago">
    <x-lifna::button variant="ghost" icon="lucide:refresh-cw" label="Refresh status" />
</x-lifna::tooltip>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Badges and status" description="Status is always a word or a labelled shape: pending is a hollow ring, running pulses only when motion is allowed." :compare="true">
        <div class="flex flex-wrap items-center gap-2">
            <x-lifna::badge tone="success">Live</x-lifna::badge>
            <x-lifna::badge tone="accent" :pulse="true">Building</x-lifna::badge>
            <x-lifna::badge tone="warning">Degraded</x-lifna::badge>
            <x-lifna::badge tone="danger">Failed</x-lifna::badge>
            <x-lifna::badge tone="info">Needs review</x-lifna::badge>
            <x-lifna::badge>Queued</x-lifna::badge>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-fg">
            @foreach (['success' => 'Healthy', 'running' => 'Running', 'warning' => 'Warning', 'danger' => 'Down', 'pending' => 'Pending', 'neutral' => 'Stopped'] as $t => $l)
                <span class="flex items-center gap-2"><x-lifna::status-dot :tone="$t" :label="$l" />{{ $l }}</span>
            @endforeach
        </div>
        <x-slot:code>@verbatim<x-lifna::badge tone="success">Live</x-lifna::badge>
<x-lifna::status-dot tone="pending" label="Waiting for a worker" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Alerts" description="Inline messages about this page. Tinted surface, ink text; the icon and a hidden word name the tone for screen readers." :compare="true">
        <div class="space-y-2">
            <x-lifna::alert tone="success" title="Backup complete" :live="false">4.2 GB written to nbg1 in 1m 12s.</x-lifna::alert>
            <x-lifna::alert tone="warning" title="Redis is at 82% of its memory" :live="false">Keys are evicted at 100%. Raise the limit or shorten cache lifetimes.</x-lifna::alert>
            <x-lifna::alert tone="danger" title="Deployment 51be8aa failed" :live="false"><code class="font-mono text-xs">drush updb</code> exited with code 1 at step 4 of 6.
                <x-slot:actions><x-lifna::button size="sm" variant="secondary" type="button" icon="lucide:scroll-text">View log</x-lifna::button></x-slot:actions>
            </x-lifna::alert>
            <x-lifna::alert tone="info" :live="false">Drupal 11.1.2 is available with 2 security fixes. <a href="#ex-alerts">Read the release notes</a>.</x-lifna::alert>
        </div>
        <x-slot:code>@verbatim<x-lifna::alert tone="danger" title="Deployment failed">
    drush updb exited with code 1.
    <x-slot:actions><x-lifna::button size="sm" variant="secondary">View log</x-lifna::button></x-slot:actions>
</x-lifna::alert>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Progress" description="Determinate bars report a value; indeterminate ones say what is happening. Usage meters warn at 80% and stop at the limit, in words as well as colour." :compare="true">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-lifna::progress label="Uploading backup" :value="64" />
            <x-lifna::progress label="Waiting for a worker" tone="accent" />
            <x-lifna::usage-meter label="Disk" :used="18.4" :quota="40" unit="GB" />
            <x-lifna::usage-meter label="Redis memory" :used="210" :quota="256" unit="MB" :decimals="0" />
            <x-lifna::usage-meter label="Build minutes" :used="1000" :quota="1000" unit="min" :decimals="0" />
            <x-lifna::usage-meter label="AI spend this month" :used="38.6" :quota="100" unit="USD" :segments="[['label' => 'Pilot tasks', 'value' => 31.2, 'tone' => 'primary'], ['label' => 'Reviews', 'value' => 7.4, 'tone' => 'secondary']]" />
        </div>
        <x-slot:code>@verbatim<x-lifna::progress label="Uploading backup" :value="64" />
<x-lifna::progress label="Waiting for a worker" />
<x-lifna::usage-meter label="Disk" :used="18.4" :quota="40" unit="GB" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Steps" description="A short, fixed sequence. A done step is a solid segment with a tick, the current one is taller and bold, an upcoming one is an outline and a failed one is dashed with a cross, so no state depends on colour. Long labels wrap. The position is spoken as one sentence." :compare="true">
        <div class="max-w-2xl space-y-6">
            <x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="1" label="Order progress" />
            <x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="2" :failed="true" label="Order progress" />
            <x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="4" label="Order progress" />
            <x-lifna::steps :steps="['Confirm the delivery address', 'Choose a collection point or a courier', 'Wait for the warehouse to pack the parcel', 'Delivered']" :current="1" label="Delivery set-up" />
            <div class="max-w-[12rem]"><x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="2" :labels="false" label="Order progress" /></div>
        </div>
        <x-slot:code>@verbatim<x-lifna::steps :steps="['Order', 'Payment', 'Packing', 'Delivery']" :current="1" label="Order progress" />
<x-lifna::steps :steps="$steps" :current="2" :failed="true" />
<x-lifna::steps :steps="$steps" :current="count($steps)" />
<x-lifna::steps :steps="$steps" :current="2" :labels="false" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Charts" description="Focus a chart and use the arrow keys to read each point; screen readers also get the numbers as a table. Second and later lines are dashed so they differ without colour." :compare="true">
        <div class="grid gap-3">
            <x-lifna::chart title="AI spend per day, USD" value="$38.60" :labels="['12 Dec', '13 Dec', '14 Dec', '15 Dec', '16 Dec', '17 Dec', '18 Dec']" :format="fn ($v) => '$'.number_format($v, 2)"
                :series="[['label' => 'Pilot tasks', 'values' => [4.1, 5.3, 2.2, 6.8, 4.9, 3.6, 4.3], 'tone' => 'ink'], ['label' => 'Reviews', 'values' => [0.9, 1.2, 0.4, 1.8, 1.1, 0.8, 1.2], 'tone' => 'grey']]"
                :totals="true" description="Spend was highest on 15 December." height="h-24" :level="3" />
        </div>
        <x-slot:code>@verbatim<x-lifna::chart title="AI spend per day, USD" :value="$total" :labels="$days" :totals="true"
    :format="fn ($v) => '$'.number_format($v, 2)" description="Spend was highest on 15 December."
    :series="[['label' => 'Pilot tasks', 'values' => $tasks, 'tone' => 'ink'], ['label' => 'Reviews', 'values' => $reviews, 'tone' => 'grey']]" />@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Tables" description="Real tables with a caption and column headers. Below 640px each row becomes a labelled block; the scroll region is focusable for anything still too wide.">
        <x-lifna::table caption="Domains">
            <thead><tr class="border-b border-line text-left text-xs text-fg-muted"><th scope="col" class="px-4 py-2 font-medium">Domain</th><th scope="col" class="px-4 py-2 font-medium">Certificate</th><th scope="col" class="px-4 py-2 text-right font-medium">Expires</th></tr></thead>
            <tbody class="divide-y divide-line">
                <tr><td class="break-all px-4 py-2.5 font-mono text-xs text-fg" data-primary>shop.acme-storefront.eu</td><td class="px-4 py-2.5" data-label="Certificate"><x-lifna::badge tone="success">Valid</x-lifna::badge></td><td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-fg-muted" data-label="Expires">14 Feb 2027</td></tr>
                <tr><td class="break-all px-4 py-2.5 font-mono text-xs text-fg" data-primary>www.acme-storefront-europe-replatform-preview.example.com</td><td class="px-4 py-2.5" data-label="Certificate"><x-lifna::badge tone="warning">DNS pending</x-lifna::badge></td><td class="whitespace-nowrap px-4 py-2.5 text-right font-mono text-xs tabular-nums text-fg-muted" data-label="Expires">—</td></tr>
            </tbody>
        </x-lifna::table>
        <x-slot:code>@verbatim<x-lifna::table caption="Domains">
    <thead>…<th scope="col">Domain</th>…</thead>
    <tbody>
        <tr>
            <td data-primary>shop.example.com</td>
            <td data-label="Certificate"><x-lifna::badge tone="success">Valid</x-lifna::badge></td>
        </tr>
    </tbody>
</x-lifna::table>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Code" description="Technical content in JetBrains Mono, horizontally scrollable from the keyboard, with a copy button that confirms in words.">
        <x-lifna::code-block filename="deploy.log" id="demo-log">[14:02:11] Building image lifna-acme-storefront-production:a3f9e21
[14:02:49] Running release hook: drush deploy -y
[14:03:01] Switching traffic … done</x-lifna::code-block>
        <x-slot:code>@verbatim<x-lifna::code-block filename="deploy.log">{{ $log }}</x-lifna::code-block>@endverbatim</x-slot:code>
    </x-sc::example>

    <x-sc::example title="Log viewer" description="Every log uses one terminal: dark in both themes, monospaced, with the source, line numbers, timestamps and severity. The first error is marked with a bar and a spoken word. Wrap, expand, copy and download act on the lines shown; huge logs draw only their last lines. Loading, live, empty and failed states read the same everywhere." :compare="true">
        @php $demoLog = implode("\n", ["2026-12-21 10:00:01 \$ composer install --no-dev --optimize-autoloader", "2026-12-21 10:00:14 Installing dependencies from lock file", "2026-12-21 10:00:31 Warning: package drupal/console is abandoned", "2026-12-21 10:00:32 \$ drush updatedb -y", "2026-12-21 10:00:40 [success] No pending updates.", "2026-12-21 10:00:41 \$ drush config:import -y", "2026-12-21 10:00:44 Error: Configuration import failed: views.view.products depends on missing module commerce_wishlist", "2026-12-21 10:00:44 Stopped at step 3 of 4. Nothing was changed."]); @endphp
        <x-lifna::log-viewer source="deploy #42 · production" max-height="max-h-64" :log="$demoLog" highlight="first-error" />
        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            <x-lifna::log-viewer source="cron" state="loading" max-height="max-h-24" />
            <x-lifna::log-viewer source="worker" state="streaming" max-height="max-h-24" />
            <x-lifna::log-viewer source="backup" state="failed" failed-message="The server did not answer." max-height="max-h-24" />
        </div>
    </x-sc::example>
</div>
