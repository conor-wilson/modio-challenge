#!/bin/bash
set -e

# Reset database, run fresh migrations and seed
echo "Resetting database and running fresh migrations..."
php artisan migrate:reset
php artisan migrate
php artisan passport:install
php artisan db:seed

echo "Migration and seeding complete!"
