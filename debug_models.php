#!/usr/bin/env php
<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

echo "\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "  MODEL KEYS & RELATIONSHIPS CHECK\n";
echo "═══════════════════════════════════════════════════════════\n";
echo "\n";

// Check User model
$user = new \App\Models\User();
echo "[1] User Model:\n";
echo "  - Primary Key: " . $user->getKeyName() . "\n";
echo "  - Table: " . $user->getTable() . "\n";
echo "  - Key Value (from table column): id_user\n";

// Check Barber model
$barber = new \App\Models\Barber();
echo "\n[2] Barber Model:\n";
echo "  - Primary Key: " . $barber->getKeyName() . "\n";
echo "  - Table: " . $barber->getTable() . "\n";
echo "  - Key Value (from table column): id_barber\n";

// Try to find a barber in database
echo "\n[3] Database Check:\n";
$firstBarber = \App\Models\Barber::first();
if ($firstBarber) {
    echo "  ✓ Barber found: ID={$firstBarber->id_barber}\n";
    echo "  - User ID (foreign key): {$firstBarber->id_user}\n";
    
    // Try to load user
    $relatedUser = $firstBarber->user;
    if ($relatedUser) {
        echo "  ✓ User relation loaded: {$relatedUser->name}\n";
    } else {
        echo "  ❌ User relation returned NULL\n";
        echo "     Checking database directly...\n";
        $userFromDb = \App\Models\User::find($firstBarber->id_user);
        if ($userFromDb) {
            echo "     ✓ User exists in database: {$userFromDb->name}\n";
        } else {
            echo "     ❌ User does not exist (orphaned barber)\n";
        }
    }
} else {
    echo "  ❌ No barber found\n";
}

// Check all users with barbers
echo "\n[4] Users with Barbers:\n";
$usersWithBarbers = \App\Models\User::with('barber')->whereHas('barber')->get();
echo "  Total: {$usersWithBarbers->count()}\n";

if ($usersWithBarbers->count() > 0) {
    foreach ($usersWithBarbers->take(5) as $u) {
        echo "  - {$u->name} (ID: {$u->id_user}) → Barber ID: {$u->barber->id_barber}\n";
    }
}

// Check all users without barbers
echo "\n[5] Users WITHOUT Barbers:\n";
$usersWithoutBarbers = \App\Models\User::whereDoesntHave('barber')->limit(5)->get();
echo "  Total: {$usersWithoutBarbers->count()}\n";

if ($usersWithoutBarbers->count() > 0) {
    foreach ($usersWithoutBarbers as $u) {
        echo "  - {$u->name} (ID: {$u->id_user})\n";
    }
    echo "\n  To create a barber for one of these users:\n";
    echo "  \$user = User::find({$usersWithoutBarbers->first()->id_user});\n";
    echo "  \$salon = Salon::first();\n";
    echo "  \$barber = Barber::create([\n";
    echo "    'id_user' => \$user->id_user,\n";
    echo "    'id_salon' => \$salon->id_salon,\n";
    echo "    'status' => 'ACTIVE',\n";
    echo "    'is_owner' => false,\n";
    echo "  ]);\n";
}

echo "\n═══════════════════════════════════════════════════════════\n";
