FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libicu-dev libzip-dev zip \
    libjpeg-dev libpng-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install intl pdo pdo_mysql zip opcache gd

RUN mkdir -p /var/www/symfony/public/uploads \
    && chown -R www-data:www-data /var/www/symfony/public/uploads


COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/symfony
