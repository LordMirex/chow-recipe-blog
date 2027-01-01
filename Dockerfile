FROM php:8.3-apache-bookworm

ENV DB_NAME=blog \
    DB_USER=portfolio \
    PORT=10000

RUN apt-get update \
    && apt-get install -y --no-install-recommends mariadb-server mariadb-client \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j"$(nproc)" mysqli \
    && rm -rf /var/lib/mysql/* \
    && mariadb-install-db --user=mysql --datadir=/var/lib/mysql \
    && mkdir -p /run/mysqld \
    && chown mysql:mysql /run/mysqld \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && sed -ri \
         -e 's/^StartServers.*/StartServers 2/' \
         -e 's/^MinSpareServers.*/MinSpareServers 1/' \
         -e 's/^MaxSpareServers.*/MaxSpareServers 3/' \
         -e 's/^MaxRequestWorkers.*/MaxRequestWorkers 10/' \
         -e 's/^MaxConnectionsPerChild.*/MaxConnectionsPerChild 1000/' \
         /etc/apache2/mods-available/mpm_prefork.conf

COPY docker/mariadb.cnf /etc/mysql/mariadb.conf.d/99-render.cnf
COPY docker/php.ini /usr/local/etc/php/conf.d/99-render.ini
COPY docker/entrypoint.sh /usr/local/bin/render-entrypoint
RUN chmod +x /usr/local/bin/render-entrypoint

COPY blog/ /var/www/html/
COPY blog.sql /usr/local/share/seed.sql

RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000
ENTRYPOINT ["/usr/local/bin/render-entrypoint"]
CMD ["apache2-foreground"]
