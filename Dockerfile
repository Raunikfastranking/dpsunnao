FROM php:8.2-apache

# Enable mod_rewrite (clean URLs in .htaccess) and mod_headers (CORS headers)
RUN a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html/

# PHP writes API response caches here at runtime
RUN chown -R www-data:www-data /var/www/html/includes/cache

EXPOSE 80
