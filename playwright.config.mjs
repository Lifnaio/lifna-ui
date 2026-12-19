import { defineConfig, devices } from '@playwright/test';

// Browser tests run against the built showcase (npm run build:showcase), which renders every shared component.
export default defineConfig({
    testDir: 'tests/browser',
    snapshotPathTemplate: '{testDir}/__screenshots__/{arg}{ext}',
    fullyParallel: true,
    reporter: process.env.CI ? 'github' : 'list',
    use: { trace: 'off' },
    // Anti-aliasing differs a little between Chromium builds (local vs CI); a layout change moves far more than 5% of pixels.
    expect: { toHaveScreenshot: { maxDiffPixelRatio: 0.05, animations: 'disabled' } },
    projects: [
        { name: 'chromium', use: { ...devices['Desktop Chrome'] }, testIgnore: /voiceover/ },
        // Screenshots are compared in Chromium only, and the state-contrast test needs Chromium's DevTools protocol.
        { name: 'firefox', use: { ...devices['Desktop Firefox'] }, testIgnore: /visual|states|voiceover/ },
        { name: 'webkit', use: { ...devices['Desktop Safari'] }, testIgnore: /visual|states|voiceover/ },
    ],
});
