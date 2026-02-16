#!/bin/bash

# Pramod Kitchen - Production Deployment Script

echo "🚀 Starting Production Deployment..."

# 1. Pull latest code
echo "📥 Pulling latest code..."
git pull origin main

# 2. Install dependencies
echo "📦 Installing PHP dependencies..."
composer install --optimize-autoloader --no-dev

echo "📦 Installing Node dependencies..."
npm ci --production

# 3. Build assets
echo "🔨 Building assets..."
npm run build

# 4. Clear caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# 5. Optimize for production
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 6. Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# 7. Seed database
echo "🌱 Seeding database..."
php artisan db:seed --class=AdminSeeder --force

# 8. Set permissions
echo "🔐 Setting file permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# 9. Restart services
echo "🔄 Restarting services..."
sudo systemctl reload nginx
sudo systemctl reload php8.2-fpm
sudo systemctl restart redis-server

echo "✅ Deployment completed successfully!"
echo "🌐 Your application is now live!"
