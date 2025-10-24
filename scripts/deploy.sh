#!/bin/bash
# Production Optimization Script

echo "🚀 Optimizing for production..."

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Generate application key if not exists
php artisan key:generate --force

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed database
php artisan db:seed --force

echo "✅ Production optimization complete!"