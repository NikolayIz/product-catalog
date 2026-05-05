FROM php:8.5-fpm

COPY --from=composer:2.9.7 /usr/bin/composer /usr/bin/composer

RUN docker-php-ext-install pdo pdo_mysql \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*
