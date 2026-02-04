<?php

/**
 * ============================================================================
 * Test Script for Available Slots API
 * Usage: php test_available_slots_api.php [salon_id] [service_id] [barber_id] [date]
 * ============================================================================
 */

// Configuration
$baseUrl = getenv('APP_URL') ?? 'http://localhost:8000';
$salonId = $argv[1] ?? 12;
$serviceId = $argv[2] ?? 15;
$barberId = $argv[3] ?? 6;
$date = $argv[4] ?? date('Y-m-d');

// Colors for console output
$colors = [
    'reset' => "\033[0m",
    'red' => "\033[91m",
    'green' => "\033[92m",
    'yellow' => "\033[93m",
    'blue' => "\033[94m",
    'cyan' => "\033[96m",
];

function colorize($text, $color) {
    global $colors;
    return $colors[$color] . $text . $colors['reset'];
}

function printHeader($title) {
    global $colors;
    echo "\n" . colorize(str_repeat("=", 80), 'blue') . "\n";
    echo colorize($title, 'cyan') . "\n";
    echo colorize(str_repeat("=", 80), 'blue') . "\n\n";
}

function printTest($testName) {
    echo colorize("[TEST] " . $testName, 'yellow') . "\n";
}

function printSuccess($message) {
    echo colorize("✅ " . $message, 'green') . "\n";
}

function printError($message) {
    echo colorize("❌ " . $message, 'red') . "\n";
}

function printInfo($message) {
    echo colorize("ℹ️  " . $message, 'cyan') . "\n";
}

/**
 * Make HTTP request to the API
 */
function makeRequest($method, $url, $data = null) {
    $ch = curl_init($url);
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    return [
        'status' => $httpCode,
        'body' => json_decode($response, true),
        'raw' => $response,
        'error' => $error,
    ];
}

/**
 * Format and display response
 */
function displayResponse($response) {
    echo "Response Status: " . colorize($response['status'], 
        $response['status'] >= 200 && $response['status'] < 300 ? 'green' : 'red') . "\n\n";
    
    echo "Response Body:\n";
    echo json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";
}

// ============================================================================
// Main Script
// ============================================================================

printHeader("Available Slots API Test Suite");

echo colorize("Configuration:\n", 'cyan');
echo "  Base URL: " . $baseUrl . "\n";
echo "  Salon ID: " . $salonId . "\n";
echo "  Service ID: " . $serviceId . "\n";
echo "  Barber ID: " . $barberId . "\n";
echo "  Date: " . $date . "\n\n";

// Test 1: Valid Request
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Valid Request");

$url = "$baseUrl/api/v1/client/salons/$salonId/services/$serviceId/barbers/$barberId/available-slots?date=$date";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 200 && $response['body']['success']) {
    printSuccess("Request succeeded");
    printInfo("Available slots: " . $response['body']['data']['total_slots']);
} else {
    printError("Request failed");
}

// Test 2: Missing Date Parameter
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Missing Date Parameter (should fail with 422)");

$url = "$baseUrl/api/v1/client/salons/$salonId/services/$serviceId/barbers/$barberId/available-slots";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 422) {
    printSuccess("Correctly returned 422 error");
} else {
    printError("Expected 422, got " . $response['status']);
}

// Test 3: Past Date (should fail with 422)
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Past Date (should fail with 422)");

$pastDate = date('Y-m-d', strtotime('-10 days'));
$url = "$baseUrl/api/v1/client/salons/$salonId/services/$serviceId/barbers/$barberId/available-slots?date=$pastDate";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 422) {
    printSuccess("Correctly returned 422 error for past date");
} else {
    printError("Expected 422, got " . $response['status']);
}

// Test 4: Non-existent Salon (should fail with 404)
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Non-existent Salon (should fail with 404)");

$url = "$baseUrl/api/v1/client/salons/99999/services/$serviceId/barbers/$barberId/available-slots?date=$date";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 404) {
    printSuccess("Correctly returned 404 error");
} else {
    printError("Expected 404, got " . $response['status']);
}

// Test 5: Non-existent Barber (should fail with 404)
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Non-existent Barber (should fail with 404)");

$url = "$baseUrl/api/v1/client/salons/$salonId/services/$serviceId/barbers/99999/available-slots?date=$date";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 404) {
    printSuccess("Correctly returned 404 error");
} else {
    printError("Expected 404, got " . $response['status']);
}

// Test 6: Legacy Route
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Legacy Route (v1/salons)");

$url = "$baseUrl/api/v1/salons/$salonId/services/$serviceId/barbers/$barberId/available-slots?date=$date";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 200 && $response['body']['success']) {
    printSuccess("Legacy route works correctly");
} else {
    printError("Legacy route failed");
}

// Test 7: Tomorrow's Date
echo colorize("\n" . str_repeat("-", 80) . "\n", 'yellow');
printTest("Tomorrow's Date");

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$url = "$baseUrl/api/v1/client/salons/$salonId/services/$serviceId/barbers/$barberId/available-slots?date=$tomorrow";
printInfo("GET " . $url);
echo "\n";

$response = makeRequest('GET', $url);
displayResponse($response);

if ($response['status'] === 200) {
    if ($response['body']['success']) {
        printSuccess("Request for tomorrow succeeded");
        printInfo("Available slots: " . $response['body']['data']['total_slots']);
    } else {
        printInfo("No slots available: " . $response['body']['message']);
    }
} else {
    printError("Request failed with status " . $response['status']);
}

// Summary
echo colorize("\n" . str_repeat("=", 80) . "\n", 'blue');
echo colorize("Tests Completed\n", 'cyan');
echo colorize(str_repeat("=", 80) . "\n", 'blue');

?>
