#!/bin/sh
set -e

# Ensure SQLite file exists with correct permissions
if [ ! -f /app/database/database.sqlite ]; then
    touch /app/database/database.sqlite
fi
chown -R www-data:www-data /app/database /app/storage /app/bootstrap/cache
chmod -R 775 /app/database /app/storage /app/bootstrap/cache

# Run database migrations and seeds
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

# Cache config, routes and views for maximum performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
