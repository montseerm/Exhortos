# Usa una imagen oficial de PHP con Apache
FROM php:8.2-apache

# Establece el nuevo DocumentRoot
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Configura Apache para usar el nuevo DocumentRoot
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Instala las extensiones necesarias
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype-dev \
    libonig-dev \
    libzip-dev \
    libpq-dev \
    libsqlite3-dev \
    libcurl4-openssl-dev \
    libxml2-dev \
    unzip \
    autoconf \
    pkg-config \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    gd \
    mbstring \
    mysqli \
    pdo_mysql \
    pdo_sqlite \
    pgsql \
    soap \
    zip \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

# Habilita el módulo de reescritura de Apache
RUN a2enmod rewrite

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
# RUN composer install

# Establece el directorio de trabajo
WORKDIR /var/www/html

# Expone el puerto 80 para Apache
EXPOSE 80
