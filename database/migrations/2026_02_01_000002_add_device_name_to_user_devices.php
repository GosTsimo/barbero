<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_devices', function (Blueprint $table) {
            // Ajouter la colonne device_name si elle n'existe pas
            if (!Schema::hasColumn('user_devices', 'device_name')) {
                $table->string('device_name')->nullable()->comment('Nom personnalisé de l\'appareil')->after('device_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_devices', function (Blueprint $table) {
            if (Schema::hasColumn('user_devices', 'device_name')) {
                $table->dropColumn('device_name');
            }
        });
    }
};
