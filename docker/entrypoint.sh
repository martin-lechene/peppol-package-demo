#!/bin/sh
set -e
cd /var/www/app

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
touch database/database.sqlite

if [ ! -f .env ]; then
  cp .env.example .env
fi

php artisan key:generate --force
php artisan migrate --force
php artisan optimize:clear

chown -R www-data:www-data storage bootstrap/cache database/database.sqlite

exec "$@"
