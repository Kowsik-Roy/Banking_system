#!/bin/sh
set -eu

mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
if [ ! -f .env ]; then
    cp .env.example .env
fi
touch "${DB_DATABASE:-database/database.sqlite}"

if [ -z "${APP_KEY:-}" ]; then
    php artisan key:generate --force --no-interaction
fi

php artisan migrate --force --no-interaction
php artisan storage:link --force 2>/dev/null || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"