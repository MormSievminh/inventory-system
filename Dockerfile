FROM php:8.4-apache

# ដំឡើង Tools និង PHP Extensions ដែល Laravel ត្រូវការ
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd pdo_mysql

# បើក Apache Rewrite Module
RUN a2enmod rewrite

# កំណត់ទីតាំង Document Root ទៅកាន់ Folder public របស់ Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# ចម្លងកូដទាំងមូលចូលក្នុង Container
COPY . /var/www/html/

# ដំឡើង Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ដំឡើង Laravel Dependencies
RUN composer install --no-dev --optimize-autoloader

# ផ្តល់សិទ្ធិ Permissions ទៅឱ្យ Laravel Storage & Cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# រត់ Migration ដោយស្វ័យប្រវត្តិ រួចបញ្ជាឱ្យ Apache ដំណើរការ
CMD php artisan migrate --force && apache2-foreground