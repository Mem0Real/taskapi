# Install php
FROM php:8.3-fpm-alpine

# Install sqlite
RUN apk update && apk add --no-cache sqlite sqlite-dev

# Install database extensions
RUN docker-php-ext-install pdo pdo_sqlite

# Set directory (this is where the site is going to be hosted from)
WORKDIR /var/www/html