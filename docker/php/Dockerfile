FROM php:8.3-fpm-alpine

ARG UID=1000
ARG GID=1000

RUN apk add --no-cache \
        bash git curl zip unzip icu-dev oniguruma-dev libxml2-dev libpng-dev \
        libzip-dev freetype-dev libjpeg-turbo-dev autoconf gcc g++ make \
        mysql-client nodejs npm su-exec shadow tzdata \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql mbstring exif pcntl bcmath gd intl zip opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && cp /usr/share/zoneinfo/Asia/Jakarta /etc/localtime \
    && echo "Asia/Jakarta" > /etc/timezone

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN addgroup -g ${GID} -S app 2>/dev/null || true \
    && adduser -u ${UID} -S app -G app 2>/dev/null || true

WORKDIR /var/www

EXPOSE 9000

CMD ["php-fpm"]
