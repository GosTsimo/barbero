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
        // Drop if they exist (in case of re-run)
        Schema::dropIfExists('portfolio_tags');
        Schema::dropIfExists('portfolio_tools');
        Schema::dropIfExists('portfolio_products');
        Schema::dropIfExists('portfolio_techniques');
        Schema::dropIfExists('portfolio_images');
        Schema::dropIfExists('portfolios');

        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_barber');
            $table->foreign('id_barber')->references('id_barber')->on('barbers')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->string('main_image');
            $table->string('category')->nullable();
            $table->string('style')->nullable();
            $table->string('hair_type')->nullable();
            $table->unsignedBigInteger('service_id')->nullable();
            $table->foreign('service_id')->references('id_service')->on('services')->onDelete('set null');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->foreign('client_id')->references('id_clients')->on('clients')->onDelete('set null');
            $table->integer('duration_minutes')->nullable();
            $table->boolean('is_public')->default(true);
            $table->boolean('in_lookbook')->default(false);
            $table->integer('views_count')->default(0);
            $table->integer('likes_count')->default(0);
            $table->integer('saves_count')->default(0);
            $table->integer('shares_count')->default(0);
            $table->float('average_rating')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            
            $table->index('id_barber');
            $table->index('category');
            $table->index('is_public');
            $table->index('published_at');
        });

        Schema::create('portfolio_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios', 'id')->onDelete('cascade');
            $table->string('image_url');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portfolio_techniques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios', 'id')->onDelete('cascade');
            $table->string('technique_name');
            $table->timestamps();
        });

        Schema::create('portfolio_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios', 'id')->onDelete('cascade');
            $table->string('product_name');
            $table->timestamps();
        });

        Schema::create('portfolio_tools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios', 'id')->onDelete('cascade');
            $table->string('tool_name');
            $table->timestamps();
        });

        Schema::create('portfolio_tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios', 'id')->onDelete('cascade');
            $table->string('tag_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_tags');
        Schema::dropIfExists('portfolio_tools');
        Schema::dropIfExists('portfolio_products');
        Schema::dropIfExists('portfolio_techniques');
        Schema::dropIfExists('portfolio_images');
        Schema::dropIfExists('portfolios');
    }
};
