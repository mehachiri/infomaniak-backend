#!/usr/bin/env bash

# Install composer dependencies
echo "Installing composer dependencies..."
docker run --rm --volume "$PWD":/app composer install --ignore-platform-reqs

# Copy .env before starting Sail so that APP_PORT is honored
echo "Create .env"
cp .env.example .env

# Start Laravel Sail
echo "Starting Laravel Sail"
./vendor/bin/sail up -d

# Generate application key
echo "Generate application key"
./vendor/bin/sail artisan key:generate

# Create SQLite database file
echo "Create SQLite database file"
touch ./database/database.sqlite

# Determine the application URL from the configured port
APP_PORT=$(grep '^APP_PORT=' .env | cut -d '=' -f2- | tr -d '"' || true)
APP_PORT=${APP_PORT:-80}
if [ "$APP_PORT" = "80" ]; then
    APP_URL="http://localhost"
else
    APP_URL="http://localhost:${APP_PORT}"
fi

echo "=========================================================="
echo "| Your are good to go !                                  |"
echo "| Application lives at: ${APP_URL}              |"
echo "| Fake API lives at   : http://localhost:3000/api/movies |"
echo "=========================================================="
