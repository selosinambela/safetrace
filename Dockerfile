FROM node:22-bookworm-slim AS assets
WORKDIR /build
COPY package.json build-assets.cjs ./
COPY resources ./resources
RUN npm install --no-audit --no-fund && npm run build
FROM php:8.4-cli-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev libcurl4-openssl-dev libzip-dev libpng-dev unzip git && docker-php-ext-install pdo_mysql mbstring dom curl zip gd && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY php-local.ini /usr/local/etc/php/conf.d/safetrace.ini
WORKDIR /app
COPY . .
COPY --from=assets /build/public/assets ./public/assets
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader && chmod +x docker-start.sh
EXPOSE 8000
CMD ["sh","docker-start.sh"]
