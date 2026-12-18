import { test, expect } from '@playwright/test';

const answered = (page) => page.addInitScript(() => localStorage.setItem('ds.businessStage', 'new'));

test('Start now opens the order popup, validates and places the order', async ({ page }) => {
    await answered(page);
    await page.goto('/pricing');
    const link = page.locator('a[data-order]').first();
    const { order, orderName } = await link.evaluate((a) => ({ ...a.dataset }));
    await link.click();

    const modal = page.locator('#orderModal');
    await expect(modal).toBeVisible();
    await expect(page).toHaveURL(/\/pricing$/);
    await expect(modal.locator('[data-order-name]')).toHaveText(orderName);
    await expect(modal.locator('[name=package_slug]')).toHaveValue(order);
    await expect(modal.locator('[name=name]')).toBeFocused();

    await modal.locator('button[type=submit]').click();
    await expect(modal.locator('form')).toHaveClass(/was-validated/);

    await modal.locator('[name=name]').fill('Playwright Order');
    await modal.locator('[name=email]').fill('e2e-order@example.com');
    await modal.locator('[name=phone]').fill('+1 (555) 010-2030');
    await page.waitForTimeout(3200); // human-speed fill time required by the spam guard
    const response = page.waitForResponse((r) => r.url().endsWith('/leads'));
    await modal.locator('button[type=submit]').click();
    expect((await response).status()).toBe(200);
    await expect(modal.locator('[data-order-done]')).toContainText(orderName);

    // A second package starts with a fresh form.
    await modal.getByRole('button', { name: 'Done' }).click();
    await expect(modal).toBeHidden();
    const second = page.locator('a[data-order]').nth(1);
    await second.click();
    await expect(modal.locator('[name=package_slug]')).toHaveValue(await second.getAttribute('data-order'));
    await expect(modal.locator('[name=name]')).toBeVisible();
    await expect(modal.locator('[name=name]')).toHaveValue('');
});

test('a direct order link opens the popup and the arrival question waits its turn', async ({ page }) => {
    await page.goto('/pricing');
    const slug = await page.locator('a[data-order]').nth(2).getAttribute('data-order');
    await page.goto(`/order?package=${slug}`);
    const modal = page.locator('#orderModal');
    await expect(modal).toBeVisible();
    await expect(modal.locator('[name=package_slug]')).toHaveValue(slug);
    await page.waitForTimeout(1500); // past the arrival popup's delay
    await expect(modal).toBeVisible();
    await expect(page.locator('#stageModal')).toBeHidden();

    await modal.getByRole('button', { name: 'Close' }).click();
    await expect(page.locator('#stageModal')).toBeVisible();
});
