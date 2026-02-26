#!/bin/bash

# GIGA Shop - Installation Script
# Run this script to set up the project

echo "=========================================="
echo "GIGA Shop - Installation"
echo "=========================================="

# Create necessary directories with proper permissions
echo "Creating directories..."
mkdir -p public/uploads
mkdir -p public/images
chmod 755 public/uploads
chmod 755 public/images

# Copy .env file
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
    echo "⚠️  Please configure .env file with your database settings"
fi

echo ""
echo "=========================================="
echo "Installation Steps:"
echo "=========================================="
echo "1. Configure database in .env file"
echo "2. Import SQL schema from sql/schema.sql"
echo "3. Set up web server to point to public/ directory"
echo "4. Access admin at: /admin/login"
echo "   Default: admin@gigashop.local"
echo "   Password: Use bcrypt hash"
echo ""
echo "Installation complete!"
echo "=========================================="
