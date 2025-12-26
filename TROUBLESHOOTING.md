# Troubleshooting Guide

## Getting 404 Error? Follow these steps:

### Step 1: Test Basic PHP
Visit: `yoursite.com/test.php`
- If this doesn't work, PHP is not configured properly

### Step 2: Test Debug Page
Visit: `yoursite.com/debug.php`
- This will show you exactly what's wrong

### Step 3: Test Simple Routing
Visit: `yoursite.com/simple.php`
- This bypasses .htaccess and tests basic functionality

## Common Issues & Solutions:

### 1. mod_rewrite Not Enabled
**Symptoms:** 404 on all pages except index.php
**Solution:**
- **Apache:** Enable mod_rewrite in httpd.conf
- **XAMPP:** Usually enabled by default
- **WAMP:** Enable in Apache modules
- **Linux:** `sudo a2enmod rewrite && sudo systemctl restart apache2`

### 2. .htaccess Not Working
**Symptoms:** 404 on clean URLs
**Solutions:**
- Check if .htaccess file exists in root directory
- Ensure AllowOverride is set to All in Apache config
- Try accessing: `yoursite.com/index.php` directly

### 3. Database Connection Issues
**Symptoms:** Blank page or database errors
**Solution:** Update `config/database.php`:
```php
private $host = 'localhost';        // Your DB host
private $db_name = 'ecommerce_db';  // Your DB name  
private $username = 'root';         // Your DB username
private $password = '';             // Your DB password
```

### 4. File Permissions
**Symptoms:** Permission denied errors
**Solution:**
```bash
chmod 755 -R /path/to/project
chmod 777 uploads/
```

### 5. PHP Version Issues
**Requirements:** PHP 7.4 or higher
**Check:** Visit `test.php` to see PHP version

## Alternative Access Methods:

### If Clean URLs Don't Work:
1. **Direct access:** `yoursite.com/index.php`
2. **Simple routing:** `yoursite.com/simple.php?page=home`
3. **Admin access:** `yoursite.com/simple.php?page=admin`

### Manual Database Setup:
1. Create database: `ecommerce_db`
2. Import: `database.sql`
3. Update config: `config/database.php`

## Testing Checklist:

- [ ] PHP working (`test.php`)
- [ ] Database connected (`debug.php`)
- [ ] Files exist (`debug.php`)
- [ ] mod_rewrite enabled
- [ ] .htaccess present
- [ ] Correct file permissions
- [ ] Database imported
- [ ] Config updated

## Quick Fixes:

### For XAMPP Users:
1. Place project in `htdocs/ecommerce/`
2. Visit: `http://localhost/ecommerce/`
3. Import database via phpMyAdmin

### For WAMP Users:
1. Place project in `www/ecommerce/`
2. Visit: `http://localhost/ecommerce/`
3. Enable mod_rewrite in WAMP menu

### For Live Server:
1. Upload all files to public_html/
2. Create database via cPanel
3. Import database.sql
4. Update config/database.php
5. Set folder permissions

## Still Having Issues?

1. Check error logs in your web server
2. Enable PHP error reporting (already done in updated index.php)
3. Use the debug.php file to identify specific issues
4. Test with simple.php for basic functionality

## Default Login Credentials:

**Admin:**
- URL: `/admin` or `/simple.php?page=admin`
- Email: admin@ecommerce.com
- Password: password

**Customer:**
- Email: john@example.com  
- Password: password