#!/bin/sh
set -e

mkdir -p /var/www/html/public/uploads /var/www/html/storage/logs
chown -R www-data:www-data /var/www/html/public/uploads /var/www/html/storage/logs
chmod -R 775 /var/www/html/public/uploads /var/www/html/storage/logs

exec apache2-foreground