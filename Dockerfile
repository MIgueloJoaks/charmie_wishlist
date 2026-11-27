# Stage 1: Compilar assets frontend (Vite + Tailwind v4 + Alpine)
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# Stage 2: Runtime PHP 8.4-FPM + Nginx + Supervisor (Infalible en Render)
FROM php:8.4-fpm-alpine

WORKDIR /app

# Instalar Nginx, Supervisor, SQLite, PostgreSQL y utilidades del sistema
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    git \
    unzip \
    sqlite \
    sqlite-dev \
    postgresql-dev \
    && docker-php-ext-install \
    pdo_sqlite \
    pdo_pgsql \
    pgsql \
    bcmath \
    pcntl \
    opcache

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copiar configuraciones de Nginx y Supervisor
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisord.conf

# Copiar archivos del proyecto
COPY . .

# Copiar los assets compilados por Vite desde el Stage 1
COPY --from=frontend /app/public/build ./public/build

# Instalar dependencias de PHP en modo producción
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Permisos para storage y SQLite
RUN mkdir -p database storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Crear el entrypoint directamente dentro de Linux para evitar problemas de formato Windows (BOM/CRLF)
RUN printf '#!/bin/sh\n\
set -e\n\
mkdir -p /app/database /app/storage/framework/sessions /app/storage/framework/views /app/storage/framework/cache /app/storage/logs /app/bootstrap/cache\n\
if [ ! -f /app/database/database.sqlite ]; then\n\
    touch /app/database/database.sqlite\n\
fi\n\
chown -R www-data:www-data /app/database /app/storage /app/bootstrap/cache\n\
chmod -R 775 /app/database /app/storage /app/bootstrap/cache\n\
if [ -n "$PORT" ]; then\n\
    sed -i "s/listen 10000;/listen $PORT;/g" /etc/nginx/nginx.conf\n\
fi\n\
php artisan migrate --force --no-interaction\n\
php artisan db:seed --force --no-interaction\n\
php artisan config:cache\n\
php artisan route:cache\n\
php artisan view:cache\n\
exec "$@"\n' > /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/app/database/database.sqlite

EXPOSE 80 10000

ENTRYPOINT ["/bin/sh", "/usr/local/bin/docker-entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]
