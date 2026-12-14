FROM php:8.2-fpm-alpine
RUN apk add --no-cache postgresql-dev && \
    docker-php-ext-install pgsql pdo_pgsql && \
    docker-php-ext-enable pgsql pdo_pgsql
RUN echo "date.timezone = Asia/Makassar" > /usr/local/etc/php/conf.d/timezone.ini && \
    echo "expose_php = Off" > /usr/local/etc/php/conf.d/security.ini
WORKDIR /var/www/html