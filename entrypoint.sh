#!/bin/sh
set -e

echo "Starting deployment setup..."

# Cache config, route, view
php artisan config:clear
php artisan cache:clear

# Run database migrations and safely seed empty initial tables
echo "Running migrations..."
php artisan migrate --force --isolated

echo "Ensuring initial village data exists..."
php artisan app:seed-if-empty --no-interaction || true

# Optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Link storage
php artisan storage:link || true

echo "Starting Nginx & PHP-FPM on port ${PORT:-80}..."
exec /usr/bin/supervisord -n -c /etc/supervisor/conf.d/supervisord.conf
