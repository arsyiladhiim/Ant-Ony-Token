# Gunakan PHP + Apache
FROM php:8.2-apache

# Copy source code ke dalam container
COPY src/ /var/www/html/

# Enable mod_rewrite
RUN a2enmod rewrite

# Atur permission
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80
