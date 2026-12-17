#!/bin/sh
set -e

mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

if [ -f /var/www/html/.env ]; then
    su -s /bin/sh www-data -c "php /var/www/html/artisan optimize:clear && php /var/www/html/artisan optimize"
else
    echo "WARNING: /var/www/html/.env not found. Mount your .env file before running in production." >&2
fi

exec "$@"
