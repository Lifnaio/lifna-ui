import { defineConfig, devices } from '@playwright/test';

// Browser tests run against the built showcase (npm run build:showcase), which renders every shared component.
export default defineConfig({
    testDir: 'tests/browser',
    snapshotPathTemplate: '{testDir}/__screenshots__/{arg}{ext}',
    fullyParallel: true,
    reporter: process.env.CI ? 'github' : 'list',
    use: { trace: 'off' },
    expect: { toHaveScreenshot: { maxDiffPixelRatio: 0.02, animations: 'disabled' } },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
});
