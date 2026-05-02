# ── Stage 1: PHP + Composer dependencies ─────────────────────────────────────
FROM php:8.3-cli-alpine AS deps

WORKDIR /app

RUN apk add --no-cache \
    git \
    zip \
    unzip \
    sqlite-dev \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    $PHPIZE_DEPS

RUN docker-php-ext-install \
    pdo \
    pdo_sqlite \
    mbstring \
    bcmath \
    pcntl \
    gd \
    xml

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# ── Stage 2: Node assets build ────────────────────────────────────────────────
FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm ci --ignore-scripts

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# ── Stage 3: Runtime ──────────────────────────────────────────────────────────
FROM php:8.3-cli-alpine AS runner

WORKDIR /app

RUN apk add --no-cache \
    sqlite-libs \
    libpng \
    oniguruma \
    libxml2

COPY --from=deps /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=deps /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/

COPY --from=deps /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
COPY . .

RUN mkdir -p storage/logs \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8000

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
