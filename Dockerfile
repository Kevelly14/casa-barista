
FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    && docker-php-ext-install pdo_mysql zip intl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Executa o PHP-FPM com o UID e GID dos arquivos do projeto
RUN usermod -u 1000 www-data \
    && groupmod -g 1000 www-data

WORKDIR /var/www
