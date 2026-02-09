-- ============================================================================
-- SCRIPT DE NETTOYAGE DE LA BASE DE DONNEES BARBERO
-- Supprime les données temporaires, garde les données stables
-- ============================================================================

-- Désactiver les contraintes de clés étrangères
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================================
-- 1. VIDER LES TABLES DE LOGS ET AUDIT
-- ============================================================================
TRUNCATE TABLE `activity_logs`;
TRUNCATE TABLE `audit_logs`;
TRUNCATE TABLE `analytics_events`;

-- ============================================================================
-- 2. VIDER LES TABLES D'UTILISATEURS ET AUTHENTIFICATION
-- ============================================================================
TRUNCATE TABLE `password_reset_tokens`;
TRUNCATE TABLE `personal_access_tokens`;
TRUNCATE TABLE `sessions`;
TRUNCATE TABLE `security_settings`;

-- ============================================================================
-- 3. VIDER LES TABLES DE BARBERS
-- ============================================================================
TRUNCATE TABLE `barber_availabilities`;
TRUNCATE TABLE `barber_holidays`;
TRUNCATE TABLE `barber_earnings`;
TRUNCATE TABLE `barber_services`;
TRUNCATE TABLE `barber_specializations`;
TRUNCATE TABLE `barber_bank_accounts`;
TRUNCATE TABLE `blocked_times`;
TRUNCATE TABLE `barbers`;

-- ============================================================================
-- 4. VIDER LES TABLES DE SALONS
-- ============================================================================
TRUNCATE TABLE `salon_owner_profiles`;
TRUNCATE TABLE `salon_staff_members`;
TRUNCATE TABLE `salons`;

-- ============================================================================
-- 5. VIDER LES TABLES DE RÉSERVATIONS ET SERVICES
-- ============================================================================
TRUNCATE TABLE `review_photos`;
TRUNCATE TABLE `reviews`;
TRUNCATE TABLE `reservation_products`;
TRUNCATE TABLE `reservation_service_items`;
TRUNCATE TABLE `reservations`;

-- ============================================================================
-- 6. VIDER LES TABLES DE PAIEMENTS
-- ============================================================================
TRUNCATE TABLE `invoices`;
TRUNCATE TABLE `payment_methods`;
TRUNCATE TABLE `payments`;

-- ============================================================================
-- 7. VIDER LES TABLES DE PROMOTIONS
-- ============================================================================
TRUNCATE TABLE `flash_promos`;
TRUNCATE TABLE `promotions`;

-- ============================================================================
-- 8. VIDER LES TABLES DE NOTIFICATIONS
-- ============================================================================
TRUNCATE TABLE `notification_preferences`;
TRUNCATE TABLE `notifications`;

-- ============================================================================
-- 9. VIDER LES AUTRES TABLES TRANSACTIONNELLES
-- ============================================================================
TRUNCATE TABLE `loyalty_points`;
TRUNCATE TABLE `referrals`;
TRUNCATE TABLE `client_subscriptions`;
TRUNCATE TABLE `stock_movements`;
TRUNCATE TABLE `stock_reports`;
TRUNCATE TABLE `order_items`;
TRUNCATE TABLE `inventory_orders`;
TRUNCATE TABLE `messages`;
TRUNCATE TABLE `conversations`;
TRUNCATE TABLE `scheduled_reminders`;
TRUNCATE TABLE `salon_status_history`;
TRUNCATE TABLE `salon_closures`;
TRUNCATE TABLE `portfolio_images`;
TRUNCATE TABLE `portfolio_likes`;
TRUNCATE TABLE `portfolio_saves`;
TRUNCATE TABLE `portfolio_products`;
TRUNCATE TABLE `portfolio_tags`;
TRUNCATE TABLE `portfolio_techniques`;
TRUNCATE TABLE `portfolio_tools`;
TRUNCATE TABLE `portfolios`;
TRUNCATE TABLE `lookbook_posts`;
TRUNCATE TABLE `client_gallery`;
TRUNCATE TABLE `service_price_history`;
TRUNCATE TABLE `service_packages`;
TRUNCATE TABLE `service_variants`;
TRUNCATE TABLE `service_features`;
TRUNCATE TABLE `opening_hours_exceptions`;
TRUNCATE TABLE `salon_availabilities`;
TRUNCATE TABLE `inventory`;
TRUNCATE TABLE `role_user`;
TRUNCATE TABLE `data_retention_policies`;
TRUNCATE TABLE `system_logs`;
TRUNCATE TABLE `flash_promos`;
TRUNCATE TABLE `pre_registrations`;

-- ============================================================================
-- 10. VIDER LES DONNÉES UTILISATEURS (GARDE LA TABLE STRUCTURE)
-- ============================================================================
TRUNCATE TABLE `user_preferences`;
TRUNCATE TABLE `clients`;
TRUNCATE TABLE `users`;

-- ============================================================================
-- 11. VIDER LES MÉTRIQUES MÉTIER
-- ============================================================================
TRUNCATE TABLE `business_metrics`;

-- ============================================================================
-- 12. TABLES CONSERVÉES (DONNÉES STABLES) - NE PAS TOUCHER
-- ============================================================================
-- ✓ categories - maintenue
-- ✓ services - maintenue  
-- ✓ service_categories - maintenue
-- ✓ roles - maintenue
-- ✓ permissions - maintenue
-- ✓ role_has_permissions - maintenue
-- ✓ model_has_roles - maintenue
-- ✓ model_has_permissions - maintenue
-- ✓ settings - maintenue
-- ✓ app_versions - maintenue
-- ✓ migrations - maintenue
-- ✓ failed_migrations - maintenue

-- ============================================================================
-- RÉINITIALISER LES AUTO_INCREMENT
-- ============================================================================
ALTER TABLE `users` AUTO_INCREMENT = 1;
ALTER TABLE `clients` AUTO_INCREMENT = 1;
ALTER TABLE `barbers` AUTO_INCREMENT = 1;
ALTER TABLE `salons` AUTO_INCREMENT = 1;
ALTER TABLE `reservations` AUTO_INCREMENT = 1;
ALTER TABLE `payments` AUTO_INCREMENT = 1;
ALTER TABLE `activity_logs` AUTO_INCREMENT = 1;
ALTER TABLE `audit_logs` AUTO_INCREMENT = 1;
ALTER TABLE `notifications` AUTO_INCREMENT = 1;

-- Réactiver les contraintes de clés étrangères
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- RÉSUMÉ DU NETTOYAGE
-- ============================================================================
-- Supprimé:
--   • Tous les logs (activity_logs, audit_logs, analytics_events)
--   • Tous les utilisateurs et sessions
--   • Tous les barbiers et leurs données associées
--   • Tous les salons et propriétaires
--   • Toutes les réservations et rendez-vous
--   • Tous les paiements et factures
--   • Toutes les promotions et vouchers
--   • Toutes les notifications
--   • Tous les jobs échoués
--
-- Conservé:
--   • Catégories de services
--   • Services proposés
--   • Rôles et permissions
--   • Paramètres globaux
--   • Versions d'application
--   • Migrations
-- ============================================================================

SELECT 'Nettoyage de la base de données réussi!' AS Status;
