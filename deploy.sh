#!/bin/bash
echo "Deploying application ..."

# Enter the application directory
cd /home/wanrlnwf/businessmonitor.wanraninc.com/business_monitor

# Pull the latest changes from the repository
git pull origin main

# Install/update dependencies
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# Run database migrations
php artisan migrate --force

# Clear caches
php artisan optimize

echo "Application deployed!"
