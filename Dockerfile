FROM php:8.2-apache

COPY . /var/www/html/rodrigoreyes10/

RUN docker-php-ext-install mysqli

EXPOSE 80

