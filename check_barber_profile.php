#!/usr/bin/env php
<?php
/**
 * Script de vérification du profil Barber
 * Usage: php check_barber_profile.php
 */

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Barber;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

echo "\n" . str_repeat("=", 80) . "\n";
echo "  VÉRIFICATION DES PROFILS COIFFEURS\n";
echo str_repeat("=", 80) . "\n\n";

// Afficher tous les utilisateurs avec leur rôle et status
$users = User::with(['roles'])->get();

echo "📋 UTILISATEURS AVEC RÔLES:\n";
echo str_repeat("-", 80) . "\n";

foreach ($users as $user) {
    $roles = $user->roles->pluck('name')->join(', ') ?: '(aucun rôle)';
    $hasBarbierRole = $user->roles()->where('name', 'barber')->exists();
    $hasBarbierProfile = Barber::where('id_user', $user->id_user)->exists();
    
    echo "\n👤 ID: {$user->id_user} | Nom: {$user->name}\n";
    echo "   • Email: {$user->email}\n";
    echo "   • Rôle primaire: {$user->primary_role}\n";
    echo "   • Rôles: {$roles}\n";
    echo "   • ✅ Rôle 'barber' en base: " . ($hasBarbierRole ? "OUI" : "❌ NON") . "\n";
    echo "   • ✅ Profil Barber en base: " . ($hasBarbierProfile ? "OUI" : "❌ NON") . "\n";
    
    if ($hasBarbierProfile) {
        $barber = Barber::where('id_user', $user->id_user)->first();
        echo "   • ID Barber: {$barber->id_barber}\n";
        echo "   • Salon: {$barber->salon->name} (ID: {$barber->salon->id_salon})\n";
        echo "   • Services: {$barber->services()->count()} services\n";
    }
}

echo "\n\n" . str_repeat("-", 80) . "\n";
echo "🔍 ANALYSE:\n";
echo str_repeat("-", 80) . "\n\n";

$barbersWithoutProfile = User::where('primary_role', 'barber')
    ->whereDoesntHave('barberProfile')
    ->count();

echo "❌ Coiffeurs SANS profil Barber: {$barbersWithoutProfile}\n";

// Vérifier la table barber_services
echo "\n📊 STATISTIQUES:\n";
$totalBarbers = Barber::count();
$totalServices = DB::table('barber_services')->count();
$barbersWithServices = Barber::has('services')->count();

echo "   • Total coiffeurs: {$totalBarbers}\n";
echo "   • Total associations barber_services: {$totalServices}\n";
echo "   • Coiffeurs avec services: {$barbersWithServices}\n";

echo "\n" . str_repeat("=", 80) . "\n";
echo "  SOLUTION:\n";
echo str_repeat("=", 80) . "\n\n";

if ($barbersWithoutProfile > 0) {
    echo "⚠️  PROBLÈME DÉTECTÉ: Certains coiffeurs n'ont pas de profil Barber!\n\n";
    echo "SOLUTIONS:\n";
    echo "1. Créer manuellement le profil avec:\n";
    echo "   php artisan tinker\n";
    echo "   > \$barber = App\\Models\\Barber::create(['id_user' => USER_ID, 'id_salon' => SALON_ID]);\n\n";
    echo "2. Vérifier la migration:\n";
    echo "   php artisan migrate:fresh --seed\n\n";
    echo "3. Vérifier la relation User -> Barber dans le modèle User\n";
} else {
    echo "✅ Tous les coiffeurs ont un profil Barber configuré!\n";
}

echo "\n" . str_repeat("=", 80) . "\n\n";
