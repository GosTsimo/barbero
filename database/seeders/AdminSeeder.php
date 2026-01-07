<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Crée un compte administrateur par défaut.
     * 
     * Usage:
     *   php artisan db:seed --class=AdminSeeder
     *   php artisan migrate:fresh --seed
     *
     * @return void
     */
    public function run()
    {
        // Créer un admin avec les credentials par défaut
        User::firstOrCreate(
            ['email' => 'admin@barbero.local'],
            [
                'name' => 'Administrator',
                'password_hash' => Hash::make('AdminPassword123!'),
                'primary_role' => 'admin',
                'active_roles' => json_encode(['admin']),
                'is_active' => true,
                'is_deleted' => false,
                'language' => 'fr',
            ]
        );

        // Créer un deuxième admin optionnel pour la sauvegarde
        User::firstOrCreate(
            ['email' => 'super@barbero.local'],
            [
                'name' => 'Super Admin',
                'password_hash' => Hash::make('SuperAdmin123!'),
                'primary_role' => 'admin',
                'active_roles' => json_encode(['admin']),
                'is_active' => true,
                'is_deleted' => false,
                'language' => 'fr',
            ]
        );

        $this->command->info('✅ Comptes administrateur créés avec succès!');
        $this->command->info('');
        $this->command->info('Credentials:');
        $this->command->info('  Email: admin@barbero.local');
        $this->command->info('  Password: AdminPassword123!');
        $this->command->info('');
        $this->command->info('  Email: super@barbero.local');
        $this->command->info('  Password: SuperAdmin123!');
    }
}
