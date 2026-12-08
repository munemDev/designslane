import { test, expect } from '@playwright/test';

test('popup opens on arrival and the answer carries into the brief', async ({ page }) => {
    await page.goto('/about');
    const modal = page.locator('#stageModal');
    await expect(modal).toBeVisible();
    await expect(modal.getByRole('heading')).toHaveText(/new or existing business/i);

    await modal.locator('[data-stage="new"]').click();
    await expect(modal).toBeHidden();

    // Answered: never asked again, and the hero form goes straight to the brief with the answer.
    await page.goto('/');
    await page.waitForTimeout(1300);
    await expect(modal).toBeHidden();
    await page.fill('#business_name', 'Popup Co');
    await page.locator('#business_name').press('Enter');
    await expect(page).toHaveURL(/logo-maker\?business_stage=new&business_name=Popup/);
    await expect(page.locator('input[name="business_stage"]')).toHaveValue('new');
});

test('popup can only be closed by choosing an answer', async ({ page, isMobile }) => {
    await page.goto('/pricing');
    const modal = page.locator('#stageModal');
    await expect(modal).toBeVisible();
    await expect(modal.getByRole('button', { name: /close/i })).toHaveCount(0);

    // Esc and clicking/tapping outside the card do nothing.
    await page.keyboard.press('Escape');
    if (isMobile) await page.touchscreen.tap(10, 10);
    else await page.mouse.click(10, 10);
    await page.waitForTimeout(500);
    await expect(modal).toBeVisible();

    // Unanswered, it comes back on the next page.
    await page.goto('/portfolio');
    await expect(modal).toBeVisible();

    await modal.locator('[data-stage="existing"]').click();
    await expect(modal).toBeHidden();
    await page.goto('/logo-maker');
    await expect(page.locator('input[name="business_stage"]')).toHaveValue('existing');
});

test('popup is not shown on the thank-you page', async ({ page }) => {
    await page.goto('/thank-you');
    await page.waitForTimeout(1300);
    await expect(page.locator('#stageModal')).toHaveCount(0);
});
