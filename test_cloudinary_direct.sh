#!/bin/bash

# Direct Cloudinary SDK Test

echo "========================================"
echo "DIRECT CLOUDINARY SDK TEST"
echo "========================================"
echo ""

php -r "
// Load environment variables
\$dotenv = \Dotenv\Dotenv::createImmutable(__DIR__);
\$dotenv->load();

echo '1. Loading Environment Variables' . \"\\n\";
\$cloudName = getenv('CLOUDINARY_CLOUD_NAME');
\$apiKey = getenv('CLOUDINARY_API_KEY');
\$apiSecret = getenv('CLOUDINARY_API_SECRET');

echo '   Cloud Name: ' . (\$cloudName ? \$cloudName : 'NOT SET ✗') . \"\\n\";
echo '   API Key: ' . (\$apiKey ? '***HIDDEN***' : 'NOT SET ✗') . \"\\n\";
echo '   API Secret: ' . (\$apiSecret ? '***HIDDEN***' : 'NOT SET ✗') . \"\\n\\n\";

if (!\$cloudName || !\$apiKey || !\$apiSecret) {
    echo '❌ Missing Cloudinary credentials in .env\\n';
    exit(1);
}

echo '2. Configuring Cloudinary SDK' . \"\\n\";
try {
    \Cloudinary\Cloudinary::config([
        'cloud' => [
            'cloud_name' => \$cloudName,
            'api_key' => \$apiKey,
            'api_secret' => \$apiSecret,
        ]
    ]);
    echo '   ✓ SDK configured\\n\\n';
} catch (\Exception \$e) {
    echo '   ✗ Error: ' . \$e->getMessage() . \"\\n\";
    exit(1);
}

echo '3. Creating Test Image' . \"\\n\";
// Small 1x1 red pixel PNG
\$base64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';
\$imageData = base64_decode(\$base64);
\$tempFile = tempnam(sys_get_temp_dir(), 'test_');
file_put_contents(\$tempFile, \$imageData);
echo '   ✓ Test image created: ' . \$tempFile . \"\\n\";
echo '   Size: ' . filesize(\$tempFile) . ' bytes\\n\\n';

echo '4. Testing Cloudinary Upload' . \"\\n\";
try {
    \$result = \Cloudinary\Uploader::upload(\$tempFile, [
        'folder' => 'barbero/test',
        'resource_type' => 'auto',
    ]);
    
    echo '   ✓ Upload successful!\\n';
    echo '   Public ID: ' . \$result['public_id'] . \"\\n\";
    echo '   URL: ' . \$result['secure_url'] . \"\\n\";
} catch (\Exception \$e) {
    echo '   ✗ Upload failed!\\n';
    echo '   Error: ' . \$e->getMessage() . \"\\n\";
}

unlink(\$tempFile);
"

echo ""
echo "========================================"
