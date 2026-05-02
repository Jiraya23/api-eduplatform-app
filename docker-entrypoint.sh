#!/bin/sh
set -e

# Copy .env if missing
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Generate app key if not set
if grep -q "^APP_KEY=$" .env; then
    php artisan key:generate --force
fi

# Run migrations
php artisan migrate --force

# Seed the database
php artisan db:seed --force

exec "$@"
