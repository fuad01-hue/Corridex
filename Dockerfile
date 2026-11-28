FROM php:8.3-cli

# Install system dependencies, Node.js, npm, and CA certificates for TiDB Cloud SSL
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    libzip-dev \
    libonig-dev \
    unzip \
    git \
    nodejs \
    npm \
    && docker-php-ext-install pdo_mysql zip bcmath mbstring \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . .

# Install PHP & JS dependencies and build frontend assets
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist \
    && npm ci \
    && npm run build

# Ensure storage and cache directories are writable
RUN chmod -R 775 storage bootstrap/cache

# Configure entrypoint
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint.sh \
    && chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
