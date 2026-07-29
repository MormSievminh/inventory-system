FROM php:8.2-apache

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

# កំណត់សិទ្ធិ (Permissions) ដល់ Folder storage និង bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache