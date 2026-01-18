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
        Schema::table('portfolio_images', function (Blueprint $table) {
            $table->string('public_id')->nullable()->after('image_url');
            $table->string('thumbnail_url')->nullable()->after('public_id');
            $table->string('medium_url')->nullable()->after('thumbnail_url');
            $table->integer('width')->nullable()->after('medium_url');
            $table->integer('height')->nullable()->after('width');
            $table->integer('size')->nullable()->after('height');
            $table->string('format', 10)->nullable()->after('size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolio_images', function (Blueprint $table) {
            $table->dropColumn([
                'public_id',
                'thumbnail_url',
                'medium_url',
                'width',
                'height',
                'size',
                'format',
            ]);
        });
    }
};
