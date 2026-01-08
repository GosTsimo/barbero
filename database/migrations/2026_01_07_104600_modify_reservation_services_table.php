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
        // Modify the reservation_services table to add missing columns
        Schema::table('reservation_services', function (Blueprint $table) {
            if (!Schema::hasColumn('reservation_services', 'price_at_booking')) {
                $table->decimal('price_at_booking', 8, 2)->nullable()->after('id_promotion');
            }
            if (!Schema::hasColumn('reservation_services', 'discounted_price')) {
                $table->decimal('discounted_price', 8, 2)->nullable()->after('price_at_booking');
            }
            if (!Schema::hasColumn('reservation_services', 'duration_at_booking')) {
                $table->integer('duration_at_booking')->nullable()->after('discounted_price');
            }
            if (!Schema::hasColumn('reservation_services', 'order_index')) {
                $table->tinyInteger('order_index')->default(0)->after('duration_at_booking');
            }
            if (!Schema::hasColumn('reservation_services', 'status')) {
                $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending')->after('order_index');
            }
            if (!Schema::hasColumn('reservation_services', 'start_time')) {
                $table->time('start_time')->nullable()->after('status');
            }
            if (!Schema::hasColumn('reservation_services', 'end_time')) {
                $table->time('end_time')->nullable()->after('start_time');
            }
            if (!Schema::hasColumn('reservation_services', 'created_at')) {
                $table->timestamps();
            }
            // Make id_barber nullable
            if (Schema::hasColumn('reservation_services', 'id_barber')) {
                $table->unsignedBigInteger('id_barber')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is a modification migration, no need to drop
    }
};
