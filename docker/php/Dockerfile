# 12062026 Latest PHP-FPM on alpine; override with --build-arg PHP_VERSION=8.6 once phpredis supports it.
ARG PHP_VERSION=8.5
FROM php:${PHP_VERSION}-fpm-alpine

# 12062026 Prebuilt extension installer: handles build deps and cleanup, so the image stays small.
COPY --from=ghcr.io/mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions zip intl pdo_mysql exif gd bcmath sockets redis amqp opcache \
    && apk add --no-cache git unzip supervisor

# 12062026 Composer comes from the official image.
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/zz-app.ini

# 12062026 Bind-mounted repo has a different owner; let git/composer trust it.
RUN git config --system --add safe.directory '*'
# 12062026 The container itself runs as the host uid (see docker-compose user:), so the pool needs no user/group.
RUN sed -i '/^user = /d;/^group = /d' /usr/local/etc/php-fpm.d/www.conf
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /app
EXPOSE 9000
CMD ["php-fpm"]
