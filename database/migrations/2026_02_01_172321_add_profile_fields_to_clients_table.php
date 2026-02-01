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
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('is_guest');
            $table->string('preferred_service')->nullable()->after('date_of_birth');
            $table->string('profile_picture_url')->nullable()->after('preferences');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['gender', 'preferred_service', 'profile_picture_url']);
        });
    }
};
