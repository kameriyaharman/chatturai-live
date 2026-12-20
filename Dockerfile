# Railway preview: PHP 8.3 + Apache, same as the Linux hosting (mod_rewrite + .htaccess)
FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql \
 && a2dismod -f mpm_event mpm_worker || true \
 && a2enmod mpm_prefork rewrite headers \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
 && echo 'ServerName localhost' >> /etc/apache2/apache2.conf \
 && { echo 'upload_max_filesize=10M'; echo 'post_max_size=12M'; echo 'expose_php=Off'; } > /usr/local/etc/php/conf.d/site.ini
COPY . /var/www/html/
RUN mkdir -p /var/www/html/uploads && cp /var/www/html/uploads/.htaccess /opt/uploads.htaccess && chown -R www-data:www-data /var/www/html/uploads
# Railway gives the port in $PORT
CMD rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* \
 && sed -ri "s/Listen 80$/Listen ${PORT:-80}/" /etc/apache2/ports.conf \
 && sed -ri "s/:80>/:${PORT:-80}>/" /etc/apache2/sites-available/000-default.conf \
 && cp /opt/uploads.htaccess /var/www/html/uploads/.htaccess \
 && chown -R www-data:www-data /var/www/html/uploads \
 && apache2-foreground
