<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Create a test image
$testImagePath = sys_get_temp_dir() . '/test.jpg';
$imageData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
file_put_contents($testImagePath, $imageData);

echo "=========================================\n";
echo "Testing Cloudinary Upload Response\n";
echo "=========================================\n\n";

try {
    echo "1. Testing Cloudinary::upload()\n";
    $result = \CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary::upload($testImagePath, [
        'folder' => 'barbero/test'
    ]);
    
    echo "   Upload Result Type: " . gettype($result) . "\n";
    echo "   Result Class: " . get_class($result) . "\n";
    echo "\n2. Result Structure:\n";
    var_dump($result);
    
    if (is_object($result)) {
        echo "\n3. Available Methods:\n";
        $methods = get_class_methods($result);
        foreach ($methods as $method) {
            if (strpos($method, 'getSecure') !== false || strpos($method, 'get') !== false) {
                echo "   - " . $method . "\n";
            }
        }
    }
    
    echo "\n4. Testing getSecureUrl():\n";
    if (is_object($result) && method_exists($result, 'getSecureUrl')) {
        $url = $result->getSecureUrl();
        echo "   getSecureUrl() returned: " . ($url ? $url : 'NULL') . "\n";
    } else {
        echo "   getSecureUrl() method not available\n";
    }
    
    echo "\n5. Testing as array:\n";
    if (is_array($result)) {
        echo "   Keys: " . implode(', ', array_keys($result)) . "\n";
        if (isset($result['secure_url'])) {
            echo "   secure_url: " . $result['secure_url'] . "\n";
        }
    }
    
    echo "\n✓ Test completed successfully\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}

@unlink($testImagePath);
