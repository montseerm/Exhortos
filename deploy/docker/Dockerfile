# Usa una imagen oficial de PHP con Apache
FROM php:8.4-apache AS base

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
    bcmath \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Habilita el módulo de reescritura de Apache
RUN a2enmod rewrite

# Configuración personalizada de Apache para aumentar el timeout
RUN echo "Timeout 120" > /etc/apache2/conf-available/custom-timeout.conf \
    && a2enconf custom-timeout

# Configuración personalizada de PHP
RUN echo "upload_max_filesize = 5G" > /usr/local/etc/php/conf.d/custom.ini \
    && echo "post_max_size = 5G" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "memory_limit = -1" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "max_input_time = -1" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "default_socket_timeout = 120" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "error_reporting = E_ALL & ~E_WARNING & ~E_DEPRECATED" >> /usr/local/etc/php/conf.d/custom.ini \
    && echo "display_errors = Off" >> /usr/local/etc/php/conf.d/custom.ini

# Actualizando el puerto de Apache
RUN sed -i 's/Listen 80/Listen 8080/g' /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/g' /etc/apache2/sites-available/000-default.conf

# Establece el directorio de trabajo
WORKDIR /var/www/html

# Copia el código fuente al contenedor
COPY . .

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
#RUN composer install
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist


# ====== FASE DE COMPILACIÓN DE FRONTEND =======
FROM node:20 AS build

# Establece el directorio de trabajo
WORKDIR /app

# Copia solo los archivos necesarios para npm
COPY package.json package-lock.json ./

# Instala las dependencias sin crear un entorno de desarrollo
RUN npm install

# Copia el código fuente del frontend
COPY resources resources
COPY vite.config.js vite.config.js
COPY tailwind.config.js tailwind.config.js
COPY postcss.config.js postcss.config.js

# Compila los assets
RUN npm run build

# ====== FASE FINAL =======
FROM base AS final

# Copia los archivos compilados desde la fase de build
COPY --from=build /app/public /var/www/html/public

# Copia la carpeta build dentro de public
COPY --from=build /app/public/build /var/www/html/public/build

# Cambia permisos de almacenamiento y cache
RUN chown -R www-data:www-data /var/www/html/
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expone el puerto 8080
EXPOSE 8080

# Usa un usuario sin privilegios
USER www-data
