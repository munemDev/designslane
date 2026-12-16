// Builds smaller copies of large hero/section images (name-w768.webp …) next to the original.
// The img_srcset() Blade helper picks up whatever exists (widths 480, 640, 768, 1200, 1600).
// Run after replacing one of these images:  node scripts/responsive-images.mjs
import { statSync } from 'node:fs';
import sharp from 'sharp';

const dir = 'public/assets/images/';
const images = {
    'portfolio/branding/branding-02': [768, 1600],
    'generated/studio-portfolio': [768],
    'services/pricing-packages': [640],
    'services/logo-design-banner': [640, 1200],
    'portfolio/branding/branding-01': [640, 1200],
    'services/web-design-banner': [640, 1200],
    'portfolio/branding/branding-05': [640, 1200],
    'generated/about-team': [480, 768],
};

for (const [name, widths] of Object.entries(images)) {
    for (const width of widths) {
        const out = `${dir}${name}-w${width}.webp`;
        await sharp(`${dir}${name}.webp`).resize({ width }).webp({ quality: 80, effort: 6 }).toFile(out);
        console.log(out, Math.round(statSync(out).size / 1024) + ' KB');
    }
}
