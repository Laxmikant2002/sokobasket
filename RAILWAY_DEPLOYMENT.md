# Railway Deployment Guide

## 🚀 Deploy Sokobasket to Railway

This guide will help you deploy your Sokobasket e-commerce platform to Railway with proper security practices.

### Prerequisites
- GitHub repository with your Sokobasket code
- Railway account ([railway.app](https://railway.app))

### Step 1: Push Deployment Branch
```bash
git checkout railway-deployment
git push origin railway-deployment
```

### Step 2: Deploy on Railway

1. **Connect Repository**
   - Go to [railway.app](https://railway.app)
   - Click "New Project" → "Deploy from GitHub repo"
   - Select your repository and choose `railway-deployment` branch

2. **Add MySQL Database**
   - In your Railway project, click "Add Plugin"
   - Select "MySQL" and add it to your project
   - Railway will automatically create database credentials

3. **Set Environment Variables**
   In your Railway project settings, add these environment variables:

   ```
   # Application
   APP_NAME=Sokobasket
   APP_ENV=production
   APP_KEY=your-generated-app-key-here
   APP_DEBUG=false
   APP_URL=https://your-project-name.railway.app

   # API Security
   API_KEY=your-secure-api-key-here

   # OpenAI (optional, for chatbot)
   OPENAI_API_KEY=your-openai-key-here

   # Mail Configuration (optional)
   MAIL_MAILER=log
   ```

   **Important Security Notes:**
   - Generate a new `APP_KEY` using: `php artisan key:generate --show`
   - Create a secure `API_KEY` (random string, 32+ characters)
   - Never commit actual secret values to git

### Step 3: Database Setup

1. **Run Migrations**
   ```bash
   # In Railway service shell or via deployment command
   php artisan migrate
   ```

2. **Seed Database (Optional)**
   ```bash
   php artisan db:seed
   ```

### Step 4: Access Your Application

- **Frontend**: `https://your-project-name.railway.app`
- **Admin Panel**: `https://your-project-name.railway.app/admin`
  - Default admin: `admin@example.com` / `123456`

### Environment Variables Reference

Railway automatically provides these database variables:
- `MYSQLHOST` - Database host
- `MYSQLPORT` - Database port
- `MYSQLDATABASE` - Database name
- `MYSQLUSER` - Database username
- `MYSQLPASSWORD` - Database password

### Troubleshooting

**Build Issues:**
- Check Railway build logs for PHP/Node.js errors
- Ensure all dependencies are in `composer.json` and `package.json`

**Database Connection:**
- Verify MySQL plugin is added to your Railway project
- Check environment variables are set correctly

**Asset Compilation:**
- Laravel Mix assets are built automatically during deployment
- Check `npm run production` completes successfully

### Security Best Practices

✅ **What we did right:**
- Used environment variables instead of hardcoded secrets
- Separated deployment configuration from main codebase
- Created deployment-specific branch

✅ **Additional recommendations:**
- Rotate any exposed secrets immediately
- Use Railway's built-in secret management
- Enable 2FA on your Railway account
- Regularly update dependencies

### File Structure
```
railway-deployment/
├── .env.railway          # Environment template (no secrets)
├── railway.json          # Railway configuration
├── Dockerfile           # Container setup
└── resources/js/mockData.js  # Demo fallback data
```

Your Sokobasket platform is now securely deployed! 🎉