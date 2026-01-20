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
        Schema::create('salon_images', function (Blueprint $table) {
            $table->id('id_salon_image');
            $table->unsignedBigInteger('id_salon');
            $table->string('image_url', 500);
            $table->string('public_id', 255)->unique(); // Cloudinary public_id
            $table->string('alt_text', 255)->nullable();
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_logo')->default(false);
            $table->boolean('is_cover')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamps();

            $table->foreign('id_salon')->references('id_salon')->on('salons')->onDelete('cascade');
            $table->index('id_salon');
            $table->index('display_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salon_images');
    }
};
