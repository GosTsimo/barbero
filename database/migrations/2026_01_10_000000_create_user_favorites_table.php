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
            $table->id('id_favorite');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('salon_id');
            $table->string('category')->default('FAVORITE')->comment('FAVORITE, RECENT, RECOMMENDED');
            $table->text('notes')->nullable();
            $table->integer('rating_personal')->nullable()->comment('1-5 stars');
            $table->integer('visit_count')->default(0);
            $table->timestamp('last_visited')->nullable();
            $table->boolean('is_notified')->default(true);
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('salon_id')
                ->references('id_salon')
                ->on('salons')
                ->onDelete('cascade');

            // Indexes
            $table->index('user_id');
            $table->index('salon_id');
            $table->index(['user_id', 'salon_id']);
            $table->index('category');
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
