# Sokobasket E-commerce Platform

A full-featured e-commerce platform built with Laravel 10 and Vue.js 3.

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- MariaDB 10.4+ (included with XAMPP)
- Composer
- Node.js & npm
- XAMPP (recommended for Windows)

### Installation

1. **Start XAMPP MySQL**
   - Open XAMPP Control Panel
   - Start Apache and MySQL modules

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database**
   Edit `.env` file:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sokobasket
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Database Migration & Seeding**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Build Frontend Assets**
   ```bash
   npm run dev
   ```

7. **Start Development Server**
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

## 🎯 Test It Now

1. **Open Frontend**: [http://localhost:8000](http://localhost:8000)
2. **Login to Admin Panel**: [http://localhost:8000/admin](http://localhost:8000/admin)
   - **Email**: `admin@example.com`
   - **Password**: `123456`
3. **Browse products, manage inventory, test orders**

## 🌐 Share with Client (Same WiFi)

- **Frontend**: `http://YOUR_LOCAL_IP:8000`
- **Admin**: `http://YOUR_LOCAL_IP:8000/admin`

### Enable Firewall (Windows)
```powershell
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Inbound -LocalPort 8000 -Protocol TCP -Action Allow
```

## 📦 Features

## 📦 Features

- **Product Management**: Categories, brands, variations, attributes
- **Inventory Management**: Stock tracking, purchase orders, suppliers
- **Order Management**: Online orders, POS orders, order tracking
- **User Management**: Customers, roles & permissions
- **Payment Gateways**: Stripe, PayPal, Razorpay, and 10+ more
- **Multi-language Support**: English, Arabic, Chinese, Turkish
- **Admin Dashboard**: Analytics, reports, settings
- **Responsive Design**: Mobile-friendly interface

## 🛠️ Tech Stack

- **Backend**: Laravel 10.48.28 (PHP 8.2+)
- **Frontend**: Vue.js 3 with Vuex
- **Database**: MariaDB 10.4+
- **UI**: Tailwind CSS
- **Build Tool**: Laravel Mix

## 📚 Documentation

- [Deployment Guide](DEPLOYMENT.md)
- [Quick Deployment Commands](DEPLOYMENT_COMMANDS.md)
- [Deployment Checklist](DEPLOYMENT_CHECKLIST.md)
- [Database Seeding](DATABASE_SEEDING.md)
- [Implementation Summary](IMPLEMENTATION_SUMMARY.md)

## 🔧 Common Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan optimize

# Build assets
npm run dev        # Development
npm run watch      # Watch for changes
npm run production # Production build
```

## 🐛 Troubleshooting

### Database Connection Error
```bash
# Start XAMPP MySQL
# Clear config cache
php artisan config:clear
```

### Port Already in Use
```bash
netstat -ano | findstr :8000
taskkill /PID [number] /F
```

## 📧 Support

For issues and questions, check the documentation files or review the codebase.

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
