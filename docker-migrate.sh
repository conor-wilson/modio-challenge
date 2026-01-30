#!/bin/bash
set -e

# Wait for database to be ready
echo "Waiting for database connection..."
until php artisan db:show > /dev/null 2>&1; do
    echo "Database not ready, waiting..."
    sleep 2
done

echo "Database is ready!"

# Reset database, run fresh migrations and seed
echo "Resetting database and running fresh migrations..."
php artisan migrate:reset
php artisan migrate
php artisan db:seed

echo "Migration and seeding complete!"
