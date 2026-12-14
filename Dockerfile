FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite

WORKDIR /var/www/html
COPY index.php health.php routes.php ./
COPY src/ ./src/
COPY public/ ./public/

RUN mkdir -p /var/www/html/public/assets/uploads \
    && chown -R www-data:www-data /var/www/html/public/assets/uploads

EXPOSE 80
