import { test, expect } from '@playwright/test';

const unique = () => `E2E Co ${Date.now()}`;

test('homepage business name starts the logo maker and full brief submits', async ({ page }) => {
    const name = unique();
    await page.goto('/');
    await page.fill('#business_name', name);
    await page.click('.hero-form button[type=submit]');
    await expect(page).toHaveURL(/logo-maker\?business_name=/);
    await expect(page.locator('#business_name')).toHaveValue(name);

    await page.selectOption('#industry', 'technology');
    await page.fill('#slogan', 'Built to last');
    await page.fill('#keyword', 'speed');
    await page.click('[data-brief-next]');
    await expect(page).toHaveURL(/step\/2$/);

    // Step 2 — logo type
    await page.click('label.choice:has-text("Wordmark")');
    await page.click('[data-brief-next]');
    // Step 3 — style (max 3)
    for (const s of ['Modern', 'Minimal', 'Bold']) await page.click(`label.choice:has-text("${s}")`);
    await expect(page.locator('input[value="luxury"]')).toBeDisabled();
    await page.click('[data-brief-next]');
    // Step 4 — colours
    await page.click('label.choice:has-text("Ocean blues")');
    await page.fill('#custom_colors', '#196BFF, navy');
    await page.click('[data-brief-next]');
    // Back keeps answers
    await page.click('button[value=back]');
    await expect(page).toHaveURL(/step\/4$/);
    await expect(page.locator('input[value="ocean"]')).toBeChecked();
    await page.click('[data-brief-next]');
    // Step 5, 6, 7
    await page.click('label.choice:has-text("Serif")');
    await page.click('[data-brief-next]');
    await page.fill('#target_audience', 'Small businesses');
    await page.click('label.chip:has-text("Friendly")');
    await page.click('[data-brief-next]');
    await page.locator('input[type=file][name="uploads[]"]').setInputFiles({ name: 'ref.png', mimeType: 'image/png', buffer: Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', 'base64') });
    await page.click('[data-brief-next]');
    // Step 8 — contact: required validation
    await expect(page).toHaveURL(/step\/8$/);
    await page.click('[data-brief-next]');
    await expect(page.locator('.alert-inline--error')).toBeVisible();
    await page.fill('#name', 'E2E Tester');
    await page.fill('#email', 'e2e@example.com');
    await page.click('[data-brief-next]');
    // Step 9 — review
    await expect(page).toHaveURL(/step\/9$/);
    await expect(page.locator('.review-block').first()).toContainText(name);
    await expect(page.locator('.review-block')).toContainText(['ref.png']);
    // refresh keeps progress
    await page.reload();
    await expect(page.locator('.review-block').first()).toContainText(name);
    await page.click('label.package-option:has-text("Gold")');
    await page.click('[data-brief-next]');
    await expect(page.locator('#terms_accepted')).toHaveClass(/is-invalid/);
    await page.check('#terms_accepted');
    await page.click('[data-brief-next]');
    await expect(page).toHaveURL(/thank-you$/);
    await expect(page.locator('h1')).toContainText('E2E Tester');
    await expect(page.getByRole('link', { name: /Continue to checkout/ })).toHaveAttribute('href', /order\?package=logo-gold/);
});

test('skip brief jumps to contact and keeps business info', async ({ page }) => {
    const name = unique();
    await page.goto('/logo-maker?business_name=' + encodeURIComponent(name));
    await page.click('[data-brief-next]');
    await page.click('label.choice:has-text("Emblem")');
    await page.click('button.brief-nav__skip');
    await expect(page).toHaveURL(/step\/8$/);
    await expect(page.locator('.alert-inline--success')).toContainText('saved');
    await page.fill('#name', 'Skip Tester');
    await page.fill('#email', 'skip@example.com');
    await page.click('[data-brief-next]');
    await expect(page.locator('.review-block').first()).toContainText(name);
    await expect(page.locator('.review-block').nth(1)).toContainText('Emblem');
    await page.check('#terms_accepted');
    await page.click('[data-brief-next]');
    await expect(page).toHaveURL(/thank-you$/);
});

test('cannot jump ahead to unreached steps', async ({ page }) => {
    await page.goto('/logo-maker?business_name=Jump');
    await page.click('[data-brief-next]');
    const url = page.url().replace(/step\/2$/, 'step/9');
    await page.goto(url);
    await expect(page).toHaveURL(/step\/2$/);
});
