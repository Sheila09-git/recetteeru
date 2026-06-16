FROM php:8.3-apache

COPY . /var/www/html/

RUN a2enmod ssl

RUN a2ensite default-ssl  

COPY recetteeru.pem /etc/ssl/certs/recetteeru.pem

COPY recetteeru-key.pem /etc/ssl/private/recetteeru-key.pem    

COPY apache-ssl.conf /etc/apache2/sites-available/default-ssl.conf