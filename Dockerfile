FROM php:8.4-cli AS base
WORKDIR /app
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql && rm -rf /var/lib/apt/lists/*

FROM base AS dependencies
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends unzip
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --no-progress

FROM base
COPY --from=dependencies /app/vendor vendor
COPY . .
RUN mkdir -p bootstrap/cache storage/logs storage/framework/views \
    && chown -R www-data:www-data bootstrap/cache storage
USER www-data
EXPOSE 8000
CMD ["sh", "docker/start.sh"]
