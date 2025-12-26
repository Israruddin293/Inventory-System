# E-Commerce Application - Docker Setup

This guide will help you run the PHP E-Commerce application using Docker containers.

## Prerequisites

- Docker installed on your system
- Docker Compose installed
- At least 2GB of free RAM
- Ports 8080, 8081, and 3306 available

## Quick Start

1. **Clone/Download the application** (if not already done)

2. **Build and start the containers:**
   ```bash
   docker-compose up -d --build
   ```

3. **Wait for initialization** (first run takes 2-3 minutes)
   ```bash
   docker-compose logs -f web
   ```

4. **Access the application:**
   - **Website**: http://localhost:8080
   - **Admin Panel**: http://localhost:8080/admin
   - **phpMyAdmin**: http://localhost:8081

## Default Credentials

### Admin Login
- **Email**: admin@ecommerce.com
- **Password**: password

### Database Access (phpMyAdmin)
- **Server**: db
- **Username**: root
- **Password**: root_password

## Container Services

| Service | Container Name | Port | Description |
|---------|---------------|------|-------------|
| web | ecommerce_web | 8080 | PHP Apache Web Server |
| db | ecommerce_db | 3306 | MySQL Database |
| phpmyadmin | ecommerce_phpmyadmin | 8081 | Database Management |

## Useful Commands

### Start containers
```bash
docker-compose up -d
```

### Stop containers
```bash
docker-compose down
```

### View logs
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f web
docker-compose logs -f db
```

### Restart a service
```bash
docker-compose restart web
```

### Access container shell
```bash
# Web container
docker exec -it ecommerce_web bash

# Database container
docker exec -it ecommerce_db mysql -u root -p
```

### Rebuild containers
```bash
docker-compose down
docker-compose up -d --build
```

## File Structure

```
├── docker/
│   ├── apache/
│   │   └── 000-default.conf     # Apache configuration
│   ├── init/
│   │   └── 01-create-admin.sql  # Sample data
│   ├── php/
│   │   └── php.ini              # PHP configuration
│   └── entrypoint.sh            # Container startup script
├── config/
│   └── database.docker.php      # Docker database config
├── .htaccess.docker             # Docker-optimized .htaccess
├── Dockerfile                   # Web container definition
├── docker-compose.yml           # Multi-container setup
└── .dockerignore               # Docker ignore file
```

## Environment Variables

The following environment variables are configured in docker-compose.yml:

| Variable | Default Value | Description |
|----------|---------------|-------------|
| DB_HOST | db | Database host |
| DB_NAME | ecommerce_db | Database name |
| DB_USER | ecommerce_user | Database user |
| DB_PASS | ecommerce_pass | Database password |

## Data Persistence

- **Database data**: Stored in Docker volume `db_data`
- **Uploaded files**: Mapped to `./uploads` directory
- **Application code**: Mapped to container for development

## Troubleshooting

### Container won't start
```bash
# Check container status
docker-compose ps

# Check logs for errors
docker-compose logs web
docker-compose logs db
```

### Database connection issues
```bash
# Verify database is running
docker-compose exec db mysql -u root -p -e "SHOW DATABASES;"

# Check database connectivity from web container
docker-compose exec web php -r "
$pdo = new PDO('mysql:host=db;dbname=ecommerce_db', 'ecommerce_user', 'ecommerce_pass');
echo 'Database connected successfully!';
"
```

### Permission issues
```bash
# Fix file permissions
docker-compose exec web chown -R www-data:www-data /var/www/html
docker-compose exec web chmod -R 755 /var/www/html
docker-compose exec web chmod -R 777 /var/www/html/uploads
```

### Reset everything
```bash
# Stop and remove containers, networks, and volumes
docker-compose down -v

# Remove images
docker-compose down --rmi all

# Start fresh
docker-compose up -d --build
```

## Production Deployment

For production deployment:

1. **Update environment variables** in docker-compose.yml
2. **Set secure passwords** for database
3. **Configure SSL/HTTPS** 
4. **Set up proper backup** for database volume
5. **Configure monitoring** and logging
6. **Update PHP settings** in docker/php/php.ini (disable debug mode)

## Development Mode

For development with live code changes:

```bash
# Use volume mapping for live editing
docker-compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

## Support

If you encounter issues:

1. Check the logs: `docker-compose logs -f`
2. Verify all containers are running: `docker-compose ps`
3. Check port availability: `netstat -tulpn | grep :8080`
4. Restart containers: `docker-compose restart`

## Sample Data

The application comes with:
- 1 Admin user
- 4 Product categories
- 6 Sample products

You can modify the sample data in `docker/init/01-create-admin.sql`.