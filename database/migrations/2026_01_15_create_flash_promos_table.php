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
        Schema::create('flash_promos', function (Blueprint $table) {
            $table->id('id_flash_promo');
            $table->foreignId('id_barber')->constrained('barbers', 'id_barber')->onDelete('cascade');
            $table->integer('discount_percentage');
            $table->json('services')->nullable();
            $table->date('valid_until');
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_promos');
    }
};
