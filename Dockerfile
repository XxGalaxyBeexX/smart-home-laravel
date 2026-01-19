# 1) Стадия: ставим зависимости composer (vendor)
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader

# 2) Стадия: запускаем PHP-сервер
FROM php:8.3-cli
WORKDIR /app

# Нужные библиотеки (Postgres + zip)
RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev unzip \
  && docker-php-ext-install pdo_pgsql zip \
  && rm -rf /var/lib/apt/lists/*

COPY --from=vendor /app/vendor /app/vendor
COPY . .

# Права на папки кэша/логов (Laravel любит ругаться без прав)
RUN chmod -R 775 storage bootstrap/cache || true

EXPOSE 10000

# Render даёт переменную PORT, на ней и слушаем
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t public"]
