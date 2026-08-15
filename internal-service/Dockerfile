FROM php:8.2-apache
RUN a2enmod rewrite ssl

RUN openssl req -x509 -nodes -days 365 \
    -newkey rsa:2048 \
    -keyout /etc/ssl/private/apache-selfsigned.key \
    -out /etc/ssl/certs/apache-selfsigned.crt \
    -subj "/C=EG/ST=Dakahlia/L=Mansoura/O=Lab/CN=internal-service"

RUN echo "Listen 443" >> /etc/apache2/ports.conf
COPY 000-default-ssl.conf /etc/apache2/sites-available/000-default-ssl.conf
RUN a2ensite 000-default-ssl

COPY . /var/www/html/

EXPOSE 80 443