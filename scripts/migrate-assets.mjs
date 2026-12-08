// One-off asset migration from a local download of designcentura.com.
// Usage: node scripts/migrate-assets.mjs <download-dir>
// Writes into public/assets, database/data/portfolio.json and docs/asset-manifest.json.
import fs from 'node:fs';
import path from 'node:path';
import crypto from 'node:crypto';
import sharp from 'sharp';

const SRC = process.argv[2];
if (!SRC) { console.error('usage: node scripts/migrate-assets.mjs <download-dir>'); process.exit(1); }
const ROOT = path.resolve(import.meta.dirname, '..');
const PUB = path.join(ROOT, 'public');
const ORIGIN = 'https://www.designcentura.com/';
const manifest = [];
const seen = new Map();
const portfolio = [];

const hash = f => crypto.createHash('sha1').update(fs.readFileSync(f)).digest('hex');
const ensure = d => fs.mkdirSync(d, { recursive: true });
const rel = p => '/' + path.relative(PUB, p).split(path.sep).join('/');

async function place(srcRel, destDir, baseName, { thumb = false, toWebp = true } = {}) {
  const src = path.join(SRC, srcRel);
  if (!fs.existsSync(src)) { manifest.push({ original: ORIGIN + srcRel, local: null, status: 'missing (404 on reference)' }); return null; }
  const h = hash(src);
  if (seen.has(h)) { manifest.push({ original: ORIGIN + srcRel, local: seen.get(h).local, status: 'duplicate' }); return null; }
  ensure(destDir);
  const ext = path.extname(src).toLowerCase();
  let dest, meta;
  if (toWebp && (ext === '.jpg' || ext === '.jpeg' || ext === '.png')) {
    dest = path.join(destDir, baseName + '.webp');
    await sharp(src).webp({ quality: 88 }).toFile(dest);
  } else {
    dest = path.join(destDir, baseName + ext);
    fs.copyFileSync(src, dest);
  }
  if (['.gif', '.webp', '.jpg', '.jpeg', '.png'].includes(ext)) meta = await sharp(src).metadata();
  let thumbRel = null;
  if (thumb) {
    const tDir = path.join(destDir, 'thumbs'); ensure(tDir);
    const tDest = path.join(tDir, baseName + '.webp');
    const animated = ext === '.gif' || (meta && meta.pages > 1);
    await sharp(src, { animated }).resize({ width: 720, withoutEnlargement: true }).webp({ quality: 78, effort: 5 }).toFile(tDest);
    thumbRel = rel(tDest);
  }
  const entry = { original: ORIGIN + srcRel, local: rel(dest), thumb: thumbRel, width: meta?.width ?? null, height: meta?.height ?? null, animated: !!(meta && meta.pages > 1), status: 'migrated' };
  seen.set(h, entry); manifest.push(entry);
  return entry;
}

const list = dir => fs.existsSync(path.join(SRC, dir)) ? fs.readdirSync(path.join(SRC, dir)).filter(f => !f.startsWith('.')) : [];
const natural = (a, b) => a.localeCompare(b, undefined, { numeric: true });

// Portfolio
const groups = [
  { cat: 'logo', label: 'Logo Design', files: list('img/logo').sort(natural).map(f => 'img/logo/' + f) },
  { cat: 'branding', label: 'Brand Identity', files: [...list('img/branding').sort(natural).map(f => 'img/branding/' + f), ...list('img').filter(f => /^br\d+\.webp$/.test(f)).sort(natural).map(f => 'img/' + f)] },
  { cat: 'web', label: 'Website Design', files: list('img/web').sort(natural).map(f => 'img/web/' + f) },
  { cat: 'animation', label: 'Animated Logo', files: list('img/animated_logo').sort(natural).map(f => 'img/animated_logo/' + f) },
];
for (const g of groups) {
  let n = 0;
  for (const f of g.files) {
    const e = await place(f, path.join(PUB, 'assets/images/portfolio', g.cat), `${g.cat}-${String(n + 1).padStart(2, '0')}`, { thumb: true });
    if (!e) continue;
    n++;
    portfolio.push({ category: g.cat, title: `${g.label} ${String(n).padStart(2, '0')}`, image: e.local, thumb: e.thumb, width: e.width, height: e.height, animated: e.animated, original: e.original });
  }
}

// Brand, services, hero, misc
const named = [
  ['img/DesignCentura_final-01.svg', 'assets/images/brand', 'logo-color'],
  ['img/DesignCentura_final-02.svg', 'assets/images/brand', 'logo-white'],
  ['img/DesignCentura_final-03.svg', 'assets/images/brand', 'logo-mark'],
  ['img/fav-final.png', 'assets/images/brand', 'favicon', { toWebp: false }],
  ['img/about-side-2.webp', 'assets/images/services', 'about-brand-mockup'],
  ['img/logodesign-side.webp', 'assets/images/services', 'logo-design-side'],
  ['img/lbanner.webp', 'assets/images/services', 'logo-design-banner'],
  ['img/webhomebanner.webp', 'assets/images/services', 'web-design-banner'],
  ['img/wbimage.webp', 'assets/images/services', 'web-design-side'],
  ['img/last-step3.webp', 'assets/images/services', 'pricing-packages'],
  ['img/steps/chat.jpg', 'assets/images/services', 'live-chat'],
  ['img/steps/portfolio.jpg', 'assets/images/services', 'creative-portfolio'],
  ['img/1-01.webp', 'assets/images/services/animation', 'service-2d'],
  ['img/2-01.webp', 'assets/images/services/animation', 'service-3d'],
  ['img/3-01.webp', 'assets/images/services/animation', 'service-whiteboard'],
  ['img/3D-01.webp', 'assets/images/services/animation', 'service-3d-alt'],
  ['img/Explainer-02.webp', 'assets/images/services/animation', 'service-explainer'],
  ['img/typo3.webp', 'assets/images/services/animation', 'typography'],
  ['img/2dani1.webp', 'assets/images/services/animation', 'sample-2d'],
  ['img/3danim1.webp', 'assets/images/services/animation', 'sample-3d'],
  ['img/wh1ani.webp', 'assets/images/services/animation', 'sample-whiteboard'],
  ['img/exp1.gif', 'assets/images/services/animation', 'sample-explainer'],
  ...Array.from({ length: 10 }, (_, i) => [`img/desd${i + 1}.${i === 0 ? 'webp' : 'gif'}`, 'assets/images/services/animation', `showcase-${String(i + 1).padStart(2, '0')}`]),
  ['img/webicon_CreativeDirection.svg', 'assets/images/icons', 'creative-direction'],
  ['img/webicon_ExplorationRefinement.svg', 'assets/images/icons', 'exploration-refinement'],
  ['img/webicon_FinalFilesBrand.svg', 'assets/images/icons', 'final-files'],
  ['img/webicons_Sitemap.svg', 'assets/images/icons', 'sitemap'],
  ['img/webicons_UIDesign.svg', 'assets/images/icons', 'ui-design'],
  ['img/webicons_testing.svg', 'assets/images/icons', 'testing'],
  ['img/testi/testi1.jpg', 'assets/images/testimonials', 'd-joseph'],
  ['images/designrush-icon.png', 'assets/images/platforms', 'designrush', { toWebp: false }],
  ['img/banner-video.mp4', 'assets/videos', 'hero'],
  ['img/banner-video2.mp4', 'assets/videos', 'animation-hero'],
  ...[1, 2, 3, 4].flatMap(i => [
    [`images/videoplayback${i}.mp4`, 'assets/videos/testimonials', `testimonial-${i}`],
    [`images/video-thumbnail0${i}.webp`, 'assets/videos/testimonials', `testimonial-${i}-poster`],
  ]),
];
for (const [src, dir, name, opts] of named) await place(src, path.join(PUB, dir), name, opts);

for (const f of ['font/WFVisualSansVF.ttf', 'fonts/WFVisualSansVF.ttf']) manifest.push({ original: ORIGIN + f, local: null, status: 'not migrated: Webflow Visual Sans licence unverified, replaced with open-licence fonts' });
for (const f of ['img/check.svg', 'img/pencil.svg']) manifest.push({ original: ORIGIN + f, local: null, status: 'not needed: replaced by Bootstrap Icons' });

ensure(path.join(ROOT, 'database/data'));
fs.writeFileSync(path.join(ROOT, 'database/data/portfolio.json'), JSON.stringify(portfolio, null, 1));
fs.writeFileSync(path.join(ROOT, 'docs/asset-manifest.json'), JSON.stringify(manifest, null, 1));
const c = s => manifest.filter(m => m.status.startsWith(s)).length;
console.log(`portfolio items: ${portfolio.length}; migrated ${c('migrated')}, duplicates ${c('duplicate')}, missing ${c('missing')}, skipped ${c('not')}`);
