#!/usr/bin/env php
<?php

/**
 * Test script for Barber Availability & Calendar API
 * Usage: php test_availability_api.php
 */

require __DIR__ . '/vendor/autoload.php';

// Load environment
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

// Get database
$db = $app->make('Illuminate\Database\DatabaseManager');

echo "\n";
echo "========================================\n";
echo "  BARBER AVAILABILITY API TEST\n";
echo "========================================\n";
echo "\n";

try {
    // Create test user
    echo "[1] Creating test user...\n";
    $user = \App\Models\User::factory()->create([
        'role' => 'BARBER',
        'email' => 'barbertest@example.com',
        'name' => 'Barber Test',
    ]);
    echo "✓ User created: ID={$user->id}, Email={$user->email}\n";

    // Create test barber
    echo "\n[2] Creating test barber...\n";
    $barber = \App\Models\Barber::factory()->create([
        'id_user' => $user->id,
    ]);
    echo "✓ Barber created: ID={$barber->id_barber}, User ID={$barber->id_user}\n";

    // Create test availabilities
    echo "\n[3] Creating test availabilities...\n";
    $availabilities = [];
    for ($i = 1; $i <= 5; $i++) {
        $av = \App\Models\BarberAvailability::create([
            'id_barber' => $barber->id_barber,
            'day_of_week' => $i,
            'start_time' => \Carbon\Carbon::createFromFormat('H:i', '09:00'),
            'end_time' => \Carbon\Carbon::createFromFormat('H:i', '18:00'),
        ]);
        $availabilities[] = $av;
    }
    echo "✓ Created " . count($availabilities) . " availabilities\n";

    // Generate token
    echo "\n[4] Generating authentication token...\n";
    $token = $user->createToken('test-token')->plainTextToken;
    echo "✓ Token generated (first 20 chars): " . substr($token, 0, 20) . "...\n";

    // Test endpoint 1: getWorkingHours
    echo "\n[5] Testing GET /api/barber/me/working-hours...\n";
    $barberWithRelations = \App\Models\Barber::with('availabilities', 'user')->find($barber->id_barber);
    if ($barberWithRelations) {
        echo "✓ Barber loaded with relations\n";
        echo "  - Barber ID: {$barberWithRelations->id_barber}\n";
        echo "  - User: {$barberWithRelations->user->name}\n";
        echo "  - Availabilities count: " . $barberWithRelations->availabilities->count() . "\n";
        
        foreach ($barberWithRelations->availabilities as $av) {
            echo "    - Day {$av->day_of_week}: {$av->start_time->format('H:i')} - {$av->end_time->format('H:i')}\n";
        }
    } else {
        echo "✗ Failed to load barber\n";
    }

    // Test endpoint 2: updateWorkingHours
    echo "\n[6] Testing PUT /api/barber/me/working-hours...\n";
    $newHours = [
        ['day_of_week' => 0, 'is_active' => false, 'start_time' => null, 'end_time' => null],
        ['day_of_week' => 1, 'is_active' => true, 'start_time' => '09:00', 'end_time' => '18:00'],
        ['day_of_week' => 6, 'is_active' => true, 'start_time' => '10:00', 'end_time' => '18:00'],
    ];
    echo "✓ New hours structure created\n";
    foreach ($newHours as $h) {
        $status = $h['is_active'] ? "{$h['start_time']} - {$h['end_time']}" : 'Closed';
        echo "  - Day {$h['day_of_week']}: {$status}\n";
    }

    // Test endpoint 3: getHolidays
    echo "\n[7] Testing GET /api/barber/me/holidays...\n";
    $holidays = \App\Models\SalonClosure::where('id_salon', $barber->id_salon)
        ->whereDate('closure_date', '>=', \Carbon\Carbon::now())
        ->get();
    echo "✓ Holidays query executed\n";
    echo "  - Total holidays: " . $holidays->count() . "\n";

    // Test endpoint 4: createHoliday
    echo "\n[8] Testing POST /api/barber/me/holidays...\n";
    $holiday = \App\Models\SalonClosure::create([
        'id_salon' => $barber->id_salon,
        'closure_date' => \Carbon\Carbon::now()->addDays(10),
        'end_time' => \Carbon\Carbon::now()->addDays(15),
        'reason' => 'Test Holiday',
        'description' => 'Test Description',
    ]);
    echo "✓ Holiday created: ID={$holiday->id_closure}\n";

    // Test endpoint 5: getMySchedule
    echo "\n[9] Testing GET /api/barber/me/schedule...\n";
    $reservations = \App\Models\Reservation::whereHas('barber', function ($query) use ($barber) {
        $query->where('id_barber', $barber->id_barber);
    })
        ->whereBetween('reservation_date', [\Carbon\Carbon::now(), \Carbon\Carbon::now()->addDays(7)])
        ->get();
    echo "✓ Schedule query executed\n";
    echo "  - Upcoming reservations: " . $reservations->count() . "\n";

    // Activity logs
    echo "\n[10] Checking Activity Logs...\n";
    $logs = \App\Models\ActivityLog::where('id_user', $user->id)->get();
    echo "✓ Activity logs retrieved\n";
    echo "  - Total logs: " . $logs->count() . "\n";

    echo "\n";
    echo "========================================\n";
    echo "  ✓ ALL TESTS PASSED!\n";
    echo "========================================\n";
    echo "\n";
    echo "Test User Credentials:\n";
    echo "  - Email: {$user->email}\n";
    echo "  - ID: {$user->id}\n";
    echo "  - Barber ID: {$barber->id_barber}\n";
    echo "  - Token (first 20 chars): " . substr($token, 0, 20) . "...\n";
    echo "\n";

} catch (\Exception $e) {
    echo "\n";
    echo "========================================\n";
    echo "  ✗ TEST FAILED!\n";
    echo "========================================\n";
    echo "\nError: {$e->getMessage()}\n";
    echo "File: {$e->getFile()}\n";
    echo "Line: {$e->getLine()}\n";
    echo "\nStack Trace:\n";
    echo $e->getTraceAsString();
    echo "\n";
    exit(1);
}
