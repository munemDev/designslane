# Reference Audit — designcentura.com

Audited 2026-12-08 using static HTML capture (curl, all public pages) plus Chrome browser automation for JS-rendered flows. No orders, payments or inquiries were submitted.

## 1. Platform observed

| Item | Finding |
|---|---|
| Stack | Plain PHP pages (`*.php`), Bootstrap 5.3.3 (one page still loads 4.6.2), jQuery 3.5–3.7 (loaded several times), Fancybox, Video.js + videojs-youtube |
| Styling | `css/style.css` plus large inline `<style>` blocks per page |
| Font | `WFVisualSansVF.ttf` (Webflow "Visual Sans" variable font) self-hosted as `wfFont`; Inter from Google Fonts on some pages |
| Blog | Separate WordPress install at `/blog/` (one article found) |
| Ordering | `/order?package=<slug>` → 302 to external CRM `crm.designcentura.com/paynow/tailoredpay/<token>` (card checkout: billing name, email, phone, address, company, country, state, city, zip, card, "save card") |
| Chat | Zendesk/Zopim live chat (`$zopim`); business name and brief answers are pushed to chat as tags |
| Tracking | Google Tag Manager `GTM-TG7C68S9`, Meta Pixel `1648558252933184`, Google site verification |
| Spam protection | `recaptcha-client.php` (reCAPTCHA wrapper `dcRecaptcha`) on contact form and logo brief |
| robots.txt | present; `sitemap.xml` → 404 |

## 2. Brand tokens extracted

| Token | Value | Use |
|---|---|---|
| Primary blue | `#196BFF` (hover `#1D4ED8`, `#0340B3`) | buttons, links, accents |
| Accent amber | `#FFB400` | highlights, badges |
| Ink | `#111827`, deep navy `#02142E` | text, dark sections |
| Neutrals | `#E5E7EB`, `#6B7280`, `#9CA3AF`, `#D4D4D4` | borders, muted text |
| Logos | `img/DesignCentura_final-01.svg` (colour), `-02.svg` (white), `-03.svg` (mark) | |
| Favicon | `img/fav-final.png` (the `<link rel=icon>` href is empty on the live site) | |

## 3. Navigation

Header (all pages): Home · Logo Design · Web Design · Animation · Reviews · Blog · About Us · Pricing · Portfolio · Contact, phone `(646) 808-3216`. Mobile: collapsible Bootstrap navbar. On the pricing page a secondary in-page menu (`#pricingMenu`) links to anchors: Logo Design, 3 In 1 Bundles, Award Winning Design, Extensive Premium, Elite Branding, Brilliant Web Design, Video Animation. Active state set by JS comparing filename.

Footer: blurb, Quick Links (Home, Portfolio, AI Agent, Web Design, Logo Design, Reviews), Links (Animation, About, Contact, Pricing, 4 legal pages), Contact (2 phones, email, two addresses), legal bar, "Design Centura. © 2025".

**Inconsistency found:** the homepage contact block lists "560 Montgomery Street, San Francisco, CA 94111" while the footer lists "95 Third Street, San Francisco, CA 94103". Other phone numbers appear on a few pages (`646-755-3502`, `346-626-8651`), and the CRM header shows `(646) 452-6204`. → All contact data is now admin-editable; **the owner must confirm the correct address/phones.**

## 4. Homepage sections (in order)

1. Hero — background video `img/banner-video.mp4`, eyebrow "Is it logo design you're looking for?", H1 "Online Logo Maker & Custom Design Services.", sub "Get a Custom Logo Made in 03:00 minutes. Try Now", GET form → `web-step.php?business_name=…` (button text "Get's started" — typo).
2. About the Brand — "We Bring Brands into the Digital World." + 3 bullets + "Discuss a project" + `about-side-2.webp`.
3. Services — 01 Logo Design, 02 Brand Identity, 03 Website Design, 04 Social & Digital (no per-service links).
4. Featured Portfolio — tabs All / Logo / Branding / Web / Animated Logo; ~85 images all rendered at once; click → Bootstrap modal with large image. Captions are placeholder text repeated ("Bold Wordmark", "Agora Sneakers") — not real project names.
5. Stats — 580+ Happy clients, 95% Client satisfaction, 180+ Projects delivered, 10+ Years experience.
6. FAQs — 5 items, single accordion.
7. Pricing — tabs Logo / Branding / Web / Video (16 packages).
8. Client Feedback — 5 platform badges (Google, Trustpilot, DesignRush, TechReviewer, Reviews.io, each "Rated 4.9/5") + 4 video testimonials (Brian Kenzo, Kim, Ben Grinder, Elizabeth).
9. Contact — project brief form (see §7).
10. Footer.

## 5. Inner pages

| Page | Key content |
|---|---|
| `about.php` | Hero, studio intro, services, client testimonials |
| `logo-design.php` | Banner, about logo design, portfolio, logo + branding pricing tabs (8 pkgs), "How it works" process, 5 FAQs, contact form |
| `web-design.php` | Banner, about web design, web portfolio, 4 web packages, process, 5 FAQs, contact form |
| `animated-videos.php` | Video hero, service tabs (2D, 3D, Whiteboard, Explainer), 4 video packages (descriptions differ slightly from homepage), portfolio, CTA |
| `portfolio.php` | Hero + full filterable portfolio (73 items: 32 logo, 19 branding, 9 web, 11 animated) |
| `pricing.php` | 8 package groups, 26 packages total (see FEATURE-PARITY / seeders) |
| `reviews.php` | Platform badges, client-side search box, ~45 written reviews with platform + date |
| `contact.php` | Contact form + 5 FAQs |
| `ai-agent.php` | Marketing page for AI automation services (see §8) |
| `thank-you.php` | "Thank You, How Would You Like To Proceed?" → Live chat / View Pricing / Visit Portfolio |
| Legal | privacy-policy, terms-and-condition, refund-policy, cancellation-policy (long static text) |
| `/blog` | WordPress — out of scope for rebuild; linked externally (configurable) |

Probed and **not present** (404): `/branding`, `/social-media`, `/sitemap.xml`, `/brief`, `/logo-maker`, `/get-started`. There is no dedicated Branding or Social & Digital service page on the live site.

## 6. Logo maker / brief (`web-step.php`)

Inspected via HTML + JS source. Six one-question screens, full-screen, logo top-left, arrow buttons, ←/→ keyboard navigation:

1. Enter Your Company Name (`company_name`, prefilled from homepage)
2. Enter Slogan (optional)
3. Select Industry (optional; 46 industries — list preserved in seeder)
4. Enter Your Keyword
5. Enter Your Email Address (**required**, validated before step 6)
6. Enter Your Phone Number (optional) → Submit

Submit: AJAX POST `web_step_form.php` (with hidden `service_code=2` + reCAPTCHA) → redirect `thank-you.php`. Answers also pushed to Zopim chat as tags.

**Not present on the reference:** Skip Brief, progress bar, logo type/style/colour/typography questions, file uploads, package selection, draft persistence. These are added in the rebuild as the "30% improvement" while the original six questions stay as the required core (see FEATURE-PARITY).

## 7. Forms

| Form | Fields | Endpoint |
|---|---|---|
| Project brief (home, contact, logo, web) `#projectBriefForm` | hidden `service_code=1`, full_name*, email*, phone*, project_type* (Logo design / Logo + branding kit / Website design / Logo + website bundle / Social media creatives), project_brief*, budget* ($100–200 / $200–500 / $500–1,000 / $1,000+), nda checkbox | AJAX POST `contact_submit.php` → JSON `{status,message}` |
| Hero business name | business_name | GET `web-step.php` |
| Logo brief | see §6 | AJAX POST `web_step_form.php` |
| Reviews search | client-side filter only | — |

No lead popup/modal forms were found (the only modal is the portfolio image viewer).

## 8. AI Agent page

Purely a marketing page. Sections: hero ("Intelligent AI Services That Work 24/7"), four agent cards (WhatsApp, Calendly, HubSpot, Shopify) with static chat-bubble mockups, benefits with percentages, industry agents with static conversation mockups, "Agent OS" network diagram, 10 FAQs. Every CTA ("Get Started with AI Services", "Request Access") links to `contact.php`. **No live AI chat or API exists.** Rebuild replicates it as a marketing page whose CTAs open the contact form pre-set to "AI Agent"; no AI provider is integrated.

## 9. Pricing (26 packages, 8 groups)

Logo (Bronze $49, Silver $99, Gold $139, Platinum $189) · 3-in-1 Bundles (Basic $499, Pro $999, Corporate $1499, Ultimate $1999) · Award Winning $399 · Extensive Premium $599 · Branding (Basic $59, Startup $99, Pro $149, Corporate $199) · Web (Static $699, Dynamic $1199, E-Commerce $1699, Portal $2999) · Video (Bronze $499, Silver $799, Gold $999, Platinum $1499) · Animated Logo (Bronze $299, Silver $399, Gold $499, Platinum $899, each with 2 Dropbox sample-video links).

Name differences between pages: homepage calls web packages "HTML"/"CMS", pricing page "Static"/"Dynamic"; the rebuild uses the pricing-page names with the same slugs.

## 10. Limitations

- Server-side handlers (`contact_submit.php`, `web_step_form.php`) cannot be inspected; behaviour inferred from client JS and JSON contract.
- The CRM checkout (`crm.designcentura.com`) is a separate system; **per owner decision it is kept as-is** — Buy Now links hand off to it.
- Zopim chat account, reCAPTCHA keys, GTM and Pixel IDs are reused only via config/env.
- `WFVisualSansVF.ttf` licence unverified — not shipped; replaced with open-licence fonts.
- Mobile layout verified only via Bootstrap breakpoints in the source, not exhaustively screenshotted.
