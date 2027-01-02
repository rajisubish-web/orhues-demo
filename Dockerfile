FROM dunglas/frankenphp:1-php8.4-bookworm AS base

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip gd exif bcmath pdo_mysql

WORKDIR /app

FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        storage/app/livewire-tmp \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative --no-scripts \
    && php artisan package:discover --ansi

# DEMO DATA: bake a SQLite database from the project's own migrations + seeders into the image,
# so the demo needs no external database. (Resets whenever an instance is recycled.)
ENV APP_KEY=base64:HL4w5+JGz2fiEU9Y9nIHGrPhD/AW/j0wuEKkhZ9O5Gc= \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/app/database/demo.sqlite \
    ADMIN_EMAIL=admin@orhues.com \
    ADMIN_PASSWORD=OrhuesDemo#2026 \
    MAIL_MAILER=log \
    CACHE_STORE=array \
    SESSION_DRIVER=cookie \
    QUEUE_CONNECTION=sync
RUN touch database/demo.sqlite \
    && php artisan migrate --force --no-interaction \
    && php artisan db:seed --force --no-interaction \
    && mkdir -p public/storage \
    && cp -r storage/app/public/. public/storage/

FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN echo "auto_prepend_file=/app/docker-https.php" > "$PHP_INI_DIR/conf.d/zz-https.ini" \
    && setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    CACHE_STORE=array \
    SESSION_DRIVER=cookie \
    QUEUE_CONNECTION=sync \
    MAIL_MAILER=log \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/app/database/demo.sqlite \
    ADMIN_EMAIL=admin@orhues.com \
    ADMIN_PASSWORD=OrhuesDemo#2026 \
    APP_KEY=base64:HL4w5+JGz2fiEU9Y9nIHGrPhD/AW/j0wuEKkhZ9O5Gc=

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
