# Website Performance Tester

A full-stack web application built with Laravel backend and Vue.js frontend that allows users to test website performance using Google's PageSpeed Insights API. Features Google OAuth authentication and comprehensive performance scoring.

## Features

-   🔐 **Google OAuth Authentication** - Secure login using Google accounts
-   🌐 **Performance Testing** - Test any website's performance using Google Lighthouse
-   📱 **Multi-Platform Support** - Test on both mobile and desktop devices
-   📊 **Visual Results** - Beautiful charts and performance metrics
-   🚀 **Modern UI** - Built with Vue.js 3 and Tailwind CSS
-   🔒 **API Security** - Protected routes using Laravel Sanctum

## Tech Stack

### Backend

-   **Laravel 12.x** - PHP framework
-   **Laravel Socialite** - OAuth authentication
-   **Laravel Sanctum** - API authentication
-   **Guzzle HTTP** - HTTP client for external API calls
-   **SQLite** - Database (can be changed to MySQL/PostgreSQL)

### Frontend

-   **Vue.js 3** - Progressive JavaScript framework
-   **Tailwind CSS** - Utility-first CSS framework
-   **Vite** - Build tool and dev server
-   **Axios** - HTTP client for API communication

## Prerequisites

-   PHP 8.2+ with required extensions
-   Composer
-   Node.js 18+ and npm
-   Google Cloud Console account (for OAuth and PageSpeed API)

## Installation

1. **Clone or download the project**

    ```bash
    cd laravel-task
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install Node.js dependencies**

    ```bash
    npm install
    ```

4. **Environment Configuration**

    Copy the `.env.example` file to `.env` and configure:

    ```bash
    cp .env.example .env
    ```

    Update the following variables in `.env`:

    ```env
    # Google OAuth and PageSpeed API Configuration
    GOOGLE_CLIENT_ID=your_google_client_id_here
    GOOGLE_CLIENT_SECRET=your_google_client_secret_here
    GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback
    GOOGLE_PAGESPEED_KEY=your_google_pagespeed_api_key_here
    ```

5. **Generate application key**

    ```bash
    php artisan key:generate
    ```

6. **Run database migrations**

    ```bash
    php artisan migrate
    ```

7. **Build frontend assets**
    ```bash
    npm run build
    ```

## Google API Setup

### 1. Google OAuth Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable the Google+ API
4. Go to "Credentials" → "Create Credentials" → "OAuth 2.0 Client IDs"
5. Set application type to "Web application"
6. Add authorized redirect URIs:
    - `http://localhost:8000/api/auth/google/callback` (for development)
    - `https://yourdomain.com/api/auth/google/callback` (for production)
7. Copy the Client ID and Client Secret to your `.env` file

### 2. Google PageSpeed API Setup

1. In the same Google Cloud Console project
2. Enable the PageSpeed Insights API
3. Go to "Credentials" → "Create Credentials" → "API Key"
4. Copy the API key to your `.env` file as `GOOGLE_PAGESPEED_KEY`

## Usage

### Development Mode

1. **Start Laravel development server**

    ```bash
    php artisan serve
    ```

2. **Start Vite dev server (optional, for hot reloading)**

    ```bash
    npm run dev
    ```

3. **Access the application**
    - Open `http://localhost:8000` in your browser
    - Click "Login with Google" to authenticate
    - Enter a website URL and select platform (mobile/desktop)
    - Click "Test Performance" to get results

### Production Mode

1. **Build production assets**

    ```bash
    npm run build
    ```

2. **Configure your web server (Apache/Nginx) to point to the `public` directory**

3. **Set production environment variables**
    ```env
    APP_ENV=production
    APP_DEBUG=false
    ```

## API Endpoints

### Public Routes

-   `GET /api/auth/google` - Redirect to Google OAuth
-   `GET /api/auth/google/callback` - Handle OAuth callback

### Protected Routes (require authentication)

-   `GET /api/user` - Get authenticated user info
-   `POST /api/auth/logout` - Logout user
-   `POST /api/lighthouse/test` - Test website performance

## Project Structure

```
laravel-task/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php      # Google OAuth handling
│   │   └── LighthouseController.php # Performance testing
│   └── Models/
│       └── User.php                # User model with OAuth fields
├── config/
│   └── services.php                # Google API configuration
├── database/
│   └── migrations/                 # Database schema
├── resources/
│   ├── js/
│   │   ├── App.vue                 # Main Vue component
│   │   └── app.js                  # Vue app initialization
│   └── views/
│       └── app.blade.php           # Main Blade template
├── routes/
│   ├── api.php                     # API routes
│   └── web.php                     # Web routes
└── public/
    └── build/                      # Compiled assets
```

## Troubleshooting

### Common Issues

1. **"Class 'Laravel\Socialite\SocialiteServiceProvider' not found"**

    - Run: `composer require laravel/socialite`

2. **"No matching version found for vue@next"**

    - Use: `npm install vue @vitejs/plugin-vue`

3. **OAuth redirect URI mismatch**

    - Ensure the redirect URI in Google Console matches exactly with your `.env` file

4. **PageSpeed API errors**
    - Verify your API key is correct and has PageSpeed Insights API enabled
    - Check API quotas in Google Cloud Console

### Database Issues

If you encounter database-related errors:

```bash
php artisan migrate:fresh
```

## Security Considerations

-   Never commit your `.env` file to version control
-   Use HTTPS in production
-   Regularly rotate API keys
-   Implement rate limiting for production use
-   Validate and sanitize all user inputs

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues and questions:

1. Check the troubleshooting section above
2. Review Laravel and Vue.js documentation
3. Check Google Cloud Console for API-related issues
