#!/bin/bash

# E-Commerce Application Docker Startup Script

echo "🚀 Starting E-Commerce Application..."

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker first."
    exit 1
fi

# Check if Docker Compose is available
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create uploads directory if it doesn't exist
mkdir -p uploads/products

# Set proper permissions for uploads directory
chmod -R 777 uploads

echo "📦 Building and starting containers..."

# Build and start containers
docker-compose up -d --build

echo "⏳ Waiting for services to be ready..."

# Wait for database to be ready
echo "Waiting for database..."
until docker-compose exec -T db mysqladmin ping -h"localhost" --silent; do
    echo -n "."
    sleep 2
done

echo ""
echo "✅ Database is ready!"

# Wait for web server to be ready
echo "Waiting for web server..."
until curl -s http://localhost:8080 > /dev/null; do
    echo -n "."
    sleep 2
done

echo ""
echo "🎉 Application is ready!"
echo ""
echo "📱 Access your application:"
echo "   Website: http://localhost:8080"
echo "   Admin Panel: http://localhost:8080/admin"
echo "   phpMyAdmin: http://localhost:8081"
echo ""
echo "🔑 Default Admin Credentials:"
echo "   Email: admin@ecommerce.com"
echo "   Password: password"
echo ""
echo "📊 View logs: docker-compose logs -f"
echo "🛑 Stop application: docker-compose down"
echo ""