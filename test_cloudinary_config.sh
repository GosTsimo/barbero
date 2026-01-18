#!/bin/bash

# Test Cloudinary Configuration

echo "========================================"
echo "CLOUDINARY CONFIGURATION TEST"
echo "========================================"
echo ""

# Check .env file
echo "1. Checking .env file:"
if grep -q "CLOUDINARY_CLOUD_NAME" .env; then
    echo "   ✓ CLOUDINARY_CLOUD_NAME found"
    CLOUD_NAME=$(grep "CLOUDINARY_CLOUD_NAME" .env | cut -d'=' -f2)
    echo "     Value: $CLOUD_NAME"
else
    echo "   ✗ CLOUDINARY_CLOUD_NAME NOT found"
fi

if grep -q "CLOUDINARY_API_KEY" .env; then
    echo "   ✓ CLOUDINARY_API_KEY found"
else
    echo "   ✗ CLOUDINARY_API_KEY NOT found"
fi

if grep -q "CLOUDINARY_API_SECRET" .env; then
    echo "   ✓ CLOUDINARY_API_SECRET found"
else
    echo "   ✗ CLOUDINARY_API_SECRET NOT found"
fi

echo ""
echo "2. Testing PHP Configuration:"
php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

\$cloudName = config('cloudinary.cloud_name');
\$apiKey = config('cloudinary.api_key');
\$apiSecret = config('cloudinary.api_secret');

echo '   Cloud Name: ' . (\$cloudName ? \$cloudName : 'NOT SET') . \"\\n\";
echo '   API Key: ' . (\$apiKey ? '***HIDDEN***' : 'NOT SET') . \"\\n\";
echo '   API Secret: ' . (\$apiSecret ? '***HIDDEN***' : 'NOT SET') . \"\\n\";
"

echo ""
echo "3. Testing Cloudinary SDK directly:"
php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    \$cloudName = config('cloudinary.cloud_name');
    \$apiKey = config('cloudinary.api_key');
    \$apiSecret = config('cloudinary.api_secret');
    
    if (!\$cloudName || !\$apiKey || !\$apiSecret) {
        echo '   ✗ Missing credentials\\n';
        exit(1);
    }
    
    // Configure Cloudinary
    \Cloudinary\Cloudinary::config([
        'cloud' => [
            'cloud_name' => \$cloudName,
            'api_key' => \$apiKey,
            'api_secret' => \$apiSecret,
        ]
    ]);
    
    echo '   ✓ Cloudinary configured successfully\\n';
} catch (\Exception \$e) {
    echo '   ✗ Error: ' . \$e->getMessage() . \"\\n\";
}
"

echo ""
echo "========================================"
