FROM php:8.2-fpm

# Install MySQLi extension
RUN docker-php-ext-install mysqli

# Copy app files
COPY . /var/www/html
WORKDIR /var/www/html
