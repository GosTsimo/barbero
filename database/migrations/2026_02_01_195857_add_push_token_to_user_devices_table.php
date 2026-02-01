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
        Schema::table('user_devices', function (Blueprint $table) {
            // Ajouter les colonnes pour push notifications
            if (!Schema::hasColumn('user_devices', 'push_token')) {
                $table->string('push_token')->nullable()->after('device_name');
            }
            if (!Schema::hasColumn('user_devices', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('push_token');
            }
            if (!Schema::hasColumn('user_devices', 'last_used_at')) {
                $table->timestamp('last_used_at')->nullable()->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_devices', function (Blueprint $table) {
            // Supprimer les colonnes ajoutées
            if (Schema::hasColumn('user_devices', 'push_token')) {
                $table->dropColumn('push_token');
            }
            if (Schema::hasColumn('user_devices', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('user_devices', 'last_used_at')) {
                $table->dropColumn('last_used_at');
            }
        });
    }
};
