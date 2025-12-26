# Installation Guide

## System Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- mod_rewrite enabled (for Apache)

## Installation Steps

### 1. Download and Setup
1. Download/clone the project files
2. Place files in your web server directory (htdocs, www, public_html, etc.)

### 2. Database Setup
1. Create a new MySQL database named `ecommerce_db`
2. Import the database schema:
   ```sql
   mysql -u username -p ecommerce_db < database.sql
   ```
3. Or use phpMyAdmin to import the `database.sql` file

### 3. Configuration
1. Edit `config/database.php` and update database credentials:
   ```php
   private $host = 'localhost';        // Your database host
   private $db_name = 'ecommerce_db';  // Your database name
   private $username = 'root';         // Your database username
   private $password = '';             // Your database password
   ```

### 4. File Permissions
Create uploads directory and set permissions:
```bash
mkdir uploads
mkdir uploads/products
chmod 755 uploads
chmod 755 uploads/products
```

### 5. Web Server Configuration

#### Apache
- Ensure mod_rewrite is enabled
- The `.htaccess` file is already included

#### Nginx
Add this to your server block:
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

### 6. Test Installation
1. Visit your website URL
2. You should see the homepage with sample products

## Default Login Credentials

### Admin Panel
- URL: `yoursite.com/admin`
- Email: `admin@ecommerce.com`
- Password: `password`

### Customer Account
- Email: `john@example.com`
- Password: `password`

## Folder Structure
```
ecommerce/
├── assets/
│   └── js/
│       ├── main.js
│       └── admin.js
├── config/
│   └── database.php
├── controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── CartController.php
│   ├── HomeController.php
│   └── ProductController.php
├── core/
│   ├── Controller.php
│   ├── Model.php
│   └── Router.php
├── models/
│   ├── Admin.php
│   ├── Category.php
│   ├── Order.php
│   ├── Product.php
│   └── User.php
├── uploads/
│   └── products/
├── views/
│   ├── admin/
│   │   ├── auth/
│   │   └── dashboard.php
│   ├── customer/
│   │   ├── auth/
│   │   ├── cart/
│   │   ├── products/
│   │   └── home.php
│   ├── errors/
│   │   └── 404.php
│   └── layouts/
│       ├── admin.php
│       └── customer.php
├── .htaccess
├── database.sql
├── index.php
├── INSTALLATION.md
└── README.md
```

## Security Notes
1. Change default admin password immediately
2. Update database credentials
3. Ensure uploads directory is properly secured
4. Keep PHP and MySQL updated
5. Use HTTPS in production

## Troubleshooting

### Common Issues
1. **404 errors**: Check mod_rewrite is enabled and .htaccess is working
2. **Database connection**: Verify credentials in config/database.php
3. **Permission errors**: Check file/folder permissions
4. **Missing styles**: Ensure Bootstrap CDN is accessible

### Error Logs
Check your web server error logs for detailed error information.

## Next Steps
1. Customize the design and branding
2. Add more product categories
3. Configure payment gateway
4. Set up email notifications
5. Add more admin features as needed