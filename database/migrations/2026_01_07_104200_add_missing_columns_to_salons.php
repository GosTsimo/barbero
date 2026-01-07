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
        Schema::table('salons', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('salons', 'capacity')) {
                $table->integer('capacity')->nullable()->after('price_range');
            }
            
            if (!Schema::hasColumn('salons', 'address')) {
                $table->string('address')->after('description');
            }
            
            if (!Schema::hasColumn('salons', 'city')) {
                $table->string('city')->after('address');
            }
            
            if (!Schema::hasColumn('salons', 'postal_code')) {
                $table->string('postal_code')->nullable()->after('city');
            }
            
            if (!Schema::hasColumn('salons', 'latitude')) {
                $table->decimal('latitude', 10, 8)->nullable()->after('postal_code');
            }
            
            if (!Schema::hasColumn('salons', 'longitude')) {
                $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            }
            
            if (!Schema::hasColumn('salons', 'phone')) {
                $table->string('phone')->after('longitude');
            }
            
            if (!Schema::hasColumn('salons', 'email')) {
                $table->string('email')->after('phone');
            }
            
            if (!Schema::hasColumn('salons', 'website')) {
                $table->string('website')->nullable()->after('email');
            }
            
            if (!Schema::hasColumn('salons', 'currency')) {
                $table->string('currency', 3)->default('EUR')->after('website');
            }
            
            if (!Schema::hasColumn('salons', 'cancellation_window_hours')) {
                $table->integer('cancellation_window_hours')->default(24)->after('currency');
            }
            
            if (!Schema::hasColumn('salons', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('cancellation_window_hours');
            }
            
            if (!Schema::hasColumn('salons', 'status')) {
                $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED', 'SUSPENDED'])->default('PENDING')->after('is_active');
            }
            
            if (!Schema::hasColumn('salons', 'rating')) {
                $table->decimal('rating', 3, 2)->default(0)->after('status');
            }
            
            if (!Schema::hasColumn('salons', 'total_reviews')) {
                $table->integer('total_reviews')->default(0)->after('rating');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salons', function (Blueprint $table) {
            // Drop columns if they exist
            if (Schema::hasColumn('salons', 'capacity')) {
                $table->dropColumn('capacity');
            }
            if (Schema::hasColumn('salons', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('salons', 'city')) {
                $table->dropColumn('city');
            }
            if (Schema::hasColumn('salons', 'postal_code')) {
                $table->dropColumn('postal_code');
            }
            if (Schema::hasColumn('salons', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('salons', 'longitude')) {
                $table->dropColumn('longitude');
            }
            if (Schema::hasColumn('salons', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('salons', 'email')) {
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('salons', 'website')) {
                $table->dropColumn('website');
            }
            if (Schema::hasColumn('salons', 'currency')) {
                $table->dropColumn('currency');
            }
            if (Schema::hasColumn('salons', 'cancellation_window_hours')) {
                $table->dropColumn('cancellation_window_hours');
            }
            if (Schema::hasColumn('salons', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('salons', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('salons', 'rating')) {
                $table->dropColumn('rating');
            }
            if (Schema::hasColumn('salons', 'total_reviews')) {
                $table->dropColumn('total_reviews');
            }
        });
    }
};
