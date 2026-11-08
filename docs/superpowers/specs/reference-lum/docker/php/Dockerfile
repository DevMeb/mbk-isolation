# ── Stage 1 : Build des assets Vite ──
FROM node:22-alpine AS vite_builder
WORKDIR /app
COPY package*.json vite.config.* ./
COPY resources ./resources
COPY public ./public
RUN npm ci && npm run build

# ── Stage 2 : Base PHP-FPM (Laravel) ──
FROM php:8.4-fpm-alpine AS base
RUN apk add --no-cache git curl zip unzip libpng-dev libjpeg-turbo-dev freetype-dev icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql bcmath opcache gd intl
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# ── Stage 3 : Image PHP-FPM de production ──
FROM base AS production
RUN echo "expose_php = Off" > /usr/local/etc/php/conf.d/security.ini
COPY . .
COPY --from=vite_builder /app/public/build ./public/build
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ── Stage 4 : Nginx (sert les assets statiques, relaie le PHP au FPM) ──
FROM nginx:alpine AS nginx
RUN mkdir -p /var/www/html/public
COPY docker/nginx/default.prod.conf /etc/nginx/conf.d/default.conf
COPY --from=production /var/www/html/public /var/www/html/public
