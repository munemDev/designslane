# Asset Inventory

Full per-file manifest (original URL → local path, dimensions, thumbnail): `docs/asset-manifest.json`.
Regenerate with `node scripts/migrate-assets.mjs <download-dir>`.

| Group | Count | Local path | Notes |
|---|---|---|---|
| Portfolio — logo | 31 | `public/assets/images/portfolio/logo/` | JPGs converted to WebP (q88); 720px WebP thumbs in `thumbs/` |
| Portfolio — branding | 25 | `public/assets/images/portfolio/branding/` | merges `img/branding/*` and `img/br*.webp` |
| Portfolio — web | 8 | `public/assets/images/portfolio/web/` | |
| Portfolio — animated logo | 10 | `public/assets/images/portfolio/animation/` | original GIFs kept; animated WebP thumbs |
| Brand | 4 | `public/assets/images/brand/` | colour/white/mark SVG logos, favicon PNG |
| Service imagery | 24 | `public/assets/images/services/` | logo/web/animation page visuals, thank-you cards |
| Icons | 6 | `public/assets/images/icons/` | process icons (SVG) |
| Videos | 2 + 4 | `public/assets/videos/` | `hero.mp4` (2.8 MB), `animation-hero.mp4` (15.4 MB), 4 testimonial videos + posters |
| Fonts | 0 | `public/assets/fonts/` (unused) | see below |

## Not migrated / unavailable
| Item | Reason |
|---|---|
| `WFVisualSansVF.ttf` | Webflow typeface, licence for reuse unverified → replaced by self-hosted open fonts (Bricolage Grotesque, Inter, Instrument Serif via `@fontsource`, SIL OFL) |
| `iimg/br4.webp`, `img/logo/09.webp` | 404 on reference (broken links there) |
| 7 animated-logo sample videos + 1 folder (Dropbox, ~138 MB) | kept as outbound links on the Animated Logo packages; download and self-host if preferred |
| Reviews.io logo | loaded from `assets.reviews.io` on reference; replaced by a text badge |
| Hero poster | none existed; generated from the hero video's first frame (`assets/images/hero/hero-poster.webp`) |

## Licensing checklist before launch
- Portfolio pieces are client work: confirm display rights for the new brand.
- Testimonial videos/names: confirm consent carries over to the new brand.
