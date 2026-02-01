<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = [
    'client_subscriptions',
    'service_packages',
    'scheduled_reminders',
    'business_metrics',
    'user_recommendations',
    'service_price_history'
];

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        Schema::dropIfExists($table);
        echo "Dropped table: $table\n";
    }
}

echo "All tables cleaned!\n";
