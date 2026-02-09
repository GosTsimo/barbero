# 🧹 Nettoyage de Base de Données Barbero - Utilisation Rapide

## 3 Façons de Nettoyer Votre Base de Données

---

## 1️⃣ Via Laravel Artisan Command (RECOMMANDÉ)

### Installation
Le fichier `CleanupDatabase.php` doit être dans: `app/Console/Commands/`

### Utilisation

```bash
# Format standard (demandera confirmation)
php artisan db:cleanup

# Forcer sans confirmation
php artisan db:cleanup --force

# Voir ce qui sera supprimé sans rien exécuter
php artisan db:cleanup --dry-run

# Voir et forcer
php artisan db:cleanup --force --dry-run
```

### Exemple Output
```
⛔ AVERTISSEMENT: CETTE OPÉRATION EST IRRÉVERSIBLE! ⛔

Cette commande va:
  • Supprimer TOUS les utilisateurs
  • Supprimer TOUTES les réservations
  • Supprimer TOUS les paiements
  • Supprimer TOUS les logs
  ...

Êtes-vous sûr de vouloir continuer? (yes/no) [no]:
> yes

===== TABLES À VIDER =====
  ✓ Logs d'activité (activity_logs)
  ✓ Logs d'audit (audit_logs)
  ✓ Utilisateurs (users)
  ...

===== TABLES CONSERVÉES =====
  ✓ Catégories (categories) - 15 enregistrements
  ✓ Services (services) - 42 enregistrements
  ...

Nettoyage de la base de données réussi!
```

---

## 2️⃣ Via Script PHP Direct

### Utilisation

```bash
cd barbero
php database_cleanup.php
```

### Prérequis
- Variables d'environnement `.env` configurées
- PHP 7.4+

### Exemple Output
```
connexion à la base de données reussie
Contraintes de clés étrangères désactivées

===== TABLES À VIDER =====
✓ Table 'activity_logs' vidée
✓ Table 'audit_logs' vidée
...

Nettoyage de la base de données réussi!
```

---

## 3️⃣ Via Script SQL (MySQL Direct)

### Via Ligne de Commande

```bash
# Base locale
mysql -h localhost -u root -p barbero < cleanup_database.sql

# Base distante
mysql -h your-host -u your-user -p your-database < cleanup_database.sql
```

### Via PhpMyAdmin

1. Allez dans PhpMyAdmin
2. Sélectionnez la base "barbero"
3. Onglet "Importer"
4. Choisissez `cleanup_database.sql`
5. Cliquez "Exécuter"

---

## ✅ Checklist Avant Nettoyage

- [ ] **Sauvegarde effectuée**
  ```bash
  mysqldump -u root -p barbero > backup_$(date +%Y%m%d).sql
  ```

- [ ] **Base de données vérifiée**
  ```bash
  mysql -u root -p -e "SELECT COUNT(*) FROM barbero.users;"
  ```

- [ ] **Application arrêtée** (recommandé)
  ```bash
  # Si Laravel
  php artisan down
  ```

---

## 🔄 Procédure Complète Recommandée

### Étape 1: Sauvegarde
```bash
# Windows
mysqldump -h localhost -u root -p barbero > "backup_before_cleanup.sql"

# Unix/Mac
mysqldump -h localhost -u root -p barbero > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Étape 2: Arrêter l'Application
```bash
# Si Laravel
php artisan down
```

### Étape 3: Nettoyage (Choisissez une méthode)

**Option A: Artisan Command (Meilleure option)**
```bash
php artisan db:cleanup --force
```

**Option B: Script PHP**
```bash
php database_cleanup.php
```

**Option C: Script SQL**
```bash
mysql -h localhost -u root -p barbero < cleanup_database.sql
```

### Étape 4: Vérification
```bash
# Vérifier que les tables transactionnelles sont vides
mysql -h localhost -u root -p -e "
SELECT 'Users:' as Table_Name, COUNT(*) as Count FROM barbero.users
UNION ALL
SELECT 'Barbers', COUNT(*) FROM barbero.barbers
UNION ALL
SELECT 'Salons', COUNT(*) FROM barbero.salons
UNION ALL
SELECT 'Reservations', COUNT(*) FROM barbero.reservations;
"

# Vérifier que les données stables sont conservées
mysql -h localhost -u root -p -e "
SELECT 'Categories:' as Table_Name, COUNT(*) as Count FROM barbero.categories
UNION ALL
SELECT 'Services', COUNT(*) FROM barbero.services
UNION ALL
SELECT 'Roles', COUNT(*) FROM barbero.roles;
"
```

### Étape 5: Redémarrer l'Application
```bash
# Si Laravel
php artisan up

# Sinon
# Redémarrez votre serveur web normalement
```

---

## 📊 Résumé des Changements

### Supprimé ❌
| Table | Anc. Enregistrements | Nouveau |
|-------|----------------------|---------|
| activity_logs | 35+ | 0 |
| audit_logs | 49+ | 0 |
| users | N | 0 |
| barbers | 0 | 0 |
| reservations | 0 | 0 |
| payments | 0 | 0 |
| ... | ... | 0 |

### Conservé ✓
| Table | Enregistrements |
|-------|-----------------|
| categories | ✓ Tous |
| services | ✓ Tous |
| roles | ✓ Tous |
| permissions | ✓ Tous |
| settings | ✓ Tous |
| app_versions | ✓ Tous |

---

## 🆘 Démarrage Rapide après Nettoyage

### Seeder les Données Initiales
```bash
php artisan db:seed
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ServiceSeeder
```

### Si quelque chose s'est mal passé

```bash
# 1. Arrêter l'application
php artisan down

# 2. Restaurer la sauvegarde
mysql -h localhost -u root -p barbero < backup_before_cleanup.sql

# 3. Redémarrer
php artisan up
```

---

## ⏱️ Temps d'Exécution Estimé

| Méthode | Temps |
|---------|-------|
| Artisan Command | 5-10 secondes |
| Script PHP | 5-10 secondes |
| Script SQL | 10-15 secondes |

**Note:** Le temps dépend de la taille de votre base de données

---

## 💡 Conseils

1. **Testez d'abord** en mode dry-run
2. **Sauvegardez toujours** avant
3. **Exécutez pendant les heures creuses**
4. **Arrêtez l'app** pendant le nettoyage
5. **Vérifiez après** que tout est correct

---

## 📞 En Cas de Problème

### Erreur: "Access denied"
```bash
# Vérifiez vos identifiants
mysql -h localhost -u root -p
```

### Erreur: "Unknown table"
Pas de problème ! Les tables non existantes seront ignorées.

### La sauvegarde n'existe pas?
```bash
# Créez en une maintenant
mysqldump -h localhost -u root -p barbero > backup_emergency.sql
```

---

## 📋 Fichiers Fournis

| Fichier | Type | Utilisation |
|---------|------|-------------|
| `CleanupDatabase.php` | Laravel Command | `php artisan db:cleanup` |
| `database_cleanup.php` | PHP Script | `php database_cleanup.php` |
| `cleanup_database.sql` | SQL Script | `mysql < cleanup_database.sql` |
| `CLEANUP_GUIDE.md` | Documentation | Complet + Troubleshooting |
| `QUICK_START.md` | Ce fichier | Utilisation rapide |

---

**Besoin d'aide?** Consultez `CLEANUP_GUIDE.md` pour plus de détails!
