#!/bin/bash

echo "Building Laravel Docker image..."

# Build the Docker image
docker build -t laravel-hotel-menu .

echo "Docker image built successfully!"
echo ""
echo "To run the container:"
echo "docker run -p 8080:8080 laravel-hotel-menu"
echo ""
echo "Or use docker-compose:"
echo "docker-compose up"
echo ""
echo "Your application will be available at: http://localhost:8080"