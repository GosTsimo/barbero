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
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id('id_preference');
            $table->unsignedBigInteger('id_user');
            
            // Notifications
            $table->boolean('notifications')->default(true);
            $table->boolean('email_updates')->default(true);
            $table->boolean('sms_reminders')->default(true);
            $table->boolean('promotional_offers')->default(false);
            
            // Interface preferences
            $table->enum('theme_mode', ['light', 'dark'])->default('light');
            $table->string('language', 5)->default('fr');
            $table->string('timezone')->default('Africa/Casablanca');
            $table->string('color_scheme', 50)->default('blue');
            $table->string('date_format', 20)->default('DD/MM/YYYY');
            $table->enum('time_format', ['12h', '24h'])->default('24h');
            
            // Account preferences
            $table->boolean('auto_booking_confirmation')->default(false);
            $table->enum('profile_visibility', ['public', 'private', 'friends'])->default('public');
            $table->boolean('show_online_status')->default(true);
            
            // Timestamps
            $table->timestamps();
            
            // Foreign key
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
            
            // Unique constraint
            $table->unique('id_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
