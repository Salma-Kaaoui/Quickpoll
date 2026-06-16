#!/bin/bash

# QuickPoll Setup Script
# This script sets up the QuickPoll application for development

echo "=== QuickPoll Setup ==="

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "PHP is not installed. Please install PHP 8.0 or higher."
    exit 1
fi

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "Composer is not installed. Please install Composer."
    exit 1
fi

# Check if npm is installed
if ! command -v npm &> /dev/null; then
    echo "npm is not installed. Please install Node.js."
    exit 1
fi

# Install PHP dependencies
echo "Installing PHP dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

if [ $? -ne 0 ]; then
    echo "Failed to install PHP dependencies."
    exit 1
fi

echo "✓ PHP dependencies installed"

# Install Node.js dependencies
echo "Installing Node.js dependencies..."
npm install

if [ $? -ne 0 ]; then
    echo "Failed to install Node.js dependencies."
    exit 1
fi

echo "✓ Node.js dependencies installed"

# Create .env file from example if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file..."
    cp .env.example .env
fi

# Generate application key
echo "Generating application key..."
php artisan key:generate --quiet

echo "✓ Application key generated"

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

if [ $? -ne 0 ]; then
    echo "Failed to run migrations."
    exit 1
fi

echo "✓ Database migrations completed"

# Seed database
echo "Seeding database..."
php artisan db:seed

echo "✓ Database seeded"

# Build assets
echo "Building frontend assets..."
npm run build

echo "✓ Frontend assets built"

# Show completion message
echo ""
echo "=== Setup Complete! ==="
echo ""
echo "You can now start the development server with:"
echo "  php artisan serve"
echo ""
echo "The application will be available at: http://localhost:8000"
echo ""
echo "For more information, visit the README.md file."
