#!/bin/bash
set -e

# Wait for database to be ready
echo "Waiting for database to be ready..."
while ! mysqladmin ping -h"$DB_HOST" --silent; do
    sleep 1
done

echo "Database is ready!"

# Copy Docker-specific configuration if needed
if [ ! -f "/var/www/html/config/database.php" ]; then
    cp /var/www/html/config/database.docker.php /var/www/html/config/database.php
fi

# Copy Docker-specific .htaccess if needed
if [ ! -f "/var/www/html/.htaccess" ]; then
    cp /var/www/html/.htaccess.docker /var/www/html/.htaccess
fi

# Set proper permissions
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html
chmod -R 777 /var/www/html/uploads

# Start Apache
exec apache2-foreground