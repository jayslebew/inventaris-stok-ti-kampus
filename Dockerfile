FROM php:8.4-apache

# Install dependensi sistem & ekstensi PHP yang dibutuhkan Laravel 12 + MySQL 8
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath intl \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Konfigurasi Apache DocumentRoot ke /var/www/html/public
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Salin Composer dari image resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin file composer terlebih dahulu agar layer cache Docker optimal
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --optimize-autoloader

# Salin seluruh source code aplikasi Laravel
COPY . .

# Selesaikan autoload & pastikan permission storage + bootstrap/cache tepat
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache/data \
                storage/framework/sessions \
                storage/framework/views \
                storage/logs \
                bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Salin entrypoint & bersihkan potensi CRLF (Windows -> Linux)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
