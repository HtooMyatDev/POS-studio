#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Bind Apache to the platform-assigned port (idempotent)
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/*.conf

# Normalize APP_KEY for Laravel's AES-256-CBC encrypter (Render generateValue omits base64: prefix)
if [ -n "${APP_KEY:-}" ]; then
    export APP_KEY="$(php -r '
        $k = getenv("APP_KEY");
        if (str_starts_with($k, "base64:") && strlen(base64_decode(substr($k, 7), true) ?: "") === 32) {
            echo $k;
        } elseif (strlen($k) === 32) {
            echo $k;
        } elseif (strlen(base64_decode($k, true) ?: "") === 32) {
            echo "base64:" . $k;
        } else {
            echo "base64:" . base64_encode(hash("sha256", $k, true));
        }
    ')"
fi

# Ensure SQLite file exists when using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$DB_PATH")"
    touch "$DB_PATH"
    chown www-data:www-data "$DB_PATH"
fi

# Run migrations (and optional idempotent seeder)
php artisan migrate --force --no-interaction

if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

# Cache config, routes, and views for production performance
php artisan optimize

# Ensure Apache (www-data) owns generated caches, compiled views, and logs
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

exec apache2-foreground
