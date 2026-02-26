#!/bin/bash

# GIGA Shop - Project Launcher
# Runs the development server

echo ""
echo "=========================================="
echo "  GIGA Shop - Development Server"
echo "=========================================="
echo ""

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "[ERROR] PHP is not installed"
    exit 1
fi

# Show PHP version
echo "[OK] PHP is installed"
php -v | head -1

echo ""
echo "Starting development server..."
echo "Server: http://127.0.0.1:8000"
echo "Admin:  http://127.0.0.1:8000/admin/login"
echo "Press Ctrl+C to stop the server"
echo ""

# Start PHP development server
cd "$(dirname "$0")"
php -S 127.0.0.1:8000 -t public
