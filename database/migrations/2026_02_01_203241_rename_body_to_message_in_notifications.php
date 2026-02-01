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
        Schema::table('notifications', function (Blueprint $table) {
            // Renommer body en message
            if (Schema::hasColumn('notifications', 'body')) {
                $table->renameColumn('body', 'message');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Renommer message en body
            if (Schema::hasColumn('notifications', 'message')) {
                $table->renameColumn('message', 'body');
            }
        });
    }
};
