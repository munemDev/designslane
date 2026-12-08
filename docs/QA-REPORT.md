# QA report

Run date: 2026-12-08, against the local server (`php artisan serve --port=8010`).

## Automated tests

| Suite | Command | Result |
|---|---|---|
| PHPUnit feature tests | `php artisan test` | **40 passed** (168 assertions) |
| Playwright, desktop 1440 px + mobile 390 px | `npx playwright test` | **all passed** (2 skipped: device-specific nav tests run only on their own device) |

What the tests cover:

- **Pages:** all 17 public pages render with the Designslane brand and a canonical URL. Inactive services return 404. There is a branded 404 page.
- **SEO:** sitemap and robots. `noindex` outside production. Legacy `*.php` URLs return 301 redirects.
- **Leads:** stored with UTM data, and both emails are queued. Field validation works. Honeypot and too-fast submissions are stored as spam and send no email. Unknown package slugs are rejected. The endpoint is rate-limited.
- **Buy Now:** redirects to the CRM checkout with the package slug. Unknown or inactive packages redirect back to pricing.
- **Logo brief:**
  - The full 9-step flow works, including a file upload and the emails.
  - Double submission is blocked.
  - Skip Brief sends the user to the contact step, and the brief is marked skipped.
  - Users cannot jump ahead of steps they haven't reached.
  - A draft is private to the session that created it, and a returning visitor resumes their draft.
- **Browser behaviour:** desktop navigation and the mobile menu, the portfolio filter, homepage pricing tabs, every package's order link, client-side and server-side contact form validation with a real success message, and the 404 page.

## Responsive QA

A Playwright script (`scripts/shot.mjs`) checks every page listed below at 320, 360, 390, 768, 1024, 1440, 1920 and 3840 px. At each width it looks for console errors and horizontal overflow.

Pages checked: `/`, `/logo-design`, `/portfolio`, `/pricing`, `/contact`, `/logo-maker`, `/about`, `/reviews`.

- **Console errors:** none.
- **Horizontal page overflow:** none after these fixes:
  - **Header at < 360 px.** The "Get Started" button pushed the menu button off-screen, so the button is now hidden below 360 px. The same CTA is inside the mobile menu.
  - **Logo brief top bar at 320 px.** The step label is shortened below 576 px and hidden below 360 px. The progress bar and the step list still show the step.
  - **Reviews filter row at 320 px.** The platform buttons now wrap.
- **Intentional horizontal scrollers:** portfolio filters, pricing tabs and the pricing jump navigation scroll sideways on small screens.
- **Ultra-wide screens (2560–3840 px):** content is centred with a capped width (1320–1560 px) instead of stretching across the screen.

## Performance notes

- **Public CSS:** 33 KB gzipped. Bootstrap is trimmed to the components in use; the admin keeps the full build.
- **Icon stylesheet:** reduced from 2,000+ Bootstrap Icons to the 61 that are used (`scripts/icons-subset.mjs`).
- **Lazy loading:** GSAP, ScrollTrigger and Swiper load only on pages that use them.
- **Images:** WebP with 720 px thumbnails, lazy-loaded below the fold. The hero video has a poster frame.
- **Fonts:** self-hosted variable fonts, so there are no third-party requests.

## Not covered

- The admin panel was paused and has not been tested.
- Real email delivery has not been tested; there is no SMTP configured locally. Mail goes to `storage/logs/laravel.log`.
- Testing on real devices and Safari/Firefox has not been done. Playwright ran in Chrome only.
