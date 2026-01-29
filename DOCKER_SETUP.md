# Docker Setup for Laravel Hotel Menu Project

## Prerequisites

### Install Docker Desktop for Windows
1. Download Docker Desktop from: https://www.docker.com/products/docker-desktop/
2. Install Docker Desktop
3. Restart your computer
4. Start Docker Desktop
5. Verify installation by running: `docker --version`

## Docker Files Created

### 1. `Dockerfile` (Basic)
- Uses PHP 8.4-cli
- Installs PostgreSQL extensions
- Runs on port 8080

### 2. `Dockerfile.production` (Optimized)
- Production-ready with optimizations
- Caches Laravel config, routes, and views
- Runs as non-root user for security

### 3. `docker-compose.yml`
- Easy container management
- Environment variables configured
- Volume mounting for storage

### 4. `.dockerignore`
- Excludes unnecessary files from build context
- Reduces image size and build time

## Building and Running

### Option 1: Using Docker directly
```bash
# Build the image
docker build -t laravel-hotel-menu .

# Run the container
docker run -p 8080:8080 laravel-hotel-menu
```

### Option 2: Using Docker Compose (Recommended)
```bash
# Build and run
docker-compose up --build

# Run in background
docker-compose up -d
```

### Option 3: Using the batch file (Windows)
```bash
# Double-click docker-build.bat or run:
docker-build.bat
```

## Accessing Your Application

Once running, your application will be available at:
- **Public Menu**: http://localhost:8080
- **Admin Panel**: http://localhost:8080/admin/login
- **Admin Credentials**: Username: `admin`, Password: `password123`

## Environment Configuration

The Docker setup uses the following key configurations:
- **Database**: PostgreSQL on Supabase (already configured)
- **Port**: 8080 (mapped to host)
- **Environment**: Production mode
- **Debug**: Disabled for security

## Troubleshooting

### Common Issues:

1. **Port 8080 already in use**
   ```bash
   # Use a different port
   docker run -p 8081:8080 laravel-hotel-menu
   ```

2. **Database connection issues**
   - Ensure your Supabase credentials are correct
   - Check if your IP is whitelisted in Supabase

3. **Permission issues**
   ```bash
   # On Linux/Mac, fix permissions
   sudo chown -R $USER:$USER storage bootstrap/cache
   ```

## Production Deployment

For production deployment, use `Dockerfile.production`:
```bash
docker build -f Dockerfile.production -t laravel-hotel-menu:prod .
docker run -p 80:8080 laravel-hotel-menu:prod
```

## Docker Commands Reference

```bash
# View running containers
docker ps

# Stop container
docker stop <container_id>

# View logs
docker logs <container_id>

# Remove container
docker rm <container_id>

# Remove image
docker rmi laravel-hotel-menu
```

## Next Steps

1. Install Docker Desktop
2. Run `docker-build.bat` to build the image
3. Access your application at http://localhost:8080
4. Your nested categories and PostgreSQL database are ready to use!