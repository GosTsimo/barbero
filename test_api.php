#!/usr/bin/env php
<?php

echo "=========================================\n";
echo "Testing Portfolio Upload API Endpoint\n";
echo "=========================================\n\n";

// Configuration
$baseUrl = 'http://localhost:8000'; // Adjust if needed
$barberId = 1;
$endpoint = '/api/barbers/' . $barberId . '/portfolio';
$url = $baseUrl . $endpoint;

// Create a test base64 image
$imageData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
$base64Image = 'data:image/png;base64,' . base64_encode($imageData);

// Prepare the request payload
$payload = [
    'title' => 'Test Portfolio - ' . date('Y-m-d H:i:s'),
    'description' => 'This is a test portfolio created via API test script',
    'category' => 'Haircut',
    'style' => 'Modern',
    'hair_type' => 'Straight',
    'main_image' => $base64Image,
    'portfolio_images' => [
        ['url' => $base64Image, 'order' => 1, 'is_main' => true],
        ['url' => $base64Image, 'order' => 2, 'is_main' => false],
    ],
];

echo "1. Request Details:\n";
echo "   URL: POST " . $url . "\n";
echo "   Base64 image size: " . strlen($base64Image) . " bytes\n";
echo "   Payload size: " . strlen(json_encode($payload)) . " bytes\n\n";

// Prepare curl request
echo "2. Sending request...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_VERBOSE, true);

// Handle verbose output
$verbose = fopen('php://temp', 'rw+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

echo "   Status: " . $httpCode . "\n\n";

if ($error) {
    echo "3. Connection Error:\n";
    echo "   " . $error . "\n\n";
    echo "   ℹ  Make sure Laravel is running with:\n";
    echo "   php artisan serve\n\n";
} else {
    echo "3. Response:\n";
    $responseData = json_decode($response, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "   ✓ Valid JSON response\n";
        echo "   " . json_encode($responseData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
    } else {
        echo "   Response: " . $response . "\n";
    }
}

echo "\n";
if ($httpCode === 201 || $httpCode === 200) {
    echo "✓ Test successful!\n";
} else {
    echo "✗ Test failed with status code: " . $httpCode . "\n";
}
