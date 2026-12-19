import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';

const require = createRequire(import.meta.url);
export const showcase = 'file://' + fileURLToPath(new URL('../../showcase/dist/index.html', import.meta.url));
export const views = ['overview', 'shared', 'servers', 'project-settings', 'pilot', 'navigation', 'brand', 'foundations', 'components', 'menus', 'patterns', 'states', 'reference', 'accessibility'];
const axeSource = readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');

export async function open(page, view, { theme = 'light', width = 1280, height = 900 } = {}) {
    await page.setViewportSize({ width, height });
    await page.emulateMedia({ colorScheme: theme });
    await page.goto(`${showcase}#${view}`);
    await page.waitForFunction(() => window.lifnaBehaviours === true);
}

// WCAG 2.2 A and AA rules, run on the visible view only.
export async function axe(page) {
    await page.addScriptTag({ content: axeSource });
    return page.evaluate(async () => {
        const result = await window.axe.run({ include: ['body'], exclude: [['[data-view][hidden]']] }, {
            runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice'] },
            rules: { region: { enabled: false } },
        });
        return result.violations.map(v => ({ id: v.id, impact: v.impact, nodes: v.nodes.slice(0, 3).map(n => n.target.join(' ') + ' :: ' + n.failureSummary.split('\n')[1]) }));
    });
}
