<div class="mx-auto max-w-3xl px-4 py-6 md:px-8 md:py-8">
    <x-lifna::page-header title="Accessibility" subtitle="Built to WCAG 2.2 AA by default. Automated checks catch a lot, not everything; the manual checks below are part of the job." />
    <div class="lifna-prose space-y-8 text-sm leading-6 text-fg">
        <section aria-labelledby="a11y-keys">
            <h2 id="a11y-keys" class="mb-2 text-sm font-semibold">Try it with the keyboard</h2>
            <x-lifna::table caption="Keyboard support" :stack="false">
                <thead><tr class="border-b border-line text-left text-xs text-fg-muted"><th scope="col" class="px-4 py-2 font-medium">Where</th><th scope="col" class="px-4 py-2 font-medium">Keys</th></tr></thead>
                <tbody class="divide-y divide-line">
                    @foreach ([
                        ['Anywhere', 'Tab moves through controls in reading order. The first Tab reveals "Skip to content". Ctrl K or ⌘K opens search.'],
                        ['Menus (Actions, team, product)', 'Enter, Space or ↓ opens. ↑ ↓ Home End move. Typing a letter jumps. Escape closes and returns focus.'],
                        ['Dialogs and drawers', 'Focus moves inside and stays there. Escape closes. Focus returns to the button that opened it.'],
                        ['Charts', 'Tab to the chart, then ← → Home End read each point aloud and on screen.'],
                        ['Search', 'Type to filter, ↑ ↓ to choose, Enter to open.'],
                        ['Tooltips', 'Shown on focus. Escape hides them without moving focus.'],
                        ['Radios and switches', 'Arrow keys move between radios; Space toggles a switch.'],
                    ] as [$where, $keys])
                        <tr><th scope="row" class="px-4 py-2.5 text-left align-top font-medium text-fg">{{ $where }}</th><td class="px-4 py-2.5 text-fg-muted">{{ $keys }}</td></tr>
                    @endforeach
                </tbody>
            </x-lifna::table>
        </section>

        <section aria-labelledby="a11y-built">
            <h2 id="a11y-built" class="mb-2 text-sm font-semibold">What the components do for you</h2>
            <ul class="list-disc space-y-1 pl-5 text-fg-muted">
                <li>Body and secondary text meet 4.5:1 and field and switch borders meet 3:1 in both themes; <code class="font-mono text-xs">npm test</code> checks every pairing the components use.</li>
                <li>Coloured buttons use their own text tokens, so dark-mode fills never rely on white text that's too faint.</li>
                <li>Status is never colour alone: badges have words, dots have labels, pending is a hollow ring, errors have an icon.</li>
                <li>Fields wire up hints and errors with <code class="font-mono text-xs">aria-describedby</code> and set <code class="font-mono text-xs">aria-invalid</code>.</li>
                <li>Targets are at least 24px, and 36 to 44px for menu rows, fields and navigation on phones.</li>
                <li>Motion stops with reduced motion; Windows high-contrast mode keeps outlines on buttons, switches and status.</li>
                <li>Charts have a summary, keyboard reading and a hidden data table. Diagrams are nested lists with real headings.</li>
                <li>Scripts carry the CSP nonce, and no component uses inline event handlers.</li>
            </ul>
        </section>

        <section aria-labelledby="a11y-you">
            <h2 id="a11y-you" class="mb-2 text-sm font-semibold">What apps still need to do</h2>
            <ul class="list-disc space-y-1 pl-5 text-fg-muted">
                <li>Give each page one <code class="font-mono text-xs">h1</code> (the page header does) and pick heading levels with each component's <code class="font-mono text-xs">level</code> prop.</li>
                <li>Give fields an <code class="font-mono text-xs">id</code> and a label, and icon-only buttons a <code class="font-mono text-xs">label</code>.</li>
                <li>Write status text people understand ("Waiting for approval", not "state 3").</li>
                <li>Announce background updates sparingly with <code class="font-mono text-xs">window.lifnaAnnounce()</code>, which throttles itself.</li>
            </ul>
        </section>
    </div>
</div>
