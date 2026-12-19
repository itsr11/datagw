# Stage 1: Build Vite assets (100% self-hosted fonts & CSS/JS)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY public ./public
COPY vite.config.js ./
RUN npm run build

# Stage 2: FrankenPHP + PHP 8.4 + GD/FreeType + PyMuPDF
FROM dunglas/frankenphp:1-php8.4-bookworm
WORKDIR /app

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libpq-dev libfreetype6-dev libjpeg62-turbo-dev libpng-dev \
    python3 python3-pip fonts-dejavu-core \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_pgsql opcache \
    && pip3 install --no-cache-dir --break-system-packages pymupdf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize \
    && mkdir -p storage/app/private/vault storage/app/private/tmp storage/framework/cache storage/framework/sessions storage/framework/views \
    && chown -R www-data:www-data storage bootstrap/cache

ENV SERVER_NAME=:8000
EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
