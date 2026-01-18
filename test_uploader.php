<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=========================================\n";
echo "Testing Cloudinary SDK Upload\n";
echo "=========================================\n\n";

try {
    // Get config from filesystems disk
    $cloudName = config('filesystems.disks.cloudinary.cloud');
    $apiKey = config('filesystems.disks.cloudinary.key');
    $apiSecret = config('filesystems.disks.cloudinary.secret');
    
    echo "1. Configuration Check:\n";
    echo "   cloud_name: " . ($cloudName ? '✓ SET (' . $cloudName . ')' : '✗ NOT SET') . "\n";
    echo "   api_key: " . ($apiKey ? '✓ SET' : '✗ NOT SET') . "\n";
    echo "   api_secret: " . ($apiSecret ? '✓ SET' : '✗ NOT SET') . "\n";
    
    if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
        throw new Exception('Configuration incomplete!');
    }
    
    // Configure Cloudinary
    echo "\n2. Configuring Cloudinary SDK:\n";
    \Cloudinary\Configuration\Configuration::instance([
        'cloud' => [
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
        ]
    ]);
    echo "   ✓ Configuration set\n";
    
    // Create a test image
    echo "\n3. Creating test image:\n";
    $testImagePath = sys_get_temp_dir() . '/test.jpg';
    $imageData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    file_put_contents($testImagePath, $imageData);
    echo "   ✓ Test image created at: " . $testImagePath . "\n";
    
    // Upload to Cloudinary
    echo "\n4. Uploading to Cloudinary:\n";
    $cloudinary = new \Cloudinary\Cloudinary([
        'cloud' => [
            'cloud_name' => $cloudName,
            'api_key' => $apiKey,
            'api_secret' => $apiSecret,
        ]
    ]);
    
    $result = $cloudinary->uploadApi()->upload($testImagePath, [
        'folder' => 'barbero/test',
        'resource_type' => 'auto',
    ]);
    
    echo "   ✓ Upload successful!\n";
    echo "   - public_id: " . $result['public_id'] . "\n";
    echo "   - secure_url: " . $result['secure_url'] . "\n";
    echo "   - format: " . $result['format'] . "\n";
    echo "   - width: " . $result['width'] . "\n";
    echo "   - height: " . $result['height'] . "\n";
    
    @unlink($testImagePath);
    
    echo "\n✓ All tests passed!\n";
    
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
}
