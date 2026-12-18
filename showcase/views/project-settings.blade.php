<div class="mx-auto max-w-5xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Project settings" subtitle="acme-storefront-eu-replatform · applies to every environment unless noted" :breadcrumbs="[['label' => 'Acme Studio', 'url' => '#overview'], ['label' => 'acme-storefront-eu-replatform', 'url' => '#overview'], ['label' => 'Settings']]" />
    <div class="grid gap-8 lg:grid-cols-[11rem_minmax(0,1fr)]">
        <nav class="hidden lg:block" aria-label="Settings sections">
            <ul class="sticky top-6 space-y-px">
                @foreach (['General' => 'settings-general', 'Build and deploy' => 'settings-build-and-deploy', 'Notifications' => 'settings-notifications', 'Danger zone' => 'settings-danger-zone'] as $item => $anchor)
                    <li><a href="#{{ $anchor }}" class="block rounded-control px-2.5 py-1.5 text-sm text-fg-muted hover:bg-subtle hover:text-fg">{{ $item }}</a></li>
                @endforeach
            </ul>
        </nav>
        <form class="min-w-0" novalidate>
            <x-lifna::settings-section title="General" description="How this project is named and where it runs.">
                <x-lifna::settings-row label="Project name" for="name" :stacked="true">
                    <x-lifna::input id="name" name="name" value="acme-storefront-eu-replatform" autocomplete="off" hint="Lowercase letters, numbers and hyphens. Used in URLs and container names." />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Region" for="region" :stacked="true">
                    <x-lifna::select id="region" name="region" hint="Moving region copies your data and needs a short maintenance window.">
                        <option>fsn1 · Falkenstein, Germany</option>
                        <option>nbg1 · Nuremberg, Germany</option>
                        <option>hel1 · Helsinki, Finland</option>
                    </x-lifna::select>
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Contact email" for="contact" :stacked="true">
                    <x-lifna::input id="contact" name="contact" type="email" value="ops@acme" error="Enter an email address like name@example.com." autocomplete="email" />
                </x-lifna::settings-row>
                <x-slot:footer>
                    <span>Changes apply to all environments.</span>
                    <x-lifna::button size="sm" type="button">Save general settings</x-lifna::button>
                </x-slot:footer>
            </x-lifna::settings-section>

            <x-lifna::settings-section title="Build and deploy" description="What happens when you push to a tracked branch.">
                <x-lifna::settings-row label="Deploy on push" description="Pushes to main deploy to Production straight away." for="auto">
                    <x-lifna::toggle id="auto" name="auto" checked aria-describedby="auto-description" />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Require approval" description="A person approves each production deployment before it goes live." for="approval">
                    <x-lifna::toggle id="approval" name="approval" checked aria-describedby="approval-description" />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Preview environments" description="Your plan includes 2 preview environments. Upgrade to turn this on." for="preview">
                    <x-lifna::toggle id="preview" name="preview" disabled aria-describedby="preview-description" />
                </x-lifna::settings-row>
                <x-lifna::settings-row label="Release hook" for="build" :stacked="true">
                    <x-lifna::textarea id="build" name="build" :mono="true" rows="3" hint="Runs in the new container before traffic switches over.">composer install --no-dev --optimize-autoloader
drush deploy -y</x-lifna::textarea>
                </x-lifna::settings-row>
                <x-slot:footer>
                    <span class="flex items-center gap-1.5"><iconify-icon icon="lucide:info" aria-hidden="true"></iconify-icon>Saved settings apply from the next deployment.</span>
                    <div class="flex gap-2"><x-lifna::button size="sm" variant="ghost" type="reset">Reset</x-lifna::button><x-lifna::button size="sm" type="button" :loading="true">Saving</x-lifna::button></div>
                </x-slot:footer>
            </x-lifna::settings-section>

            <x-lifna::settings-section title="Notifications" description="Who hears about deployments and incidents.">
                <fieldset class="px-4 py-4 sm:px-5">
                    <legend class="mb-2 text-sm font-medium text-fg">Email me when</legend>
                    <x-lifna::checkbox id="n1" name="n[]" value="failed" label="A deployment fails" checked />
                    <x-lifna::checkbox id="n2" name="n[]" value="approval" label="A deployment waits for my approval" description="Only for environments that require approval." checked />
                    <x-lifna::checkbox id="n3" name="n[]" value="weekly" label="The weekly usage summary is ready" />
                </fieldset>
                <fieldset class="px-4 py-4 sm:px-5">
                    <legend class="mb-2 text-sm font-medium text-fg">Incident alerts go to</legend>
                    <x-lifna::radio id="r1" name="alerts" value="team" label="Everyone in the team" checked />
                    <x-lifna::radio id="r2" name="alerts" value="owners" label="Owners only" />
                    <x-lifna::radio id="r3" name="alerts" value="none" label="Nobody" description="Not recommended for production." disabled />
                </fieldset>
            </x-lifna::settings-section>

            <x-lifna::settings-section title="Danger zone" description="These actions can't be undone." :danger="true">
                <x-lifna::settings-row label="Delete project" description="Removes every environment, backup and domain for acme-storefront-eu-replatform.">
                    <x-lifna::button variant="danger" size="sm" type="button" data-lifna-open="confirm-delete">Delete project</x-lifna::button>
                </x-lifna::settings-row>
            </x-lifna::settings-section>
        </form>
    </div>
    <x-lifna::confirm-modal id="confirm-delete" action="#project-settings" title="Delete acme-storefront-eu-replatform?" message="Every environment, backup and domain is removed. This can't be undone." confirmLabel="Delete project" />
</div>
