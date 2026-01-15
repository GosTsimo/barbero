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
        Schema::table('activity_logs', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('activity_logs', 'action')) {
                $table->string('action')->nullable()->after('log_name');
            }
            
            if (!Schema::hasColumn('activity_logs', 'status')) {
                $table->enum('status', ['pending', 'success', 'failed'])->default('success')->after('user_agent');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            if (Schema::hasColumn('activity_logs', 'action')) {
                $table->dropColumn('action');
            }
            
            if (Schema::hasColumn('activity_logs', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
