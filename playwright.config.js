import { defineConfig } from '@playwright/test';

// Runs against a local server: `php artisan serve` (default http://127.0.0.1:8010).
// Uses the locally installed Chrome; set PW_CHANNEL= to use a Playwright-downloaded browser.
export default defineConfig({
    testDir: 'tests/e2e',
    timeout: 60_000,
    fullyParallel: false,
    workers: 1,
    reporter: [['list']],
    use: {
        baseURL: process.env.BASE_URL || 'http://127.0.0.1:8010',
        channel: process.env.PW_CHANNEL ?? 'chrome',
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure',
    },
    projects: [
        { name: 'desktop', use: { viewport: { width: 1440, height: 900 } } },
        { name: 'mobile', use: { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true } },
    ],
});
