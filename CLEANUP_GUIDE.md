# Guide de Nettoyage de la Base de Données Barbero

## 📋 Description

Ce guide explique comment nettoyer votre base de données Barbero en supprimant les données temporaires et transactionnelles tout en conservant les données stables comme les catégories, services, et configurations.

---

## 🔍 Données Supprimées

### Logs et Audit
- `activity_logs` - Logs d'activité
- `audit_logs` - Logs d'audit
- `analytics_events` - Événements analytiques

### Utilisateurs et Authentification
- `users` - Tous les utilisateurs
- `user_sessions` - Sessions utilisateur
- `user_devices` - Appareils enregistrés
- `password_resets` - Demandes de réinitialisation
- `personal_access_tokens` - Tokens d'accès
- `oauth_tokens` - Tokens OAuth
- `device_tokens` - Tokens d'appareil
- `sessions` - Sessions Laravel

### Barbiers et Données Associées
- `barbers` - Profils barbiers
- `barber_availabilities` - Disponibilités
- `barber_holidays` - Congés
- `barber_earnings` - Gains générés
- `barber_services` - Services proposés
- `barber_specializations` - Spécialisations
- `barber_bank_accounts` - Comptes bancaires
- `blocked_times` - Temps bloqués

### Salons
- `salons` - Salons
- `salon_owner_profiles` - Profils propriétaires
- `salon_staff_members` - Personnel

### Réservations
- `reservations` - Réservations clients
- `reservation_service_items` - Services réservés
- `reservation_reviews` - Avis clients
- `appointments` - Rendez-vous

### Paiements
- `payments` - Paiements effectués
- `payment_methods` - Méthodes de paiement
- `invoices` - Factures

### Promotions
- `promotions` - Promotions
- `discount_codes` - Codes de réduction
- `user_vouchers` - Vouchers utilisateurs

### Notifications
- `notifications` - Notifications
- `notification_preferences` - Préférences de notification
- `push_notifications` - Notifications push

### Autres
- `business_metrics` - Métriques métier
- `failed_jobs` - Jobs échoués
- `jobs` - Jobs Laravel

---

## 💾 Données Conservées

Les données suivantes **NE SERONT PAS SUPPRIMÉES** :

### Configuration et Référentiels
- `categories` - Catégories de services ✓
- `services` - Services proposés ✓
- `service_categories` - Association services-catégories ✓

### Sécurité
- `roles` - Rôles RBAC ✓
- `permissions` - Permissons RBAC ✓
- `role_has_permissions` - Association rôles-permissions ✓
- `model_has_roles` - Association entités-rôles ✓
- `model_has_permissions` - Association entités-permissions ✓

### Administration
- `settings` - Paramètres globaux ✓
- `app_versions` - Versions d'application ✓
- `migrations` - Historique des migrations ✓
- `failed_migrations` - Migrations échouées ✓

---

## 🚀 Méthode 1: Script PHP

### Prérequis
- PHP >= 7.4
- PDO MySQL activé
- Variables d'environnement `.env` configurées

### Installation des variables d'environnement

Assurez-vous que votre fichier `.env` contient:

```env
DB_HOST=localhost
DB_USERNAME=root
DB_PASSWORD=
DB_DATABASE=barbero
```

### Exécution

```bash
cd barbero
php database_cleanup.php
```

### Output attendu

```
connexion à la base de données reussie
Contraintes de clés étrangères désactivées

===== TABLES À VIDER =====
✓ Table 'activity_logs' vidée
✓ Table 'audit_logs' vidée
...

===== TABLES CONSERVÉES =====
✓ Table 'categories' conservée
✓ Table 'services' conservée
...

===== RÉINITIALISATION DES AUTO-INCRÉMENTS =====
✓ Auto-increment de 'users' réinitialisé à 1
...

Nettoyage de la base de données réussi!
```

---

## 🚀 Méthode 2: Script SQL (MySQL)

### Via la ligne de commande

```bash
# Connexion à MySQL
mysql -h localhost -u root -p barbero < cleanup_database.sql

# Ou avec une base de données en ligne
mysql -h your-host -u your-user -p your-database < cleanup_database.sql
```

### Via PhpMyAdmin

1. Ouvrez PhpMyAdmin
2. Sélectionnez votre base de données "barbero"
3. Cliquez sur l'onglet "Importer"
4. Téléchargez le fichier `cleanup_database.sql`
5. Cliquez sur "Exécuter"

### Via un client MySQL (Workbench, DataGrip, etc.)

1. Ouvrez votre client MySQL
2. Connectez-vous à votre base de données
3. Ouvrez le fichier `cleanup_database.sql`
4. Exécutez le script

---

## ⚠️ AVERTISSEMENTS IMPORTANTS

### ⛔ AVANT DE COMMENCER

**Cette opération est IRRÉVERSIBLE !**

- **Faites une sauvegarde** de votre base de données avant d'exécuter le script
- **Vérifiez** que vous êtes connecté à la bonne base de données
- **Testez** d'abord sur une base de test si possible
- **Arrêtez** votre application pendant le nettoyage

### Commande de Sauvegarde

```bash
# Sauvegarde complète
mysqldump -h localhost -u root -p barbero > backup_$(date +%Y%m%d_%H%M%S).sql

# Ou
mysqldump -h your-host -u your-user -p your-database > backup_$(date +%Y%m%d_%H%M%S).sql
```

---

## 🔄 Procédure Recommandée

### Étape 1: Sauvegarde
```bash
mysqldump -h localhost -u root -p barbero > backup_before_cleanup.sql
```

### Étape 2: Vérification
- Vérifiez que la sauvegarde est correcte
- Listez les fichiers à exécuter

### Étape 3: Nettoyage
```bash
# Option PHP
php database_cleanup.php

# OU Option SQL
mysql -h localhost -u root -p barbero < cleanup_database.sql
```

### Étape 4: Vérification Post-Nettoyage
```sql
-- Vérifier que les tables principales sont vides
SELECT COUNT(*) as user_count FROM users;
SELECT COUNT(*) as barber_count FROM barbers;
SELECT COUNT(*) as reservation_count FROM reservations;

-- Vérifier que les données stables sont conservées
SELECT COUNT(*) as service_count FROM services;
SELECT COUNT(*) as category_count FROM categories;
```

---

## 📊 Statistiques Avant/Après

### Avant le nettoyage
- Tables avec données temporaires: ~35 tables
- Logs: potentiellement des millions d'enregistrements
- Utilisateurs: tous supprimés

### Après le nettoyage
- Tables vides: 30+ tables
- Tables conservées avec données: ~8 tables (catégories, services, rôles, permissions, etc.)
- Auto-incréments: réinitialisés
- Taille DB: considérablement réduite

---

## 🆘 Dépannage

### Erreur: "Access denied for user"
Vérifiez vos identifiants MySQL dans le fichier `.env`

```env
DB_HOST=localhost
DB_USERNAME=votre_user
DB_PASSWORD=votre_password
DB_DATABASE=barbero
```

### Erreur: "Table doesn't exist"
Les tableaux seront ignorées automatiquement. Cela n'affectera pas le nettoyage.

### Erreur: "Foreign key constraint fails"
Le script désactive automatiquement les contraintes. Vérifiez les logs pour les erreurs spécifiques.

### Base de données non nettoyée
1. Vérifiez que vous êtes connecté à la bonne base de données
2. Vérifiez les permissions de votre utilisateur MySQL
3. Consultez les logs d'erreur

---

## ✅ Checklist de Sécurité

- [ ] Sauvegarde effectuée et testée
- [ ] Base de données vérifiée
- [ ] Utilisateurs/permissions vérifiés
- [ ] Application arrêtée (recommandé)
- [ ] Temps disponible pour la récupération en cas de problème
- [ ] Script testé sur une base de tests (optionnel mais recommandé)

---

## 📞 Support

Si vous rencontrez des problèmes:

1. Consultez les logs de votre base de données
2. Réduisez le script SQL en petites parties pour identifier le problème
3. Vérifiez les permissions de votre utilisateur MySQL
4. Contactez votre équipe DevOps/DBA

---

## 🔗 Fichiers Associés

- `cleanup_database.sql` - Script SQL direct
- `database_cleanup.php` - Script PHP avec gestion d'erreurs
- `README.md` - Documentation générale

---

**Dernière mise à jour:** 2026-02-05
