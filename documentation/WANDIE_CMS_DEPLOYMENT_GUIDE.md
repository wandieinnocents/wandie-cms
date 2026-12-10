# Wandie CMS — Deployment Guide

Production deployment of the multi-tenant platform on a Linux VPS (Ubuntu with Nginx, PHP-FPM and MySQL). Forge or Ploi work the same way; the commands below are what they need to run.

---

## 1. Infrastructure requirements

| Item | Requirement |
|---|---|
| PHP | 8.1+ (8.3 recommended) with `pdo_mysql`, `mbstring`, `gd`, `intl`, `zip`, `bcmath` |
| MySQL | 8.0+. The app's DB user **must be allowed to `CREATE` and `DROP` databases**, because each tenant gets one |
| Web server | Nginx with **one site for all hosts**: central domain, `*.wandiecms.com`, and any custom domains |
| DNS | `wandiecms.com` A → server. **Wildcard** `*.wandiecms.com` A → server |
| SSL | Wildcard certificate for `*.wandiecms.com` (DNS-01 challenge), plus certificates for custom domains (on-demand TLS, e.g. Caddy, or per-domain certbot) |
| Process manager | Supervisor (or systemd) for the queue worker |
| Cron | Laravel scheduler every minute |
| Cache (recommended) | Redis, so `CacheTenancyBootstrapper` can be enabled (roadmap phase 2) |

### MySQL user
```sql
CREATE USER 'wandie'@'localhost' IDENTIFIED BY '<strong password>';
-- central DB + every tenant DB share the wandie_cms_ prefix
GRANT ALL PRIVILEGES ON `wandie\_cms\_%`.* TO 'wandie'@'localhost';
FLUSH PRIVILEGES;
```
The prefix grant means the app can only create and drop databases named `wandie_cms_*`. Other databases on the server stay out of reach.

### Nginx (outline)
```nginx
server {
    listen 443 ssl http2;
    server_name wandiecms.com *.wandiecms.com;      # + custom domains, or a default_server catch-all
    root /var/www/wandiecms/current/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/wandiecms.com/fullchain.pem;   # wildcard cert
    ssl_certificate_key /etc/letsencrypt/live/wandiecms.com/privkey.pem;

    client_max_body_size 50M;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
    location ~ /\.(?!well-known) { deny all; }
}
```
Laravel works out the tenant from the `Host` header. If the server sits behind a proxy or load balancer, configure `TrustProxies` so that the host and HTTPS are detected correctly.

## 2. Environment (`.env`)

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://wandiecms.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=wandie_cms_central
DB_USERNAME=wandie
DB_PASSWORD=...

TENANT_DB_PREFIX=wandie_cms_
CENTRAL_DOMAINS=wandiecms.com,www.wandiecms.com

SESSION_DOMAIN=                 # MUST be empty, otherwise logins leak across tenants
SESSION_SECURE_COOKIE=true

QUEUE_CONNECTION=database       # stored centrally (config/queue.php → connection: central)
CACHE_DRIVER=file               # switch to redis in phase 2

# Platform admins are NOT configured here: edit database/seeders/PlatformAdminSeeder.php

JWT_SECRET=...                  # only while the legacy JWT endpoints exist
```

## 3. First install

```bash
git clone <repo> /var/www/wandiecms/current && cd /var/www/wandiecms/current
composer install --no-dev --optimize-autoloader
cp .env.example .env && php artisan key:generate      # then edit .env (section 2)
npm ci && npm run build

php artisan migrate --force                           # central schema
php artisan db:seed --class=CentralSeeder --force     # countries + platform admins (PlatformAdminSeeder; save the printed password)

php artisan storage:link
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Then log in at `https://wandiecms.com/login` and create the first tenant under **Tenants → New tenant**, or with `php artisan tenants:create`.

Permissions: `storage/` and `bootstrap/cache/` must be writable by the PHP-FPM user. Tenant storage folders (`storage/tenant<id>/`) are created on demand.

## 4. Every deploy

```bash
cd /var/www/wandiecms/current
php artisan down --render="errors::503"      # optional, for risky migrations

git pull --ff-only
composer install --no-dev --optimize-autoloader      # never `composer update` on the server
npm ci && npm run build

php artisan migrate --force          # 1. central
php artisan tenants:migrate          # 2. every tenant (uses --force from config/tenancy.php)

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart            # workers pick up new code

php artisan up
```
Order matters: central migrations first, because tenant code may depend on new central tables.

With many tenants, `tenants:migrate` takes a while (≈1 minute per **new** tenant on the full schema; seconds per tenant for incremental migrations). Run it before `up`, or make migrations backwards-compatible and run it after.

> The existing `deploy.sh` and `.github/workflows/ci.yml` are **out of date**: they point at another app's path and run `composer update`. Replace them with the sequence above (roadmap phase 6).

## 5. Queue worker (Supervisor)

```ini
[program:wandiecms-worker]
command=php /var/www/wandiecms/current/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
numprocs=2
autostart=true
autorestart=true
stopwaitsecs=3600
redirect_stderr=true
stdout_logfile=/var/www/wandiecms/current/storage/logs/worker.log
```
One worker pool serves **all** tenants. Every job carries its tenant id, and `QueueTenancyBootstrapper` restores that tenant before running it.

## 6. Scheduler

```cron
* * * * * www-data cd /var/www/wandiecms/current && php artisan schedule:run >> /dev/null 2>&1
```
A scheduled task that must run for every tenant has to loop over them explicitly:
```php
$schedule->command('tenants:run my:command')->daily();
```

## 7. Custom domains

1. The client points `www.client.com` (CNAME or A record) at the server.
2. Attach the domain: in the console when creating the tenant, or via `$tenant->domains()->create(['domain' => 'www.client.com'])`.
3. Issue a certificate for it. With Caddy on-demand TLS, restrict issuance to domains that exist in the central `domains` table.

## 8. Backups

| What | How |
|---|---|
| Central DB | `mysqldump wandie_cms_central` (tenants, domains, platform users, geography) |
| Tenant DBs | loop over `SHOW DATABASES LIKE 'wandie\_cms\_%'` and dump each |
| Files | `public/uploads/` and `storage/tenant*/` |

Restore a single tenant by restoring its own database. Nothing else is affected.

## 9. Importing an existing single-site installation

See [Conversion Roadmap → Migrating an existing client deployment](WANDIE_CMS_CONVERSION_ROADMAP.md#migrating-an-existing-client-deployment). In short:

```bash
php artisan tenants:import-legacy acme acme_old_db acme.wandiecms.com www.acme.com --name="Acme" --with-geography
php artisan tenants:migrate --tenants=acme
# copy storage/app/* of the old install → storage/tenantacme/app/
```
The legacy database keeps its name. Deleting the tenant later does **not** drop it.

## 10. Troubleshooting

| Symptom | Likely cause |
|---|---|
| Every tenant URL returns 404 | The domain isn't in `domains`, or `CENTRAL_DOMAINS` contains the tenant host |
| Logged in on one tenant and also logged in on another | `SESSION_DOMAIN` is set; clear it and rotate `APP_KEY` sessions |
| `Access denied ... CREATE DATABASE` while creating a tenant | The DB user lacks the `wandie\_cms\_%` grant |
| Queued jobs never run | No worker, or the worker started before a deploy (`queue:restart`) |
| "There is no role named Super Admin" | A tenant was created with a non-`web` default guard; provision through `TenantProvisioner` |
| Theme CSS/JS 404 on tenant sites | Someone enabled `asset_helper_tenancy`; keep it `false` |
