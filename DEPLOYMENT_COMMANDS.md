# 🚀 Quick Deployment Commands for Sokobasket

## Prerequisites Check
```bash
# Check PHP version (must be 8.2+)
php --version

# Check Node.js version (must be 16+)
node --version

# Check Composer
composer --version

# Check if we're in the project directory
ls -la | grep -E "(composer\.json|package\.json)"
```

## 1. Clone and Setup Project
```bash
# Clone the deployment branch
git clone -b deployment https://github.com/Laxmikant2002/sokobasket.git
cd sokobasket

# Set proper permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 775 storage bootstrap/cache
```

## 2. Environment Setup
```bash
# Copy production environment file
cp .env.production .env

# Edit .env with your domain and other settings
nano .env

# Generate new application key
php artisan key:generate
```

## 3. Install Dependencies
```bash
# Install PHP dependencies (production mode)
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install
```

## 4. Database Setup
```bash
# Run migrations and seeders
php artisan migrate --seed

# Create storage symlink
php artisan storage:link
```

## 5. Build Assets
```bash
# Build production assets
npm run production
```

## 6. Optimize for Production
```bash
# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize Composer
composer dump-autoload --optimize
```

## 7. Set Final Permissions
```bash
# Set proper file permissions
sudo chown -R www-data:www-data .
sudo chmod -R 755 .
sudo chmod -R 775 storage bootstrap/cache
sudo chmod 600 .env
```

## 8. Test Deployment
```bash
# Test Laravel installation
php artisan --version

# Test database connection
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database connected successfully';"

# Check storage permissions
ls -la storage/
ls -la bootstrap/cache/
```

## 9. Web Server Setup (Apache)
```bash
# Create Apache virtual host
sudo nano /etc/apache2/sites-available/sokobasket.conf

# Add this content:
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/sokobasket/public

    <Directory /var/www/sokobasket/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sokobasket_error.log
    CustomLog ${APACHE_LOG_DIR}/sokobasket_access.log combined
</VirtualHost>

# Enable site
sudo a2ensite sokobasket.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

## 10. SSL Setup (Let's Encrypt)
```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-apache

# Get SSL certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

## 11. Post-Deployment Tasks
```bash
# Visit your site and login to admin
# URL: https://yourdomain.com/admin
# Email: admin@example.com
# Password: 123456

# Change default admin password immediately
# Configure payment gateways
# Set up email settings
# Configure site settings
```

## 🔧 Troubleshooting Commands

```bash
# Clear all Laravel caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Check Laravel logs
tail -f storage/logs/laravel.log

# Check web server logs
sudo tail -f /var/log/apache2/error.log

# Test PHP-FPM (if using)
sudo systemctl status php8.2-fpm

# Restart services
sudo systemctl restart apache2
sudo systemctl restart php8.2-fpm
```

## 📊 Monitoring Commands

```bash
# Check disk usage
df -h

# Check memory usage
free -h

# Check running processes
ps aux | grep -E "(apache|nginx|php)"

# Check database connection
php artisan tinker --execute="DB::select('SELECT 1'); echo 'DB OK';"
```

## 🔄 Update Deployment

```bash
# Pull latest changes
git pull origin deployment

# Install any new dependencies
composer install --no-dev --optimize-autoloader
npm install

# Run migrations (if any)
php artisan migrate

# Rebuild assets
npm run production

# Clear and recache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart web server
sudo systemctl restart apache2
```

## 🚨 Emergency Commands

```bash
# Quick cache clear
php artisan optimize:clear

# Put site in maintenance mode
php artisan down

# Bring site back up
php artisan up

# Check application health
curl -I https://yourdomain.com
```</content>
<parameter name="filePath">c:\Users\laxmi\OneDrive\Documents\sokobasket\DEPLOYMENT_COMMANDS.md