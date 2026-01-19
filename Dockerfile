FROM php:8.4-cli

# Системные зависимости + расширения PHP (zip + pdo_mysql часто нужны Laravel)
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev \
  && docker-php-ext-install zip pdo pdo_mysql \
  && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# 1) Сначала только composer-файлы
COPY composer.json composer.lock ./

# 2) Ставим зависимости БЕЗ скриптов (чтобы не требовался artisan)
RUN composer install \
  --no-dev --prefer-dist --no-interaction --no-progress \
  --optimize-autoloader --no-scripts

# 3) Теперь копируем весь проект (включая artisan)
COPY . .

# Папки Laravel
RUN mkdir -p storage bootstrap/cache \
  && chmod -R 775 storage bootstrap/cache

# Render даёт переменную PORT, под неё и поднимаем сервер
CMD sh -c "php artisan package:discover --ansi || true; php -S 0.0.0.0:${PORT:-8080} -t public"
CMD mkdir -p /app/storage \
 && touch /app/storage/database.sqlite \
 && php artisan migrate --force \
 && php -S 0.0.0.0:${PORT} -t public