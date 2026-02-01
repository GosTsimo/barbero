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
        Schema::create('barber_client_preferences', function (Blueprint $table) {
            $table->id('id_preference');
            $table->unsignedBigInteger('id_barber');
            $table->unsignedBigInteger('id_client');
            $table->string('hair_style')->nullable()->comment('Style de coupe préféré');
            $table->string('clipper_size')->nullable()->comment('Taille de tondeuse préférée');
            $table->string('fade_style')->nullable()->comment('Style de dégradé préféré');
            $table->boolean('line_up')->default(false)->comment('Préfère les traits nets');
            $table->boolean('beard_trim')->default(false)->comment('Taille de barbe régulière');
            $table->text('special_instructions')->nullable()->comment('Instructions spéciales');
            $table->text('allergies')->nullable()->comment('Allergies ou sensibilités');
            $table->string('language')->default('FR')->comment('Langue préférée');
            $table->json('custom_preferences')->nullable()->comment('Préférences personnalisées supplémentaires');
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
            
            // Unique constraint - une seule préférence par barbier-client
            $table->unique(['id_barber', 'id_client']);
            
            // Indexes
            $table->index('id_client');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barber_client_preferences');
    }
};
