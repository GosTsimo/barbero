<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=========================================\n";
echo "Testing uploadImageToCloudinary Method\n";
echo "=========================================\n\n";

try {
    // Create test base64 image
    $imageData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $base64Image = 'data:image/png;base64,' . base64_encode($imageData);
    
    echo "1. Test base64 image:\n";
    echo "   - Size: " . strlen($base64Image) . " bytes\n";
    echo "   - Format: " . (strpos($base64Image, 'data:') === 0 ? 'Valid' : 'Invalid') . "\n\n";
    
    // Get controller instance
    $controller = app('App\Http\Controllers\BarberController');
    
    // Use reflection to access the private method
    $reflection = new ReflectionClass($controller);
    $method = $reflection->getMethod('uploadImageToCloudinary');
    $method->setAccessible(true);
    
    echo "2. Calling uploadImageToCloudinary():\n";
    $result = $method->invoke($controller, $base64Image);
    
    echo "   ✓ Upload successful!\n";
    echo "   - URL: " . substr($result, 0, 100) . "...\n";
    echo "   - Full URL: " . $result . "\n";
    
    echo "\n✓ Test completed successfully!\n";
    
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n";
    echo "   Code: " . $e->getCode() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
    
    // Show recent logs
    echo "\nRecent logs from laravel.log:\n";
    $logFile = storage_path('logs/laravel.log');
    if (file_exists($logFile)) {
        $lines = array_slice(file($logFile), -10);
        foreach ($lines as $line) {
            if (strpos($line, 'uploadImageToCloudinary') !== false || strpos($line, 'ERROR') !== false) {
                echo "   " . trim($line) . "\n";
            }
        }
    }
}
