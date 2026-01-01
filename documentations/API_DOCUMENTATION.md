# Documentation API Barbero - Authentification

## Vue d'ensemble

L'API Barbero propose 4 endpoints d'authentification pour gérer l'enregistrement, la connexion et l'ajout de rôles aux utilisateurs.

**Base URL:** `http://localhost:8000/api`

---

## 1. POST /auth/register

### Description
Crée un nouvel utilisateur avec un rôle initial (client, barbier ou propriétaire de salon). Initialise automatiquement les tables associées (profil, device, loyauté, logs).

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
| `name` | string (100) | Nom complet de l'utilisateur | "Jean Dupont" |
| `email` | string | Email unique | "jean@example.com" |
| `password` | string (min 6) | Mot de passe | "password123" |
| `password_confirmation` | string | Confirmation du mot de passe | "password123" |

#### Optionnels
| Paramètre | Type | Description | Valeurs |
|-----------|------|-------------|---------|
| `phone_number` | string (20) | Numéro de téléphone | "+212612345678" |
| `role` | string | Rôle initial | "client" (défaut), "barber", "salon_owner" |
| `device_token` | string (500) | Token push Expo | "ExponentPushToken[...]" |
| `device_type` | string | Type d'appareil | "android", "ios", "web", "mobile" |
| `referral_code` | string (50) | Code de parrainage | "ABC12XYZ" |
| `language` | string | Langue préférée | "FR", "EN", "ES", "AR", "DE" |

#### Spécifiques au rôle "barber" (si role=barber)
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `years_of_experience` | integer | ✅ | Années d'expérience | 
| `specialization` | string (255) | ✅ | Spécialité (ex: "Coupe classique") |
| `id_salon` | integer | ✅ | ID du salon (doit exister) |

#### Spécifiques au rôle "salon_owner" (si role=salon_owner)
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `business_name` | string (255) | ✅ | Nom de l'entreprise |
| `salon_name` | string (255) | ✅ | Nom du salon |
| `address` | string | ❌ | Adresse du salon |
| `city` | string (100) | ❌ | Ville |
| `currency` | string (3) | ❌ | Code devise ISO (EUR, USD, etc.) |

#### Spécifiques au rôle "client" (si role=client)
| Paramètre | Type | Description |
|-----------|------|-------------|
| `hair_type` | string | Type de cheveux: "straight", "wavy", "curly", "coily", "kinky" |
| `beard_type` | string | Type de barbe: "none", "stubble", "short", "medium", "long" |
| `preferences` | json | Préférences JSON |

### Exemple de Requête - Client

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Jean Dupont",
    "email": "jean@example.com",
    "phone_number": "+212612345678",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "client",
    "device_token": "ExponentPushToken[xxx]",
    "device_type": "android",
    "referral_code": "PROMO2025",
    "hair_type": "curly",
    "beard_type": "medium",
    "language": "FR"
  }'
```

### Exemple de Requête - Barbier

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Ali Barbier",
    "email": "ali@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "barber",
    "years_of_experience": 5,
    "specialization": "Coupe classique & Rasage",
    "id_salon": 1,
    "device_token": "ExponentPushToken[yyy]",
    "device_type": "ios",
    "language": "FR"
  }'
```

### Exemple de Requête - Propriétaire de Salon

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Ahmed Propriétaire",
    "email": "ahmed@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "salon_owner",
    "business_name": "Barbero Premium SARL",
    "salon_name": "Barbero Premium Paris",
    "address": "123 Rue de la Beauté",
    "city": "Paris",
    "currency": "EUR",
    "device_token": "ExponentPushToken[zzz]",
    "device_type": "android",
    "language": "FR"
  }'
```

### Réponse Succès (201 Created)

```json
{
  "success": true,
  "message": "Inscription réussie",
  "data": {
    "user": {
      "id_user": 12,
      "name": "Jean Dupont",
      "email": "jean@example.com",
      "phone_number": "+212612345678",
      "primary_role": "client",
      "active_roles": "[\"client\"]",
      "is_active": true,
      "language": "FR",
      "created_at": "2025-12-31T17:28:51.000000Z",
      "updated_at": "2025-12-31T17:28:51.000000Z"
    },
    "token": "1|aB1cD2eF3gH4iJ5kL6mN7oP8qR9sT0uV1wX2yZ3",
    "role": "client"
  }
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 422 | "Le nom est obligatoire" | Paramètre `name` manquant |
| 422 | "Cet email est déjà utilisé" | Email existe déjà |
| 422 | "Ce numéro de téléphone est déjà utilisé" | Phone existe déjà |
| 422 | "Les mots de passe ne correspondent pas" | `password` ≠ `password_confirmation` |
| 422 | "Le mot de passe doit contenir au minimum 6 caractères" | Password trop court |
| 422 | "Un salon est requis pour les barbiers" | `id_salon` manquant si `role=barber` |
| 422 | "Le salon sélectionné n'existe pas" | `id_salon` invalide |
| 422 | "Le nom du salon est requis pour les propriétaires" | `salon_name` manquant si `role=salon_owner` |
| 400 | "Erreur lors de l'inscription" | Erreur serveur (voir error) |

---

## 2. POST /auth/login

### Description
Authentifie un utilisateur avec email/téléphone et mot de passe. Crée/met à jour un device pour les notifications push. Enregistre la connexion dans les logs.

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
| `email_or_phone` | string | Email ou numéro de téléphone |
| `password` | string (min 6) | Mot de passe |

#### Optionnels
| Paramètre | Type | Description |
|-----------|------|-------------|
| `device_token` | string (500) | Token push Expo pour notifications |
| `device_type` | string | "android", "ios", "web", "mobile" |

### Logique de Gestion des Devices

**Cas 1:** Same token existe → Met à jour `last_active` (pas de doublon)
**Cas 2:** Nouveau token → AJOUTE (permet plusieurs devices Android + iOS)
**Cas 3:** Compte inactif → Échoue avec status 403

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email_or_phone": "jean@example.com",
    "password": "password123",
    "device_token": "ExponentPushToken[xxx]",
    "device_type": "android"
  }'
```

### Ou avec numéro de téléphone

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email_or_phone": "+212612345678",
    "password": "password123",
    "device_token": "ExponentPushToken[xxx]",
    "device_type": "ios"
  }'
```

### Réponse Succès (200 OK)

```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id_user": 12,
      "name": "Jean Dupont",
      "email": "jean@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\"]",
      "is_active": true,
      "last_login": "2025-12-31T20:48:59.000000Z",
      "created_at": "2025-12-31T17:28:51.000000Z"
    },
    "token": "2|bC2dE3fG4hI5jK6lM7nO8pQ9rS0tU1vW2xY3zZ4",
    "role": "client"
  }
}
```

### Réponse Erreur - Identifiants Invalides (401)

```json
{
  "success": false,
  "message": "Identifiants invalides"
}
```

### Réponse Erreur - Compte Inactif (403)

```json
{
  "success": false,
  "message": "Compte désactivé"
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 401 | "Identifiants invalides" | Email/phone ou password incorrect |
| 403 | "Compte désactivé" | Utilisateur marqué `is_active=false` |
| 422 | "Le champ email_or_phone est obligatoire" | Email/phone manquant |
| 422 | "Le champ password est obligatoire" | Password manquant |
| 500 | "Erreur lors de la connexion" | Erreur serveur |

### Logs Générés

Chaque tentative génère:
- ✅ `activity_logs`: Enregistre "login" ou "login_failed"
- ✅ `system_logs`: Enregistre l'IP et user-agent
- ✅ `user_devices`: Crée/met à jour le device

---

## 3. POST /auth/add-barber-role

### Description
Ajoute le rôle "barbier" à un utilisateur existant (seulement si rôle client). Crée un profil barbier et met à jour `active_roles`.

### Authentification
✅ **Requise** (Bearer Token)

### Headers
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
Accept: application/json
```

### Paramètres

#### Requis
| Paramètre | Type | Description |
|-----------|------|-------------|
| `years_of_experience` | integer (0-70) | Années d'expérience |
| `specialization` | string (255) | Spécialité (ex: "Coupe classique") |
| `id_salon` | integer | ID du salon (doit exister) |

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/add-barber-role \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "years_of_experience": 5,
    "specialization": "Coupe classique & Rasage",
    "id_salon": 1
  }'
```

### Réponse Succès (201 Created)

```json
{
  "success": true,
  "message": "Rôle de barbier ajouté avec succès",
  "data": {
    "user": {
      "id_user": 12,
      "name": "Jean Dupont",
      "email": "jean@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\", \"barber\"]",
      "is_active": true,
      "created_at": "2025-12-31T17:28:51.000000Z",
      "updated_at": "2025-12-31T21:27:06.000000Z"
    },
    "barber": {
      "id_barber": 5,
      "id_user": 12,
      "id_salon": 1,
      "years_of_experience": 5,
      "specialization": "Coupe classique & Rasage",
      "status": "active",
      "created_at": "2025-12-31T21:27:06.000000Z",
      "updated_at": "2025-12-31T21:27:06.000000Z"
    },
    "primary_role": "barber"
  }
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 401 | "Non authentifié" | Token manquant ou invalide |
| 400 | "Cet utilisateur a déjà un profil de barbier" | Profil barbier existe déjà |
| 422 | "L'expérience en années est obligatoire" | `years_of_experience` manquant |
| 422 | "La spécialisation est obligatoire" | `specialization` manquant |
| 422 | "Un salon est obligatoire" | `id_salon` manquant |
| 422 | "Le salon sélectionné n'existe pas" | `id_salon` invalide |
| 500 | "Erreur lors de l'ajout du rôle de barbier" | Erreur serveur |

### Logs Générés

- ✅ `activity_logs`: Action "role_added"
- ✅ `system_logs`: Action "barber_role_added"

---

## 4. POST /auth/add-salon-owner-role

### Description
Ajoute le rôle "propriétaire de salon" à un utilisateur existant. Crée un profil propriétaire ET un salon associé. Met à jour `active_roles`.

### Authentification
✅ **Requise** (Bearer Token)

### Headers
```
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json
Accept: application/json
```

### Paramètres

#### Requis
| Paramètre | Type | Description |
|-----------|------|-------------|
| `business_name` | string (255) | Nom de l'entreprise |
| `salon_name` | string (255) | Nom du salon |

#### Optionnels
| Paramètre | Type | Description |
|-----------|------|-------------|
| `address` | string (500) | Adresse complète |
| `city` | string (100) | Ville |
| `phone` | string (20) | Téléphone du salon |
| `currency` | string (3) | Code devise ISO (EUR, USD, etc.) |

### Exemple de Requête

```bash
curl -X POST http://localhost:8000/api/auth/add-salon-owner-role \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "business_name": "Barbero Premium SARL",
    "salon_name": "Barbero Premium Paris",
    "address": "123 Rue de la Beauté",
    "city": "Paris",
    "phone": "+33123456789",
    "currency": "EUR"
  }'
```

### Réponse Succès (201 Created)

```json
{
  "success": true,
  "message": "Rôle de propriétaire de salon ajouté avec succès",
  "data": {
    "user": {
      "id_user": 12,
      "name": "Jean Dupont",
      "email": "jean@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\", \"salon_owner\"]",
      "is_active": true,
      "created_at": "2025-12-31T17:28:51.000000Z",
      "updated_at": "2025-12-31T21:27:06.000000Z"
    },
    "salon_owner": {
      "id_owner": 1,
      "id_user": 12,
      "business_name": "Barbero Premium SARL",
      "verified": false,
      "created_at": "2025-12-31T21:27:06.000000Z",
      "updated_at": "2025-12-31T21:27:06.000000Z"
    },
    "salon": {
      "id_salon": 1,
      "id_owner": 1,
      "name": "Barbero Premium Paris",
      "address": "123 Rue de la Beauté",
      "city": "Paris",
      "phone": "+33123456789",
      "email": "jean@example.com",
      "currency": "EUR",
      "status": "PENDING",
      "is_active": true,
      "rating": 0,
      "total_reviews": 0,
      "created_at": "2025-12-31T21:27:06.000000Z",
      "updated_at": "2025-12-31T21:27:06.000000Z"
    },
    "primary_role": "salon_owner"
  }
}
```

### Erreurs Possibles

| Code | Message | Cause |
|------|---------|-------|
| 401 | "Non authentifié" | Token manquant ou invalide |
| 400 | "Cet utilisateur a déjà un profil de propriétaire de salon" | Profil propriétaire existe déjà |
| 422 | "Le nom de l'entreprise est obligatoire" | `business_name` manquant |
| 422 | "Le nom du salon est obligatoire" | `salon_name` manquant |
| 422 | "La devise doit être un code ISO à 3 lettres" | `currency` invalide |
| 500 | "Erreur lors de l'ajout du rôle de propriétaire de salon" | Erreur serveur |

### Logs Générés

- ✅ `activity_logs`: Action "role_added"
- ✅ `system_logs`: Action "salon_owner_role_added"

---

## Endpoints Additionnels de Support

### GET /auth/me

**Description:** Récupère l'utilisateur authentifié courant

**Authentification:** ✅ Requise

**Exemple:**
```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Réponse:**
```json
{
  "success": true,
  "data": {
    "id_user": 12,
    "name": "Jean Dupont",
    "email": "jean@example.com",
    "primary_role": "client",
    "active_roles": "[\"client\"]",
    ...
  }
}
```

---

### POST /auth/logout

**Description:** Déconnecte l'utilisateur (supprime tous ses tokens)

**Authentification:** ✅ Requise

**Exemple:**
```bash
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

---

### POST /auth/refresh

**Description:** Crée un nouveau token (invalide l'ancien)

**Authentification:** ✅ Requise

**Exemple:**
```bash
curl -X POST http://localhost:8000/api/auth/refresh \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Token rafraîchi",
  "data": {
    "token": "3|cD3eF4gH5iJ6kL7mN8oP9qR0sT1uV2wX3yZ4aB5"
  }
}
```

---

## Workflow Complet - Exemple

### 1️⃣ Inscription (Client)
```bash
POST /auth/register
Body: {name, email, password, role: "client", device_token, ...}
Response: token, user
```

### 2️⃣ Connexion
```bash
POST /auth/login
Body: {email_or_phone, password, device_token}
Response: token, user
```

### 3️⃣ Ajouter rôle Barbier
```bash
POST /auth/add-barber-role
Headers: Authorization: Bearer TOKEN
Body: {years_of_experience, specialization, id_salon}
Response: user avec active_roles = ["client", "barber"], barber
```

### 4️⃣ Ajouter rôle Salon Owner
```bash
POST /auth/add-salon-owner-role
Headers: Authorization: Bearer TOKEN
Body: {business_name, salon_name, address, city, currency}
Response: user avec active_roles = ["client", "barber", "salon_owner"], salon_owner, salon
```

### 5️⃣ Récupérer Profil Courant
```bash
GET /auth/me
Headers: Authorization: Bearer TOKEN
Response: user complet avec tous les rôles
```

### 6️⃣ Déconnexion
```bash
POST /auth/logout
Headers: Authorization: Bearer TOKEN
Response: message de succès
```

---

## Tables Impactées

### Register Client
- ✅ `users` - Crée utilisateur
- ✅ `clients` - Crée profil client
- ✅ `activity_logs` - Enregistre "registration"
- ✅ `system_logs` - Enregistre "user_created"
- ✅ `user_devices` - Crée device si token fourni
- ✅ `loyalty_points` - Initialise 0 points
- ✅ (optionnel) Ajoute points de parrainage si `referral_code` valide

### Login
- ✅ `user_devices` - Crée/met à jour device
- ✅ `users` - Met à jour `last_login`
- ✅ `activity_logs` - Enregistre "login" ou "login_failed"
- ✅ `system_logs` - Enregistre événement login

### Add Barber Role
- ✅ `barbers` - Crée profil barbier
- ✅ `users` - Met à jour `active_roles`
- ✅ `activity_logs` - Enregistre "role_added"
- ✅ `system_logs` - Enregistre "barber_role_added"

### Add Salon Owner Role
- ✅ `salon_owners` - Crée propriétaire
- ✅ `salons` - Crée salon associé
- ✅ `users` - Met à jour `active_roles`
- ✅ `activity_logs` - Enregistre "role_added"
- ✅ `system_logs` - Enregistre "salon_owner_role_added"

---

## Codes HTTP Standards

| Code | Signification |
|------|---------------|
| 200 | ✅ Succès (GET, POST sans création) |
| 201 | ✅ Créé (POST crée ressource) |
| 400 | ❌ Bad Request (logique invalide) |
| 401 | ❌ Unauthorized (token manquant/invalide) |
| 403 | ❌ Forbidden (accès refusé, ex: compte inactif) |
| 422 | ❌ Validation échouée |
| 500 | ❌ Erreur serveur |

---

## Tokens d'Authentification

### Format
```
Authorization: Bearer 1|aB1cD2eF3gH4iJ5kL6mN7oP8qR9sT0uV1wX2yZ3
```

### Durée
- Pas d'expiration par défaut (configurable)
- Révokable via `/auth/logout`
- Rafraîchissable via `/auth/refresh`

### Stockage Client
**Mobile (Expo):**
```javascript
await SecureStore.setItemAsync('auth_token', token);
```

**Web:**
```javascript
localStorage.setItem('auth_token', token);
```

---

## Notes de Sécurité

1. ✅ Tous les mots de passe sont hashés avec bcrypt
2. ✅ Les transactions DB garantissent la cohérence
3. ✅ Tous les événements sont loggés (activity + system)
4. ✅ Validation stricte des inputs (FormRequest)
5. ✅ IP et user-agent enregistrés pour audit
6. ⚠️ HTTPS recommandé en production
7. ⚠️ Rate limiting recommandé sur login (non implémenté)
8. ⚠️ 2FA recommandé pour propriétaires de salon

---

## Points d'Amélioration Futurs

- [ ] Implémentation du 2FA pour salon_owner
- [ ] Rate limiting sur login attempts
- [ ] Confirmation email après registration
- [ ] Réinitialisation de mot de passe
- [ ] Suppression de compte
- [ ] Gestion des appareils (lister/supprimer)
- [ ] Authentification par OAuth (Google, Facebook)
- [ ] SMS OTP pour vérification phone

---

**Dernière mise à jour:** 1er janvier 2026
**Version API:** 1.0.0
