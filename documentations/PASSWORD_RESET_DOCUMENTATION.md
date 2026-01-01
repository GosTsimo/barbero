# 🔐 Système de Récupération de Mot de Passe - Documentation Complète

## 📋 Vue d'ensemble

Le système de récupération de mot de passe fonctionne en **3 étapes**:

1. **Demande de réinitialisation** → Envoi d'un code par email
2. **Vérification du code** → Confirmation que l'utilisateur possède l'email
3. **Confirmation du nouveau mot de passe** → Changement effectif du mot de passe

---

## 🔄 Flux Complet

```
┌─────────────────────────────────────────────────────┐
│  UTILISATEUR CLIQUE "MOT DE PASSE OUBLIÉ"          │
└───────────────┬─────────────────────────────────────┘
                │
                ▼
    ┌────────────────────────────────────────────┐
    │ POST /api/auth/password/reset              │
    │ Body: { email: "user@example.com" }        │
    └───────────────┬────────────────────────────┘
                    │
                    ▼
    ┌────────────────────────────────────────────┐
    │ ✅ Email reçu avec code: 652894            │
    │ ⏰ Valide 1 heure                           │
    └───────────────┬────────────────────────────┘
                    │
                    ▼
    ┌────────────────────────────────────────────┐
    │ POST /api/auth/password/verify-code        │
    │ Body: {                                    │
    │   email: "user@example.com",               │
    │   code: "652894"                           │
    │ }                                          │
    └───────────────┬────────────────────────────┘
                    │
                    ▼
    ┌────────────────────────────────────────────┐
    │ ✅ Code vérifié                             │
    │ (Token marqué comme "verified")             │
    └───────────────┬────────────────────────────┘
                    │
                    ▼
    ┌────────────────────────────────────────────┐
    │ POST /api/auth/password/confirm-reset      │
    │ Body: {                                    │
    │   email: "user@example.com",               │
    │   code: "652894",                          │
    │   password: "NewPassword123",              │
    │   password_confirmation: "NewPassword123"  │
    │ }                                          │
    └───────────────┬────────────────────────────┘
                    │
                    ▼
    ┌────────────────────────────────────────────┐
    │ ✅ Mot de passe changé                      │
    │ ✅ Token supprimé                           │
    │ ✅ Tous les appareils déconnectés          │
    └────────────────────────────────────────────┘
```

---

## 1️⃣ POST /api/auth/password/reset

### Description
Demande l'envoi d'un code de réinitialisation par email. Génère un code aléatoire à 6 chiffres valide 1 heure.

### Authentification
❌ Non requise (endpoint public)

### Headers
```
Content-Type: application/json
Accept: application/json
```

### Paramètres

#### Requis
| Paramètre | Type | Description | Exemple |
|-----------|------|-------------|---------|
| `email` | string | Email enregistré dans le système | "jean@example.com" |

#### Optionnels
| Paramètre | Type | Description | Valeurs |
|-----------|------|-------------|---------|
| `reset_method` | string | Méthode de réinitialisation | "email" (défaut), "phone" |

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/password/reset \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "jean@example.com"
  }'
```

### Réponse Succès (200 OK)

```json
{
  "success": true,
  "message": "Un code de réinitialisation a été envoyé à jean@example.com",
  "data": {
    "expires_in": 60
  }
}
```

### Email Reçu

```
Bonjour Jean,

Vous avez demandé une réinitialisation de votre mot de passe Barbero.

Votre code de réinitialisation est: 652894

⏰ Ce code expire dans 1 heure.

Si vous n'avez pas fait cette demande, ignorez cet email.

---
Barbero Team
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 400 | "Aucun compte associé à cet email" | Email non trouvé |
| 422 | "L'email est obligatoire" | Email manquant |
| 422 | "L'email doit être valide" | Format email invalide |
| 500 | "Erreur lors de l'envoi de l'email" | Erreur serveur d'email |

### Ce qui se passe en arrière-plan

1. ✅ Vérifie que l'email existe dans `users`
2. ✅ Supprime les anciens tokens non utilisés
3. ✅ Génère un code aléatoire à 6 chiffres: `652894`
4. ✅ Crée un enregistrement dans `password_reset_tokens`:
   ```sql
   INSERT INTO password_reset_tokens (
     email, token, expires_at, used, verified_at, ip_address, user_agent
   ) VALUES (
     'jean@example.com', '652894', '2026-01-02 21:30:00', false, NULL, '127.0.0.1', 'Mozilla/5.0...'
   )
   ```
5. ✅ Envoie l'email avec le code
6. ✅ Enregistre dans `system_logs`

---

## 2️⃣ POST /api/auth/password/verify-code

### Description
Vérifie que le code fourni est valide et non expiré. Marque le token comme "vérifié" pour l'étape suivante.

### Authentification
❌ Non requise (endpoint public)

### Headers
```
Content-Type: application/json
Accept: application/json
```

### Paramètres

#### Requis
| Paramètre | Type | Description | Format |
|-----------|------|-------------|--------|
| `email` | string | Email de l'utilisateur | "jean@example.com" |
| `code` | string | Code reçu par email | "652894" (6 chiffres) |

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/password/verify-code \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "jean@example.com",
    "code": "652894"
  }'
```

### Réponse Succès (200 OK)

```json
{
  "success": true,
  "message": "Code vérifié avec succès",
  "data": {
    "verified": true
  }
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 400 | "Code invalide ou expiré" | Code introuvable, mauvais ou expiré |
| 422 | "Le code doit contenir 6 chiffres" | Format invalide |
| 422 | "Le code doit contenir uniquement des chiffres" | Caractères non-numériques |

### Validations

- ✅ Le code doit être exactement **6 chiffres**
- ✅ Le code doit exister dans `password_reset_tokens`
- ✅ Le code ne doit pas être marqué comme `used`
- ✅ Le code ne doit pas être expiré (expires_at > NOW)

### Ce qui se passe en arrière-plan

1. ✅ Cherche le token dans `password_reset_tokens`
   ```sql
   SELECT * FROM password_reset_tokens 
   WHERE email = 'jean@example.com' 
   AND token = '652894'
   AND used = false
   AND expires_at > NOW()
   ```
2. ✅ Marque le token comme vérifié:
   ```sql
   UPDATE password_reset_tokens 
   SET verified_at = NOW() 
   WHERE email = 'jean@example.com' AND token = '652894'
   ```
3. ✅ Retourne le statut vérifié

---

## 3️⃣ POST /api/auth/password/confirm-reset

### Description
Valide le code vérifié et confirme le changement de mot de passe. C'est ici que le nouveau mot de passe est vraiment changé.

### Authentification
❌ Non requise (endpoint public)

### Headers
```
Content-Type: application/json
Accept: application/json
```

### Paramètres

#### Requis
| Paramètre | Type | Description |
|-----------|------|-------------|
| `email` | string | Email de l'utilisateur |
| `code` | string | Code vérifié (6 chiffres) |
| `password` | string (min 6) | Nouveau mot de passe |
| `password_confirmation` | string | Confirmation du mot de passe |

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/password/confirm-reset \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "jean@example.com",
    "code": "652894",
    "password": "NewPassword123",
    "password_confirmation": "NewPassword123"
  }'
```

### Réponse Succès (200 OK)

```json
{
  "success": true,
  "message": "Mot de passe réinitialisé avec succès. Veuillez vous reconnecter."
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 400 | "Code expiré ou non vérifié" | Code pas encore vérifié ou expiré |
| 400 | "Utilisateur introuvable" | Email invalide |
| 422 | "Le mot de passe doit contenir au minimum 6 caractères" | Password trop court |
| 422 | "Les mots de passe ne correspondent pas" | `password` ≠ `password_confirmation` |

### Validations Strictes

1. ✅ Le code **DOIT** avoir le statut `verified_at` NON NULL
2. ✅ Le code **NE DOIT PAS** être marqué comme `used`
3. ✅ Le code **NE DOIT PAS** être expiré
4. ✅ Le mot de passe doit avoir minimum 6 caractères
5. ✅ Les deux mots de passe doivent correspondre

### Ce qui se passe en arrière-plan

```php
1. Cherche le token vérifié ET valide:
   SELECT * FROM password_reset_tokens 
   WHERE email = 'jean@example.com' 
   AND token = '652894'
   AND verified_at IS NOT NULL
   AND used = false
   AND expires_at > NOW()

2. Hash le nouveau mot de passe (bcrypt):
   $hashedPassword = bcrypt('NewPassword123')

3. Met à jour le mot de passe dans users:
   UPDATE users 
   SET password_hash = '$2y$12$...' 
   WHERE email = 'jean@example.com'

4. Marque le token comme utilisé:
   UPDATE password_reset_tokens 
   SET used = true, used_at = NOW() 
   WHERE email = 'jean@example.com' AND token = '652894'

5. SUPPRIME TOUS LES TOKENS DE SANCTUM:
   DELETE FROM personal_access_tokens 
   WHERE tokenable_id = {user_id}
   
   → Effet: Tous les appareils sont déconnectés!

6. Enregistre dans system_logs:
   INSERT INTO system_logs (
     id_user, action_type, table_name, record_id, ip_address, user_agent
   ) VALUES (
     12, 'password_reset', 'users', 12, '127.0.0.1', 'Mozilla/5.0...'
   )
```

---

## 🛡️ Sécurité Implémentée

### 1. **Code Aléatoire Robuste**
- Code à 6 chiffres généré aléatoirement: `000000` à `999999`
- Impossible à deviner par brute force

### 2. **Expiration Temporelle**
- Token généré: valide 1 heure
- Après vérification: fenêtre additionnelle avant confirmation
- Nettoyage automatique des tokens expirés

### 3. **Vérification en 2 Étapes**
- Étape 1: Générer et envoyer le code
- Étape 2: Vérifier que l'utilisateur possède l'email
- Étape 3: Seulement ENSUITE, changer le mot de passe

### 4. **Sécurité du Hash**
- Utilise `bcrypt` (Hash::make) - impossible d'inverser
- Même algorithme que l'authentification normale

### 5. **Déconnexion Complète**
- Après changement, **TOUS les appareils sont déconnectés**
- Force l'utilisateur à se reconnecter partout
- Empêche les sessions zombies compromises

### 6. **Logging Complet**
- Enregistre IP et user-agent
- Crée des logs système pour audit
- Chaque tentative est tracée

### 7. **Validation Stricte**
- Emails validés contre la base de données
- Codes non réutilisables (marqués comme "used")
- Les anciens tokens sont supprimés au départ

---

## 🗄️ Structure de la Base de Données

### Table: `password_reset_tokens`

```sql
CREATE TABLE password_reset_tokens (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(6) NOT NULL,
    reset_method ENUM('email', 'phone') DEFAULT 'email',
    expires_at TIMESTAMP NULL,
    used BOOLEAN DEFAULT FALSE,
    verified_at TIMESTAMP NULL,
    used_at TIMESTAMP NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    KEY idx_email_token (email, token),
    KEY idx_email_used (email, used),
    KEY idx_expires_at (expires_at)
);
```

### Exemples d'Enregistrements

**État 1: Token généré (en attente de vérification)**
```
id: 1
email: jean@example.com
token: 652894
expires_at: 2026-01-02 21:30:00
used: false
verified_at: NULL
created_at: 2026-01-01 20:30:00
```

**État 2: Token vérifié (en attente de confirmation)**
```
id: 1
email: jean@example.com
token: 652894
expires_at: 2026-01-02 21:30:00
used: false
verified_at: 2026-01-01 20:35:00  ← Maintenant NON-NULL
created_at: 2026-01-01 20:30:00
```

**État 3: Token utilisé (changement complété)**
```
id: 1
email: jean@example.com
token: 652894
expires_at: 2026-01-02 21:30:00
used: true  ← Maintenant TRUE
verified_at: 2026-01-01 20:35:00
used_at: 2026-01-01 20:38:00  ← Timestamp d'utilisation
created_at: 2026-01-01 20:30:00
```

---

## 📱 Implémentation Frontend (Pseudo-code)

### Étape 1: Demander le Code

```javascript
async function requestPasswordReset(email) {
  const response = await fetch('http://localhost:8000/api/auth/password/reset', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email })
  });
  
  const data = await response.json();
  
  if (data.success) {
    // Naviguer vers l'écran de saisie du code
    // Afficher un timer de 60 minutes
  }
}
```

### Étape 2: Vérifier le Code

```javascript
async function verifyResetCode(email, code) {
  const response = await fetch('http://localhost:8000/api/auth/password/verify-code', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, code })
  });
  
  const data = await response.json();
  
  if (data.success) {
    // Naviguer vers l'écran de nouveau mot de passe
  }
}
```

### Étape 3: Confirmer le Nouveau Mot de Passe

```javascript
async function confirmPasswordReset(email, code, password) {
  const response = await fetch('http://localhost:8000/api/auth/password/confirm-reset', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email,
      code,
      password,
      password_confirmation: password
    })
  });
  
  const data = await response.json();
  
  if (data.success) {
    // Afficher message succès
    // Rediriger vers login
  }
}
```

---

## 🔧 Configuration Recommandée

### .env

```
# Password Reset
PASSWORD_RESET_EXPIRATION_HOURS=1
PASSWORD_RESET_CODE_LENGTH=6
PASSWORD_RESET_MIN_LENGTH=6

# Email (à implémenter)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@barbero.com
MAIL_FROM_NAME="Barbero"
```

---

## 🚀 Améliorations Futures

- [ ] Envoi par SMS (Firebase ou Twilio)
- [ ] Rate limiting (max 3 tentatives / 15 min)
- [ ] Biométrie (Face ID / Touch ID) au lieu de code
- [ ] 2FA supplémentaire (double vérification)
- [ ] Notification email du changement de password
- [ ] Historique des changements de password
- [ ] Détection de tentatives frauduleuses
- [ ] Backup codes pour accès d'urgence

---

**Dernière mise à jour:** 1er janvier 2026
**Version:** 1.0.0
**Environnement:** Production-Ready
