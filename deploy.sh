#!/bin/sh
# Run on the server from /var/www/feedbackhat.vjbe.net. No sudo: my user is in the www-data group.
set -e
git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
touch database/database.sqlite
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
chgrp -R www-data storage bootstrap/cache database 2>/dev/null || true
chmod -R g+w storage bootstrap/cache database 2>/dev/null || true
