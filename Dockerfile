FROM php:8.3-apache

# pdo_sqlite, sqlite3, fileinfo, session are already compiled into the official image.
RUN a2enmod rewrite headers \
 && sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html>\n    AllowOverride All\n    Options -Indexes +FollowSymLinks\n</Directory>\nSetEnvIf X-Forwarded-Proto https HTTPS=on\nServerName localhost\n' > /etc/apache2/conf-available/app.conf \
 && a2enconf app

WORKDIR /var/www/html
COPY . /var/www/html/
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh \
 && rm -rf /var/www/html/uploads/blogs \
 && chown -R www-data:www-data /var/www/html

# Database + uploaded images live on the Fly volume mounted at /persist.
ENV SQLITE_PATH=/persist/data/site.sqlite
EXPOSE 8080
ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
