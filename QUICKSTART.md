# Quick Start Guide

Get your Website Performance Tester up and running in 5 minutes!

## 🚀 Quick Setup

### 1. Run the Setup Script (Windows)
```bash
setup.bat
```

### 2. Configure Google APIs
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API and PageSpeed Insights API
4. Create OAuth 2.0 credentials and API key
5. Update your `.env` file with the credentials

### 3. Start the Server
```bash
php artisan serve
```

### 4. Open Your Browser
Navigate to `http://localhost:8000`

## 📝 What You Need

- **Google Client ID** - For OAuth login
- **Google Client Secret** - For OAuth login  
- **Google PageSpeed API Key** - For performance testing

## 🔧 Manual Setup (if script fails)

```bash
# Install dependencies
composer install
npm install

# Build assets
npm run build

# Setup database
php artisan migrate

# Start server
php artisan serve
```

## 🎯 Test the Application

1. Click "Login with Google"
2. Authenticate with your Google account
3. Enter a website URL (e.g., `https://google.com`)
4. Select platform (mobile/desktop)
5. Click "Test Performance"
6. View your results!

## ❓ Need Help?

- Check the full [README.md](README.md) for detailed instructions
- Review the troubleshooting section
- Ensure all Google APIs are properly enabled
