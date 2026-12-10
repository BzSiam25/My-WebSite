#!/bin/bash
set -e

echo "Starting Render Production Deployment..."

# Ensure storage & cache directory structure exists with correct permissions
mkdir -p storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chmod -R 777 storage bootstrap/cache || true

# Laravel cannot boot without an application key; generate one if the host did not provide it
if [ -z "${APP_KEY}" ]; then
    echo "APP_KEY not set - generating a temporary key (set APP_KEY in Render to keep it stable)..."
    export APP_KEY="$(php artisan key:generate --show --no-ansi)"
fi

# SQLite database file is not committed to git; create it on a fresh server
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    [ -f "$DB_FILE" ] || touch "$DB_FILE"
fi

# Run database migrations in production
echo "Running Database Migrations..."
php artisan migrate --force

# Seed portfolio content only when the database has no projects yet (never creates admin accounts)
PROJECT_COUNT="$(php artisan tinker --execute='echo \App\Models\Project::withTrashed()->count();' 2>/dev/null | tail -n 1)"
if [ "$PROJECT_COUNT" = "0" ]; then
    echo "Empty database detected - seeding portfolio content..."
    php artisan db:seed --class=OriginalPortfolioSeeder --force
fi

# Create public storage symlink if missing
echo "Creating Storage Link..."
php artisan storage:link || true

# Clear and optimize application caches for production
echo "Optimizing Laravel Caches for Production..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Determine PORT (Render sets $PORT dynamically, default to 10000)
PORT="${PORT:-10000}"
echo "Server listening on 0.0.0.0:${PORT}..."

# Start Laravel application server on Render PORT
exec php artisan serve --host=0.0.0.0 --port="${PORT}"
