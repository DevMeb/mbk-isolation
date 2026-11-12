# Image de production MBK ISOLATION (modèle : site lum).
# Toutes les images sont figées sur une version précise.

# ── Stage 1 : Build des assets Vite ──
FROM node:22.23.4-alpine AS vite_builder
WORKDIR /app
COPY package*.json vite.config.* ./
COPY resources ./resources
COPY public ./public
RUN npm ci && npm run build

# ── Stage 2 : Base PHP-FPM (Laravel) ──
FROM php:8.4.27-fpm-alpine AS base
# PHP2Shell (CVE-2026-109618 / CVE-2026-109619) : le build échoue sous 8.4.27
RUN php -r 'exit(version_compare(PHP_VERSION, "8.4.27", ">=") ? 0 : 1);'
RUN apk add --no-cache git curl zip unzip libpng-dev libjpeg-turbo-dev freetype-dev icu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql bcmath opcache gd intl pcntl
COPY --from=composer:2.11.1 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# ── Stage 3 : Image PHP-FPM de production (services app et queue) ──
FROM base AS production
RUN echo "expose_php = Off" > /usr/local/etc/php/conf.d/security.ini
COPY . .
COPY --from=vite_builder /app/public/build ./public/build
# Bundle SSR aussi dans l'image PHP : Inertia vérifie sa présence avant d'appeler le service ssr
COPY --from=vite_builder /app/bootstrap/ssr ./bootstrap/ssr
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ── Stage 4 : Nginx (sert les assets statiques, relaie le PHP au FPM) ──
FROM nginx:1.30.5-alpine AS nginx
RUN mkdir -p /var/www/html/public
COPY docker/nginx/default.prod.conf /etc/nginx/conf.d/default.conf
COPY --from=production /var/www/html/public /var/www/html/public

# ── Stage 5 : Rendu serveur (SSR) : Node seul, avec le bundle autonome (aucun node_modules) ──
FROM node:22.23.4-alpine AS ssr
WORKDIR /app
COPY --from=vite_builder /app/bootstrap/ssr ./bootstrap/ssr
USER node
EXPOSE 13714
CMD ["node", "bootstrap/ssr/ssr.js"]
