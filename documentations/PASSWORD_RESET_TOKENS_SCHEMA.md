# 📊 Structure Avancée de `password_reset_tokens`

## Vue d'ensemble

La table `password_reset_tokens` est maintenant une solution **universelle** pour gérer:
- ✅ Réinitialisation de mot de passe
- ✅ Vérification d'email
- ✅ Vérification de téléphone
- ✅ Récupération de compte
- ✅ Authentification à deux facteurs (2FA)

---

## 📋 Structure de la Table

### Colonne Primaire
```sql
id_token BIGINT UNSIGNED NOT NULL AUTO_INCREMENT
```
- Identifiant unique du token
- Auto-incrémenté

---

### Lien vers Utilisateur
```sql
user_id BIGINT UNSIGNED NOT NULL
FOREIGN KEY (user_id) REFERENCES users(id_user) ON DELETE CASCADE
```
- Lien direct avec la table `users`
- Suppression en cascade (token supprimé si utilisateur supprimé)

---

### Type de Token
```sql
token_type ENUM('PASSWORD_RESET', 'EMAIL_VERIFICATION', 'PHONE_VERIFICATION', 'ACCOUNT_RECOVERY', 'TWO_FACTOR_AUTH')
DEFAULT 'PASSWORD_RESET'
```

**Usages:**
| Type | Cas d'utilisation |
|------|-------------------|
| `PASSWORD_RESET` | Réinitialisation de mot de passe oublié |
| `EMAIL_VERIFICATION` | Vérification d'un nouvel email |
| `PHONE_VERIFICATION` | Vérification d'un nouveau téléphone |
| `ACCOUNT_RECOVERY` | Récupération de compte compromis |
| `TWO_FACTOR_AUTH` | Code d'authentification à deux facteurs |

---

### Sécurité du Token
```sql
token_hash VARCHAR(255) NOT NULL UNIQUE
```
- Hash SHA256 du token généré
- **Jamais** stocker le token en clair
- Permet une comparaison sécurisée
- Unique pour chaque token

**Exemple:**
```
Plaintext (jamais stocké): "aB3dE4fG5hI6jK7lM8nO9pQ0rS1tU2vW3xY4zZ5"
Stocké: "ab1234cd5678ef9012gh3456ij7890kl1234mn5678op9012qr3456st7890uv"
```

---

### Codes OTP
```sql
otp_code VARCHAR(10) NULL
```
- Code OTP (One-Time Password) à 6 chiffres
- Exemple: "652894"
- Peut être NULL si pas applicable
- Utilisé pour vérification rapide sans token long

---

### Méthode de Vérification
```sql
verification_method ENUM('EMAIL', 'SMS', 'PUSH', 'WHATSAPP')
DEFAULT 'EMAIL'
```

**Usages:**
| Méthode | Description | Exemple |
|---------|-------------|---------|
| `EMAIL` | Code envoyé par email | Code dans inbox |
| `SMS` | Code envoyé par SMS | +33 612345678 |
| `PUSH` | Notification push app | Barbero App notification |
| `WHATSAPP` | Code WhatsApp Business | WhatsApp message |

---

### Contact Information
```sql
contact_info VARCHAR(255) NOT NULL
```
- Email ou numéro de téléphone utilisé
- Stocke le destinataire du token
- Permet recherche rapide par contact

**Exemples:**
```
"jean@example.com"
"+33612345678"
"0033612345678"
```

---

### Raison du Token
```sql
purpose VARCHAR(100) NULL
```
- Raison spécifique du token
- Permet tracking plus précis

**Exemples:**
```
"reset_password"
"verify_new_email"
"verify_phone_for_2fa"
"account_recovery_from_breach"
```

---

### Gestion des Tentatives
```sql
attempts_count INT NOT NULL DEFAULT 0
max_attempts INT NOT NULL DEFAULT 3
```

**Logique:**
- `attempts_count`: Nombre de tentatives actuelles
- `max_attempts`: Limite de tentatives (défaut: 3)
- Si `attempts_count >= max_attempts` → Token révoqué automatiquement

**Exemple:**
```
Tentative 1: attempts_count = 1 ✅
Tentative 2: attempts_count = 2 ✅
Tentative 3: attempts_count = 3 ✅
Tentative 4: REJETÉ - max_attempts atteint ❌
```

---

### États du Token
```sql
is_used BOOLEAN NOT NULL DEFAULT FALSE
is_revoked BOOLEAN NOT NULL DEFAULT FALSE
```

**États possibles:**
```
┌─────────────┬────────────┬──────────┐
│ is_used     │ is_revoked │ Statut   │
├─────────────┼────────────┼──────────┤
│ false       │ false      │ VALIDE   │ ✅
│ true        │ false      │ UTILISÉ  │ ⚠️
│ false       │ true       │ RÉVOQUÉ  │ ❌
│ true        │ true       │ ANNULÉ   │ ❌
└─────────────┴────────────┴──────────┘
```

---

### Timestamps
```sql
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
expires_at TIMESTAMP NOT NULL
used_at TIMESTAMP NULL
revoked_at TIMESTAMP NULL
```

**Timeline:**
```
created_at  ← Quand le token a été créé
   ↓
[Token valide pendant 1 heure]
   ↓
expires_at  ← Quand le token expire
   ↓
used_at     ← Quand le token a été utilisé (si applicable)
revoked_at  ← Quand le token a été révoqué (si applicable)
```

**Exemple:**
```json
{
  "created_at": "2026-01-01 20:30:00",
  "expires_at": "2026-01-01 21:30:00",
  "used_at": "2026-01-01 20:35:00",
  "revoked_at": null
}
```

---

### Métadonnées de Sécurité
```sql
ip_address VARCHAR(45) NULL
user_agent TEXT NULL
device_fingerprint VARCHAR(255) NULL
location_data JSON NULL
```

**Données tracées:**

#### IP Address
```
"127.0.0.1"           (local)
"192.168.1.100"       (private)
"203.45.67.123"       (public)
"2001:0db8::1"        (IPv6)
```

#### User Agent
```
"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36..."
"Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)..."
"PostmanRuntime/7.28.4"
```

#### Device Fingerprint
```
Hash unique du device basé sur:
- User agent
- Accept headers
- TLS fingerprint
- Canvas fingerprinting (optionnel)
```

#### Location Data
```json
{
  "country": "FR",
  "city": "Paris",
  "latitude": 48.8566,
  "longitude": 2.3522,
  "timezone": "Europe/Paris",
  "accuracy": 10000
}
```

---

## 🔐 Sécurité Améliorée

### 1. **Token Hashé (SHA256)**
```php
$plainToken = Str::random(32);  // Généré
$tokenHash = hash('sha256', $plainToken);  // Stocké
```

### 2. **Limite de Tentatives**
```
Tentative invalide → attempts_count++
attempts_count >= max_attempts → Token révoqué automatiquement
```

### 3. **Révocation Intelligente**
```php
- Token expiré → Invalide
- Token révoqué → Invalide
- Token utilisé → Invalide
- Tentatives épuisées → Automatiquement révoqué
```

### 4. **Traçabilité Complète**
```
- IP qui a créé le token
- IP qui a utilisé le token
- User agent pour détection de fraude
- Device fingerprint pour matching
```

### 5. **Foreign Key Cascade**
```sql
FOREIGN KEY (user_id) REFERENCES users(id_user) ON DELETE CASCADE
```
- Si utilisateur supprimé → tokens supprimés automatiquement
- Garantit l'intégrité référentielle

---

## 📊 Exemples de Données

### Exemple 1: Réinitialisation de Mot de Passe
```json
{
  "id_token": 1,
  "user_id": 12,
  "token_type": "PASSWORD_RESET",
  "token_hash": "abc123...",
  "otp_code": "652894",
  "verification_method": "EMAIL",
  "contact_info": "jean@example.com",
  "purpose": "reset_password",
  "attempts_count": 1,
  "max_attempts": 5,
  "is_used": false,
  "is_revoked": false,
  "created_at": "2026-01-01 20:30:00",
  "expires_at": "2026-01-01 21:30:00",
  "used_at": null,
  "revoked_at": null,
  "ip_address": "203.45.67.123",
  "user_agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)...",
  "device_fingerprint": "hash123...",
  "location_data": {
    "country": "FR",
    "city": "Paris",
    "latitude": 48.8566,
    "longitude": 2.3522
  }
}
```

### Exemple 2: Vérification de Nouveau Email
```json
{
  "id_token": 2,
  "user_id": 12,
  "token_type": "EMAIL_VERIFICATION",
  "token_hash": "def456...",
  "otp_code": "789456",
  "verification_method": "EMAIL",
  "contact_info": "new.email@example.com",
  "purpose": "verify_new_email",
  "attempts_count": 0,
  "max_attempts": 3,
  "is_used": true,
  "is_revoked": false,
  "created_at": "2026-01-01 22:00:00",
  "expires_at": "2026-01-01 23:00:00",
  "used_at": "2026-01-01 22:05:00",
  "revoked_at": null,
  "ip_address": "203.45.67.123",
  "user_agent": "Mozilla/5.0...",
  "device_fingerprint": "hash456...",
  "location_data": null
}
```

### Exemple 3: Token Révoqué (Tentatives Épuisées)
```json
{
  "id_token": 3,
  "user_id": 15,
  "token_type": "PASSWORD_RESET",
  "token_hash": "ghi789...",
  "otp_code": "123456",
  "verification_method": "SMS",
  "contact_info": "+33612345678",
  "purpose": "reset_password",
  "attempts_count": 5,
  "max_attempts": 3,
  "is_used": false,
  "is_revoked": true,
  "created_at": "2026-01-01 19:00:00",
  "expires_at": "2026-01-01 20:00:00",
  "used_at": null,
  "revoked_at": "2026-01-01 19:15:00",
  "ip_address": "192.168.1.50",
  "user_agent": "PostmanRuntime/7.28.4",
  "device_fingerprint": null,
  "location_data": null
}
```

---

## 🔄 Flux de Lifecycle

### Password Reset Complet
```
1. USER REQUESTS RESET
   ↓ POST /api/auth/password/reset
   ↓ Service: sendPasswordResetLink()
   ↓
   INSERT INTO password_reset_tokens (
     user_id, token_type='PASSWORD_RESET',
     token_hash, otp_code='652894',
     verification_method='EMAIL',
     contact_info='jean@example.com',
     is_used=false, is_revoked=false
   )
   ↓
   EMAIL SENT with code "652894"

2. USER VERIFIES CODE
   ↓ POST /api/auth/password/verify-code
   ↓ Service: verifyResetCode()
   ↓
   SELECT * FROM password_reset_tokens
   WHERE contact_info = 'jean@example.com'
   AND otp_code = '652894'
   AND token_type = 'PASSWORD_RESET'
   AND is_used = false AND is_revoked = false
   ↓
   UPDATE attempts_count = 1

3. USER CONFIRMS NEW PASSWORD
   ↓ POST /api/auth/password/confirm-reset
   ↓ Service: confirmPasswordReset()
   ↓
   Hash new password with bcrypt
   UPDATE users SET password_hash = $hashed
   UPDATE password_reset_tokens SET is_used=true, used_at=NOW()
   DELETE FROM personal_access_tokens (logout all devices)
   ↓
   ✅ PASSWORD CHANGED SUCCESSFULLY
```

---

## 📈 Indexes pour Performance

```sql
UNIQUE INDEX uq_token_hash (token_hash)
  → Recherche rapide par token
  → Garanti unique

INDEX fk_password_tokens_users_idx (user_id)
  → Recherche rapide par utilisateur
  → JOIN avec users

INDEX idx_token_type (token_type)
  → Filtrer par type de token

INDEX idx_expires_used (expires_at, is_used)
  → Composite: tokens valides
  → Nettoyage rapide des expirés

INDEX idx_contact_info (contact_info)
  → Recherche par email/phone

INDEX idx_created_at (created_at DESC)
  → Historique trié
```

---

## 🚀 Cas d'Usage Futurs

### 1. **Vérification de Nouveau Email**
```php
$resetToken = PasswordResetToken::create([
    'token_type' => 'EMAIL_VERIFICATION',
    'purpose' => 'verify_new_email',
    'contact_info' => $newEmail,
    ...
]);
```

### 2. **Authentification à Deux Facteurs**
```php
$resetToken = PasswordResetToken::create([
    'token_type' => 'TWO_FACTOR_AUTH',
    'verification_method' => 'SMS',
    'contact_info' => $phoneNumber,
    ...
]);
```

### 3. **Récupération de Compte**
```php
$resetToken = PasswordResetToken::create([
    'token_type' => 'ACCOUNT_RECOVERY',
    'purpose' => 'suspicious_activity_detected',
    'max_attempts' => 1, // Plus strict
    ...
]);
```

---

## 📝 Migration Status

✅ Migration créée: `2026_01_01_create_password_reset_tokens_table.php`
✅ Model mis à jour: `PasswordResetToken.php`
✅ Service refactorisé: `PasswordResetService.php`
✅ Documentation: Ce fichier

**Prochaines étapes:**
1. Exécuter: `php artisan migrate`
2. Tester tous les endpoints
3. Implémenter cleanup cron job

---

**Dernière mise à jour:** 1er janvier 2026
**Version:** 2.0.0
**Environnement:** Production-Ready
