// Dev helper: node scripts/shot.mjs <path> <width> <out.png> [full] [height]
// Captures a page from the local dev server with the installed Chrome, and prints console errors / overflow.
import { chromium } from '@playwright/test';

const [path = '/', width = '1440', out = 'shot.png', full = '', height = '900'] = process.argv.slice(2);
const base = process.env.BASE_URL || 'http://127.0.0.1:8010';
const browser = await chromium.launch({ channel: 'chrome' });
const page = await browser.newPage({ viewport: { width: Number(width), height: Number(height) }, reducedMotion: process.env.MOTION ? 'no-preference' : 'reduce' });
const errors = [];
page.on('console', (m) => { if (m.type() === 'error') errors.push(m.text()); });
page.on('pageerror', (e) => errors.push(e.message));
page.on('requestfailed', (r) => errors.push('FAILED ' + r.url()));
page.on('response', (r) => { if (r.status() >= 400) errors.push(r.status() + ' ' + r.url()); });
await page.goto(base + path, { waitUntil: 'networkidle' });
if (full) {
    // trigger lazy images
    await page.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { window.scrollTo(0, y); await new Promise((r) => setTimeout(r, 60)); } window.scrollTo(0, 0); });
    await page.waitForTimeout(500);
}
const overflow = await page.evaluate(() => {
    const w = document.documentElement.clientWidth;
    const bad = [...document.querySelectorAll('body *')].filter((el) => { const r = el.getBoundingClientRect(); return r.width && (r.right > w + 1) && !el.closest('.offcanvas,.swiper,.modal'); }).slice(0, 5).map((el) => el.tagName + '.' + [...el.classList].join('.') + ' right=' + Math.round(el.getBoundingClientRect().right));
    return { scrollW: document.documentElement.scrollWidth, clientW: w, bad };
});
if (process.env.SEL) { await page.locator(process.env.SEL).first().scrollIntoViewIfNeeded(); await page.waitForTimeout(300); await page.locator(process.env.SEL).first().screenshot({ path: out }); } else await page.screenshot({ path: out, fullPage: !!full });
console.log(JSON.stringify({ errors, overflow }, null, 1));
await browser.close();
