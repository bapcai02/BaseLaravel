#!/bin/bash
set -e

cd /var/www/html

git config --global --add safe.directory /var/www/html 2>/dev/null || true

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data \
    storage/logs bootstrap/cache

if [ -f composer.json ]; then
    composer install --no-interaction --prefer-dist
fi

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
