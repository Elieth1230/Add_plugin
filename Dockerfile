# Dockerfile para Railway
FROM php:8.4-fpm-alpine

# Instalar dependencias del sistema
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    nodejs \
    npm \
    sqlite

# Instalar extensiones PHP
RUN docker-php-ext-install pdo pdo_mysql pdo_sqlite gd xml

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Crear directorio de la aplicación
WORKDIR /var/www

# Copiar archivos de la aplicación
COPY . .

# Instalar dependencias PHP
RUN composer install --no-dev --optimize-autoloader

# Instalar dependencias Node.js y compilar assets
RUN npm install && npm run build

# Configurar permisos
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/storage \
    && chmod -R 755 /var/www/bootstrap/cache

# Crear base de datos SQLite
RUN touch /var/www/database/database.sqlite

# Exponer puerto
EXPOSE 8000

# Comando para iniciar la aplicación
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000