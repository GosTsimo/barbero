<?php
/**
 * Script de nettoyage de la base de données
 * Supprime les données temporaires et conserve les données stables (catégories, services, etc.)
 */

// Configuration
$host = getenv('DB_HOST') ?? 'localhost';
$user = getenv('DB_USERNAME') ?? 'root';
$password = getenv('DB_PASSWORD') ?? '';
$database = getenv('DB_DATABASE') ?? 'barbero';

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "connexion à la base de données reussie\n";
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}

// Désactiver les contraintes de clés étrangères temporairement
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
echo "Contraintes de clés étrangères désactivées\n";

// Tables à vider (données temporaires/transactionnelles)
// Basé sur le schéma réel de la base de données
$tablesToTruncate = [
    // Logs et audit
    'activity_logs',
    'audit_logs',
    'analytics_events',
    
    // Utilisateurs et authentification
    'users',
    'sessions',
    'password_reset_tokens',
    'personal_access_tokens',
    
    // Barbiers (données utilisateurs)
    'barbers',
    'barber_availabilities',
    'barber_holidays',
    'barber_earnings',
    'barber_services',
    'barber_specializations',
    'barber_bank_accounts',
    
    // Salons
    'salons',
    'salon_owner_profiles',
    'salon_staff_members',
    
    // Clients
    'clients',
    
    // Réservations et services
    'reservations',
    'reservation_service_items',
    'reviews',
    'review_photos',
    
    // Paiements et transactions
    'payments',
    'payment_methods',
    'invoices',
    'transactions',
    'transaction_logs',
    
    // Promotions temporaires
    'promotions',
    'promotion_codes',
    'promotion_usage',
    
    // Notifications
    'notifications',
    'notification_preferences',
    'notification_logs',
    
    // Sécurité
    'security_settings',
    'security_logs',
    
    // Autres données transactionnelles
    'blocked_times',
    'business_metrics',
    'working_hours',
    'calendar_events',
    'client_notes',
    'service_history',
];

// Tables à conserver (données stables/configuration)
$tablesToKeep = [
    // Configuration et données stables
    'categories',
    'services',
    'roles',
    'permissions',
    'role_has_permissions',
    'model_has_roles',
    'model_has_permissions',
    'model_has_permissions',
    'settings',
    'app_versions',
    'migrations',
    'failed_migrations',
    
    // Données système/cache
    'cache',
    'cache_locks',
    'personal_data_deletion_records',
];

echo "\n===== TABLES À VIDER =====\n";
foreach ($tablesToTruncate as $table) {
    try {
        // Vérifier si la table existe
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            $pdo->exec("TRUNCATE TABLE `$table`");
            echo "✓ Table '$table' vidée\n";
        } else {
            echo "⊘ Table '$table' n'existe pas (ignorée)\n";
        }
    } catch (Exception $e) {
        echo "✗ Erreur en vidant '$table': " . $e->getMessage() . "\n";
    }
}

echo "\n===== TABLES CONSERVÉES =====\n";
foreach ($tablesToKeep as $table) {
    try {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            echo "✓ Table '$table' conservée\n";
        } else {
            echo "⊘ Table '$table' n'existe pas\n";
        }
    } catch (Exception $e) {
        echo "✗ Erreur en vérifiant '$table': " . $e->getMessage() . "\n";
    }
}

// Réactiver les contraintes de clés étrangères
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "\nContraintes de clés étrangères réactivées\n";

// Réinitialiser les auto-incréments
echo "\n===== RÉINITIALISATION DES AUTO-INCRÉMENTS =====\n";
$autoIncrementTables = [
    'users' => 1,
    'barbers' => 1,
    'salons' => 1,
    'clients' => 1,
    'reservations' => 1,
    'payments' => 1,
    'reviews' => 1,
];

foreach ($autoIncrementTables as $table => $startValue) {
    try {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            $pdo->exec("ALTER TABLE `$table` AUTO_INCREMENT = $startValue");
            echo "✓ Auto-increment de '$table' réinitialisé à $startValue\n";
        }
    } catch (Exception $e) {
        echo "✗ Erreur en réinitialisant auto-increment de '$table': " . $e->getMessage() . "\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "Nettoyage de la base de données réussi!\n";
echo "===== RÉSUMÉ =====\n";
echo "• Données temporaires et utilisateurs supprimées\n";
echo "• Données stables (catégories, services, etc.) conservées\n";
echo "• Auto-incréments réinitialisés\n";
echo str_repeat("=", 50) . "\n";

$pdo = null;
?>
