# Use the official PHP image
FROM php:8.2-apache

# Install required PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli gd zip bcmath

# Set the working directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Build assets
RUN npm install && npm run production

# Expose port
EXPOSE 80

# Start the server
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=80"]