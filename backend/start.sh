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
