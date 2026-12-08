// Generates the Designslane logo set (SVG with outlined text + PNG favicons).
// node scripts/make-logo.mjs
import { writeFileSync, readFileSync } from 'node:fs';
import * as fontkit from 'fontkit';
import { decompress } from 'wawoff2';
import sharp from 'sharp';


const OUT = 'public/assets/images/brand/';
const BLUE = '#196BFF', ACCENT = '#FFB400', INK = '#0B1220';

const ttf = Buffer.from(await decompress(readFileSync('node_modules/@fontsource-variable/bricolage-grotesque/files/bricolage-grotesque-latin-standard-normal.woff2')));
const base = fontkit.create(ttf);
const font = base.getVariation({ wght: 700, opsz: 36, wdth: 100 });

// Text → outlined path
function textPath(str, size, x0, baseline, tracking = -0.02) {
    const run = base.layout(str);
    const scale = size / base.unitsPerEm;
    let x = x0, d = '';
    run.glyphs.forEach((g, i) => {
        const p = font.getGlyph(g.id).path.scale(scale, -scale).translate(x, baseline);
        d += p.toSVG();
        x += font.getGlyph(g.id).advanceWidth * scale + tracking * size;
    });
    return { d, width: x - x0 - tracking * size };
}

// The mark: a "D" drawn as a road with a dashed centre lane.
const mark = (x = 0, y = 0, s = 1, bg = BLUE, road = '#fff', lane = ACCENT) => `
  <g transform="translate(${x} ${y}) scale(${s})">
    <rect width="48" height="48" rx="13" fill="${bg}"/>
    <path fill="${road}" fill-rule="evenodd" d="M12 10h12.5a14 14 0 0 1 0 28H12z M19 17h5.5a7 7 0 0 1 0 14H19z"/>
    <path fill="none" stroke="${lane}" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="2.6 3.4" d="M15.5 13.5h9a10.5 10.5 0 0 1 0 21h-9z"/>
  </g>`;

const SIZE = 31, GAP = 12, H = 48;
const word = textPath('designslane', SIZE, 48 + GAP, 33.5);
const W = Math.ceil(48 + GAP + word.width + 1);

const logo = (textFill, accentDot) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${W} ${H}" width="${W}" height="${H}" role="img" aria-label="Designslane">
  <title>Designslane</title>${mark()}
  <path fill="${textFill}" d="${word.d}"/>
  <circle cx="${W - 3}" cy="33.5" r="3" fill="${accentDot}"/>
</svg>
`;
// widen viewBox for the accent full-stop
const fix = (svg) => svg.replace(`viewBox="0 0 ${W} ${H}" width="${W}"`, `viewBox="0 0 ${W + 6} ${H}" width="${W + 6}"`).replace(`cx="${W - 3}"`, `cx="${W + 3}"`);

writeFileSync(OUT + 'logo-color.svg', fix(logo(INK, ACCENT)));
writeFileSync(OUT + 'logo-white.svg', fix(logo('#FFFFFF', ACCENT)));
const markSvg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="48" height="48" role="img" aria-label="Designslane"><title>Designslane</title>${mark()}</svg>\n`;
writeFileSync(OUT + 'logo-mark.svg', markSvg);
writeFileSync('public/favicon.svg', markSvg);

await sharp(Buffer.from(markSvg), { density: 1200 }).resize(512, 512).png().toFile(OUT + 'favicon.png');
await sharp(Buffer.from(markSvg), { density: 600 }).resize(180, 180).flatten({ background: '#ffffff' }).png().toFile('public/apple-touch-icon.png');
await sharp(Buffer.from(markSvg), { density: 300 }).resize(32, 32).png().toFile(OUT + 'favicon-32.png');

// Default social share image 1200×630
const og = `<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630" viewBox="0 0 1200 630">
  <defs><radialGradient id="g" cx="80%" cy="10%" r="90%"><stop offset="0" stop-color="${BLUE}" stop-opacity=".55"/><stop offset="1" stop-color="${INK}" stop-opacity="0"/></radialGradient></defs>
  <rect width="1200" height="630" fill="${INK}"/><rect width="1200" height="630" fill="url(#g)"/>
  <g transform="translate(96 200) scale(2.6)">${readFileSync(OUT + 'logo-white.svg', 'utf8').replace(/^<svg[^>]*>|<\/svg>\s*$/g, '').replace(/<title>.*?<\/title>/, '')}</g>
  <path fill="#ffffff" fill-opacity=".72" d="${textPath('Logo design · Branding · Websites · Animation', 34, 100, 470, 0).d}"/>
</svg>`;
await sharp(Buffer.from(og)).png().toFile('public/assets/images/brand/og-default.png');
console.log('logo', W + 6, 'x', H);
