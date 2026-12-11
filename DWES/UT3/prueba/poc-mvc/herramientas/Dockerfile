FROM php:8.3-apache

RUN a2enmod rewrite

#COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf
#COPY . /var/www/html/

# 2. Modificar la configuración para permitir que .htaccess sobrescriba (AllowOverride All)
RUN sed -i 's|AllowOverride None|AllowOverride All|' /etc/apache2/apache2.conf
RUN mkdir -p /var/www/html/poc_mvc
