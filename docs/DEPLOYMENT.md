# Deployment guide

This guide is for whoever sets up the Designslane production server. Nothing in this repository deploys automatically. Do not point the live domain at a new server until the owner approves.

## 1. Server requirements

- PHP 8.3 or newer, with these extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `zip`.
- MySQL 8.0+, or MariaDB 10.6+.
- Composer 2.
- Node 20+. This is only needed to build assets, which you can do in CI or locally and upload `public/build`.
- Nginx or Apache, with HTTPS.
- Supervisor or systemd to keep the queue worker running.

## 2. First install

```bash
git clone <repo> /var/www/designslane && cd /var/www/designslane
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.designslane.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=designslane
DB_USERNAME=designslane
DB_PASSWORD=<strong password>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database          # or redis
QUEUE_CONNECTION=database     # or redis

MAIL_MAILER=smtp              # credentials from your mail provider
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=no-reply@designslane.com
MAIL_FROM_NAME="Designslane"

LEAD_NOTIFY_EMAIL=<inbox that receives new leads>
ORDER_CHECKOUT_URL=<CRM checkout URL containing {slug}>

ADMIN_EMAIL=<first admin email>
ADMIN_PASSWORD=               # leave empty to have one generated and printed once
```

Set `SITE_INDEXABLE=true` **only** on the live production domain. On every other environment the site sends `noindex` and `robots.txt` disallows crawling.

Then run:

```bash
php artisan migrate --force
php artisan db:seed --force          # first install only: loads all content and creates the admin
php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan event:cache
```

> Do not run `db:seed` again on a live site. It resets the content tables to the seed data.

## 3. Permissions

```bash
chown -R www-data:www-data storage bootstrap/cache
find storage bootstrap/cache -type d -exec chmod 775 {} \;
find storage bootstrap/cache -type f -exec chmod 664 {} \;
```

Uploaded brief files are stored privately in `storage/app/private/briefs` and are never publicly reachable. Media uploads go to `storage/app/public`, which is served through the `public/storage` symlink.

## 4. Queue worker

Emails (lead alerts, customer confirmations, brief notifications) are queued. Every lead is saved to the database **before** its emails are queued, so a mail outage never loses a lead.

Supervisor example (`/etc/supervisor/conf.d/designslane-worker.conf`):

```ini
[program:designslane-worker]
command=php /var/www/designslane/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
numprocs=1
autostart=true
autorestart=true
stopwaitsecs=3600
stdout_logfile=/var/www/designslane/storage/logs/worker.log
```

Run `php artisan queue:restart` after every deploy.

## 5. Scheduler (cron)

```cron
* * * * * cd /var/www/designslane && php artisan schedule:run >> /dev/null 2>&1
```

## 6. Web server

Point the document root at **`public/`**, never at the project root. That keeps `.env` and source files unreachable.

### Nginx

```nginx
server {
    listen 443 ssl http2;
    server_name www.designslane.com;
    root /var/www/designslane/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/www.designslane.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/www.designslane.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    client_max_body_size 32M;   # brief uploads: 5 × 5 MB; media library: 20 MB per file

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~* ^/(build|assets)/ { expires 1y; add_header Cache-Control "public, immutable"; access_log off; }
    location ~ /\.(?!well-known) { deny all; }
}

server { listen 80; server_name designslane.com www.designslane.com; return 301 https://www.designslane.com$request_uri; }
server { listen 443 ssl http2; server_name designslane.com; return 301 https://www.designslane.com$request_uri; }
```

### Apache

Use `public/.htaccess`, which ships with Laravel. Set `DocumentRoot /var/www/designslane/public`, enable `mod_rewrite` and `AllowOverride All`, and set `upload_max_filesize = 32M` and `post_max_size = 32M` in `php.ini`.

## 7. SSL

```bash
certbot --nginx -d designslane.com -d www.designslane.com
```

Certbot installs an auto-renew timer. Check it with `certbot renew --dry-run`.

## 8. Deploying updates

```bash
php artisan down --retry=60
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan queue:restart
php artisan up
```

## 9. Backups

- **Database:** take a nightly `mysqldump --single-transaction designslane | gzip > designslane-$(date +%F).sql.gz` and keep copies off the server (for example S3 or Backblaze) for at least 30 days.
- **Files:** back up `storage/app`, which holds brief uploads and media, and the `.env` file. Store the `.env` file securely, because it contains secrets.
- Test a restore at least once before launch.

## 10. Launch checklist

- [ ] All items in `docs/PENDING.md` resolved
- [ ] `APP_DEBUG=false`, `APP_ENV=production`, `SITE_INDEXABLE=true` (live domain only)
- [ ] Test email sent and received for the contact form and the logo brief
- [ ] Buy Now opens the CRM checkout with the right package
- [ ] `/sitemap.xml` submitted in Google Search Console
- [ ] Old domain URLs (`*.php`) return 301 to the new pages
- [ ] Queue worker running (`supervisorctl status`) and cron installed
- [ ] Backups scheduled and one restore tested
