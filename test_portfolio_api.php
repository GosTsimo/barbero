<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=========================================\n";
echo "Testing Portfolio Upload API\n";
echo "=========================================\n\n";

try {
    // Get a barber (using ID 1, adjust if needed)
    $barberId = 1;
    
    // Create test image data (small PNG)
    $imageData = base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    $base64Image = 'data:image/png;base64,' . $imageData;
    
    echo "1. Test Data:\n";
    echo "   Barber ID: " . $barberId . "\n";
    echo "   Image size: " . strlen($base64Image) . " bytes\n";
    echo "   Has data: prefix? " . (strpos($base64Image, 'data:') === 0 ? 'YES' : 'NO') . "\n\n";
    
    // Test the uploadImageToCloudinary method directly
    echo "2. Direct Upload Test:\n";
    $controller = new \App\Http\Controllers\BarberController();
    $method = new \ReflectionMethod($controller, 'uploadImageToCloudinary');
    $method->setAccessible(true);
    
    try {
        $uploadedUrl = $method->invoke($controller, $base64Image);
        echo "   ✓ Upload successful!\n";
        echo "   URL: " . $uploadedUrl . "\n\n";
        
        // Verify it's a Cloudinary URL
        if (strpos($uploadedUrl, 'cloudinary.com') !== false) {
            echo "   ✓ URL is from Cloudinary\n";
        } else {
            echo "   ✗ URL is NOT from Cloudinary\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Upload failed: " . $e->getMessage() . "\n";
        throw $e;
    }
    
    // Check the logs
    echo "\n3. Checking Logs:\n";
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $lines = array_filter(explode("\n", $logs), function($line) {
            return strpos($line, 'uploadImageToCloudinary') !== false || 
                   strpos($line, 'Image uploaded') !== false;
        });
        
        if (!empty($lines)) {
            echo "   Recent upload logs:\n";
            foreach (array_slice($lines, -3) as $line) {
                echo "   " . trim($line) . "\n";
            }
        }
    }
    
    echo "\n✓ Portfolio upload test completed!\n";
    
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
}
