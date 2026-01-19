<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            $table->integer('min_booking_delay_hours')->default(24)->after('max_daily_appointments');
            $table->boolean('walk_in_enabled')->default(false)->after('min_booking_delay_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('barbers', function (Blueprint $table) {
            $table->dropColumn(['min_booking_delay_hours', 'walk_in_enabled']);
        });
    }
};
