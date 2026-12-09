
# Étape 1 : compiler les fichiers CSS et JavaScript
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY vite.config.js ./
COPY public ./public

RUN npm run build


# Étape 2 : préparer Laravel avec PHP et NGINX
FROM serversideup/php:8.5-fpm-nginx

USER root

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

# Récupérer les fichiers compilés par Vite
COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build

# Installer uniquement les dépendances nécessaires en production
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache vendor

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV NGINX_HTTP_PORT=10000

EXPOSE 10000

USER www-data
