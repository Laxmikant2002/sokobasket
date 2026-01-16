# ✅ Sokobasket Production Deployment Checklist

## Pre-Deployment Preparation
- [ ] Domain purchased and DNS configured (for VPS) OR Render account ready
- [ ] VPS/Server provisioned (Ubuntu 20.04+ recommended) OR Render service created
- [ ] SSH access configured (for VPS)
- [ ] Firewall configured (allow SSH, HTTP, HTTPS) (for VPS)
- [ ] Database credentials ready (TiDB Cloud configured)
- [ ] GitHub repository accessible

## Server Setup
- [ ] Update system packages (`sudo apt update && sudo apt upgrade`)
- [ ] Install PHP 8.2+ with required extensions
- [ ] Install MariaDB/MySQL client
- [ ] Install Node.js 18+
- [ ] Install Composer
- [ ] Install Apache/Nginx web server
- [ ] Configure PHP-FPM (if using Nginx)

## Application Deployment
- [ ] **For VPS:** Clone deployment branch: `git clone -b deployment https://github.com/Laxmikant2002/sokobasket.git`
- [ ] **For Render:** Connect GitHub repository and select `deployment` branch
- [ ] Set proper file permissions (for VPS)
- [ ] Copy `.env.production` to `.env` (for VPS) OR configure environment variables in Render
- [ ] Update configuration with:
  - [ ] Domain name (for VPS)
  - [ ] Database credentials (TiDB Cloud)
  - [ ] Email settings
  - [ ] Payment gateway keys
- [ ] Generate application key: `php artisan key:generate` (for VPS)

## Dependencies & Database
- [ ] Install PHP dependencies: `composer install --no-dev --optimize-autoloader`
- [ ] Install Node dependencies: `npm install`
- [ ] **For VPS:** Run database migrations: `php artisan migrate --seed`
- [ ] **For Render:** Migrations will run automatically if configured in build command, or run manually via SSH
- [ ] Create storage symlink: `php artisan storage:link`

## Assets & Optimization
- [ ] Build production assets: `npm run production`
- [ ] Cache Laravel configurations: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Cache views: `php artisan view:cache`
- [ ] Optimize Composer autoloader: `composer dump-autoload --optimize`

## Web Server Configuration
- [ ] **For VPS:** Configure Apache/Nginx virtual host
- [ ] **For VPS:** Set document root to `/path/to/sokobasket/public`
- [ ] **For VPS:** Enable URL rewriting
- [ ] **For VPS:** Set proper file permissions for web server user
- [ ] **For Render:** Web server configuration is handled automatically
- [ ] Test web server configuration

## SSL & Security
- [ ] **For VPS:** Install SSL certificate (Let's Encrypt recommended)
- [ ] **For VPS:** Redirect HTTP to HTTPS
- [ ] **For Render:** SSL certificate is provided automatically
- [ ] Configure firewall rules (for VPS)
- [ ] Secure `.env` file permissions (600) (for VPS)
- [ ] Set up log rotation

## Testing & Verification
- [ ] Test website accessibility: `curl -I https://yourdomain.com`
- [ ] Test admin panel: `https://yourdomain.com/admin`
- [ ] Login with default credentials: `admin@example.com` / `123456`
- [ ] Test database connection
- [ ] Test file uploads
- [ ] Test email functionality
- [ ] Test payment gateways (if configured)

## Post-Deployment Configuration
- [ ] Change default admin password
- [ ] Configure site settings (name, logo, etc.)
- [ ] Set up payment gateways
- [ ] Configure email settings
- [ ] Set up backup system
- [ ] Configure monitoring
- [ ] Set up cron jobs for Laravel scheduler

## Production Monitoring
- [ ] Set up error logging
- [ ] Configure log rotation
- [ ] Set up automated backups
- [ ] Configure uptime monitoring
- [ ] Set up performance monitoring
- [ ] Configure security monitoring

## Client Handover
- [ ] Provide admin credentials
- [ ] Document custom configurations
- [ ] Provide maintenance instructions
- [ ] Set up support contact
- [ ] Document backup procedures
- [ ] Provide emergency contact information

## Final Verification
- [ ] All features working correctly
- [ ] No errors in logs
- [ ] Performance optimized
- [ ] Security measures in place
- [ ] Backup system operational
- [ ] Monitoring systems active
- [ ] Client trained on admin panel

---

## 🚨 Emergency Contacts

**Developer Support:**
- Email: your-email@example.com
- Phone: +1-XXX-XXX-XXXX

**Server Provider:**
- Company: Your VPS Provider
- Support: support@provider.com
- Emergency: +1-XXX-XXX-XXXX

**Database Provider:**
- TiDB Cloud Support: https://tidbcloud.com/support

---

## 📋 Quick Reference

**Default Admin Credentials:**
- URL: `https://yourdomain.com/admin`
- Email: `admin@example.com`
- Password: `123456`

**Important Directories:**
- Project Root: `/var/www/sokobasket`
- Logs: `/var/www/sokobasket/storage/logs`
- Cache: `/var/www/sokobasket/bootstrap/cache`
- Public Files: `/var/www/sokobasket/public`

**Critical Commands:**
```bash
# Clear all caches
php artisan optimize:clear

# Check Laravel status
php artisan --version

# Restart web server
sudo systemctl restart apache2

# Check logs
tail -f storage/logs/laravel.log
```</content>
<parameter name="filePath">c:\Users\laxmi\OneDrive\Documents\sokobasket\DEPLOYMENT_CHECKLIST.md