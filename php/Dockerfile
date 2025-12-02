FROM php:8.2-fpm-alpine

# Install system dependencies
RUN apk update && apk add --no-cache \
    nginx \
    supervisor \
    curl \
    libpng-dev \
    libxml2-dev \
    zip \
    unzip \
    git

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli gd xml

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Create a non-root user
RUN addgroup -g 1000 -S www && \
    adduser -u 1000 -S www -G www

# Change ownership of our applications
RUN chown -R www:www /var/www

# Switch to non-root user
USER www

EXPOSE 9000
CMD ["php-fpm"]
