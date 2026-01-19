#!/usr/bin/env php
<?php

/**
 * Debug script - Check User-Barber relationship
 * php check_user_barber.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

echo "\n";
echo "════════════════════════════════════════════════════════════════\n";
echo "  USER-BARBER RELATIONSHIP DEBUG\n";
echo "════════════════════════════════════════════════════════════════\n";
echo "\n";

use App\Models\User;
use App\Models\Barber;

try {
    // Get first barber user
    echo "[1] Searching for users with barber role...\n";
    $users = User::where('primary_role', 'BARBER')->limit(5)->get();
    
    if ($users->isEmpty()) {
        echo "⚠️  No users with BARBER role found\n";
        echo "\n[2] Searching for users with any barber entry...\n";
        $barberUsers = Barber::with('user')->limit(5)->get();
        
        if ($barberUsers->isEmpty()) {
            echo "❌ No barbers found at all!\n";
            echo "\nYou need to create a barber first:\n";
            echo "1. Create a user\n";
            echo "2. Create a barber linked to that user\n";
            exit(1);
        }
        
        $users = $barberUsers->pluck('user')->unique();
    }

    foreach ($users as $user) {
        echo "\n───────────────────────────────────────────────────────────────\n";
        echo "User: {$user->name} (ID: {$user->id_user})\n";
        echo "───────────────────────────────────────────────────────────────\n";
        
        // Check barber
        $barber = Barber::where('id_user', $user->id_user)->first();
        
        if ($barber) {
            echo "✓ Barber found: ID={$barber->id_barber}\n";
            echo "  - Salon ID: {$barber->id_salon}\n";
            echo "  - Status: {$barber->status}\n";
            
            // Check availabilities
            $availabilities = $barber->availabilities()->get();
            echo "  - Availabilities: {$availabilities->count()}\n";
            
            foreach ($availabilities as $av) {
                echo "    • Day {$av->day_of_week}: {$av->start_time->format('H:i')} - {$av->end_time->format('H:i')}\n";
            }
        } else {
            echo "❌ NO BARBER FOUND for this user!\n";
            echo "\nTo fix this, run:\n";
            echo "php artisan tinker\n";
            echo "\$user = User::find({$user->id_user});\n";
            echo "\$salon = Salon::first();\n";
            echo "\$barber = Barber::create([\n";
            echo "  'id_user' => \$user->id_user,\n";
            echo "  'id_salon' => \$salon->id_salon,\n";
            echo "  'status' => 'ACTIVE',\n";
            echo "  'is_owner' => false,\n";
            echo "  'average_rating' => 0,\n";
            echo "  'number_of_reviews' => 0,\n";
            echo "  'commission_rate' => 0.20,\n";
            echo "  'max_daily_appointments' => 10,\n";
            echo "]);\n";
        }
    }

    echo "\n════════════════════════════════════════════════════════════════\n";
    echo "  END OF DEBUG\n";
    echo "════════════════════════════════════════════════════════════════\n";
    echo "\n";

} catch (\Exception $e) {
    echo "\n❌ Error: {$e->getMessage()}\n";
    echo "File: {$e->getFile()}\n";
    echo "Line: {$e->getLine()}\n\n";
    exit(1);
}
