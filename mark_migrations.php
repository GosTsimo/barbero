<?php

use Illuminate\Support\Facades\DB;

DB::table('migrations')->insertOrIgnore([
    ['migration' => '2026_02_01_000023_create_client_subscriptions_table', 'batch' => 26],
    ['migration' => '2026_02_01_000026_create_business_metrics_table', 'batch' => 26]
]);

echo "Migration records updated successfully!\n";

$result = DB::table('migrations')
    ->whereIn('migration', [
        '2026_02_01_000023_create_client_subscriptions_table',
        '2026_02_01_000026_create_business_metrics_table'
    ])
    ->get();

echo "Current migrations:\n";
foreach ($result as $migration) {
    echo "- {$migration->migration} (batch: {$migration->batch})\n";
}
