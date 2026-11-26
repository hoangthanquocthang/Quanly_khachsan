#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's dynamic PORT
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure upload directories exist and are writable by Apache
for dir in users rooms about carousel facilities cccd deposit_proofs refund_qr; do
  mkdir -p "/var/www/html/images/${dir}"
done
chown -R www-data:www-data /var/www/html/images

# Auto-import quanlykhachsan.sql on first boot if database is empty
php /usr/local/bin/init-db.php || true

exec apache2-foreground
