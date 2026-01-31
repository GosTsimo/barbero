<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Check reservations and their clients
$reservations = DB::table('reservations as r')
    ->join('clients as c', 'r.id_client', 'c.id_clients')
    ->leftJoin('users as u', 'c.id_user', 'u.id_user')
    ->select(
        'r.id_reservation',
        'r.id_client',
        'c.id_user',
        'c.name as client_name',
        'c.is_guest',
        'c.guest_phone',
        'u.name as user_name',
        'u.phone_number'
    )
    ->whereIn('r.id_reservation', [17, 18])
    ->get();

echo "=== Client Data for Reservations ===\n\n";
foreach ($reservations as $res) {
    echo "Reservation ID: {$res->id_reservation}\n";
    echo "  Client ID: {$res->id_client}\n";
    echo "  User ID: {$res->id_user}\n";
    echo "  Client Name: {$res->client_name}\n";
    echo "  Is Guest: {$res->is_guest}\n";
    echo "  Guest Phone: {$res->guest_phone}\n";
    echo "  User Name: {$res->user_name}\n";
    echo "  User Phone: {$res->phone_number}\n";
    echo "\n";
}

// Check all clients to see which have names
echo "\n=== All Clients Summary ===\n\n";
$clients = DB::table('clients')
    ->select('id_clients', 'name', 'is_guest', 'id_user')
    ->get();

foreach ($clients as $client) {
    $status = $client->is_guest ? '(GUEST)' : '(REGISTERED)';
    echo "Client {$client->id_clients}: {$client->name} {$status}\n";
}
?>
