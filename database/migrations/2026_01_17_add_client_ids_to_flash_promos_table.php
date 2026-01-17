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
        Schema::table('flash_promos', function (Blueprint $table) {
            $table->json('client_ids')->nullable()->after('services');
            $table->boolean('is_bulk_promo')->default(false)->after('client_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flash_promos', function (Blueprint $table) {
            $table->dropColumn(['client_ids', 'is_bulk_promo']);
        });
    }
};
