# Pending before launch

These are the credentials and owner decisions the site still needs. Nothing here blocks local development.

## Credentials and configuration

| Item | Where it goes | Notes |
|---|---|---|
| Production database (MySQL) credentials | `.env` `DB_*` | |
| SMTP / transactional mail provider | `.env` `MAIL_*` | Needed for lead alerts and customer confirmations. Locally, mail is written to `storage/logs`. |
| Inbox for new-lead alerts | `LEAD_NOTIFY_EMAIL` | Defaults to `info@designslane.com` |
| **CRM checkout URL** | `ORDER_CHECKOUT_URL` | Must contain `{slug}`. Package slugs in the database must match the CRM's package IDs. The local `.env` still points to the old CRM URL on designcentura.com. |
| First admin email | `ADMIN_EMAIL` (+ optional `ADMIN_PASSWORD`) | |
| Live chat key (optional) | `ZOPIM_KEY` | Chat stays off while this is empty |
| Google Tag Manager / Meta Pixel (optional) | `GTM_ID`, `META_PIXEL_ID` | Not loaded while empty |
| Social profile URLs | `SITE_SOCIAL_*` | Footer icons only appear for profiles that are set |
| Domain, DNS, SSL | server | See `DEPLOYMENT.md` |

## Owner decisions

1. **Email domain.** The site now uses `info@`, `privacy@`, `security@` and `support@designslane.com`. Confirm these mailboxes exist.
2. **Address.** The reference site used two addresses: 560 Montgomery Street, San Francisco, and 95 Third Street. The site currently shows 560 Montgomery plus "RevoluSys Inc, 8 The Green Ste 400, Dover, DE 19901". Confirm the correct address, and confirm whether RevoluSys Inc. is still the operating company. The About page says "powered by RevoluSys Inc.".
3. **Phone numbers.** The site shows (646) 808-3216 and 323-283-8729. Other numbers appeared on the reference site: 646-755-3502 (legal pages), 346-626-8651, and (646) 452-6204 (CRM). Confirm which to keep.
4. **Client reviews that name "Design Centura".** Several genuine reviews, and the Trustpilot and Reviews.io profile links, refer to the old brand. Quotes were not edited, because changing the wording of a real customer review would misrepresent it. Options:
   - (a) keep them as they are;
   - (b) hide reviews that mention the old name;
   - (c) add a note that the studio was formerly Design Centura.
5. **Review platform ratings.** The "Rated 4.9/5" labels must match the live profiles of the business that will operate under the Designslane name.
6. **Portfolio and testimonial rights.** Confirm permission to show each client's work, name and video.
7. **Legal pages.** These were migrated from the reference site with the brand name and URLs updated. Have them reviewed for the new entity before launch.
8. **Logo.** A new Designslane logo set was created in `public/assets/images/brand`: mark, colour/white wordmarks, favicons and a social share image. It can be replaced with final artwork using the same filenames.
9. **Fonts.** Inter, Bricolage Grotesque and Instrument Serif are self-hosted under the SIL Open Font License, which allows commercial use. No action is needed unless the brand uses different typefaces.
10. **Package samples.** The "View samples" links on packages still point to the reference site's Dropbox folders.

## Not built, by decision

- On-site checkout and payments. These are handled by the existing CRM.
- Admin panel. Paused at the owner's request. Controllers and views exist but were not finished or tested, so the admin should not be used in production until that work is resumed. Content can be changed in the seed files (`database/data/*.json`, `ContentSeeder.php`) or in the database.
