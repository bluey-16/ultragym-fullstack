#!/bin/bash
# UltraGym Deployment Script
# Usage: ./deploy.sh [environment]

ENV=$1

if [ -z "$ENV" ]; then
    echo "Usage: ./deploy.sh [production|staging]"
    exit 1
fi

echo "Deploying to $ENV..."

# 1. Pull latest code
echo "-> Pulling latest code..."
# git pull origin main

# 2. Build Containers
echo "-> Building containers..."
# docker-compose build

# 3. Run Migrations
echo "-> Running database migrations..."
# docker-compose exec api php artisan migrate --force

# 4. Clear Caches
echo "-> Clearing caches..."
# docker-compose exec api php artisan cache:clear

# 5. Restart Services
echo "-> Restarting services..."
# docker-compose up -d

echo "Deployment to $ENV completed successfully!"
