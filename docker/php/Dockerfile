FROM php:8.5-fpm

COPY --from=composer:2.9.7 /usr/bin/composer /usr/bin/composer

RUN apt-get update \
    && docker-php-ext-install pdo pdo_mysql \
    && apt-get install -y git zip libzip-dev \
    && docker-php-ext-install zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*
