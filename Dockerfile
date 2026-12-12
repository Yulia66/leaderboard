FROM php:8.2-apache
RUN docker-php-ext-install pdo pdo_mysql
COPY . /var/www/html/

# Заставляем Apache слушать порт, который дает Railway
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf
