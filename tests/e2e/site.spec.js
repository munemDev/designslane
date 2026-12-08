import { test, expect } from '@playwright/test';

// These tests browse as a visitor who has already answered the "new or existing business?"
// popup (stage-popup.spec.js covers the popup itself).
test.beforeEach(async ({ context }) => {
    await context.addInitScript(() => localStorage.setItem('ds.businessStage', 'new'));
});

test('header navigation reaches main pages with the Designslane brand', async ({ page, isMobile }) => {
    test.skip(isMobile, 'desktop navigation');
    await page.goto('/');
    await expect(page).toHaveTitle(/Designslane/);
    await expect(page.locator('.site-header img.brand-logo--dark')).toHaveAttribute('alt', 'Designslane');

    for (const [label, url] of [['Portfolio', /\/portfolio$/], ['Pricing', /\/pricing$/], ['About', /\/about$/], ['Contact', /\/contact$/]]) {
        await page.locator('.site-header').getByRole('link', { name: label, exact: true }).first().click();
        await expect(page).toHaveURL(url);
        await expect(page.locator('h1')).toBeVisible();
    }
});

test('mobile menu opens, navigates and closes', async ({ page, isMobile }) => {
    test.skip(!isMobile, 'mobile only');
    await page.goto('/');
    await page.click('.nav-toggle');
    const menu = page.locator('#mobileMenu');
    await expect(menu).toBeVisible();
    await menu.getByRole('link', { name: 'Pricing', exact: true }).first().click();
    await expect(page).toHaveURL(/\/pricing$/);
    await expect(menu).toBeHidden();
});

test('portfolio filter shows only the chosen category', async ({ page }) => {
    await page.goto('/portfolio');
    const logoBtn = page.locator('.filter-btn[data-filter="logo"]');
    await logoBtn.click();
    await expect(logoBtn).toHaveAttribute('aria-pressed', 'true');
    await expect.poll(async () => page.locator('[data-category]:not(.is-hidden)').evaluateAll(
        (cards) => cards.length > 0 && cards.every((c) => c.dataset.category === 'logo'),
    )).toBe(true);
});

test('homepage pricing tabs switch packages and Buy Now targets the order hand-off', async ({ page }) => {
    await page.goto('/');
    await page.locator('.price-tabs').first().scrollIntoViewIfNeeded();
    const tabs = page.locator('.price-tabs').first().locator('[role="tab"]');
    await expect(tabs.first()).toHaveAttribute('aria-selected', 'true');
    await tabs.nth(1).click();
    await expect(tabs.nth(1)).toHaveAttribute('aria-selected', 'true');
    const panel = page.locator('.tab-pane.active').filter({ has: page.locator('a[href*="/order?package="]') }).first();
    const buy = panel.locator('a[href*="/order?package="]').first();
    await expect(buy).toBeVisible();
    // Do not follow: the hand-off leaves the site for the CRM checkout.
    expect(await buy.getAttribute('href')).toMatch(/\/order\?package=[a-z0-9-]+$/);
});

test('contact form validates, then submits and shows a real confirmation', async ({ page }) => {
    await page.goto('/contact');
    const form = page.locator('form[data-ajax-form]').first();
    await form.locator('button[type=submit]').click();
    await expect(form).toHaveClass(/was-validated/);

    await form.locator('[name=name]').fill('Playwright Tester');
    await form.locator('[name=email]').fill('e2e@example.com');
    await form.locator('[name=phone]').fill('+1 555 010 2030');
    await form.locator('[name=project_type]').selectOption({ index: 1 });
    await form.locator('[name=budget]').selectOption({ index: 1 });
    await form.locator('[name=message]').fill('Automated end-to-end test of the contact form.');
    await page.waitForTimeout(3200); // human-speed fill time required by the spam guard

    const response = page.waitForResponse((r) => r.url().endsWith('/leads') && r.request().method() === 'POST');
    await form.locator('button[type=submit]').click();
    expect((await response).status()).toBe(200);
    await expect(form.locator('[data-form-alert]')).toContainText('Thank you');
});

test('unknown URLs show the branded 404 page', async ({ page }) => {
    const res = await page.goto('/no-such-page-here');
    expect(res.status()).toBe(404);
    await expect(page.getByRole('heading', { name: /different lane/ })).toBeVisible();
});

test('pricing page lists every package with an order link', async ({ page }) => {
    await page.goto('/pricing');
    const links = page.locator('a[href*="/order?package="]');
    expect(await links.count()).toBeGreaterThanOrEqual(20);
});

test('homepage showcase filters by category and opens full website pages', async ({ page }) => {
    await page.goto('/');
    const grid = page.locator('[data-portfolio-grid]');
    const visible = grid.locator('.showcase__item:not(.is-hidden)');
    await expect(visible).toHaveCount(12);
    await page.locator('.showcase-filters .filter-btn[data-filter="branding"]').click();
    await expect(visible).toHaveCount(12);
    for (const cat of await visible.evaluateAll((els) => els.map((e) => e.dataset.category))) expect(cat).toBe('branding');
    // Portrait work keeps its portrait box.
    const ratio = await grid.locator('.showcase__item.is-portrait:not(.is-hidden) img').first().evaluate((i) => i.getBoundingClientRect().height / i.getBoundingClientRect().width);
    expect(ratio).toBeGreaterThan(1.2);
    await page.locator('.showcase-filters .filter-btn[data-filter="web"]').click();
    await visible.first().locator('button').click();
    await expect(page.locator('#lightbox')).toHaveClass(/lightbox--tall/);
    await expect(page.locator('#lightbox [data-lightbox-img]')).toHaveAttribute('src', /-full\.webp$/);
});
