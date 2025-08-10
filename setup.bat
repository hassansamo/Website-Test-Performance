@echo off
echo ========================================
echo   Website Performance Tester Setup
echo ========================================
echo.

echo Installing PHP dependencies...
composer install
if %errorlevel% neq 0 (
    echo Error: Failed to install PHP dependencies
    pause
    exit /b 1
)

echo.
echo Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error: Failed to install Node.js dependencies
    pause
    exit /b 1
)

echo.
echo Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error: Failed to build frontend assets
    pause
    exit /b 1
)

echo.
echo Running database migrations...
php artisan migrate
if %errorlevel% neq 0 (
    echo Error: Failed to run database migrations
    pause
    exit /b 1
)

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Configure your .env file with Google API credentials
echo 2. Start the server: php artisan serve
echo 3. Open http://localhost:8000 in your browser
echo.
echo For detailed setup instructions, see README.md
echo.
pause
