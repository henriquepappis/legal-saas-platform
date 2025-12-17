FROM php:8.4-cli-alpine

WORKDIR /var/www

RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    postgresql-dev \
    sqlite \
    sqlite-dev \
    unzip \
    zip \
  && docker-php-ext-install -j$(nproc) intl pdo pdo_sqlite zip \
  && docker-php-ext-install -j$(nproc) pdo_pgsql

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --no-interaction --no-progress --prefer-dist

EXPOSE 8000

RUN chmod +x docker/entrypoint.sh

ENTRYPOINT ["./docker/entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
