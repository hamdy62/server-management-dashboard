FROM php:8.2-apache

# Install PDO MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Enable mod_rewrite (not strictly required, but handy)
RUN a2enmod rewrite

# Intentionally lab-grade: no hardening, no disable_functions, no open_basedir.
# This container is meant to be exploitable for training purposes.

WORKDIR /var/www/html
