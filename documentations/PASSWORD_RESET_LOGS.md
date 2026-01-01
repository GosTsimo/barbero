# 📊 Logs du Password Reset - Suivi Complet

## ✅ Oui! Les Logs sont Enregistrés à Chaque Étape

La table `system_logs` enregistre **automatiquement** chaque action du password reset avec les informations complètes.

---

## 📋 Étapes Enregistrées dans les Logs

### ÉTAPE 1️⃣: Demander Réinitialisation
```
action_type: password_reset_requested
description: Email de réinitialisation de password envoyé
status: success
```

### ÉTAPE 2️⃣: Vérifier Code OTP
**Cas réussi:**
```
action_type: password_reset_code_verified
description: Code OTP vérifié avec succès. Tentative 1/5
status: success
```

**Cas échoué - Code invalide:**
```
action_type: password_reset_code_verification_failed
description: Code déjà utilisé
status: failed
```

**Cas échoué - Max tentatives:**
```
action_type: password_reset_max_attempts_reached
description: Tentatives maximales dépassées (5/5). Token révoqué.
status: failed
```

### ÉTAPE 3️⃣: Confirmer Nouveau Password
```
action_type: password_reset_completed
description: Mot de passe réinitialisé avec succès. Tous les appareils déconnectés.
status: success
```

---

## 🗄️ Structure des Logs dans system_logs

```sql
CREATE TABLE system_logs (
  id BIGINT UNSIGNED PRIMARY KEY,
  id_user BIGINT UNSIGNED FK,           -- Utilisateur concerné
  action_type VARCHAR(100),              -- password_reset_requested, etc.
  table_name VARCHAR(100),               -- password_reset_tokens, users
  record_id BIGINT UNSIGNED,             -- Token ID ou User ID
  description TEXT,                      -- Message détaillé
  ip_address VARCHAR(45),                -- IP du client
  user_agent TEXT,                       -- User-Agent du navigateur
  status ENUM('success', 'failed'),      -- ✅ ou ❌
  created_at TIMESTAMP,
  updated_at TIMESTAMP
)
```

---

## 🔍 Comment Consulter les Logs

### Méthode 1️⃣: Via MySQL

```sql
-- Voir tous les logs password reset d'un utilisateur
SELECT * FROM system_logs 
WHERE action_type LIKE 'password_reset%'
AND id_user = 12
ORDER BY created_at DESC;

-- Résultat attendu:
-- 1 | 12 | password_reset_requested      | password_reset_tokens | 1 | Email envoyé           | 203.45.67.123 | Mozilla/5.0... | success | 2026-01-01 20:30:00
-- 2 | 12 | password_reset_code_verified  | password_reset_tokens | 1 | Code OTP vérifié...    | 203.45.67.123 | Mozilla/5.0... | success | 2026-01-01 20:32:00
-- 3 | 12 | password_reset_completed      | users                 | 12| Password changé...     | 203.45.67.123 | Mozilla/5.0... | success | 2026-01-01 20:33:00
```

### Méthode 2️⃣: Via Artisan Tinker

```bash
php artisan tinker
```

```php
// Voir les logs du dernier reset
\App\Models\SystemLog::where('action_type', 'like', 'password_reset%')
  ->latest()
  ->take(10)
  ->get();

// Voir les logs d'un utilisateur spécifique
\App\Models\SystemLog::where('id_user', 12)
  ->where('action_type', 'like', 'password_reset%')
  ->latest()
  ->get();

// Compter les tentatives échouées
\App\Models\SystemLog::where('action_type', 'password_reset_code_verification_failed')
  ->where('id_user', 12)
  ->count();
```

### Méthode 3️⃣: Via Laravel Log File

```bash
tail -f storage/logs/laravel.log | grep password_reset
```

---

## 📊 Exemples de Logs Réels

### Flux Complet Réussi

```
[2026-01-01 20:30:00] INFO: password_reset_requested
├── id_user: 12
├── description: Email de réinitialisation de password envoyé
├── ip_address: 203.45.67.123
├── status: success

[2026-01-01 20:31:45] INFO: password_reset_code_verified
├── id_user: 12
├── description: Code OTP vérifié avec succès. Tentative 1/5
├── ip_address: 203.45.67.123
├── status: success

[2026-01-01 20:32:30] INFO: password_reset_completed
├── id_user: 12
├── description: Mot de passe réinitialisé avec succès. Tous les appareils déconnectés.
├── ip_address: 203.45.67.123
├── status: success
```

### Flux avec Tentatives Échouées

```
[2026-01-01 20:30:00] INFO: password_reset_requested
├── status: success

[2026-01-01 20:31:10] ERROR: password_reset_code_verification_failed
├── description: Code déjà utilisé
├── status: failed

[2026-01-01 20:31:20] ERROR: password_reset_code_verification_failed
├── description: Code déjà utilisé
├── status: failed

[2026-01-01 20:31:30] ERROR: password_reset_max_attempts_reached
├── description: Tentatives maximales dépassées (5/5). Token révoqué.
├── status: failed
```

---

## 🎯 Cas de Test et Logs Correspondants

### Test 1: ✅ Flux Normal

**Actions:**
1. Demander reset
2. Copier OTP
3. Vérifier code
4. Confirmer password

**Logs attendus:**
```
✅ password_reset_requested
✅ password_reset_code_verified
✅ password_reset_completed
```

**Vérifier:**
```sql
SELECT COUNT(*) FROM system_logs 
WHERE id_user = 12 
AND action_type IN ('password_reset_requested', 'password_reset_code_verified', 'password_reset_completed')
AND status = 'success';
-- Résultat: 3
```

### Test 2: ❌ Mauvais Code

**Actions:**
1. Demander reset
2. Entrer code invalide

**Logs attendus:**
```
✅ password_reset_requested
❌ password_reset_code_verification_failed
```

**Vérifier:**
```sql
SELECT * FROM system_logs 
WHERE id_user = 12 
AND action_type = 'password_reset_code_verification_failed'
ORDER BY created_at DESC LIMIT 1;
```

### Test 3: ❌ 5 Tentatives Échouées

**Actions:**
1. Demander reset
2. Essayer 5 fois mauvais code

**Logs attendus:**
```
✅ password_reset_requested
❌ password_reset_code_verification_failed (x4)
❌ password_reset_max_attempts_reached
```

**Vérifier:**
```sql
SELECT action_type, COUNT(*) as count 
FROM system_logs 
WHERE id_user = 12 
AND action_type LIKE 'password_reset%'
GROUP BY action_type;

-- Résultat:
-- password_reset_requested: 1
-- password_reset_code_verification_failed: 4
-- password_reset_max_attempts_reached: 1
```

---

## 📈 Dashboard Query

### Voir toutes les activités password reset

```sql
SELECT 
  id_user,
  action_type,
  status,
  COUNT(*) as total,
  MAX(created_at) as dernière_fois
FROM system_logs 
WHERE action_type LIKE 'password_reset%'
GROUP BY id_user, action_type, status
ORDER BY MAX(created_at) DESC;
```

**Résultat attendu:**
```
id_user | action_type                    | status  | total | dernière_fois
--------|--------------------------------|---------|-------|-------------------
12      | password_reset_requested       | success | 3     | 2026-01-01 20:30:00
12      | password_reset_code_verified   | success | 2     | 2026-01-01 20:31:45
12      | password_reset_code_verification_failed | failed | 5 | 2026-01-01 20:29:00
12      | password_reset_completed       | success | 2     | 2026-01-01 20:32:30
```

---

## 🔐 Analyse de Sécurité

### Détecter une Attaque (Brute Force)

```sql
-- Utilisateurs avec plus de 3 tentatives échouées en 1 heure
SELECT 
  id_user,
  COUNT(*) as failed_attempts,
  MIN(created_at) as first_attempt,
  MAX(created_at) as last_attempt
FROM system_logs 
WHERE action_type = 'password_reset_code_verification_failed'
AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
GROUP BY id_user
HAVING COUNT(*) > 3;
```

### Voir les Changements de Password par IP

```sql
-- Tous les changements de password par IP
SELECT 
  id_user,
  ip_address,
  COUNT(*) as password_reset_count,
  MAX(created_at) as dernier_reset
FROM system_logs 
WHERE action_type = 'password_reset_completed'
GROUP BY id_user, ip_address
ORDER BY password_reset_count DESC;
```

### Voir les Tentatives depuis IPs Différentes

```sql
-- Alerter si même utilisateur reset password depuis plusieurs IPs en peu de temps
SELECT 
  id_user,
  COUNT(DISTINCT ip_address) as ip_count,
  GROUP_CONCAT(DISTINCT ip_address) as ips,
  MIN(created_at) as first_attempt,
  MAX(created_at) as last_attempt
FROM system_logs 
WHERE action_type = 'password_reset_completed'
AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
GROUP BY id_user
HAVING COUNT(DISTINCT ip_address) > 1;
```

---

## 📱 Monitoring en Temps Réel

### Setup sur Debian/Ubuntu

```bash
# Installer au démarrage
sudo apt-get install supervisor

# Créer service de monitoring
sudo nano /etc/supervisor/conf.d/laravel-logs.conf
```

```ini
[program:laravel-logs]
process_name=%(program_name)s
command=/bin/bash -c 'tail -f /var/www/barbero/storage/logs/laravel.log | grep password_reset'
autostart=true
autorestart=true
stderr_logfile=/var/log/laravel-logs.err.log
stdout_logfile=/var/log/laravel-logs.out.log
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-logs
```

---

## 🚨 Alertes de Sécurité à Configurer

### Alert 1: Tentatives Excessives

```sql
-- Créer une alerte si > 5 tentatives échouées par utilisateur en 1h
SELECT id_user 
FROM system_logs 
WHERE action_type = 'password_reset_code_verification_failed'
AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
GROUP BY id_user 
HAVING COUNT(*) > 5;
```

### Alert 2: Reset depuis Pays Différent

```sql
-- Alerter si password reset depuis géolocation différente en 24h
SELECT 
  id_user,
  GROUP_CONCAT(DISTINCT country) as countries
FROM system_logs 
WHERE action_type = 'password_reset_completed'
AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
GROUP BY id_user 
HAVING COUNT(DISTINCT country) > 1;
```

---

## 📊 Rapports Quotidiens

### Script de Rapport

```php
<?php

// Générer un rapport PDF des resets du jour
$today = Carbon\Carbon::today();

$resets = \App\Models\SystemLog::where('action_type', 'password_reset_completed')
  ->whereDate('created_at', $today)
  ->count();

$failures = \App\Models\SystemLog::where('action_type', 'password_reset_code_verification_failed')
  ->whereDate('created_at', $today)
  ->count();

echo "Rapport Password Reset - " . $today->format('d/m/Y') . "\n";
echo "============================\n";
echo "Resets réussis: $resets\n";
echo "Tentatives échouées: $failures\n";
echo "Taux d'échec: " . ($failures > 0 ? round(($failures / ($resets + $failures)) * 100, 2) : 0) . "%\n";
?>
```

---

## ✨ Résumé

| Étape | Log Entry | Status | Action |
|-------|-----------|--------|--------|
| 1️⃣ Demander reset | `password_reset_requested` | ✅ success | Email envoyé |
| 2️⃣ Vérifier code (réussi) | `password_reset_code_verified` | ✅ success | Code validé |
| 2️⃣ Vérifier code (échoué) | `password_reset_code_verification_failed` | ❌ failed | Code invalide |
| 2️⃣ Max tentatives | `password_reset_max_attempts_reached` | ❌ failed | Token révoqué |
| 3️⃣ Confirmer password | `password_reset_completed` | ✅ success | Password changé |

---

**Status:** ✅ **LOGGING COMPLET**  
**Dernière mise à jour:** 1er janvier 2026  
**Tables involved:** system_logs, password_reset_tokens, users
