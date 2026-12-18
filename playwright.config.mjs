import { defineConfig, devices } from '@playwright/test';

// Browser tests run against the built showcase (npm run build:showcase), which renders every shared component.
export default defineConfig({
    testDir: 'tests/browser',
    snapshotPathTemplate: '{testDir}/__screenshots__/{arg}{ext}',
    fullyParallel: true,
    reporter: process.env.CI ? 'github' : 'list',
    use: { trace: 'off' },
    expect: { toHaveScreenshot: { // Anti-aliasing differs a little between Chromium builds (local vs CI); a layout change moves far more than 5% of pixels.
            maxDiffPixelRatio: 0.05, animations: 'disabled' } },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
});
