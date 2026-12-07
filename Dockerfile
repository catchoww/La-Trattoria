# Image de la démo en ligne (Render, offre gratuite).
# La base SQLite de départ est construite ici à partir des fixtures,
# docker/entrypoint.sh la recopie et la complète à chaque démarrage.

FROM php:8.4-apache AS base

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev libzip-dev unzip \
    && docker-php-ext-install intl opcache zip \
    && rm -rf /var/lib/apt/lists/* \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# les fixtures ne sont disponibles qu'avec les dépendances de dev
FROM base AS demo-db

ENV APP_ENV=dev DATABASE_URL="sqlite:///%kernel.project_dir%/var/demo.db"
COPY . .
RUN composer install --no-interaction --no-progress \
    && php bin/console doctrine:schema:create --no-interaction \
    && php bin/console doctrine:fixtures:load --no-interaction

FROM base

ENV APP_ENV=prod \
    APP_DEBUG=0 \
    APP_DEMO=1 \
    PORT=10000 \
    DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"

COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress \
    && php bin/console asset-map:compile \
    && chown -R www-data:www-data var

COPY --from=demo-db /var/www/html/var/demo.db /srv/demo.db
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/demo-entrypoint

# Render choisit le port avec la variable PORT
RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
    && chmod +x /usr/local/bin/demo-entrypoint

CMD ["demo-entrypoint"]
