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
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id('id_notification_preference');
            $table->unsignedBigInteger('id_user')->unique();

            // Email Notifications
            $table->boolean('email_enabled')->default(true);
            $table->boolean('email_new_booking')->default(true);
            $table->boolean('email_booking_cancelled')->default(true);
            $table->boolean('email_booking_rescheduled')->default(true);
            $table->boolean('email_reminder_before')->default(true);
            $table->boolean('email_client_message')->default(true);
            $table->boolean('email_promotions')->default(false);

            // SMS Notifications
            $table->boolean('sms_enabled')->default(true);
            $table->boolean('sms_new_booking')->default(true);
            $table->boolean('sms_booking_cancelled')->default(true);
            $table->boolean('sms_booking_rescheduled')->default(true);
            $table->boolean('sms_reminder_before')->default(true);
            $table->boolean('sms_client_message')->default(false);
            $table->boolean('sms_promotions')->default(false);

            // Push Notifications
            $table->boolean('push_enabled')->default(true);
            $table->boolean('push_new_booking')->default(true);
            $table->boolean('push_booking_cancelled')->default(true);
            $table->boolean('push_booking_rescheduled')->default(true);
            $table->boolean('push_reminder_before')->default(true);
            $table->boolean('push_client_message')->default(true);
            $table->boolean('push_promotions')->default(true);

            // In-App Notifications
            $table->boolean('in_app_enabled')->default(true);
            $table->boolean('in_app_sound_enabled')->default(true);
            $table->boolean('in_app_vibration_enabled')->default(true);

            // Quiet Hours
            $table->boolean('quiet_hours_enabled')->default(false);
            $table->time('quiet_hours_start_time')->nullable();
            $table->time('quiet_hours_end_time')->nullable();

            $table->timestamps();

            // Foreign key
            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');

            // Indexes
            $table->index('id_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
