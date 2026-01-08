# AuthController - Documentation Complète

## Table des Matières
1. [Vue d'ensemble](#vue-densemble)
2. [Architecture](#architecture)
3. [Méthodes](#méthodes)
4. [Flows d'authentification](#flows-dauthentification)
5. [Gestion des rôles](#gestion-des-rôles)
6. [Sécurité](#sécurité)
7. [Logging et audit](#logging-et-audit)
8. [Gestion des erreurs](#gestion-des-erreurs)
9. [Exemples d'utilisation](#exemples-dutilisation)

---

## Vue d'ensemble

Le `AuthController` gère toutes les opérations d'authentification et d'autorisation dans l'application Barbero. Il contrôle :

- ✅ Inscription (Registration)
- ✅ Connexion (Login)
- ✅ Déconnexion (Logout)
- ✅ Gestion des tokens (Refresh)
- ✅ Ajout de rôles (Barber, Salon Owner)
- ✅ Réinitialisation de mot de passe (3 étapes)
- ✅ Création de comptes administrateur (Admin only)
- ✅ Gestion des devices pour notifications push
- ✅ Parrainage (Referral system)

### Caractéristiques principales

| Caractéristique | Description |
|---|---|
| **Framework** | Laravel 11 avec Sanctum JWT |
| **Authentification** | JWT tokens (Sanctum) |
| **Système de rôles** | Multi-rôles (primary_role + active_roles) |
| **Logging** | ActivityLog + SystemLog complète |
| **Transactions** | DB::beginTransaction() pour atomicité |
| **Validation** | Form Requests (RegisterRequest, LoginRequest, etc.) |
| **Notifications** | Support Expo Push Tokens (Flutter/React Native) |

---

## Architecture

### Dépendances injectées

```php
protected $authService;           // AuthService
protected $passwordResetService;  // PasswordResetService
```

Le contrôleur utilise le pattern Service Layer pour:
- Isoler la logique métier du contrôle HTTP
- Faciliter les tests unitaires
- Améliorer la réutilisabilité du code

### Flow général d'une requête

```
Request
  ↓
Form Request Validation (RegisterRequest, LoginRequest, etc.)
  ↓
Service Layer (AuthService, PasswordResetService)
  ↓
Database Operations (User, ActivityLog, SystemLog)
  ↓
Response JSON
```

---

## Méthodes

### 1. `register(RegisterRequest $request)` - Inscription

#### Endpoint
```
POST /api/auth/register
```

#### Description
Crée un nouveau compte utilisateur avec validation complète. Supporte 4 rôles: client, barber, salon_owner, admin (bloqué).

#### Paramètres de requête
```json
{
  "name": "John Doe",                    // obligatoire, min:2, max:255
  "email": "john@example.com",           // obligatoire, email unique
  "phone": "+33612345678",               // optionnel
  "password": "SecurePass123!",          // obligatoire, min:8
  "password_confirmation": "SecurePass123!",  // obligatoire
  "role": "client",                      // obligatoire, in:client,barber,salon_owner
  "language": "fr",                      // optionnel, défaut:en
  "device_token": "expo_push_token",     // optionnel (pour notifications)
  "device_type": "ios",                  // optionnel, défaut:mobile
  "referral_code": "REF123456"           // optionnel (code de parrain)
}
```

#### Processus (atomic)

1. **Validation de sécurité** - Détecte les tentatives de rôle admin (double protection)
   ```php
   if ($request->input('role') === 'admin') {
       // LOG SystemLog - tentative bloquée
   }
   ```

2. **Création d'utilisateur** via `AuthService::registerUser()`
   - Hachage du mot de passe
   - Initialisation de `primary_role` et `active_roles`

3. **Enregistrement device** (optionnel)
   - Création dans `user_devices` table
   - Stocke le token Expo pour notifications push

4. **Initialisation des points de fidélité** (clients uniquement)
   - Création LoyaltyPoint avec 0 points (bonus optionnel)

5. **Traitement du parrainage** (si code fourni)
   - Validation du referral_code
   - Ajout de points au filleul (+50) et parrain (+25)

6. **Logging** - 2 entrées
   - ActivityLog: enregistrement réussi
   - SystemLog: audit système

#### Réponse de succès (201)
```json
{
  "success": true,
  "message": "Inscription réussie",
  "data": {
    "user": {
      "id_user": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\"]",
      "is_active": true,
      "language": "fr"
    },
    "token": "jwt_token_here",
    "role": "client"
  }
}
```

#### Réponse d'erreur (400/500)
```json
{
  "success": false,
  "message": "Erreur lors de l'inscription",
  "error": "Exception message"
}
```

#### Sécurité
- ✅ Validation des inputs via RegisterRequest
- ✅ Rôle 'admin' bloqué par FormRequest (validation)
- ✅ Double protection: vérification dans le contrôleur
- ✅ Tentative d'admin loggée dans SystemLog
- ✅ Transaction atomique (rollback si erreur)

---

### 2. `login(LoginRequest $request)` - Connexion

#### Endpoint
```
POST /api/auth/login
```

#### Description
Authentifie un utilisateur avec email/téléphone et mot de passe. Supporte l'enregistrement de devices pour notifications push.

#### Paramètres de requête
```json
{
  "email_or_phone": "john@example.com",  // obligatoire (email Ou phone)
  "password": "SecurePass123!",          // obligatoire
  "device_token": "expo_push_token",     // optionnel
  "device_type": "android"               // optionnel
}
```

#### Processus

1. **Authentification** via `AuthService::authenticateUser()`
   - Recherche de l'utilisateur par email OU téléphone
   - Vérification du mot de passe (Hash::check)

2. **Vérifications de statut**
   - Utilisateur actif? (is_active = true)
   - Compte non supprimé? (is_deleted = false)

3. **Gestion des devices** (si token fourni)
   - Cas 1: Token existant → Mise à jour last_active
   - Cas 2: Nouveau token → Création (pas remplacement)
   - Permet: 2 Android avec tokens différents, Android + iOS

4. **Génération du JWT token**
   ```php
   $token = $user->createToken('auth_token')->plainTextToken;
   ```

5. **Mise à jour last_login**
   ```php
   $user->update(['last_login' => now()]);
   ```

6. **Logging** - 2 entrées
   - ActivityLog: succès/échec de connexion
   - SystemLog: audit système

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id_user": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\"]",
      "last_login": "2026-01-01T12:00:00Z"
    },
    "token": "jwt_token_here",
    "role": "client"
  }
}
```

#### Cas d'erreur

| Situation | Code | Message |
|---|---|---|
| Email/Phone invalide | 401 | Identifiants invalides |
| Mot de passe incorrect | 401 | Identifiants invalides |
| Compte désactivé | 403 | Compte désactivé |
| Erreur système | 500 | Erreur lors de la connexion |

#### Gestion des devices (détail)

**Cas 1: Token déjà enregistré**
```php
$existingDevice = UserDevice::where('expo_push_token', $expoToken)->first();
if ($existingDevice) {
    // Juste mettre à jour last_active
    $existingDevice->update(['last_active' => now()]);
}
```

**Cas 2: Nouveau token**
```php
// Ajouter le device (pas remplacer)
UserDevice::create([
    'id_user' => $user->id_user,
    'expo_push_token' => $expoToken,
    'device_type' => $deviceType,
    'last_active' => now(),
]);
// Résultat: Utilisateur peut avoir 2+ devices
```

---

### 3. `me()` - Profil utilisateur courant

#### Endpoint
```
GET /api/auth/me
```

#### Authentification requise
✅ Bearer Token (Sanctum)

#### Description
Retourne l'utilisateur authentifié. Utile pour obtenir les informations du profil.

#### Réponse de succès (200)
```json
{
  "success": true,
  "data": {
    "id_user": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+33612345678",
    "primary_role": "client",
    "active_roles": "[\"client\"]",
    "is_active": true,
    "language": "fr",
    "created_at": "2026-01-01T10:00:00Z"
  }
}
```

#### Réponse d'erreur (401)
```json
{
  "success": false,
  "message": "Non authentifié"
}
```

---

### 4. `logout()` - Déconnexion

#### Endpoint
```
POST /api/auth/logout
```

#### Authentification requise
✅ Bearer Token (Sanctum)

#### Description
Invalide tous les tokens JWT de l'utilisateur.

#### Processus
```php
auth('sanctum')->user()->tokens()->delete();
```

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

---

### 5. `refresh()` - Rafraîchir le token

#### Endpoint
```
POST /api/auth/refresh
```

#### Authentification requise
✅ Bearer Token (Sanctum)

#### Description
Génère un nouveau JWT token après invalidation de l'ancien.

#### Processus
1. Supprimer tous les tokens existants
2. Créer un nouveau token
3. Retourner le nouveau token

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Token rafraîchi",
  "data": {
    "token": "new_jwt_token_here"
  }
}
```

---

### 6. `addBarberRole(AddBarberRoleRequest $request)` - Ajouter rôle barbier

#### Endpoint
```
POST /api/auth/add-barber-role
```

#### Authentification requise
✅ Bearer Token (Sanctum) - Utilisateur authentifié

#### Description
Ajoute le rôle de barbier à un compte existant (client devenant barbier).

#### Paramètres de requête
```json
{
  "specialties": "Coupe, Barbe",         // obligatoire
  "bio": "Expert en barbering",          // optionnel
  "years_experience": 5,                 // obligatoire, min:0
  "hourly_rate": 50.00,                  // obligatoire, min:0
  "is_available": true                   // optionnel, défaut:false
}
```

#### Processus (atomic)

1. **Vérification préalable**
   - Utilisateur a déjà un profil barbier? → Erreur 400

2. **Création du profil barbier** via `AuthService::createBarberProfile()`
   - Crée enregistrement dans table `barbers`
   - Lie l'utilisateur au profil barbier

3. **Ajout du rôle aux active_roles**
   ```php
   $activeRoles = json_decode($user->active_roles, true) ?? [];
   if (!in_array('barber', $activeRoles)) {
       $activeRoles[] = 'barber';
       $user->update(['active_roles' => json_encode($activeRoles)]);
   }
   ```

4. **Logging** - 2 entrées
   - ActivityLog: rôle barbier ajouté
   - SystemLog: audit système

5. **Rafraîchissement des données**
   ```php
   $user->refresh();
   ```

#### Réponse de succès (201)
```json
{
  "success": true,
  "message": "Rôle de barbier ajouté avec succès",
  "data": {
    "user": {
      "id_user": 1,
      "active_roles": "[\"client\", \"barber\"]",
      "primary_role": "client"
    },
    "barber": {
      "id_barber": 1,
      "id_user": 1,
      "specialties": "Coupe, Barbe",
      "years_experience": 5,
      "hourly_rate": 50.00
    },
    "primary_role": "barber"
  }
}
```

#### Cas d'erreur

| Situation | Code | Message |
|---|---|---|
| Profil barbier existe | 400 | Cet utilisateur a déjà un profil de barbier |
| Erreur création profil | 500 | Erreur lors de l'ajout du rôle de barbier |

---

### 7. `addSalonOwnerRole(AddSalonOwnerRoleRequest $request)` - Ajouter rôle propriétaire

#### Endpoint
```
POST /api/auth/add-salon-owner-role
```

#### Authentification requise
✅ Bearer Token (Sanctum)

#### Description
Ajoute le rôle de propriétaire de salon à un utilisateur. **Important**: Le salon est créé SÉPARÉMENT via SalonController.

#### Paramètres de requête
```json
{
  "business_registration": "SIRET123456789",  // obligatoire, unique
  "legal_name": "Salon Name LLC",             // obligatoire
  "phone": "+33612345678",                    // obligatoire
  "verified": false                           // optionnel, défaut:false
}
```

#### Processus (atomic)

1. **Vérification préalable**
   - Utilisateur a déjà un profil salon_owner? → Erreur 400

2. **Création du profil salon_owner** via `AuthService::createSalonOwnerProfile()`
   - Crée enregistrement dans table `salon_owners`
   - **N'ajoute PAS de salon** (salon créé séparément)

3. **Ajout du rôle aux active_roles**
   ```php
   $activeRoles[] = 'salon_owner';
   $user->update(['active_roles' => json_encode($activeRoles)]);
   ```

4. **Logging** - 2 entrées

5. **Rafraîchissement des données**

#### Réponse de succès (201)
```json
{
  "success": true,
  "message": "Rôle de propriétaire de salon ajouté avec succès",
  "data": {
    "user": {
      "id_user": 1,
      "active_roles": "[\"client\", \"salon_owner\"]"
    },
    "salon_owner": {
      "id_owner": 1,
      "id_user": 1,
      "business_registration": "SIRET123456789",
      "legal_name": "Salon Name LLC"
    },
    "primary_role": "salon_owner"
  }
}
```

---

### 8. `sendPasswordResetLink(SendPasswordResetLinkRequest $request)` - Étape 1

#### Endpoint
```
POST /api/auth/send-password-reset-link
```

#### Description
Envoie un lien de réinitialisation par email. **ÉTAPE 1 sur 3** du flow de reset.

#### Paramètres de requête
```json
{
  "email": "john@example.com"  // obligatoire, doit exister
}
```

#### Processus

1. **Validation d'existence**
   - Email existe dans la DB?

2. **Génération du code de réinitialisation**
   ```php
   $result = $this->passwordResetService->sendPasswordResetLink(
       email: $request->validated()['email'],
       ipAddress: $request->ip(),
       userAgent: $request->userAgent()
   );
   ```

3. **Envoi d'email**
   - Email avec lien + code temporaire
   - Validité: configurée dans PasswordResetService (ex: 30 minutes)

4. **Logging** (dans PasswordResetService)

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Lien de réinitialisation envoyé",
  "data": {
    "expires_in": 30  // En minutes
  }
}
```

#### Réponse d'erreur (400)
```json
{
  "success": false,
  "message": "Email non trouvé"
}
```

---

### 9. `verifyResetCode(VerifyResetCodeRequest $request)` - Étape 2

#### Endpoint
```
POST /api/auth/verify-reset-code
```

#### Description
Vérifie que le code de réinitialisation est valide. **ÉTAPE 2 sur 3** du flow de reset.

#### Paramètres de requête
```json
{
  "email": "john@example.com",  // obligatoire
  "code": "123456"              // obligatoire (6 chiffres)
}
```

#### Processus

1. **Validation du code**
   ```php
   $result = $this->passwordResetService->verifyResetCode(
       email: $request->validated()['email'],
       code: $request->validated()['code']
   );
   ```

2. **Vérifications**
   - Code existe?
   - Code n'a pas expiré?
   - Code correspond à l'email?

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Code valide",
  "data": {
    "verified": true
  }
}
```

#### Réponse d'erreur (400)
```json
{
  "success": false,
  "message": "Code invalide ou expiré"
}
```

---

### 10. `confirmPasswordReset(ConfirmPasswordResetRequest $request)` - Étape 3

#### Endpoint
```
POST /api/auth/confirm-password-reset
```

#### Description
Confirme la réinitialisation du mot de passe. **ÉTAPE 3 sur 3** du flow de reset.

#### Paramètres de requête
```json
{
  "email": "john@example.com",        // obligatoire
  "code": "123456",                   // obligatoire
  "password": "NewPassword123!",       // obligatoire, min:8
  "password_confirmation": "NewPassword123!"  // obligatoire
}
```

#### Processus

1. **Validation du code** (redondante, pour sécurité)

2. **Mise à jour du mot de passe**
   ```php
   $result = $this->passwordResetService->confirmPasswordReset(
       email: $request->validated()['email'],
       code: $request->validated()['code'],
       newPassword: $request->validated()['password']
   );
   ```

3. **Opérations dans PasswordResetService**
   - Hachage du nouveau mot de passe
   - Mise à jour dans table users
   - Suppression du code de reset
   - Invalidation de tous les tokens (déconnexion)

4. **Logging** (dans PasswordResetService)

#### Réponse de succès (200)
```json
{
  "success": true,
  "message": "Mot de passe réinitialisé avec succès"
}
```

#### Réponse d'erreur (400)
```json
{
  "success": false,
  "message": "Code invalide ou expiré"
}
```

---

### 11. `createAdmin(CreateAdminRequest $request)` - Créer administrateur

#### Endpoint
```
POST /api/auth/create-admin
```

#### Authentification requise
✅ Bearer Token (Sanctum) - **Admin uniquement** (AdminMiddleware)

#### Description
Crée un nouveau compte administrateur. **Endpoint sécurisé** - Admin only.

#### Paramètres de requête
```json
{
  "name": "Admin User",              // obligatoire, min:2, max:255
  "email": "admin@example.com",      // obligatoire, email unique
  "password": "SecurePass123!",      // obligatoire, min:8
  "password_confirmation": "SecurePass123!",  // obligatoire
  "language": "fr"                   // optionnel, défaut:en
}
```

#### Processus (atomic)

1. **Vérification d'authentification**
   - Utilisateur authentifié?
   - Utilisateur est admin? (via AdminMiddleware)

2. **Création de l'utilisateur admin**
   ```php
   $newAdmin = User::create([
       'name' => $request->name,
       'email' => $request->email,
       'password_hash' => Hash::make($request->password),
       'primary_role' => 'admin',
       'is_active' => true,
       'is_deleted' => false,
   ]);
   ```

3. **Logging** - 2 entrées
   - ActivityLog: admin créé (par quel admin)
   - SystemLog: audit système

4. **Commit de la transaction**

#### Réponse de succès (201)
```json
{
  "success": true,
  "message": "Compte administrateur créé avec succès",
  "data": {
    "admin": {
      "id_user": 5,
      "name": "Admin User",
      "email": "admin@example.com",
      "primary_role": "admin",
      "is_active": true,
      "created_at": "2026-01-01T12:00:00Z"
    }
  }
}
```

#### Cas d'erreur

| Situation | Code | Message |
|---|---|---|
| Non authentifié | 401 | Non authentifié |
| Non admin | 403 | Unauthorized (AdminMiddleware) |
| Email existe | 422 | Email déjà enregistré |
| Erreur système | 500 | Erreur lors de la création du compte administrateur |

---

### Méthode privée: `handleReferral($newUser, $referralCode)`

#### Description
Gère le système de parrainage lors de l'inscription.

#### Processus

1. **Recherche du parrain**
   ```php
   $referrerClient = Client::where('referral_code', $referralCode)->first();
   ```

2. **Vérifications**
   - Parrain existe?
   - Parrain ≠ filleul?

3. **Incrémentation du compteur**
   ```php
   $referrerClient->increment('referrals_count');
   ```

4. **Attribution de points au filleul** (+50 points)
   ```php
   LoyaltyPoint::create([
       'id_client' => $newClient->id_clients,
       'transaction_type' => 'earned',
       'source_type' => 'REFERRAL',
       'points' => 50,
       'notes' => 'Bonus de bienvenue - Parrainé par: ' . $referralCode,
   ]);
   ```

5. **Attribution de points au parrain** (+25 points)
   ```php
   LoyaltyPoint::create([
       'id_client' => $referrerClient->id_clients,
       'points' => 25,
       'notes' => 'Récompense de parrainage - Client invité: ' . $newUser->email,
   ]);
   ```

6. **Logging** (2 entrées ActivityLog)

---

### Méthode privée: `updateOrCreateDevice($user, $request)`

#### Description
Gère l'enregistrement/mise à jour des devices pour notifications push.

#### Logique (3 cas)

**Cas 1: Token déjà enregistré**
- Trouver le device existant par token
- Mettre à jour `last_active` uniquement
- Pas de doublon

**Cas 2: Nouveau token**
- Créer un nouveau device
- Ne pas remplacer l'existant
- Permet: 2 Android avec tokens différents

**Cas 3: Différents types**
- Créer Android + iOS séparément
- Chacun avec son token et device_type

#### Code
```php
$existingDevice = UserDevice::where('id_user', $user->id_user)
                            ->where('expo_push_token', $expoToken)
                            ->first();

if ($existingDevice) {
    $existingDevice->update(['last_active' => now()]);
} else {
    UserDevice::create([
        'id_user' => $user->id_user,
        'expo_push_token' => $expoToken,
        'device_type' => $deviceType,
        'last_active' => now(),
    ]);
}
```

---

## Flows d'authentification

### Flow 1: Inscription simple (Client)

```
POST /api/auth/register
  ↓
RegisterRequest validation
  ↓
AuthService::registerUser()
  ├─ Créer User (primary_role='client')
  └─ Créer Client profile
  ↓
Enregistrer ActivityLog (registration)
  ↓
Enregistrer SystemLog (user_created)
  ↓
Enregistrer UserDevice (optionnel)
  ↓
Créer LoyaltyPoint (0 points)
  ↓
Gérer parrainage (optionnel)
  ↓
Response 201 + JWT token
```

### Flow 2: Inscription avec parrainage

```
POST /api/auth/register + referral_code
  ↓
[Étapes 1-4 du Flow 1]
  ↓
handleReferral()
  ├─ Chercher parrain par referral_code
  ├─ Ajouter +50 points au filleul
  ├─ Ajouter +25 points au parrain
  ├─ Incrémenter referrals_count du parrain
  └─ Créer 2 ActivityLogs
  ↓
Response 201 + JWT token
```

### Flow 3: Connexion avec device

```
POST /api/auth/login
  ↓
LoginRequest validation
  ↓
AuthService::authenticateUser()
  ├─ Trouver user (email OU phone)
  └─ Vérifier mot de passe
  ↓
Vérifier is_active = true
  ↓
updateOrCreateDevice() [optionnel]
  ├─ Si token existe → Update last_active
  └─ Si token nouveau → Créer device
  ↓
Générer JWT token
  ↓
Mettre à jour last_login
  ↓
ActivityLog + SystemLog
  ↓
Response 200 + token
```

### Flow 4: Réinitialisation mot de passe (3 étapes)

```
ÉTAPE 1:
POST /api/auth/send-password-reset-link
  ↓
Valider email existe
  ↓
Générer code temporaire
  ↓
Envoyer email avec code
  ↓
Response 200 + expires_in

ÉTAPE 2:
POST /api/auth/verify-reset-code
  ↓
Vérifier code + email
  ↓
Vérifier code non expiré
  ↓
Response 200 {verified: true}

ÉTAPE 3:
POST /api/auth/confirm-password-reset
  ↓
Vérifier code (redondant)
  ↓
Hash nouveau mot de passe
  ↓
Mettre à jour password_hash
  ↓
Supprimer code de reset
  ↓
Invalider tous les tokens (déconnexion)
  ↓
Response 200
```

### Flow 5: Devenir barbier (client → client + barber)

```
POST /api/auth/add-barber-role [PROTECTED]
  ↓
Vérifier utilisateur authentifié
  ↓
Vérifier pas déjà barbier
  ↓
AuthService::createBarberProfile()
  ├─ Créer Barber record
  └─ Lier à User
  ↓
Ajouter 'barber' à active_roles
  ├─ Décoder active_roles JSON
  ├─ Ajouter 'barber' au array
  └─ Sauvegarder (re-encode JSON)
  ↓
ActivityLog + SystemLog
  ↓
Rafraîchir User
  ↓
Response 201 + updated user
```

### Flow 6: Devenir propriétaire (client → client + salon_owner)

```
POST /api/auth/add-salon-owner-role [PROTECTED]
  ↓
[Similaire à Flow 5]
  ↓
AuthService::createSalonOwnerProfile()
  ├─ Créer SalonOwner record
  └─ **N'ajoute PAS de salon**
  ↓
Ajouter 'salon_owner' à active_roles
  ↓
[Logging et Response]
```

### Flow 7: Admin crée admin

```
POST /api/auth/create-admin [PROTECTED - AdminMiddleware]
  ↓
Vérifier utilisateur = admin
  ↓
CreateAdminRequest validation
  ↓
Créer User avec primary_role='admin'
  ├─ Email unique
  ├─ Password hashé
  └─ is_active = true
  ↓
ActivityLog (qui a créé l'admin)
  ↓
SystemLog (audit)
  ↓
Response 201 + new admin details
```

---

## Gestion des rôles

### Système dual de rôles

**primary_role** (string, immutable)
- Set à l'inscription
- Ne change jamais
- Valeurs: 'client', 'barber', 'salon_owner', 'admin'
- Identifie le type initial d'utilisateur

**active_roles** (JSON array, mutable)
- Initialisé à l'inscription: `["client"]`, `["barber"]`, etc.
- Peut contenir plusieurs rôles
- Exemple: `["client", "barber", "salon_owner"]`
- Permet la progression: Client → Barber → Owner → Admin

### Progression typique d'un utilisateur

```
1. S'inscrit comme Client
   primary_role: 'client'
   active_roles: ["client"]

2. Ajoute le rôle Barbier
   primary_role: 'client' (UNCHANGED)
   active_roles: ["client", "barber"]

3. Ajoute le rôle Salon Owner
   primary_role: 'client' (UNCHANGED)
   active_roles: ["client", "barber", "salon_owner"]

4. Devient Admin (rare, script SQL ou admin créé directement)
   primary_role: 'admin' (CHANGED si promotion)
   active_roles: ["admin"] OU ["client", "barber", "salon_owner", "admin"]
```

### Vérification des rôles

**Dans le code:**
```php
// Vérifier primary_role
if ($user->primary_role === 'admin') { ... }

// Vérifier active_roles
$activeRoles = json_decode($user->active_roles, true) ?? [];
if (in_array('barber', $activeRoles)) { ... }

// Ou utiliser RoleChecker (recommandé)
use App\Utils\RoleChecker;
if (RoleChecker::hasRole($user, 'admin')) { ... }
```

**Via middleware:**
```php
// Routes protégées par rôle
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::post('/auth/create-admin', [AuthController::class, 'createAdmin']);
});
```

---

## Sécurité

### 1. Protection contre l'auto-attribution de rôle admin

**Problème identifié:** Un utilisateur pourrait se créer avec `role=admin`.

**Solution (double couche):**

a) **RegisterRequest validation:**
```php
'role' => 'required|string|in:client,barber,salon_owner|not_in:admin'
```

b) **Controller check (défense en profondeur):**
```php
if ($request->filled('role') && $request->input('role') === 'admin') {
    SystemLog::create([
        'action_type' => 'register_admin_attempt',
        ...
    ]);
}
```

### 2. Authentification JWT (Sanctum)

**Token generation:**
```php
$token = $user->createToken('auth_token')->plainTextToken;
```

**Token validation:**
```php
Route::middleware(['auth:sanctum'])->group(function () {
    // Protégé par JWT
});
```

**Token refresh:**
```php
// Invalider ancien token + créer nouveau
$user->tokens()->delete();
$token = $user->createToken('auth_token')->plainTextToken;
```

### 3. Middleware de rôle

**AdminMiddleware:**
```php
if (!RoleChecker::hasRole($user, 'admin')) {
    return response()->json(['error' => 'ADMIN_ONLY'], 403);
}
```

### 4. Validation des inputs (Form Requests)

Chaque endpoint utilise une Form Request pour valider:
- Présence des champs
- Types de données
- Longueurs (min/max)
- Formats (email, phone)
- Unicité (email unique)

**Exemple RegisterRequest:**
```php
public function rules()
{
    return [
        'name' => 'required|string|min:2|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:client,barber,salon_owner|not_in:admin',
    ];
}
```

### 5. Transactions atomiques

Certaines opérations utilisent `DB::beginTransaction()`:
```php
try {
    DB::beginTransaction();
    
    // Opérations multiples
    $user = User::create(...);
    ActivityLog::create(...);
    LoyaltyPoint::create(...);
    
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack(); // Rollback tout si erreur
    throw $e;
}
```

**Endpoints transactionnels:**
- `register()` - Enregistrement
- `addBarberRole()` - Ajout rôle barbier
- `addSalonOwnerRole()` - Ajout rôle propriétaire
- `createAdmin()` - Création admin

### 6. Hachage des mots de passe

**Enregistrement:**
```php
'password_hash' => Hash::make($request->password)
```

**Vérification lors du login:**
```php
if (!Hash::check($providedPassword, $user->password_hash)) {
    // Invalide
}
```

### 7. Vérification de statut d'utilisateur

```php
// Vérifier compte actif
if (!$user->is_active) {
    return response()->json(['message' => 'Compte désactivé'], 403);
}
```

### 8. Gestion des codes de réinitialisation

- Codes temporaires (génération sécurisée)
- Expiration (30 minutes par défaut)
- Destruction après utilisation
- Validation stricte (email + code)

---

## Logging et audit

### ActivityLog

Enregistre les actions utilisateur lisibles par humains.

**Quand créer:**
- `registration` - Inscription réussie
- `login` / `login_failed` - Connexion
- `logout` - Déconnexion
- `role_added` - Rôle ajouté
- `referral` - Parrainage réussi
- `referral_earned` - Parrain récompensé

**Structure:**
```php
ActivityLog::create([
    'log_name' => 'auth',              // Catégorie
    'action' => 'registration',        // Action
    'description' => 'Création initiale du compte client',
    'causer_type' => 'App\Models\User',
    'causer_id' => $user->id_user,     // Qui a fait l'action
    'subject_type' => 'App\Models\User',
    'subject_id' => $user->id_user,    // Sur qui l'action agit
    'ip_address' => $request->ip(),
    'user_agent' => $request->userAgent(),
    'status' => 'success' OR 'failed',
]);
```

### SystemLog

Enregistre les événements système techniques.

**Quand créer:**
- `user_created` - Utilisateur créé
- `user_login` - Connexion
- `login_failed_invalid_credentials` - Connexion échouée
- `login_failed_account_inactive` - Compte inactif
- `barber_role_added` - Rôle barbier ajouté
- `admin_created` - Admin créé

**Structure:**
```php
SystemLog::create([
    'id_user' => $user->id_user,
    'action_type' => 'user_created',
    'table_name' => 'users',           // Quelle table affectée
    'record_id' => $user->id_user,     // Quel record
    'ip_address' => $request->ip(),
    'user_agent' => $request->userAgent(),
]);
```

### Événements loggés par endpoint

| Endpoint | ActivityLog | SystemLog | Notes |
|---|---|---|---|
| `POST /register` | registration | user_created | + tentative admin |
| `POST /login` | login/login_failed | user_login/login_failed_* | Créer device si fourni |
| `POST /logout` | - | - | Juste supprimer tokens |
| `POST /refresh` | - | - | Nouveau token |
| `POST /me` | - | - | Juste lire user |
| `POST /add-barber-role` | role_added | barber_role_added | Transaction |
| `POST /add-salon-owner-role` | role_added | salon_owner_role_added | Transaction |
| `POST /send-password-reset-link` | - | - | Dans PasswordResetService |
| `POST /verify-reset-code` | - | - | Dans PasswordResetService |
| `POST /confirm-password-reset` | - | - | Dans PasswordResetService |
| `POST /create-admin` | create_admin | admin_created | AdminMiddleware requis |

---

## Gestion des erreurs

### Codes HTTP utilisés

| Code | Situation |
|---|---|
| 200 | Succès (GET, POST sans création) |
| 201 | Création réussie (POST) |
| 400 | Erreur de validation ou métier |
| 401 | Non authentifié OU identifiants invalides |
| 403 | Non autorisé (pas le bon rôle) ou compte désactivé |
| 422 | Validation error (email unique, etc.) |
| 500 | Erreur système |

### Exemples de réponses d'erreur

**Validation échouée:**
```json
{
  "success": false,
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

**Identifiants invalides:**
```json
{
  "success": false,
  "message": "Identifiants invalides"
}
```

**Non autorisé:**
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

**Erreur système:**
```json
{
  "success": false,
  "message": "Erreur lors de l'inscription",
  "error": "Exception message"
}
```

### Gestion des exceptions

Chaque méthode utilise try-catch:

```php
try {
    // Opérations
    DB::beginTransaction();
    // ...
    DB::commit();
    return response()->json([...], 200);
} catch (\Exception $e) {
    DB::rollBack();
    
    // Logger l'erreur
    SystemLog::create([...]);
    
    return response()->json([
        'success' => false,
        'message' => 'Message utilisateur',
        'error' => $e->getMessage()
    ], 500);
}
```

---

## Exemples d'utilisation

### 1. Inscription

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+33612345678",
    "password": "SecurePass123!",
    "password_confirmation": "SecurePass123!",
    "role": "client",
    "language": "fr",
    "device_token": "ExponentPushToken[fake_token]",
    "device_type": "ios",
    "referral_code": "REF123456"
  }'
```

**Réponse:**
```json
{
  "success": true,
  "message": "Inscription réussie",
  "data": {
    "user": {
      "id_user": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\"]"
    },
    "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
    "role": "client"
  }
}
```

### 2. Connexion

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email_or_phone": "john@example.com",
    "password": "SecurePass123!",
    "device_token": "ExponentPushToken[new_token]",
    "device_type": "android"
  }'
```

### 3. Obtenir le profil

```bash
curl -X GET http://localhost:8000/api/auth/me \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

### 4. Ajouter rôle barbier

```bash
curl -X POST http://localhost:8000/api/auth/add-barber-role \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "specialties": "Coupe, Barbe",
    "bio": "Expert en barbering traditionnel",
    "years_experience": 5,
    "hourly_rate": 50.00,
    "is_available": true
  }'
```

### 5. Réinitialisation de mot de passe (Flow complet)

**Étape 1: Envoyer lien**
```bash
curl -X POST http://localhost:8000/api/auth/send-password-reset-link \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com"
  }'
```

**Étape 2: Vérifier code**
```bash
curl -X POST http://localhost:8000/api/auth/verify-reset-code \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "code": "123456"
  }'
```

**Étape 3: Confirmer reset**
```bash
curl -X POST http://localhost:8000/api/auth/confirm-password-reset \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "code": "123456",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!"
  }'
```

### 6. Créer admin (par un admin)

```bash
curl -X POST http://localhost:8000/api/auth/create-admin \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..." \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Super Admin",
    "email": "admin@example.com",
    "password": "AdminPass123!",
    "password_confirmation": "AdminPass123!",
    "language": "fr"
  }'
```

### 7. Rafraîchir token

```bash
curl -X POST http://localhost:8000/api/auth/refresh \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

### 8. Déconnexion

```bash
curl -X POST http://localhost:8000/api/auth/logout \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

---

## Résumé

Le `AuthController` est le cœur du système d'authentification et d'autorisation de Barbero. Il implémente:

✅ Authentification par JWT (Sanctum)  
✅ Gestion complète des rôles (primary + active)  
✅ Support multi-device  
✅ Système de parrainage  
✅ Réinitialisation de mot de passe (3 étapes)  
✅ Logging complet (ActivityLog + SystemLog)  
✅ Transactions atomiques  
✅ Sécurité en profondeur (défense en couches)  
✅ Gestion des erreurs robuste  

Tous les endpoints sont documentés avec:
- ✅ Description de la fonctionnalité
- ✅ Paramètres de requête
- ✅ Processus détaillé
- ✅ Réponses de succès/erreur
- ✅ Cas d'erreur possibles
- ✅ Exemples cURL

