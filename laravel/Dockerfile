FROM php:8.2-apache AS runtime
WORKDIR /var/www/html
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\nAllowOverride All\n</Directory>\n' > /etc/apache2/conf-enabled/laravel.conf

FROM runtime AS dependencies
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY . .
RUN composer install --no-dev --no-interaction --optimize-autoloader --no-scripts

# Copy only application files and production dependencies.
FROM runtime
COPY --from=dependencies --chown=www-data:www-data /var/www/html .
RUN php artisan package:discover && php artisan l5-swagger:generate \
    && chown -R www-data:www-data storage bootstrap/cache
RUN sed -i 's/Listen 80/Listen 8000/' /etc/apache2/ports.conf \
    && sed -i 's/\*:80>/*:8000>/' /etc/apache2/sites-available/000-default.conf
EXPOSE 8000
CMD ["sh", "-c", "su -s /bin/sh www-data -c 'php artisan migrate --force' && exec apache2-foreground"]
