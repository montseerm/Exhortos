# Usa una imagen oficial de PHP con Apache
FROM php:8.2-apache

# Instala las extensiones necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    libpq-dev \
    libsqlite3-dev \
    libcurl4-openssl-dev \
    libxml2-dev \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
    gd \
    mbstring \
    mysqli \
    pdo_mysql \
    pdo_sqlite \
    pgsql \
    soap \
    sqlite3 \
    zip \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

# Habilita el módulo de reescritura de Apache
RUN a2enmod rewrite

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install

# Establece el directorio de trabajo
WORKDIR /var/www/html

# Expone el puerto 80 para Apache
EXPOSE 80
