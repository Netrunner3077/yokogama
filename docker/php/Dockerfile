FROM composer:2 AS vendor

WORKDIR /app

COPY project-root/composer.json project-root/composer.lock ./

RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

FROM php:8.3-fpm-alpine

RUN docker-php-ext-install pdo pdo_mysql \
    && mkdir -p /var/lib/php/sessions \
    && chown -R www-data:www-data /var/lib/php/sessions

WORKDIR /var/www/html

COPY project-root/ /var/www/html/
COPY --from=vendor /app/vendor /var/www/html/vendor

RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000
