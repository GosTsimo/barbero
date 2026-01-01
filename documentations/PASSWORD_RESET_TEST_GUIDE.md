# 🔐 Guide Complet: Tester le Password Reset

## 📋 Vue d'ensemble du Flux

Le password reset se fait en **3 étapes**:

```
┌─────────────────────────────────────────────────────┐
│ ÉTAPE 1: Demander réinitialisation                  │
│ POST /api/auth/password/reset                       │
│ → Envoie OTP par email                              │
└─────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────┐
│ ÉTAPE 2: Vérifier le code OTP                       │
│ POST /api/auth/password/verify-code                 │
│ → Valide le code et incrémente tentatives           │
└─────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────┐
│ ÉTAPE 3: Confirmer nouveau mot de passe             │
│ POST /api/auth/password/confirm-reset               │
│ → Change le mot de passe et déconnecte tous appareils│
└─────────────────────────────────────────────────────┘
```

---

## 🧪 Test Complet avec Postman

### ✅ Prérequis

- Postman installé
- Serveur Laravel en cours d'exécution (`php artisan serve`)
- Configuration email en place (Mailtrap ou Gmail)
- Utilisateur existant avec email valide

### 📍 Base URL
```
http://localhost:8000/api
```

---

## 🔄 ÉTAPE 1: Demander la Réinitialisation

### Request

```http
POST /api/auth/password/reset HTTP/1.1
Host: localhost:8000
Content-Type: application/json

{
    "email": "medmed.oundir@gmail.com"
}
```

### Via Postman

1. **Créer une nouvelle requête**
   - Method: `POST`
   - URL: `http://localhost:8000/api/auth/password/reset`
   - Headers: `Content-Type: application/json`
   - Body (JSON):
   ```json
   {
     "email": "medmed.oundir@gmail.com"
   }
   ```

2. **Envoyer la requête**

### ✅ Réponse attendue (200 OK)

```json
{
  "message": "Un code de réinitialisation a été envoyé à medmed.oundir@gmail.com",
  "expires_in": 60
}
```

### 📧 Vérifiez votre email

Vous devriez recevoir un email avec:
- Code OTP à 6 chiffres (ex: `652894`)
- Lien de réinitialisation (optionnel)
- Informations de sécurité

**Exemple du code dans l'email:**
```
Votre code de réinitialisation: 652894
⏰ Ce code expire dans 1 heure.
```

---

## 🔄 ÉTAPE 2: Vérifier le Code OTP

### Request

```http
POST /api/auth/password/verify-code HTTP/1.1
Host: localhost:8000
Content-Type: application/json

{
    "email": "medmed.oundir@gmail.com",
    "code": "652894"
}
```

### Via Postman

1. **Créer une nouvelle requête**
   - Method: `POST`
   - URL: `http://localhost:8000/api/auth/password/verify-code`
   - Body (JSON):
   ```json
   {
     "email": "medmed.oundir@gmail.com",
     "code": "652894"
   }
   ```

2. **Envoyer la requête**

### ✅ Réponse attendue (200 OK)

```json
{
  "message": "Code vérifié avec succès",
  "verified": true,
  "token_id": 1
}
```

### ⚠️ Erreurs possibles

| Erreur | Cause | Solution |
|--------|-------|----------|
| `Code invalide ou expiré` | Code inexact ou expiré | Demander un nouveau code |
| `Trop de tentatives échouées` | 5 tentatives sans succès | Attendre ou demander un nouveau code |
| `Ce code a déjà été utilisé` | Code déjà utilisé | Demander un nouveau code |

---

## 🔄 ÉTAPE 3: Confirmer le Nouveau Mot de Passe

### Request

```http
POST /api/auth/password/confirm-reset HTTP/1.1
Host: localhost:8000
Content-Type: application/json

{
    "email": "medmed.oundir@gmail.com",
    "code": "652894",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!"
}
```

### Via Postman

1. **Créer une nouvelle requête**
   - Method: `POST`
   - URL: `http://localhost:8000/api/auth/password/confirm-reset`
   - Body (JSON):
   ```json
   {
     "email": "medmed.oundir@gmail.com",
     "code": "652894",
     "password": "NewPassword123!",
     "password_confirmation": "NewPassword123!"
   }
   ```

2. **Envoyer la requête**

### ✅ Réponse attendue (200 OK)

```json
{
  "message": "Mot de passe réinitialisé avec succès. Veuillez vous reconnecter.",
  "success": true
}
```

### ⚠️ Erreurs possibles

| Erreur | Cause | Solution |
|--------|-------|----------|
| `Code expiré ou invalide` | Code expiré ou déjà utilisé | Recommencer depuis l'étape 1 |
| `Les mots de passe ne correspondent pas` | password != password_confirmation | Vérifier la saisie |
| `Le mot de passe est trop court` | Min 6 caractères requis | Choisir un mot de passe plus long |

---

## 🧪 Test Complet via cURL

### Exécuter les 3 étapes

```bash
# ÉTAPE 1: Demander réinitialisation
curl -X POST http://localhost:8000/api/auth/password/reset \
  -H "Content-Type: application/json" \
  -d '{
    "email": "medmed.oundir@gmail.com"
  }'

# Résultat: Vous recevez un OTP par email (ex: 652894)

# ÉTAPE 2: Vérifier le code
curl -X POST http://localhost:8000/api/auth/password/verify-code \
  -H "Content-Type: application/json" \
  -d '{
    "email": "medmed.oundir@gmail.com",
    "code": "652894"
  }'

# Résultat: "Code vérifié avec succès"

# ÉTAPE 3: Confirmer nouveau mot de passe
curl -X POST http://localhost:8000/api/auth/password/confirm-reset \
  -H "Content-Type: application/json" \
  -d '{
    "email": "medmed.oundir@gmail.com",
    "code": "652894",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!"
  }'

# Résultat: "Mot de passe réinitialisé avec succès"
```

---

## 🔄 Scénarios de Test

### ✅ Scénario 1: Flux Complet Réussi

```
1. Demander reset → ✅ Email envoyé
2. Vérifier code → ✅ Code valide
3. Confirmer password → ✅ Password changé
```

### ❌ Scénario 2: Code Invalide

```
1. Demander reset → ✅ Email envoyé
2. Vérifier code (mauvais) → ❌ Code invalide
3. Vérifier code (bon) → ✅ Fonctionne quand même
```

### ❌ Scénario 3: Tentatives Épuisées

```
1. Demander reset → ✅ Email envoyé
2. Essayer 5 fois → ❌ Erreur max tentatives
3. Recommencer de 0 → ✅ Nouveau token requis
```

### ❌ Scénario 4: Code Expiré

```
1. Demander reset → ✅ Email envoyé
2. Attendre 1 heure → ⏰ Token expire
3. Vérifier code → ❌ Code expiré
4. Demander nouveau reset → ✅ Nouveau token
```

### ❌ Scénario 5: Mots de Passe Non Correspondants

```
1. Demander reset → ✅ Email envoyé
2. Vérifier code → ✅ Code valide
3. password ≠ password_confirmation → ❌ Erreur
```

---

## 📊 Vérifier les Logs

### Via Laravel Log

```bash
tail -f storage/logs/laravel.log
```

Cherchez les entrées:
```
[2026-01-01 20:30:00] local.INFO: Password Reset Email Sent Successfully
[2026-01-01 20:35:00] local.INFO: Password reset token verified
[2026-01-01 20:36:00] local.INFO: Password reset confirmed
```

### Via Base de Données

```sql
-- Voir les tokens créés
SELECT * FROM password_reset_tokens 
WHERE contact_info = 'medmed.oundir@gmail.com' 
ORDER BY created_at DESC;

-- Voir les logs système
SELECT * FROM system_logs 
WHERE action_type LIKE 'password_reset%' 
ORDER BY created_at DESC;
```

---

## 🧪 Script Postman Automatisé

Créer une collection Postman avec pre-request/test scripts:

### Setup Variables

```javascript
// Pre-request Script - ÉTAPE 1
// Générer un OTP aléatoire (simulation)
pm.environment.set("test_otp", "123456");
pm.environment.set("test_email", "medmed.oundir@gmail.com");
pm.environment.set("test_password", "NewPassword123!");
```

### ÉTAPE 1 - Demander Reset

```javascript
// Test Script
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Message reçu", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.message).to.include("envoyé");
});

// ⚠️ ATTENTION: Récupérer le vrai OTP de l'email
// puis mettre à jour: pm.environment.set("otp_from_email", "652894");
```

### ÉTAPE 2 - Vérifier Code

```javascript
// Pre-request Script
// Rappel: Changer {{test_otp}} par le vrai code reçu par email

// Test Script
pm.test("Code vérifié", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.verified).to.be.true;
});
```

### ÉTAPE 3 - Confirmer Password

```javascript
// Test Script
pm.test("Password changé", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
});

// Nettoyer les variables
pm.environment.unset("test_email");
pm.environment.unset("test_otp");
pm.environment.unset("test_password");
```

---

## 📱 Test avec Variables Postman

### Créer l'environnement

1. **Environment → Create**
   - Name: `Barbero Dev`
   - Variables:
     ```
     base_url: http://localhost:8000/api
     test_email: medmed.oundir@gmail.com
     test_password: NewPassword123!
     test_otp: 652894  # À changer avec le vrai code
     ```

2. **Utiliser dans les requêtes:**
   ```json
   {
     "email": "{{test_email}}",
     "code": "{{test_otp}}"
   }
   ```

---

## 🔐 Test de Sécurité

### ✅ Points à vérifier

- [ ] OTP valide uniquement 1 heure
- [ ] Tentatives limitées à 5
- [ ] Token révoqué après 5 tentatives
- [ ] Ancien token révoqué lors d'un nouveau reset
- [ ] Tous les appareils déconnectés après reset
- [ ] IP et User Agent loggés
- [ ] Code à 6 chiffres (pas d'ordre facile)

### ❌ Points de sécurité

```bash
# Test: Essayer de réutiliser un code
# Résultat attendu: ❌ Token déjà utilisé

# Test: Faire 6 tentatives
# Résultat attendu: ❌ Max tentatives atteint

# Test: Attendre 1h01 et essayer
# Résultat attendu: ❌ Code expiré

# Test: Changer password avec ancien token
# Résultat attendu: ❌ Token invalide
```

---

## 🐛 Déboguer les Erreurs

### Activer le debug mode

Éditer `app/Services/EmailService.php`:

```php
// Avant
$mail->SMTPDebug = SMTP::DEBUG_OFF;

// Après
$mail->SMTPDebug = SMTP::DEBUG_SERVER;
```

### Vérifier les logs

```bash
# Afficher les derniers logs en temps réel
tail -f storage/logs/laravel.log

# Chercher les erreurs password reset
grep "password_reset" storage/logs/laravel.log

# Voir toutes les requêtes API
tail -100 storage/logs/laravel.log
```

---

## ✨ Tips & Tricks

### 💡 Astuce 1: Récupérer l'OTP depuis Mailtrap

1. Aller sur https://mailtrap.io
2. Inbox → voir les emails reçus
3. Ouvrir l'email
4. Copier le code OTP

### 💡 Astuce 2: Réinitialiser plusieurs fois

```bash
# Test multiples reset pour même email
for i in {1..3}; do
  curl -X POST http://localhost:8000/api/auth/password/reset \
    -H "Content-Type: application/json" \
    -d '{"email": "test@example.com"}'
  echo "Attempt $i"
done
```

### 💡 Astuce 3: Tester les limites

```bash
# Test: 6 tentatives (max = 5)
for i in {1..6}; do
  curl -X POST http://localhost:8000/api/auth/password/verify-code \
    -H "Content-Type: application/json" \
    -d '{
      "email": "test@example.com",
      "code": "000000"
    }'
  echo "Attempt $i"
done
```

---

## 📈 Prochaines Étapes

- [ ] Implémenter rate limiting (max 3 reset/heure par email)
- [ ] Ajouter SMS comme méthode de vérification
- [ ] Implémenter 2FA optionnel
- [ ] Dashboard d'audit pour admin
- [ ] Webhook pour événements password reset
- [ ] Tests automatisés (unit + integration)

---

**Status:** ✅ **TESTABLE**  
**Dernière mise à jour:** 1er janvier 2026  
**Version:** 2.0.0
