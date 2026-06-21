# Bodhira — Production Deployment Runbook

This is the step-by-step to get Bodhira from a clean Linux server to production.

## 1. Server requirements

| Component | Minimum | Recommended |
|---|---|---|
| OS | Ubuntu 22.04 LTS | Ubuntu 24.04 LTS |
| PHP | 8.3 | 8.4 |
| MySQL | 8.0 | 8.4 |
| Web server | Apache 2.4 (with `mod_rewrite`) or Nginx 1.24 | Nginx + PHP-FPM |
| Memory | 2 GB | 4 GB |
| Disk | 20 GB | 50 GB + S3 for uploads |
| TLS | Let's Encrypt via certbot | |
| Redis (optional) | 7+ | for sessions/cache/queue at scale |

PHP extensions required: `bcmath ctype curl dom fileinfo intl json mbstring openssl pdo pdo_mysql tokenizer xml zip`.

## 2. First-time setup

```bash
# 1. Clone the repo
git clone <your-repo-url> /var/www/bodhira
cd /var/www/bodhira

# 2. Install Composer dependencies (no dev)
composer install --no-dev --optimize-autoloader

# 3. Configure environment
cp .env.example .env
# Edit .env — set APP_KEY (next step), DB creds, mail, gateway keys, etc.
php artisan key:generate

# 4. Set permissions (web user must own storage + bootstrap/cache)
chown -R www-data:www-data storage bootstrap/cache public_html/storage
chmod -R 775 storage bootstrap/cache

# 5. Database
mysql -uroot -p
> CREATE DATABASE bodhira CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
> CREATE USER 'bodhira_app'@'localhost' IDENTIFIED BY '<strong-password>';
> GRANT ALL ON bodhira.* TO 'bodhira_app'@'localhost';
> FLUSH PRIVILEGES; EXIT;

php artisan migrate --force
# Do NOT run db:seed in production unless you want demo data.

# 6. Storage symlink (uploads → public_html/storage)
php artisan storage:link

# 7. Cache config + routes + views
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 3. Web server config

**Webroot is `public_html/`** (not the default `public/`).

### Nginx (recommended)

```nginx
server {
    listen 443 ssl http2;
    server_name your-domain.com;

    ssl_certificate     /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;

    root /var/www/bodhira/public_html;
    index index.php;

    client_max_body_size 220M;  # video uploads

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* { deny all; }
    location ~* \.(?:env|log|sql)$ { deny all; }
}

# HTTP -> HTTPS redirect
server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$host$request_uri;
}
```

### Apache

`public_html/.htaccess` is already in the repo and handles routing.

Make sure:
- `mod_rewrite` is enabled
- `AllowOverride All` is set in your `<Directory /var/www/bodhira/public_html>` block
- `php_value upload_max_filesize 220M` and `php_value post_max_size 220M`

## 4. Queue worker (supervisord)

```ini
# /etc/supervisor/conf.d/bodhira-worker.conf
[program:bodhira-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/bodhira/artisan queue:work --sleep=1 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/bodhira-worker.log
stopwaitsecs=3600
```

Then:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start bodhira-worker:*
```

## 5. Cron (scheduled tasks)

```cron
* * * * * cd /var/www/bodhira && php artisan schedule:run >> /dev/null 2>&1
```

## 6. Backups

Nightly DB dump + offsite copy:

```bash
# /etc/cron.daily/bodhira-backup
#!/bin/bash
DATE=$(date +%F)
mysqldump --single-transaction --routines --triggers bodhira | gzip > /var/backups/bodhira-$DATE.sql.gz
aws s3 cp /var/backups/bodhira-$DATE.sql.gz s3://your-backup-bucket/bodhira/
find /var/backups -name 'bodhira-*.sql.gz' -mtime +7 -delete
```

## 7. Pre-launch checklist

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] `APP_KEY` regenerated
- [ ] HTTPS enforced, HSTS header present (`/health` returns it)
- [ ] `.env` outside webroot or chmod 600, owned by www-data
- [ ] Storage permissions correct
- [ ] DB user is a least-privilege account (not root)
- [ ] Webhook secrets set (`RAZORPAY_WEBHOOK_SECRET`, `STRIPE_WEBHOOK_SECRET`)
- [ ] Razorpay/Stripe webhook URLs registered in their dashboards
- [ ] Mail transport tested (`php artisan tinker` → `Mail::raw('test', fn($m) => $m->to('you@example.com'));`)
- [ ] Anthropic API key set if you want live AI
- [ ] `php artisan config:cache route:cache view:cache` run
- [ ] Queue worker running (`supervisorctl status`)
- [ ] Cron running (`crontab -l`)
- [ ] Backups configured
- [ ] Uptime monitoring pointed at `https://your-domain.com/health`
- [ ] Sentry/error monitoring DSN configured (when ready)
- [ ] Custom 404 / 500 / 503 pages render correctly
- [ ] Privacy/Terms/Refund links live in footer
- [ ] Cookie banner shows on first visit

## 8. Zero-downtime deploys

```bash
cd /var/www/bodhira
php artisan down --retry=10
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo supervisorctl restart bodhira-worker:*
php artisan up
```

For true zero-downtime, use the `deployer/deployer` PHP deployment tool with symlink-based atomic deploys.

## 9. Smoke tests after deploy

```bash
curl https://your-domain.com/health
curl -I https://your-domain.com/
# Should see HSTS, X-Frame-Options, CSP headers
```

## 10. Operational runbook

- **Maintenance mode:** `php artisan down --secret="..."` lets you access `/...secret-path` while others see a 503.
- **Clear all caches:** `php artisan optimize:clear`
- **Tail logs:** `tail -f storage/logs/laravel.log`
- **DB shell:** `php artisan db`
- **Reset a user's password manually:** `php artisan tinker` → `User::find($id)->update(['password' => bcrypt('new-password')])`

## 11. Known caveats

- `php artisan serve` does NOT work with this `public_html/` setup. Use `php -S 127.0.0.1:8000` from inside `public_html/` for local dev, or Apache/Nginx for production.
- Tailwind is loaded via CDN in admin/super shells for fast iteration. For best performance, compile with `npm run build` (`vite.config.js` already wired).
- Stripe / Razorpay are billed in paise (1 INR = 100 paise). The `Payment.amount` accessor converts.

## 12. Support

Code questions: open an issue.
Production incidents: page on-call via your alerting tool.
