FROM php:8.3-apache

# pdo_sqlite, sqlite3, fileinfo and sessions are already built into the official image.
RUN a2enmod rewrite headers \
 && sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:8080>/' /etc/apache2/sites-available/000-default.conf \
 && printf '<Directory /var/www/html>\n    AllowOverride All\n    Options -Indexes +FollowSymLinks\n</Directory>\nSetEnvIf X-Forwarded-Proto https HTTPS=on\nServerName localhost\n' > /etc/apache2/conf-available/app.conf \
 && a2enconf app

# Startup script (embedded here so no extra file is needed).
COPY <<'ENTRYPOINT_SCRIPT' /usr/local/bin/start-app.sh
#!/bin/sh
set -e
PERSIST=/persist
mkdir -p "$PERSIST/data" "$PERSIST/uploads"

# Uploaded blog images live on the Fly volume so they survive deploys.
mkdir -p /var/www/html/uploads
# Block script execution inside uploads (recreated in case the folder was missing from the upload).
[ -f /var/www/html/uploads/.htaccess ] || printf 'Options -Indexes\n<FilesMatch "\\.(php[0-9]?|phtml|phar|cgi|pl|shtml)$">\nRequire all denied\n</FilesMatch>\n' > /var/www/html/uploads/.htaccess
rm -rf /var/www/html/uploads/blogs
ln -s "$PERSIST/uploads" /var/www/html/uploads/blogs

# First start only: create the database and admin account from Fly secrets.
if [ ! -s "$SQLITE_PATH" ]; then
  if [ -z "$ADMIN_PASS" ] || [ ${#ADMIN_PASS} -lt 12 ]; then
    echo "ERROR: run: fly secrets set ADMIN_USER=youradmin ADMIN_PASS=your-password-12-chars-or-more" >&2
    exit 1
  fi
  [ -f /var/www/html/tools/setup-local.php ] || { echo "ERROR: tools/setup-local.php is missing from the deployed project. Upload the full project folder." >&2; exit 1; }
  php /var/www/html/tools/setup-local.php "${ADMIN_USER:-admin}" "$ADMIN_PASS"
fi

chown -R www-data:www-data "$PERSIST"
exec docker-php-entrypoint "$@"
ENTRYPOINT_SCRIPT

WORKDIR /var/www/html
COPY . /var/www/html/

# Never ship a local database or uploads inside the image; fix Windows line endings in the script.
RUN sed -i 's/\r$//' /usr/local/bin/start-app.sh \
 && chmod +x /usr/local/bin/start-app.sh \
 && rm -rf /var/www/html/data/* /var/www/html/uploads/blogs \
 && mkdir -p /var/www/html/data \
 && chown -R www-data:www-data /var/www/html

# Database + uploaded images live on the Fly volume mounted at /persist.
ENV SQLITE_PATH=/persist/data/site.sqlite
EXPOSE 8080
ENTRYPOINT ["start-app.sh"]
CMD ["apache2-foreground"]
