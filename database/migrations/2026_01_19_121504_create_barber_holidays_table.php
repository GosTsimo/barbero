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
        Schema::create('barber_holidays', function (Blueprint $table) {
            $table->id('id_barber_holiday'); // Primary key
            $table->unsignedBigInteger('id_barber'); // Foreign key to barbers
            $table->date('start_date'); // Date de début du congé
            $table->date('end_date'); // Date de fin du congé
            $table->string('reason', 100); // Raison (Vacation, Sick leave, etc.)
            $table->text('description')->nullable(); // Description détaillée
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // Statut du congé
            $table->softDeletes(); // Soft delete column
            $table->timestamps();

            // Foreign key
            $table->foreign('id_barber')
                ->references('id_barber')
                ->on('barbers')
                ->onDelete('cascade');

            // Indexes
            $table->index('id_barber');
            $table->index('start_date');
            $table->index('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barber_holidays');
    }
};
