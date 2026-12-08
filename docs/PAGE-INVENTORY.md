# Page Inventory & URL Map

Legacy `.php` URLs return **301** to the new clean URLs (see `routes/web.php`, `LegacyRedirectController`).

| Reference URL | New route | Name | Status |
|---|---|---|---|
| `/`, `/index.php` | `/` | `home` | rebuilt |
| `/about.php` | `/about` | `about` | rebuilt |
| `/logo-design.php` | `/logo-design` | `services.show` | rebuilt |
| `/web-design.php` | `/web-design` | `services.show` | rebuilt |
| `/animated-videos.php` | `/animated-videos` | `services.show` | rebuilt |
| — (not on reference) | `/branding` | `services.show` | new; uses reference branding copy, portfolio & packages |
| — (not on reference) | `/social-digital` | `services.show` | new; uses reference service copy; no invented pricing (inquiry CTA) |
| `/ai-agent.php` | `/ai-agent` | `ai-agent` | rebuilt (marketing page) |
| `/portfolio.php` | `/portfolio` (`?category=logo` etc.) | `portfolio` | rebuilt |
| `/pricing.php` | `/pricing` | `pricing` | rebuilt |
| `/reviews.php` | `/reviews` | `reviews` | rebuilt |
| `/contact.php` | `/contact` | `contact` | rebuilt |
| `/web-step.php?business_name=` | `/logo-maker?business_name=` | `brief.start` | rebuilt + extended |
| — | `/logo-maker/{brief}/review` | `brief.review` | new |
| `/thank-you.php` | `/thank-you` | `thank-you` | rebuilt |
| `/order?package=<slug>` | `/order?package=<slug>` and `/order/{slug}` | `order` | **redirect to CRM checkout** (configurable `ORDER_CHECKOUT_URL`) |
| `/blog` | `/blog` | `blog` | redirect to configured blog URL (WordPress stays separate) |
| `/privacy-policy.php` | `/privacy-policy` | `legal` | rebuilt, DB content |
| `/terms-and-condition.php` | `/terms-and-conditions` | `legal` | rebuilt, DB content |
| `/refund-policy.php` | `/refund-policy` | `legal` | rebuilt, DB content |
| `/cancellation-policy.php` | `/cancellation-policy` | `legal` | rebuilt, DB content |
| `/robots.txt` | `/robots.txt` | `robots` | dynamic; `noindex` outside production |
| `/sitemap.xml` (404 on reference) | `/sitemap.xml` | `sitemap` | new |
| — | 404 / 500 | | custom views |
| — | `/admin/*` | | new admin panel |

## Out of scope by owner decision
- Local checkout, payment pages, payment success/failure, orders — checkout already exists in the CRM.
