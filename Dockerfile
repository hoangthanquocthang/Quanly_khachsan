FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo_mysql \
    && a2enmod rewrite \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf

RUN { \
      echo "upload_max_filesize=10M"; \
      echo "post_max_size=12M"; \
      echo "display_errors=Off"; \
      echo "log_errors=On"; \
      echo "date.timezone=Asia/Ho_Chi_Minh"; \
    } > /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/html

COPY . /var/www/html/
COPY docker/init-db.php /usr/local/bin/init-db.php
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mv /var/www/html/quanlykhachsan.sql /usr/local/share/quanlykhachsan.sql \
    && rm -rf /var/www/html/docker /var/www/html/Dockerfile /var/www/html/.dockerignore

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
