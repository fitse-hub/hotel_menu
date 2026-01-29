# Deployment Guide

## PHP Version Compatibility

This project is now compatible with **PHP 8.2+** and has been tested with the deployment environment.

## Pre-Deployment Checklist

### 1. Environment Configuration
Ensure your `.env` file has the correct database credentials for production:

```env
DB_CONNECTION=pgsql
DB_HOST=aws-1-eu-west-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.hngmakxwopenklvvzbax
DB_PASSWORD=WKBasGwRsU2hzM9b
```

### 2. Dependencies Installation
The project now uses PHP 8.2 compatible dependencies:
- PHPUnit 11.x (compatible with PHP 8.2)
- Symfony components compatible with PHP 8.2
- Removed Pest testing framework (replaced with PHPUnit)

### 3. Database Setup
Run these commands after deployment:

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 4. File Permissions
Ensure these directories are writable:
- `storage/`
- `bootstrap/cache/`

## Docker Deployment

### Dockerfile Requirements
Your Dockerfile now includes all necessary PHP extensions:
- **GD Extension**: For image processing (intervention/image)
- **PostgreSQL Extension**: For database connectivity
- **ZIP Extension**: For Composer operations

### Build and Run
```bash
# Build the Docker image
docker build -t your-app-name .

# Run the container
docker run -p 8080:8080 your-app-name
```

### Docker Compose (Optional)
Create a `docker-compose.yml` for easier management:
```yaml
version: '3.8'
services:
  app:
    build: .
    ports:
      - "8080:8080"
    environment:
      - APP_ENV=production
      - DB_CONNECTION=pgsql
      - DB_HOST=aws-1-eu-west-1.pooler.supabase.com
      - DB_PORT=5432
      - DB_DATABASE=postgres
      - DB_USERNAME=postgres.hngmakxwopenklvvzbax
      - DB_PASSWORD=WKBasGwRsU2hzM9b
```

## Deployment Commands

### For Docker/Container Deployment:
```bash
# Install dependencies (now compatible with PHP 8.2)
composer install --optimize-autoloader --no-dev --no-scripts --no-interaction

# Run Laravel setup
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

### For Traditional Server Deployment:
```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Set permissions
chmod -R 755 storage bootstrap/cache
```

## Features Included

### ✅ Nested Categories System
- Main categories with subcategories
- Hierarchical menu display
- Admin management interface

### ✅ Database Structure
- PostgreSQL with Supabase
- Complete migration system
- Seeded with sample data

### ✅ Admin Panel
- Login: `admin` / `password123`
- Category management
- Food item management
- Nested category support

## Troubleshooting

### If you get PHP version errors:
The project is now configured for PHP 8.2+. If you still get version errors, ensure your deployment environment has PHP 8.2 or higher.

### If database connection fails:
1. Verify Supabase credentials in `.env`
2. Check if PostgreSQL extension is installed: `php -m | grep pdo_pgsql`
3. Test connection: `php artisan tinker --execute="DB::connection()->getPdo();"`

### If migrations fail:
1. Check database permissions
2. Ensure database exists
3. Run: `php artisan migrate:fresh --force` (⚠️ This will delete all data)

## Production Optimizations

### 1. Enable OPcache
Add to your PHP configuration:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

### 2. Environment Settings
```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```

### 3. Web Server Configuration
- Point document root to `public/` directory
- Enable gzip compression
- Set up SSL certificate
- Configure proper headers

## Success Indicators

After successful deployment, you should be able to:
1. ✅ Access the public menu at your domain
2. ✅ Login to admin panel at `/admin/login`
3. ✅ See nested categories in both public and admin views
4. ✅ Create/edit categories with parent-child relationships
5. ✅ Manage food items within categories

Your Laravel application with nested categories is now ready for production deployment! 🚀