# syntax=docker/dockerfile:1

# Imagen de producción del portfolio (Laravel 13 + PHP 8.4 + FrankenPHP).
# No contiene .env ni secretos: la configuración se pasa al arrancar el contenedor.
#
#   docker build -t portfolio:local .
#   docker run --rm -p 127.0.0.1:8080:8080 --env-file .env portfolio:local

# Versiones fijadas (comprobadas en Docker Hub el 10/12/2026)
ARG FRANKENPHP_IMAGE=dunglas/frankenphp:1.14.1-php8.4-alpine
ARG COMPOSER_IMAGE=composer:2.11.3
ARG NODE_IMAGE=node:26.15.0-alpine3.25

# --- Composer (solo para copiar el binario) ---
FROM ${COMPOSER_IMAGE} AS composer

# --- Base: PHP + extensiones que usa la app en producción ---
FROM ${FRANKENPHP_IMAGE} AS base

RUN install-php-extensions pdo_mysql \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php/production.ini "$PHP_INI_DIR/conf.d/zz-production.ini"

WORKDIR /app

# --- Dependencias PHP sin las de desarrollo ---
FROM base AS vendor

COPY --from=composer /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist \
        --no-scripts --no-autoloader

COPY . .
RUN mkdir -p bootstrap/cache \
    && composer dump-autoload --no-dev --optimize --classmap-authoritative

# --- Assets con Vite ---
FROM ${NODE_IMAGE} AS assets

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# --- Imagen final ---
FROM base AS production

ARG APP_USER=portfolio

# Valores por defecto que no son secretos; el resto llega con --env-file
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SERVER_NAME=:8080 \
    XDG_CONFIG_HOME=/config \
    XDG_DATA_HOME=/data

RUN adduser -D -H -s /sbin/nologin "${APP_USER}" \
    # Sin capacidades extra: escucha en un puerto alto (8080)
    && setcap -r /usr/local/bin/frankenphp \
    && chown -R "${APP_USER}:${APP_USER}" /config/caddy /data/caddy

# El código queda propiedad de root (solo lectura para la app)
COPY --from=vendor /app /app
COPY --from=assets /app/public/build /app/public/build

# Solo storage y bootstrap/cache son escribibles por el usuario de la app
RUN mkdir -p storage/app/public storage/app/private \
        storage/framework/cache/data storage/framework/sessions \
        storage/framework/views storage/logs bootstrap/cache \
    && chown -R "${APP_USER}:${APP_USER}" storage bootstrap/cache

USER ${APP_USER}

EXPOSE 8080

HEALTHCHECK --interval=30s --timeout=5s --start-period=10s --retries=3 \
    CMD wget -q -O /dev/null http://127.0.0.1:8080/up || exit 1
