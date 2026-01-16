# 🚀 Sokobasket Production Deployment Guide

## 📋 Prerequisites

### Server Requirements
- **PHP**: 8.2 or higher
- **Web Server**: Apache/Nginx with mod_rewrite
- **Database**: TiDB Cloud (already configured)
- **Node.js**: 16+ (for building assets)
- **Composer**: Latest version
- **SSL Certificate**: Required for production

### Recommended Server Specifications
- **RAM**: 2GB minimum, 4GB recommended
- **CPU**: 2 cores minimum
- **Storage**: 20GB minimum
- **OS**: Ubuntu 20.04+ / CentOS 8+ / Debian 11+

---

## 🛠️ Step-by-Step Deployment

### 1. Server Preparation

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y curl wget git unzip software-properties-common

# Install PHP 8.2 and extensions
sudo apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-intl php8.2-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js 18
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### 2. Application Deployment

```bash
# Clone the deployment branch
cd /var/www
sudo git clone -b deployment https://github.com/Laxmikant2002/sokobasket.git
cd sokobasket

# Set proper permissions
sudo chown -R www-data:www-data /var/www/sokobasket
sudo chmod -R 755 /var/www/sokobasket
sudo chmod -R 775 /var/www/sokobasket/storage
sudo chmod -R 775 /var/www/sokobasket/bootstrap/cache
```

### 3. Environment Configuration

```bash
# Copy production environment file
cp .env.production .env

# Edit .env with your domain and other settings
sudo nano .env

# Generate new application key
php artisan key:generate
```

### 4. Install Dependencies & Setup

```bash
# Install PHP dependencies (production mode)
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
npm install

# Run database migrations and seeders
php artisan migrate --seed

# Create storage symlink
php artisan storage:link

# Build production assets
npm run production

# Set proper permissions for assets
sudo chown -R www-data:www-data /var/www/sokobasket/public
sudo chmod -R 755 /var/www/sokobasket/public
```

### 5. Web Server Configuration

#### Apache Configuration
```bash
# Create Apache virtual host
sudo nano /etc/apache2/sites-available/sokobasket.conf
```

**Apache Virtual Host Configuration:**
```apache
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

<VirtualHost *:443>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/sokobasket/public

    SSLEngine on
    SSLCertificateFile /path/to/your/certificate.crt
    SSLCertificateKeyFile /path/to/your/private.key
    SSLCertificateChainFile /path/to/your/chain.crt

    <Directory /var/www/sokobasket/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/sokobasket_ssl_error.log
    CustomLog ${APACHE_LOG_DIR}/sokobasket_ssl_access.log combined
</VirtualHost>
```

```bash
# Enable site and SSL
sudo a2ensite sokobasket.conf
sudo a2enmod rewrite ssl
sudo systemctl restart apache2
```

### 6. SSL Certificate Setup

#### Using Let's Encrypt (Free)
```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-apache

# Get SSL certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
```

### 7. Production Optimization

```bash
# Clear and optimize Laravel caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize Composer autoloader
composer dump-autoload --optimize

# Set up cron job for Laravel scheduler
crontab -e
# Add this line:
* * * * * cd /var/www/sokobasket && php artisan schedule:run >> /dev/null 2>&1
```

### 8. Security Hardening

```bash
# Set proper file permissions
sudo find /var/www/sokobasket -type f -exec chmod 644 {} \;
sudo find /var/www/sokobasket -type d -exec chmod 755 {} \;
sudo chown -R www-data:www-data /var/www/sokobasket

# Secure .env file
sudo chmod 600 /var/www/sokobasket/.env

# Disable directory listing
# Add to .htaccess or nginx config:
# Options -Indexes

# Set up firewall
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 'Apache Full'
sudo ufw allow 'Nginx Full'
```

### 9. Testing Deployment

```bash
# Test application
curl -I https://yourdomain.com

# Check Laravel status
php artisan --version

# Test database connection
php artisan tinker
# Run: DB::connection()->getPdo(); exit;

# Check file permissions
ls -la /var/www/sokobasket/storage
ls -la /var/www/sokobasket/bootstrap/cache
```

### 11. Render Deployment (Alternative to VPS)

If you're using Render instead of a VPS:

1. **Create Render Web Service**
   - Connect your GitHub repository
   - Select the `deployment` branch
   - Set build command: `composer install --no-dev && npm install && npm run production`
   - Set start command: `php artisan serve --host=0.0.0.0 --port=$PORT`

2. **Configure Environment Variables**
   Add the TiDB Cloud variables listed above in Render dashboard

3. **Database Migration**
   After deployment, use Render's shell to run:
   ```bash
   php artisan migrate --seed
   ```

4. **SSL Certificate**
   Render provides automatic SSL certificates for all services

### 12. Migration Commands

After setting up the database connection:

```bash
# Run migrations to create tables
php artisan migrate

# Seed the database with sample data
php artisan db:seed

# Or do both at once
php artisan migrate --seed
```

**Important:** Always backup your database before running migrations in production!

---

## 🔧 Troubleshooting

### Common Issues

**500 Internal Server Error:**
```bash
# Check Laravel logs
tail -f /var/www/sokobasket/storage/logs/laravel.log

# Check web server logs
tail -f /var/log/apache2/error.log

# Clear Laravel caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

**Database Connection Error:**
```bash
# Test database connection
php artisan tinker
DB::connection()->getPdo();
```

**Permission Issues:**
```bash
# Fix storage permissions
sudo chown -R www-data:www-data /var/www/sokobasket/storage
sudo chmod -R 775 /var/www/sokobasket/storage
```

---

## ✅ Deployment Checklist

- [ ] Server meets minimum requirements
- [ ] Domain DNS configured
- [ ] SSL certificate installed
- [ ] Database credentials configured (TiDB Cloud)
- [ ] Application files uploaded
- [ ] Dependencies installed
- [ ] Environment configured
- [ ] Database migrated and seeded
- [ ] Assets compiled for production
- [ ] Web server configured
- [ ] File permissions set correctly
- [ ] Application accessible via browser
- [ ] Admin panel accessible
- [ ] Payment gateways configured
- [ ] Email settings configured
- [ ] Backup system set up

---

## 📞 Support

If you encounter issues during deployment:

1. Check the troubleshooting section above
2. Review server logs
3. Verify all prerequisites are met
4. Ensure all environment variables are correctly set
5. Test each step individually

---

## 📋 TiDB Cloud Database Configuration

Your database is already configured with these credentials:

```
HOST: gateway01.ap-southeast-1.prod.aws.tidbcloud.com
PORT: 4000
USERNAME: UkZbE1QT3qbF87G.root
PASSWORD: FhAh0ha5HewvLOeA
DATABASE: test
```

### For Render Deployment

Add these environment variables in your Render dashboard:

| Variable Name | Value |
| --- | --- |
| **DB_CONNECTION** | `mysql` |
| **DB_HOST** | `gateway01.ap-southeast-1.prod.aws.tidbcloud.com` |
| **DB_PORT** | `4000` |
| **DB_DATABASE** | `test` |
| **DB_USERNAME** | `UkZbE1QT3qbF87G.root` |
| **DB_PASSWORD** | `FhAh0ha5HewvLOeA` |
| **MYSQL_ATTR_SSL_CA** | `/etc/ssl/certs/ca-certificates.crt` |

### For Local Development (Optional)

If you want to test locally with cloud database, update your `.env` file:

```ini
DB_CONNECTION=mysql
DB_HOST=gateway01.ap-southeast-1.prod.aws.tidbcloud.com
DB_PORT=4000
DB_DATABASE=test
DB_USERNAME=UkZbE1QT3qbF87G.root
DB_PASSWORD=FhAh0ha5HewvLOeA
```

---

## 🚨 Security Notes

- **Never commit `.env` file to version control**
- **Change default admin password immediately after first login**
- **Keep database passwords secure**
- **Regularly update server packages**
- **Monitor server logs for suspicious activity**
- **Set up automated backups**

🎉 **Your Sokobasket e-commerce platform is ready for production deployment!**</content>
<parameter name="filePath">c:\Users\laxmi\OneDrive\Documents\sokobasket\DEPLOYMENT.md