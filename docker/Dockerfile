FROM php:8.2-apache

# Installation des dépendances
RUN apt-get update && \
    apt-get install -y libzip-dev && \
    docker-php-ext-install mysqli pdo pdo_mysql zip && \
    a2enmod rewrite

# Script de démarrage
COPY start.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/start.sh

CMD ["/usr/local/bin/start.sh"]