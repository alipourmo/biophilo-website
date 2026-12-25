FROM php:8.3-cli

RUN docker-php-ext-install pdo_mysql

WORKDIR /var/www/html

COPY docker/php/dev.ini /usr/local/etc/php/conf.d/zz-biophilo-dev.ini

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "docker/router.php"]
