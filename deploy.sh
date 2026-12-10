#!/usr/bin/env bash
# Deploys Wandie CMS on the server. Run from the application directory, or set APP_DIR.
#   APP_DIR=/var/www/wandiecms bash deploy.sh
set -euo pipefail

cd "${APP_DIR:-$(dirname "$0")}"
echo "Deploying Wandie CMS in $(pwd) ..."

php artisan down --retry=15 || true
trap 'php artisan up' EXIT

git pull --ff-only origin "${BRANCH:-main}"
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# Central database, then every tenant database.
php artisan migrate --force
php artisan tenants:migrate --force

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Workers pick up the new code (webhooks, sign-up provisioning, backups).
php artisan queue:restart

echo "Deployed."
