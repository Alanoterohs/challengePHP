FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json ./

RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-scripts

COPY . .

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && touch .env \
    && composer dump-autoload --optimize --no-scripts

EXPOSE 8000

CMD ["sh", "-c", "until php -r 'new PDO(\"pgsql:host=db;port=5432;dbname=mini_blog\", \"mini_blog\", \"secret\");' >/dev/null 2>&1; do sleep 1; done && php artisan package:discover --ansi && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
