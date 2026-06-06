#!/bin/sh
set -e

cd /var/www/html

# 1. Ensure an .env file exists (it is intentionally not baked into the image).
if [ ! -f .env ]; then
    echo "[entrypoint] Creating .env from .env.example"
    cp .env.example .env
fi

# 2. Generate the application key if one is not set yet.
if ! grep -qE '^APP_KEY=base64:' .env; then
    echo "[entrypoint] Generating APP_KEY"
    php artisan key:generate --force
fi

# 3. Wait for the MySQL service to accept connections before migrating.
echo "[entrypoint] Waiting for database at ${DB_HOST}:${DB_PORT} ..."
until php -r '
    try {
        new PDO(
            "mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT"),
            getenv("DB_USERNAME"),
            getenv("DB_PASSWORD")
        );
        exit(0);
    } catch (Throwable $e) {
        exit(1);
    }
'; do
    echo "[entrypoint] Database not ready yet, retrying in 2s ..."
    sleep 2
done
echo "[entrypoint] Database is ready."

# 4. Run migrations and seed the demo data (idempotent seeder).
php artisan migrate --force --seed

# 5. Make sure no stale cached config/routes/views are used at runtime.
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo "[entrypoint] Starting Apache ..."
exec apache2-foreground
