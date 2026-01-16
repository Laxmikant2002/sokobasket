#!/bin/bash

echo "🚀 Starting Sokobasket deployment to Render..."

# Check if render.yaml exists
if [ ! -f "render.yaml" ]; then
    echo "❌ render.yaml not found!"
    exit 1
fi

echo "✅ render.yaml found"

# Check if required files exist
if [ ! -f "composer.json" ]; then
    echo "❌ composer.json not found!"
    exit 1
fi

if [ ! -f "package.json" ]; then
    echo "❌ package.json not found!"
    exit 1
fi

echo "✅ Required files found"

# Install dependencies locally to check for issues
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

if [ $? -ne 0 ]; then
    echo "❌ Composer install failed!"
    exit 1
fi

echo "📦 Installing Node.js dependencies..."
npm install

if [ $? -ne 0 ]; then
    echo "❌ NPM install failed!"
    exit 1
fi

echo "🔨 Building assets..."
npm run production

if [ $? -ne 0 ]; then
    echo "❌ Asset build failed!"
    exit 1
fi

echo "✅ Local build successful!"

echo ""
echo "🎯 Next steps for Render deployment:"
echo "1. Go to https://render.com"
echo "2. Connect your GitHub repository"
echo "3. Create a new Web Service from your repository"
echo "4. Render will automatically detect the render.yaml file"
echo "5. Set up your environment variables in Render dashboard:"
echo "   - MAIL_USERNAME: Your email address"
echo "   - MAIL_PASSWORD: Your email app password"
echo "   - Update DB_* variables with your Render database details"
echo ""

echo "🔗 Your app will be available at: https://sokobasket.onrender.com"
echo ""
echo "📧 Don't forget to:"
echo "   - Set up your domain in Render settings"
echo "   - Configure your email settings"
echo "   - Run database migrations after first deployment"