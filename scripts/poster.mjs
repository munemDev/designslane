// Generates a WebP poster from a video frame: node scripts/poster.mjs <video-path-under-public> <out-path-under-public> [seconds]
import { chromium } from '@playwright/test';
import fs from 'node:fs';
const [video, out, t = '1.5'] = process.argv.slice(2);
const base = process.env.BASE_URL || 'http://127.0.0.1:8010';
const browser = await chromium.launch({ channel: 'chrome' });
const page = await browser.newPage();
await page.goto(base + '/robots.txt');
const data = await page.evaluate(async ([src, time]) => {
    const v = document.createElement('video');
    v.muted = true; v.src = src; v.crossOrigin = 'anonymous';
    await new Promise((r) => v.addEventListener('loadeddata', r, { once: true }));
    v.currentTime = Number(time);
    await new Promise((r) => v.addEventListener('seeked', r, { once: true }));
    const c = document.createElement('canvas');
    c.width = v.videoWidth; c.height = v.videoHeight;
    c.getContext('2d').drawImage(v, 0, 0);
    return c.toDataURL('image/webp', 0.8);
}, [base + video, t]);
fs.writeFileSync('public' + out, Buffer.from(data.split(',')[1], 'base64'));
console.log('wrote', out, fs.statSync('public' + out).size, 'bytes');
await browser.close();
