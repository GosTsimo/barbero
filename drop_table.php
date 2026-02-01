<?php

use Illuminate\Support\Facades\DB;

DB::statement('DROP TABLE IF EXISTS business_metrics');
echo "business_metrics table dropped\n";
