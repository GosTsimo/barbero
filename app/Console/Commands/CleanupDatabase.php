<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class CleanupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:cleanup 
                            {--force : Skip confirmation}
                            {--dry-run : Show what will be deleted without executing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Nettoie la base de données en supprimant les données temporaires et conservant les données stables';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Afficher l'avertissement
        $this->showWarning();

        if (!$this->option('force') && !$this->confirm('Êtes-vous sûr de vouloir continuer?')) {
            $this->info('Opération annulée.');
            return 1;
        }

        // Vérifier si c'est un dry-run
        $isDryRun = $this->option('dry-run');
        if ($isDryRun) {
            $this->info('Mode DRY-RUN: Aucune modification ne sera effectuée.');
        }

        // Désactiver les contraintes de clés étrangères
        if (!$isDryRun) {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        }
        $this->info('Contraintes de clés étrangères désactivées');

        // Tables à vider
        $tablesToTruncate = [
            // Logs et audit
            'activity_logs' => 'Logs d\'activité',
            'audit_logs' => 'Logs d\'audit',
            'analytics_events' => 'Événements analytiques',
            
            // Utilisateurs et authentification
            'users' => 'Utilisateurs',
            'user_sessions' => 'Sessions utilisateur',
            'password_resets' => 'Réinitialisations de mot de passe',
            'personal_access_tokens' => 'Tokens d\'accès personnel',
            'oauth_tokens' => 'Tokens OAuth',
            'user_devices' => 'Appareils utilisateur',
            'device_tokens' => 'Tokens d\'appareil',
            'sessions' => 'Sessions',
            
            // Barbiers
            'barbers' => 'Barbiers',
            'barber_availabilities' => 'Disponibilités barbiers',
            'barber_holidays' => 'Congés barbiers',
            'barber_earnings' => 'Gains barbiers',
            'barber_services' => 'Services barbiers',
            'barber_specializations' => 'Spécialisations barbiers',
            'barber_bank_accounts' => 'Comptes bancaires barbiers',
            'blocked_times' => 'Temps bloqués',
            
            // Salons
            'salons' => 'Salons',
            'salon_owner_profiles' => 'Profils propriétaires salon',
            'salon_staff_members' => 'Personnel salon',
            
            // Réservations
            'reservations' => 'Réservations',
            'reservation_service_items' => 'Services réservés',
            'reservation_reviews' => 'Avis clients',
            'appointments' => 'Rendez-vous',
            
            // Paiements
            'payments' => 'Paiements',
            'payment_methods' => 'Méthodes de paiement',
            'invoices' => 'Factures',
            
            // Promotions
            'promotions' => 'Promotions',
            'discount_codes' => 'Codes de réduction',
            'user_vouchers' => 'Vouchers utilisateurs',
            
            // Notifications
            'notifications' => 'Notifications',
            'notification_preferences' => 'Préférences de notification',
            'push_notifications' => 'Notifications push',
            
            // Autres
            'business_metrics' => 'Métriques métier',
            'failed_jobs' => 'Jobs échoués',
            'jobs' => 'Jobs',
        ];

        $this->line('');
        $this->info('===== TABLES À VIDER =====');

        foreach ($tablesToTruncate as $table => $description) {
            try {
                if ($this->tableExists($table)) {
                    if (!$isDryRun) {
                        DB::statement("TRUNCATE TABLE `$table`");
                    }
                    $this->line("  <fg=green>✓</> $description ($table)");
                } else {
                    $this->line("  <fg=yellow>⊘</> $description ($table) [n'existe pas]");
                }
            } catch (\Exception $e) {
                $this->line("  <fg=red>✗</> $description ($table) - Erreur: " . $e->getMessage());
            }
        }

        // Tables à conserver
        $tablesToKeep = [
            'categories' => 'Catégories',
            'services' => 'Services',
            'service_categories' => 'Service-Catégories',
            'roles' => 'Rôles',
            'permissions' => 'Permissions',
            'role_has_permissions' => 'Rôles-Permissions',
            'model_has_roles' => 'Entités-Rôles',
            'model_has_permissions' => 'Entités-Permissions',
            'settings' => 'Paramètres',
            'app_versions' => 'Versions app',
            'migrations' => 'Migrations',
            'failed_migrations' => 'Migrations échouées',
        ];

        $this->line('');
        $this->info('===== TABLES CONSERVÉES =====');

        foreach ($tablesToKeep as $table => $description) {
            if ($this->tableExists($table)) {
                $count = DB::table($table)->count();
                $this->line("  <fg=green>✓</> $description ($table) - $count enregistrements");
            } else {
                $this->line("  <fg=yellow>⊘</> $description ($table) [n'existe pas]");
            }
        }

        // Réinitialiser les auto-incréments
        if (!$isDryRun) {
            $this->line('');
            $this->info('===== RÉINITIALISATION DES AUTO-INCRÉMENTS =====');

            $autoIncrementTables = [
                'users',
                'barbers',
                'salons',
                'reservations',
                'payments',
                'activity_logs',
                'audit_logs',
            ];

            foreach ($autoIncrementTables as $table) {
                try {
                    if ($this->tableExists($table)) {
                        DB::statement("ALTER TABLE `$table` AUTO_INCREMENT = 1");
                        $this->line("  <fg=green>✓</> Auto-increment de '$table' réinitialisé");
                    }
                } catch (\Exception $e) {
                    $this->line("  <fg=yellow>⊘</> Impossible de réinitialiser '$table'");
                }
            }

            // Réactiver les contraintes de clés étrangères
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        }

        $this->line('');
        $this->line(str_repeat('=', 50));
        
        if ($isDryRun) {
            $this->info('Mode DRY-RUN: Aucune modification n\'a été effectuée.');
        } else {
            $this->info('Nettoyage de la base de données réussi!');
        }

        $this->info('===== RÉSUMÉ =====');
        $this->info('• Données temporaires supprimées');
        $this->info('• Utilisateurs supprimés');
        $this->info('• Barbiers supprimés');
        $this->info('• Réservations supprimées');
        $this->info('• Paiements supprimés');
        $this->info('• Données stables conservées (catégories, services, etc.)');
        $this->line(str_repeat('=', 50));

        return 0;
    }

    /**
     * Affiche l'avertissement de sécurité.
     */
    private function showWarning(): void
    {
        $this->line('');
        $this->warn('⛔ AVERTISSEMENT: CETTE OPÉRATION EST IRRÉVERSIBLE! ⛔');
        $this->line('');
        $this->info('Cette commande va:');
        $this->line('  • Supprimer TOUS les utilisateurs');
        $this->line('  • Supprimer TOUTES les réservations');
        $this->line('  • Supprimer TOUS les paiements');
        $this->line('  • Supprimer TOUS les logs');
        $this->line('  • Supprimer TOUS les barbiers');
        $this->line('  • Supprimer TOUS les salons');
        $this->line('');
        $this->info('Cette commande va CONSERVER:');
        $this->line('  ✓ Catégories et services');
        $this->line('  ✓ Rôles et permissions');
        $this->line('  ✓ Configurations globales');
        $this->line('');
        $this->warn('Assurez-vous d\'avoir une sauvegarde récente avant de continuer!');
        $this->line('');
    }

    /**
     * Vérifie si une table existe.
     *
     * @param string $table
     * @return bool
     */
    private function tableExists(string $table): bool
    {
        return DB::select(
            DB::raw("SHOW TABLES LIKE '$table'")
        ) ? true : false;
    }
}
