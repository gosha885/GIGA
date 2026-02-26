@echo off
REM GIGA Shop - Project Launcher
REM Runs the development server

echo.
echo ==========================================
echo  GIGA Shop - Development Server
echo ==========================================
echo.

REM Check if PHP is installed
php -v >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] PHP is not installed or not in PATH
    echo Please install PHP or add it to your system PATH
    pause
    exit /b 1
)

REM Show PHP version
echo [OK] PHP is installed
php -v | find /v "" | findstr "^"

echo.
echo Starting development server...
echo Server: http://127.0.0.1:8000
echo Admin:  http://127.0.0.1:8000/admin/login
echo Press Ctrl+C to stop the server
echo.

REM Start PHP development server
php -S 127.0.0.1:8000 -t public

pause
