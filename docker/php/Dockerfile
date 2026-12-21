FROM php:8.4-fpm

RUN apt-get update && \
    apt-get install -y --no-install-recommends libzip-dev unzip libpq-dev && \
    rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo_pgsql zip
COPY --from=composer/composer:latest-bin /composer /usr/bin/composer