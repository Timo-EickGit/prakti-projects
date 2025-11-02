FROM php:8.1-apache

# Install dependencies
RUN docker-php-ext-install pdo pdo_mysql

# Copy application source
COPY ./src /var/www/html/

# Set the working directory
WORKDIR /var/www/html/public

# Expose port 80
EXPOSE 80

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set the document root
RUN echo 'DocumentRoot /var/www/html/public' >> /etc/apache2/sites-available/000-default.conf