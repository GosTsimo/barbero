<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Remplir les device_id null avec des UUIDs générés
        DB::table('user_devices')
            ->whereNull('device_id')
            ->each(function ($device) {
                DB::table('user_devices')
                    ->where('id_device', $device->id_device)
                    ->update(['device_id' => Str::uuid()->toString()]);
            });

        // Remplir les device_name null avec une valeur par défaut
        DB::table('user_devices')
            ->whereNull('device_name')
            ->each(function ($device) {
                $deviceType = $device->device_type;
                DB::table('user_devices')
                    ->where('id_device', $device->id_device)
                    ->update(['device_name' => ucfirst($deviceType) . ' Device']);
            });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Pas de rollback nécessaire
    }
};
