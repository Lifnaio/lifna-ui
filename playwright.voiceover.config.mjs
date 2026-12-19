import { devices } from '@playwright/test';
import { withGuidepup } from '@guidepup/playwright';

// VoiceOver smoke tests: macOS only (CI runs them on a macOS runner after `npx @guidepup/setup setup --ci`).
// withGuidepup runs serially and headed, because VoiceOver drives the real window.
export default withGuidepup({
    testDir: 'tests/browser',
    testMatch: /voiceover\.spec\.mjs/,
    timeout: 5 * 60 * 1000,
    retries: 1,
    reporter: process.env.CI ? [['github'], ['list']] : 'list',
    use: { trace: 'off' },
    projects: [{ name: 'webkit-voiceover', use: { ...devices['Desktop Safari'], headless: false } }],
});
