import { test, expect } from '@playwright/test';

const unique = () => `E2E Co ${Date.now()}`;
const shots = process.env.BRIEF_SHOTS; // optional folder for step screenshots

test('homepage business name asks new or existing, then the six steps submit', async ({ page, isMobile }) => {
    const name = unique();
    await page.goto('/');
    // Desktop: the business name field has focus on load (phones skip it so the keyboard stays closed)
    if (isMobile) await expect(page.locator('#business_name')).not.toBeFocused();
    else await expect(page.locator('#business_name')).toBeFocused();
    await page.fill('#business_name', name);
    await page.keyboard.press('Enter');

    // Popup: new or existing business
    const modal = page.locator('#stageModal');
    await expect(modal).toBeVisible();
    await expect(modal.locator('[data-stage-name]')).toHaveText(name);
    await expect(modal.locator('[data-stage="new"]')).toBeFocused();
    await modal.locator('[data-stage="existing"]').click();
    await expect(page).toHaveURL(/logo-maker\?business_stage=existing&business_name=/);

    const active = page.locator('.qb-step.is-active');
    const next = page.locator('[data-qb-next]');
    const shot = async (n) => shots && page.screenshot({ path: `${shots}/step-${n}.png` });

<<<<<<< HEAD
    // Step 2 first, company already filled in
    await expect(active.locator('.qb-step__q')).toContainText('slogan');
=======
    // Step 2 first, company already filled in; every step focuses its field
    await expect(active.locator('h2')).toContainText('slogan');
    await expect(page.locator('#slogan')).toBeFocused();
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
    await expect(page.locator('[data-qb-current]')).toHaveText('2');
    await shot(2);
    await page.click('[data-qb-prev]');
    await expect(active.locator('#business_name')).toHaveValue(name);
    await expect(page.locator('#business_name')).toBeFocused();
    await shot(1);
    await page.keyboard.press('Enter');

    await expect(page.locator('#slogan')).toBeFocused();
    await page.keyboard.type('Built to last');
    await page.keyboard.press('Enter');

    // Industry: choosing one moves on by itself
<<<<<<< HEAD
    await expect(active.locator('.qb-step__q')).toContainText('industry');
=======
    await expect(active.locator('h2')).toContainText('industry');
    await expect(page.locator('#industry')).toBeFocused();
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
    await shot(3);
    await page.selectOption('#industry', 'technology');

    // Five words is required
<<<<<<< HEAD
    await expect(active.locator('.qb-step__q')).toContainText('five words');
=======
    await expect(active.locator('h2')).toContainText('five words');
    await expect(page.locator('#keyword')).toBeFocused();
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
    await next.click();
    await expect(active.locator('[data-qb-error]')).toBeVisible();
    await shot(4);
    await active.locator('#keyword').fill('Fast friendly modern tech studio');
    await next.click();

    // Email is required and must be valid
<<<<<<< HEAD
    await expect(active.locator('.qb-step__q')).toContainText('email');
=======
    await expect(active.locator('h2')).toContainText('email');
    await expect(page.locator('#email')).toBeFocused();
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
    await active.locator('#email').fill('not-an-email');
    await next.click();
    await expect(active.locator('[data-qb-error]')).toContainText('valid email');
    await active.locator('#email').fill('e2e@example.com');
    await shot(5);
    await next.click();

    // Phone is optional; the arrow becomes "Send brief"
<<<<<<< HEAD
    await expect(active.locator('.qb-step__q')).toContainText('phone');
=======
    await expect(active.locator('h2')).toContainText('phone');
    await expect(page.locator('#phone_code')).toBeFocused();
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
    await expect(next).toHaveClass(/is-submit/);
    await page.selectOption('#phone_code', { label: '+44 United Kingdom' });
    await active.locator('#phone').fill('7700 900123');
    await shot(6);
    await page.waitForTimeout(3200); // spam guard: minimum fill time
    await next.click();

    await expect(page).toHaveURL(/thank-you$/);
    await expect(page.locator('h1')).toContainText(name);
});

test('closing the business popup returns to the name field', async ({ page }) => {
    await page.goto('/');
    await page.fill('#business_name', 'Popup Co');
    await page.click('.hero-form button[type=submit]');
    await expect(page.locator('#stageModal [data-stage=new]')).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(page.locator('#stageModal')).toBeHidden();
    await expect(page.locator('#business_name')).toBeFocused();
    await expect(page).toHaveURL(/\/$/);
});

test('brief works without JavaScript as one form', async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await page.goto('/logo-maker');
    await expect(page.locator('.qb-step')).toHaveCount(6);
    await expect(page.locator('.qb-nojs-submit')).toBeVisible();
    await page.click('.qb-nojs-submit');
    await expect(page.locator('.qb-step__error').first()).toBeVisible();
    await context.close();
});
