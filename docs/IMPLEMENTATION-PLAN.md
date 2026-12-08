# Implementation Plan

## Stack (as built)
PHP 8.3 locally (Laravel 13 supports 8.3+; deploy on 8.3 or 8.4) · Laravel 13 · Blade · SQLite locally / MySQL 8 in production (migrations are portable) · Bootstrap 5.3 + SCSS · vanilla ES modules · GSAP + ScrollTrigger · Swiper · Bootstrap Icons · Vite · PHPUnit · Playwright.

## Architecture
- `app/Http/Controllers/Frontend` — Home, Page (about/ai-agent/reviews/contact/legal), Service, Portfolio, Pricing, Brief (logo maker), Lead, Order (CRM redirect), Seo (sitemap/robots), LegacyRedirect.
- `app/Http/Controllers/Admin` — Auth, Dashboard, a small `ResourceController` base (field-schema driven CRUD with search/filter/pagination) used by every content module; Leads/Briefs have bespoke views.
- `app/Services` — `Settings` (cached key/value), `BriefWizard` (step schema, validation, persistence), `LeadRecorder`, `Seo`.
- `app/Mail` — `LeadReceived`, `LeadConfirmation`, `BriefReceived`, `BriefConfirmation` (queued).
- Views: `layouts/`, `components/`, `partials/`, `pages/`, `brief/`, `admin/`.

## Data model
`users`(is_admin) · `settings` · `services` · `portfolio_categories` · `portfolio_items` · `package_categories` · `packages` (price in cents) · `package_features` · `testimonials` · `review_platforms` · `faqs` (grouped) · `stats` · `pages` · `seo_metadata` · `leads` · `briefs` (status draft/submitted/skipped, JSON only for multi-select answers) · `brief_attachments` (private disk) · `media`.
No orders/payments tables (checkout lives in the CRM).

## Logo maker flow
`/logo-maker?business_name=X` creates a draft brief (UUID, owned by session) → `/logo-maker/{brief}/step/{n}`:
1. Business — name*, slogan, industry (46 reference industries), keyword, description
2. Logo type · 3. Style · 4. Colours · 5. Typography · 6. Audience & personality · 7. Inspiration (portfolio picks, uploads, URLs, notes) — all optional, Skip Brief available
8. Contact — name*, email*, phone, country, preferred contact
9. Review — edit links per step, optional package choice, terms consent* → submit → `/thank-you`
Every step POSTs and saves (works without JS); JS adds transitions, card selection, keyboard nav.

## Phases
See `docs/PROGRESS.md`.
