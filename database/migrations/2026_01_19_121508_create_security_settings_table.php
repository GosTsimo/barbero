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
        Schema::create('security_settings', function (Blueprint $table) {
            $table->id('id_security_setting');
            $table->unsignedBigInteger('id_user');
            $table->boolean('two_factor_enabled')->default(false);
            $table->enum('two_factor_method', ['sms', 'email', 'app'])->default('email');
            $table->string('two_factor_secret')->nullable();
            $table->boolean('login_notifications')->default(true);
            $table->boolean('profile_public')->default(false);
            $table->boolean('show_phone')->default(false);
            $table->boolean('show_email')->default(false);
            $table->timestamp('last_2fa_verification')->nullable();
            $table->timestamps();
            
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->unique('id_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_settings');
    }
};
