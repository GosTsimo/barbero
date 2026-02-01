<?php

/**
 * Test Script for Barber Dashboard Stats API
 * 
 * Usage:
 * php test_dashboard_stats.php "your_api_token"
 */

if (php_sapi_name() !== 'cli') {
    die("This script must be run from the command line.\n");
}

$apiToken = $argv[1] ?? 'your_api_token_here';
$apiUrl = 'http://localhost:8000/api/v1';
$endpoint = '/barber/dashboard/stats';

echo "======================================\n";
echo "Barber Dashboard Stats API Test\n";
echo "======================================\n\n";

// Test 1: GET Dashboard Stats (Full)
echo "Test 1: GET Dashboard Stats - Full Statistics\n";
echo "URL: {$apiUrl}{$endpoint}\n";
echo "Method: GET\n";
echo "Authorization: Bearer {$apiToken}\n";
echo str_repeat("-", 50) . "\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl . $endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiToken,
    'Accept: application/json',
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response (HTTP {$httpCode}):\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
echo "\n";

// Test 2: Test with invalid token
echo "======================================\n";
echo "Test 2: GET Dashboard Stats - Invalid Token (Expected 401)\n";
echo str_repeat("-", 50) . "\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl . $endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer invalid_token_12345',
    'Accept: application/json',
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response (HTTP {$httpCode}):\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
echo "\n";

// Test 3: Test without authentication
echo "======================================\n";
echo "Test 3: GET Dashboard Stats - No Authentication (Expected 401)\n";
echo str_repeat("-", 50) . "\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl . $endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response (HTTP {$httpCode}):\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
echo "\n";

// Test 4: Test with valid token but non-barber user
echo "======================================\n";
echo "Test 4: GET Dashboard Stats - Non-Barber User (Expected 404)\n";
echo "Note: Only valid if authenticated user is not a barber\n";
echo str_repeat("-", 50) . "\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl . $endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiToken,
    'Accept: application/json',
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Response (HTTP {$httpCode}):\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
echo "\n";

echo "======================================\n";
echo "Tests completed!\n";
echo "======================================\n";
