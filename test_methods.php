<?php

require 'vendor/autoload.php';

use Cloudinary\Uploader;
use Cloudinary\Api;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

echo "Available methods in Cloudinary SDK:\n";
echo "=====================================\n\n";

// Check Uploader
echo "1. Cloudinary\\Uploader methods:\n";
try {
    $methods = get_class_methods(Uploader::class);
    if (!empty($methods)) {
        foreach ($methods as $method) {
            if (strpos(strtolower($method), 'upload') !== false || strpos(strtolower($method), 'destroy') !== false) {
                echo "   - " . $method . "\n";
            }
        }
    } else {
        echo "   No methods found\n";
    }
} catch (Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

echo "\n2. All Uploader methods:\n";
try {
    $methods = get_class_methods(Uploader::class);
    if (!empty($methods)) {
        foreach (array_slice($methods, 0, 10) as $method) {
            echo "   - " . $method . "\n";
        }
        echo "   ... (" . (count($methods) - 10) . " more)\n";
    }
} catch (Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}
