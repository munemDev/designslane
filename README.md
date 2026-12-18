# Designslane website

Marketing website for **Designslane**: logo design, branding, websites, animation and social creative. It includes a multi-step logo brief (the "logo maker"), database-driven packages and lead capture.

- **Stack:** Laravel 13 (PHP 8.3+), Blade, MySQL 8 (SQLite works locally), Bootstrap 5.3 + SCSS, vanilla ES modules, GSAP, Swiper, Vite.
- **Orders:** "Start now" opens an order popup that saves a package lead (Admin → Leads) and sends the usual emails. No online payment.

## Quick start (local)

```bash
composer install
npm ci
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # or point DB_* at MySQL
php artisan migrate --seed            # seeds all content + first admin
php artisan storage:link
npm run build                         # or: npm run dev
php artisan serve --port=8010
```

Open http://127.0.0.1:8010.

## Where things live

| What | Where |
|---|---|
| Brand name, contact details, colours, integrations | `config/site.php` (defaults, from `.env`) and the `settings` table (overrides) |
| Page content (services, packages, portfolio, reviews, FAQs, stats, legal pages, SEO) | Database, seeded from `database/data/*.json` and `database/seeders/ContentSeeder.php` |
| Public controllers | `app/Http/Controllers/Frontend` |
| Logo brief wizard | `app/Services/BriefWizard.php`, `app/Http/Controllers/Frontend/BriefController.php`, `resources/views/brief` |
| Lead capture and spam guard | `app/Services/LeadRecorder.php`, `app/Services/SpamGuard.php` |
| Styles and scripts | `resources/scss`, `resources/js/modules` |
| Logo files | `public/assets/images/brand` (regenerate with `node scripts/make-logo.mjs`) |
| Icon subset | `resources/css/icons.css` (regenerate with `node scripts/icons-subset.mjs` after using a new `bi-*` icon) |

## Tests

```bash
php artisan test                      # PHPUnit feature tests
npx playwright test                   # browser tests (needs the dev server on :8010 and Google Chrome)
```

## Docs

- `docs/DEPLOYMENT.md`: server setup, queue, cron, web server, SSL, backups.
- `docs/PENDING.md`: credentials and owner decisions still needed before launch.
- `docs/QA-REPORT.md`: test and responsive QA results.
- `docs/PROGRESS.md`: build phases.
- `docs/REFERENCE-AUDIT.md`, `PAGE-INVENTORY.md`, `FEATURE-PARITY.md`, `ASSET-INVENTORY.md`, `IMPLEMENTATION-PLAN.md`: the original audit and plan.
