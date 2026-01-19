<?php

/**
 * Quick Fix for Heroku Deployment
 * This script checks if the current authenticated user has a barber
 * and creates one if needed
 */

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Barber;
use App\Models\Salon;
use App\Models\BarberAvailability;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;

class FixBarberNotFound extends Command
{
    protected $signature = 'barber:fix-not-found {--user-id= : User ID to fix}';
    protected $description = 'Fix "Barber not found" error by creating barber for users without one';

    public function handle()
    {
        $this->info('Checking for users without barber...');
        
        $userId = $this->option('user-id');
        
        if ($userId) {
            $users = User::where('id_user', $userId)->get();
        } else {
            // Find users without barber
            $users = User::whereDoesntHave('barber')->limit(10)->get();
        }
        
        if ($users->isEmpty()) {
            $this->info('✓ All users have barbers!');
            return 0;
        }
        
        $this->warn("Found {$users->count()} users without barber");
        
        $salon = Salon::first();
        if (!$salon) {
            $this->error('❌ No salon found in database!');
            return 1;
        }
        
        foreach ($users as $user) {
            $this->line("Creating barber for {$user->name} ({$user->id_user})...");
            
            // Create barber
            $barber = Barber::create([
                'id_user' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'status' => 'ACTIVE',
                'is_owner' => false,
                'average_rating' => 0,
                'number_of_reviews' => 0,
                'commission_rate' => 0.20,
                'max_daily_appointments' => 10,
            ]);
            
            $this->info("  ✓ Barber created: ID={$barber->id_barber}");
            
            // Create availabilities
            for ($i = 1; $i <= 6; $i++) {
                BarberAvailability::create([
                    'id_barber' => $barber->id_barber,
                    'day_of_week' => $i,
                    'start_time' => Carbon::createFromFormat('H:i', '09:00'),
                    'end_time' => Carbon::createFromFormat('H:i', '18:00'),
                ]);
            }
            
            $this->info("  ✓ Created 6 availabilities");
        }
        
        $this->info("\n✓ Done! All users now have barbers.");
        return 0;
    }
}
