<?php
/**
 * Debug Script for Base64 Image Upload
 * Run this in Tinker to test the upload process
 * 
 * php artisan tinker
 * > include 'debug_base64_upload.php';
 */

use App\Http\Controllers\BarberController;

// Small valid base64 image (1x1 pixel red PNG)
$testBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFBQIAX8jx0gAAAABJRU5ErkJggg==';

echo "========================================\n";
echo "BASE64 IMAGE UPLOAD DEBUG\n";
echo "========================================\n\n";

// Test 1: Check format
echo "1. Testing Base64 Format:\n";
echo "   Input: " . substr($testBase64, 0, 50) . "...\n";
echo "   Has data: prefix? " . (strpos($testBase64, 'data:') === 0 ? 'YES ✓' : 'NO ✗') . "\n";
echo "   Has comma? " . (strpos($testBase64, ',') !== false ? 'YES ✓' : 'NO ✗') . "\n\n";

// Test 2: Split base64
echo "2. Splitting Base64:\n";
$parts = explode(',', $testBase64, 2);
echo "   Part count: " . count($parts) . "\n";
echo "   Part[0] (header): " . $parts[0] . "\n";
echo "   Part[1] (data): " . (isset($parts[1]) ? substr($parts[1], 0, 50) . "..." : 'MISSING ✗') . "\n\n";

// Test 3: Decode base64
if (isset($parts[1])) {
    echo "3. Decoding Base64:\n";
    $base64Only = $parts[1];
    $imageData = base64_decode($base64Only, true);
    echo "   Decoded size: " . strlen($imageData) . " bytes\n";
    echo "   Valid decode? " . ($imageData !== false ? 'YES ✓' : 'NO ✗') . "\n";
    echo "   Data not empty? " . (!empty($imageData) ? 'YES ✓' : 'NO ✗') . "\n\n";
}

// Test 4: Create temp file
echo "4. Creating Temporary File:\n";
$tempFile = tempnam(sys_get_temp_dir(), 'barbero_test_');
echo "   Temp file: " . $tempFile . "\n";
echo "   File exists? " . (file_exists($tempFile) ? 'YES ✓' : 'NO ✗') . "\n\n";

// Test 5: Write to temp file
echo "5. Writing Image Data to File:\n";
$bytesWritten = file_put_contents($tempFile, $imageData);
echo "   Bytes written: " . $bytesWritten . "\n";
echo "   Success? " . ($bytesWritten > 0 ? 'YES ✓' : 'NO ✗') . "\n";
echo "   File size after write: " . filesize($tempFile) . " bytes\n\n";

// Test 6: Cloudinary config
echo "6. Checking Cloudinary Configuration:\n";
echo "   CLOUDINARY_CLOUD_NAME: " . (config('cloudinary.cloud_name') ?: 'NOT SET ✗') . "\n";
echo "   CLOUDINARY_API_KEY: " . (config('cloudinary.api_key') ? '***HIDDEN***' : 'NOT SET ✗') . "\n";
echo "   CLOUDINARY_API_SECRET: " . (config('cloudinary.api_secret') ? '***HIDDEN***' : 'NOT SET ✗') . "\n\n";

// Test 7: Try upload to Cloudinary
echo "7. Testing Cloudinary Upload:\n";
try {
    $uploadResponse = \CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary::upload($tempFile, [
        'folder' => 'barbero/portfolios/test',
        'resource_type' => 'auto',
    ])->getSecureUrl();
    
    echo "   Upload successful! ✓\n";
    echo "   URL: " . $uploadResponse . "\n\n";
} catch (\Exception $e) {
    echo "   Upload failed! ✗\n";
    echo "   Error: " . $e->getMessage() . "\n\n";
}

// Clean up
@unlink($tempFile);

echo "========================================\n";
echo "DEBUG COMPLETE\n";
echo "========================================\n";
?>
