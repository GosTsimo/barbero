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
        Schema::table('clients', function (Blueprint $table) {
            // Augmenter la taille des colonnes hair_type et beard_type
            $table->string('hair_type', 255)->nullable()->change();
            $table->string('beard_type', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            // Revenir à la taille originale si nécessaire
            $table->string('hair_type')->nullable()->change();
            $table->string('beard_type')->nullable()->change();
        });
    }
};
