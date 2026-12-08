# Feature Parity

Legend: **=** same behaviour · **+** kept and improved · **new** not on reference · **ext** kept on external system · **–** intentionally not rebuilt

| # | Reference feature | Rebuild | Notes |
|---|---|---|---|
| 1 | Sticky header, 10 nav links, phone | + | Services dropdown (5 services), active states, offcanvas mobile menu, Get Started CTA |
| 2 | Pricing sub-menu anchors | + | `/pricing` has sticky category nav with the same 8 anchors |
| 3 | Hero video + business name → `web-step.php` | + | Same video (local), poster fallback, reduced-motion pause; form GETs `/logo-maker` with name prefilled |
| 4 | About / services / stats / FAQ sections | + | Stats & FAQs DB-driven and admin-editable; services link to dedicated pages |
| 5 | Portfolio filter (All/Logo/Branding/Web/Animated) + image modal | + | No-reload filtering, curated homepage set + "load more" on `/portfolio`, keyboard-accessible lightbox with prev/next, thumbnails + lazy loading |
| 6 | Pricing tabs & 26 packages | + | DB-driven, same slugs/prices/features; admin-editable |
| 7 | Buy Now → `/order?package=slug` → CRM checkout | ext | Owner decision: checkout stays in CRM. `/order` validates slug against active packages and redirects to `ORDER_CHECKOUT_URL` |
| 8 | Logo maker: 6 questions, email required, ←/→ keys | + | All 6 questions kept (step 1 + contact step), plus optional creative steps, progress bar, Back/Next, Skip Brief, server-side draft persistence, uploads, review screen, package choice |
| 9 | Skip Brief | new | Jumps from any creative step to contact step; keeps saved answers; brief flagged `skipped` |
| 10 | Thank-you page with chat / pricing / portfolio | + | Adds "Continue to checkout" when a package was chosen; chat option shown when a chat widget is configured |
| 11 | Project brief form (AJAX, reCAPTCHA) | + | Same fields; Form Request validation, CSRF, honeypot + time trap, throttle, stored before mail, source URL + UTM captured; works without JS |
| 12 | Reviews page with client-side search | + | DB testimonials, search + platform filter, platform badges |
| 13 | Video testimonials (4) | + | Same videos, native `<video>` with posters (Video.js dropped) |
| 14 | Animated video service tabs | + | Same 4 tabs (2D, 3D, Whiteboard, Explainer) |
| 15 | AI Agent marketing page | = | Same content; CTAs open contact form preset to "AI Agent"; static chat mockups clearly decorative. No AI provider integrated (none existed) |
| 16 | Legal pages ×4 | + | Content imported to DB, editable in admin |
| 17 | Blog (WordPress) | ext | `/blog` redirects to `BLOG_URL` |
| 18 | Zopim live chat | ext | Optional; enabled by `ZOPIM_KEY` env; business name passed as visitor name as on reference |
| 19 | GTM / Meta Pixel | + | Only rendered when IDs set in env (off by default in local/staging) |
| 20 | reCAPTCHA | – | Replaced by honeypot + time trap + rate limiting (no third-party keys needed). Can be added later |
| 21 | sitemap.xml | new | Reference 404s |
| 22 | Branding & Social/Digital service pages | new | Reference only had homepage cards |
| 23 | Admin panel | new | Leads, briefs (incl. skipped), customers view, services, portfolio, packages/features, testimonials, FAQs, stats, pages, settings, SEO, media |
| 24 | Local checkout, orders, payments | – | Owner decision (CRM handles it) |
