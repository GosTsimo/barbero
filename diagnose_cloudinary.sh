#!/bin/bash

# Diagnostic Script for Cloudinary Configuration and Portfolio Image Upload

echo "================================"
echo "BARBERO - CLOUDINARY DIAGNOSTICS"
echo "================================"
echo ""

# Check 1: Verify .env file exists
echo "1. Checking .env file..."
if [ -f .env ]; then
    echo "✓ .env file exists"
    
    # Check if Cloudinary variables are set
    if grep -q "CLOUDINARY_CLOUD_NAME" .env; then
        CLOUD_NAME=$(grep "CLOUDINARY_CLOUD_NAME" .env | cut -d'=' -f2)
        echo "  ✓ CLOUDINARY_CLOUD_NAME set: $CLOUD_NAME"
    else
        echo "  ✗ CLOUDINARY_CLOUD_NAME not set"
    fi
    
    if grep -q "CLOUDINARY_API_KEY" .env; then
        echo "  ✓ CLOUDINARY_API_KEY is set"
    else
        echo "  ✗ CLOUDINARY_API_KEY not set"
    fi
    
    if grep -q "CLOUDINARY_API_SECRET" .env; then
        echo "  ✓ CLOUDINARY_API_SECRET is set"
    else
        echo "  ✗ CLOUDINARY_API_SECRET not set"
    fi
else
    echo "✗ .env file not found"
fi

echo ""
echo "2. Checking Laravel logs for errors..."
if [ -f storage/logs/laravel.log ]; then
    echo "  Last 20 error lines:"
    tail -50 storage/logs/laravel.log | grep -E "error|Error|ERROR|Cloudinary" | tail -20
else
    echo "  ✗ Log file not found"
fi

echo ""
echo "3. Checking database for portfolio images..."
echo "  Run this SQL command to see stored images:"
echo ""
echo "    SELECT id, title, main_image, created_at FROM portfolios ORDER BY id DESC LIMIT 5;"
echo ""
echo "    SELECT pi.id, pi.portfolio_id, pi.image_url, pi.sort_order FROM portfolio_images pi ORDER BY pi.id DESC LIMIT 10;"
echo ""

echo "4. Quick test of Cloudinary PHP SDK..."
php -r "
if (class_exists('CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary')) {
    echo \"✓ Cloudinary Facade is available\\n\";
} else {
    echo \"✗ Cloudinary Facade not found\\n\";
}
"

echo ""
echo "================================"
echo "END OF DIAGNOSTICS"
echo "================================"
