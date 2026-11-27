#!/bin/sh
set -e

# Asegurar existencia de base de datos SQLite y directorios de almacenamiento
mkdir -p /app/database /app/storage/framework/sessions /app/storage/framework/views /app/storage/framework/cache /app/storage/logs /app/bootstrap/cache

if [ ! -f /app/database/database.sqlite ]; then
    touch /app/database/database.sqlite
fi

chown -R www-data:www-data /app/database /app/storage /app/bootstrap/cache
chmod -R 775 /app/database /app/storage /app/bootstrap/cache

# Adaptar puerto si Render define variable $PORT
if [ -n "$PORT" ]; then
    sed -i "s/listen 10000;/listen $PORT;/g" /etc/nginx/nginx.conf
fi

# Migraciones y seeders
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction

# Optimizar Laravel para producciÃ³n
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
