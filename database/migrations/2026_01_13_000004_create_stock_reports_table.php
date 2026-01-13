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
        Schema::create('stock_reports', function (Blueprint $table) {
            $table->id('id_report');
            $table->unsignedBigInteger('id_product');
            $table->unsignedBigInteger('id_salon');
            $table->unsignedBigInteger('id_reported_by');
            $table->string('reason');
            $table->enum('status', ['active', 'resolved'])->default('active');
            $table->dateTime('reported_at');
            $table->dateTime('resolved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('id_product')
                ->references('id_product')
                ->on('products')
                ->onDelete('cascade');

            $table->foreign('id_salon')
                ->references('id_salon')
                ->on('salons')
                ->onDelete('cascade');

            $table->foreign('id_reported_by')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_reports');
    }
};
