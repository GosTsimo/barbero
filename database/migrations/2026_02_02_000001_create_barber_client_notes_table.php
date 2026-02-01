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
        Schema::create('barber_client_notes', function (Blueprint $table) {
            $table->id('id_note');
            $table->unsignedBigInteger('id_barber');
            $table->unsignedBigInteger('id_client');
            $table->text('note_content');
            $table->string('note_type')->default('general')->comment('Type de note: general, medical, preference, behavior, follow_up');
            $table->boolean('is_private')->default(false)->comment('Note privée visible uniquement par le barbier');
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_barber')
                ->references('id_barber')
                ->on('barbers')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
            $table->foreign('id_client')
                ->references('id_clients')
                ->on('clients')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
            // Indexes
            $table->index(['id_barber', 'id_client']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barber_client_notes');
    }
};
