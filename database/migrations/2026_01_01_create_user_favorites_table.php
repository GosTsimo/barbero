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
        Schema::create('user_favorites', function (Blueprint $table) {
            $table->bigIncrements('id_favorite');
            
            // Foreign keys
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('salon_id');
            
            // Favorite status and metadata
            $table->enum('category', ['FAVORITE', 'RECENT', 'RECOMMENDED'])->default('FAVORITE');
            $table->text('notes')->nullable()->comment('Notes personnelles du client sur ce salon');
            $table->tinyInteger('rating_personal')->nullable()->comment('Note personnelle du client (1-5)');
            
            // Visit tracking
            $table->integer('visit_count')->default(0)->comment('Nombre de visites dans ce salon');
            $table->timestamp('last_visited')->nullable()->comment('Dernière visite');
            
            // Notification preference
            $table->boolean('is_notified')->default(true)->comment('Recevoir les notifications de ce salon');
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->unique(['user_id', 'salon_id'], 'uq_user_salon')->comment('Un utilisateur ne peut mettre un salon en favori qu\'une fois');
            $table->index('user_id', 'fk_user_favorites_users_idx');
            $table->index('salon_id', 'fk_user_favorites_salons_idx');
            $table->index('category', 'idx_category');
            $table->index('last_visited', 'idx_last_visited');
            
            // Foreign key constraints
            $table->foreign('user_id', 'fk_user_favorites_users')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            
            $table->foreign('salon_id', 'fk_user_favorites_salons')
                ->references('id_salon')
                ->on('salons')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_favorites');
    }
};
