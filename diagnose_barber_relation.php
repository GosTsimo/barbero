<?php
/**
 * Script de diagnostic pour vérifier la relation User → Barber
 * 
 * Exécution: php artisan tinker < diagnose_barber_relation.php
 * Ou depuis le projet: php -r "$(cat diagnose_barber_relation.php)"
 */

echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║          DIAGNOSTIC: Vérifier les relations User-Barber        ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// 1. Vérifier les utilisateurs
echo "📋 [ÉTAPE 1] Tous les utilisateurs:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$users = \App\Models\User::all(['id_user', 'name', 'email', 'role']);
if ($users->isEmpty()) {
    echo "❌ ERREUR: Aucun utilisateur trouvé!\n\n";
} else {
    echo $users->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
}

// 2. Vérifier les barbers
echo "📋 [ÉTAPE 2] Tous les barbers:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$barbers = \App\Models\Barber::all(['id_barber', 'id_user', 'id_salon', 'status']);
if ($barbers->isEmpty()) {
    echo "❌ AUCUN BARBER TROUVÉ DANS LA BASE DE DONNÉES!\n";
    echo "   → C'est le problème! Aucun barber n'est créé!\n\n";
} else {
    echo $barbers->toJson(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";
}

// 3. Faire la jointure User-Barber
echo "🔍 [ÉTAPE 3] Jointure User ↔ Barber (qui a un barber?):\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$usersWithBarbers = \App\Models\User::leftJoin('barbers', 'users.id_user', '=', 'barbers.id_user')
    ->select(
        'users.id_user',
        'users.name',
        'users.email',
        'users.role',
        'barbers.id_barber',
        'barbers.id_salon',
        'barbers.status'
    )
    ->get();

foreach ($usersWithBarbers as $user) {
    echo sprintf(
        "User #%d: %s (%s) → Barber: %s\n",
        $user->id_user,
        $user->name,
        $user->email,
        $user->id_barber ? "✓ Oui (#" . $user->id_barber . ")" : "❌ NON (null)"
    );
}
echo "\n";

// 4. Lister les utilisateurs SANS barber
echo "⚠️  [ÉTAPE 4] Utilisateurs SANS barber (problème!):\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$usersWithoutBarber = \App\Models\User::whereNotExists(function ($query) {
    $query->select(\DB::raw(1))
        ->from('barbers')
        ->whereColumn('users.id_user', '=', 'barbers.id_user');
})->get(['id_user', 'name', 'email', 'role']);

if ($usersWithoutBarber->isEmpty()) {
    echo "✓ Tous les utilisateurs ont un barber!\n\n";
} else {
    echo "❌ Ces utilisateurs N'ONT PAS de barber:\n";
    foreach ($usersWithoutBarber as $user) {
        echo sprintf("   - User #%d: %s (%s)\n", $user->id_user, $user->name, $user->email);
    }
    echo "\n";
}

// 5. Vérifier pour l'utilisateur actuellement connecté
echo "👤 [ÉTAPE 5] Utilisateur actuellement connecté:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$auth = \Auth::user();
if (!$auth) {
    echo "❌ ERREUR: Aucun utilisateur authentifié!\n";
    echo "   → Connecte-toi d'abord via /api/login\n\n";
} else {
    echo sprintf("✓ Connecté en tant que: %s (ID: %d)\n", $auth->name, $auth->id_user);
    
    $barber = \App\Models\Barber::where('id_user', $auth->id_user)->first();
    
    if ($barber) {
        echo sprintf("✓ Barber trouvé: #%d\n", $barber->id_barber);
        echo "   → GET /api/barber/me/working-hours devrait fonctionner!\n\n";
    } else {
        echo "❌ Pas de barber associé!\n";
        echo "   → GET /api/barber/me/working-hours retournera: Barber not found\n";
        echo "   → Solution: `php artisan barber:fix-not-found`\n\n";
    }
}

// 6. Requête SQL équivalente
echo "🔧 [ÉTAPE 6] Requête SQL équivalente:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "SELECT * FROM users u\n";
echo "LEFT JOIN barbers b ON u.id_user = b.id_user\n";
echo "WHERE u.id_user IS NOT NULL;\n\n";

// 7. Statistiques
echo "📊 [ÉTAPE 7] Statistiques:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$totalUsers = \App\Models\User::count();
$totalBarbers = \App\Models\Barber::count();
$usersWithBarberCount = \App\Models\User::whereHas('barber')->count();
$usersWithoutBarberCount = $totalUsers - $usersWithBarberCount;

echo sprintf("Total utilisateurs: %d\n", $totalUsers);
echo sprintf("Total barbers: %d\n", $totalBarbers);
echo sprintf("Utilisateurs avec barber: %d\n", $usersWithBarberCount);
echo sprintf("Utilisateurs SANS barber: %d ❌\n", $usersWithoutBarberCount);
echo sprintf("Ratio: %.1f%%\n", $totalUsers > 0 ? ($usersWithBarberCount / $totalUsers) * 100 : 0);

echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║                    FIN DU DIAGNOSTIC                           ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// 8. Recommandations
echo "💡 [RECOMMANDATIONS]\n";
echo "━━━━━━━━━━━━━━━━━━━━━\n\n";

if ($usersWithoutBarberCount > 0) {
    echo "1️⃣  CRÉER LES BARBERS MANQUANTS:\n";
    echo "   php artisan barber:fix-not-found\n\n";
    
    echo "2️⃣  OU MANUELLEMENT (pour chaque utilisateur sans barber):\n";
    echo "   php artisan tinker\n";
    echo "   \$barber = Barber::create([\n";
    echo "       'id_user' => USER_ID,\n";
    echo "       'id_salon' => 1,\n";
    echo "       'status' => 'ACTIVE',\n";
    echo "       'is_owner' => false,\n";
    echo "       'average_rating' => 0,\n";
    echo "       'number_of_reviews' => 0,\n";
    echo "       'commission_rate' => 0.20,\n";
    echo "   ]);\n";
    echo "   exit()\n\n";
} else {
    echo "✓ Tous les utilisateurs ont un barber associé!\n";
    echo "   Aucun action nécessaire.\n\n";
}

exit(0);
