FROM php:8.2-cli

# Install system deps and PHP extensions for Laravel (+ Redis for queue)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && pecl install redis \
    && docker-php-ext-enable redis

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy app (composer.json first for layer caching)
COPY composer.json composer.lock* ./

# Install deps without running scripts (scripts need full app)
RUN composer install --no-scripts --no-autoloader --prefer-dist

COPY . .

# Generate autoload and run Laravel discovery
RUN composer dump-autoload --optimize && composer run-script post-autoload-dump 2>/dev/null || true

# Default: run queue worker (overridden by docker-compose for app service)
CMD ["php", "artisan", "queue:work", "redis", "--sleep=3", "--tries=3"]
