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

# Instalar Nginx, Supervisor, SQLite y utilidades del sistema
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    git \
    unzip \
    sqlite \
    sqlite-dev \
    && docker-php-ext-install \
    pdo_sqlite \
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
RUN mkdir -p database storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

# Entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/app/database/database.sqlite

EXPOSE 80 10000

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["supervisord", "-c", "/etc/supervisord.conf"]
