<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TruncateAllTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Désactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Lister toutes les tables à vider (en ordre inverse des dépendances)
        $tables = [
            'personal_access_tokens',
            'activity_logs',
            'audit_logs',
            'user_consents',
            'security_settings',
            'user_preferences',
            'user_devices',
            'user_external_accounts',
            'user_favorites',
            'role_user',
            'user_sessions',
            'notification_preferences',
            'clients',
            'salon_staff',
            'barber_services',
            'barber_specializations',
            'barber_holidays',
            'barber_availabilities',
            'barber_bank_accounts',
            'barber_earnings',
            'barbers',
            'portfolio_images',
            'portfolio_likes',
            'portfolio_products',
            'portfolio_saves',
            'portfolio_tools',
            'portfolios',
            'portfolio_tags',
            'portfolio_techniques',
            'review_photos',
            'reviews',
            'reservation_products',
            'reservation_service_items',
            'reservations',
            'lookbook_posts',
            'loyalty_points',
            'messages',
            'conversations',
            'invoices',
            'inventory_orders',
            'inventory',
            'suppliers',
            'products',
            'flash_promos',
            'data_retention_policies',
            'client_subscriptions',
            'client_gallery',
            'cache_locks',
            'cache',
            'business_metrics',
            'blocked_times',
            'barber_specializations',
            'salon_status_history',
            'salon_images',
            'salon_closures',
            'salon_availabilities',
            'salons',
            'salon_owners',
            'service_variants',
            'service_price_history',
            'service_packages',
            'service_features',
            'services',
            'service_categories',
            'referrals',
            'pre_registrations',
            'scheduled_reminders',
            'sessions',
            'stock_reports',
            'stock_movements',
            'subscriptions',
            'system_logs',
            'notifications',
            'opening_hours_exceptions',
            'order_items',
            'orders',
            'payments',
            'payment_methods',
            'promotions',
            'reason_codes',
            'analytics_events',
            'app_versions',
            'users',
        ];

        foreach ($tables as $table) {
            if (DB::getSchemaBuilder()->hasTable($table)) {
                DB::table($table)->truncate();
                $this->command->info("✅ Vidée : $table");
            }
        }

        // Réactiver les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('✅ Toutes les tables sont vidées ! Structure conservée.');
    }
}
