# AuthController - FAQ & Troubleshooting Guide

## Table des Matières

1. [FAQ - Questions Fréquentes](#faq---questions-fréquentes)
2. [Troubleshooting par Endpoint](#troubleshooting-par-endpoint)
3. [Erreurs Communes](#erreurs-communes)
4. [Debugging Guide](#debugging-guide)
5. [Performance Issues](#performance-issues)
6. [Security Issues](#security-issues)

---

## FAQ - Questions Fréquentes

### Q1: Comment fonctionne l'authentification JWT?

**Réponse:**

Le système utilise Laravel Sanctum JWT tokens:

```
1. User register/login
   ↓
2. generateToken(): $user->createToken('auth_token')->plainTextToken
   ↓
3. Token structure: {userID}|{randomString}
   ↓
4. Client stocke le token
   ↓
5. À chaque requête: Authorization: Bearer {token}
   ↓
6. Laravel vérifie le token (signature, expiration)
   ↓
7. Si valide: request->user() retourne l'utilisateur
   ↓
8. Si invalide: 401 Unauthorized
```

**Configuration (config/sanctum.php):**
```php
'expiration' => 60 * 24, // 24 hours
'token_prefix' => '',
```

**Utilisation:**
```php
// Générer token
$token = $user->createToken('auth_token')->plainTextToken;

// Utiliser dans les requêtes
curl -H "Authorization: Bearer {token}" http://api.local/auth/me

// Invalider tous les tokens
$user->tokens()->delete();

// Rafraîchir le token
$user->tokens()->delete();
$newToken = $user->createToken('auth_token')->plainTextToken;
```

---

### Q2: Pourquoi le rôle admin est-il bloqué à l'inscription?

**Réponse:**

Sécurité. Un utilisateur ne devrait JAMAIS pouvoir se créer un compte admin.

**Protections multiples:**

1. **FormRequest validation:**
```php
'role' => 'in:client,barber,salon_owner|not_in:admin'
```

2. **Controller check:**
```php
if ($request->filled('role') && $request->input('role') === 'admin') {
    SystemLog::create(['action_type' => 'register_admin_attempt']);
}
```

3. **AdminMiddleware:**
```php
Route::middleware(['admin'])->group(function () {
    // Seuls les admins peuvent créer d'autres admins
    Route::post('/auth/create-admin', [AuthController::class, 'createAdmin']);
});
```

**Créer un admin:**
- Option 1: Utiliser endpoint `/api/auth/create-admin` (admin only)
- Option 2: Script SQL (développement):
```sql
INSERT INTO users (name, email, password_hash, primary_role)
VALUES ('Admin', 'admin@example.com', '$2y$10$...', 'admin');
```

---

### Q3: C'est quoi la différence entre primary_role et active_roles?

**Réponse:**

**primary_role** (string, immutable)
- Role d'origine, ne change jamais
- Valeurs: 'client', 'barber', 'salon_owner', 'admin'
- Identifie le type initial d'utilisateur
- Set à l'inscription

**active_roles** (JSON array, mutable)
- Array de tous les rôles que l'utilisateur peut avoir
- Peut être modifié
- Permet la progression: Client → Barber → Owner → Admin

**Exemple:**
```
User1:
  primary_role: 'client'        (commencé comme client)
  active_roles: ["client"]      (a seulement client)

User2:
  primary_role: 'client'        (commencé comme client)
  active_roles: ["client", "barber", "salon_owner"]  (a tous ces rôles)

User3:
  primary_role: 'admin'         (créé comme admin)
  active_roles: ["admin"]       (a seulement admin)
```

**Vérification des rôles:**
```php
// ✅ BON: Vérifier les deux
use App\Utils\RoleChecker;
if (RoleChecker::hasRole($user, 'barber')) { ... }

// ❌ MAUVAIS: Vérifier seulement primary_role
if ($user->primary_role === 'barber') { ... }
```

---

### Q4: Comment enregistrer plusieurs devices?

**Réponse:**

Le système supporte plusieurs devices par utilisateur:

```
User login sur iPhone → Device 1 (iOS)
           ↓
User login sur Android → Device 2 (Android)  
           ↓
User login sur iPhone AGAIN → Device 1 rafraîchi (last_active updated)
```

**Logique:**
```php
// CAS 1: Token existe déjà
$existing = UserDevice::where('id_user', $user->id_user)
                       ->where('expo_push_token', $token)
                       ->first();
if ($existing) {
    $existing->update(['last_active' => now()]);
}

// CAS 2: Nouveau token
// Créer nouveau device (pas remplacer!)
UserDevice::create([...]);
```

**Dans la pratique:**
1. User installe app sur iPhone → Token iOS
2. User installe app sur Android → Token Android
3. Notifications envoyées aux DEUX devices

**Pour arrêter les notifications:**
```php
// Supprimer un device
UserDevice::where('expo_push_token', $token)->delete();

// Ou supprimer tous les devices
$user->devices()->delete();
```

---

### Q5: Le token ne fonctionne pas après un password reset. Pourquoi?

**Réponse:**

C'est intentionnel! Lors du password reset, tous les tokens sont invalidés:

```php
public function confirmPasswordReset($request)
{
    // Mettre à jour le mot de passe
    $user->update(['password_hash' => Hash::make($newPassword)]);
    
    // Invalider TOUS les tokens (forcer re-login)
    $user->tokens()->delete();
}
```

**Raison:** Sécurité. Si quelqu'un a accès à l'email/compte, on veut forcer la reconnexion.

**Workflow utilisateur:**
1. Demande reset: `/api/auth/send-password-reset-link`
2. Reçoit email avec code
3. Confirme reset: `/api/auth/confirm-password-reset`
4. Tokens invalidés ❌
5. Doit se reconnecter: `/api/auth/login`
6. Reçoit nouveau token ✅

---

### Q6: Comment envoyer des notifications push?

**Réponse:**

1. **Client enregistre son device token:**
```json
POST /api/auth/login
{
  "email_or_phone": "user@example.com",
  "password": "password",
  "device_token": "ExponentPushToken[...]",
  "device_type": "ios"
}
```

2. **Server stocke le token:**
```php
UserDevice::create([
    'id_user' => $user->id_user,
    'expo_push_token' => "ExponentPushToken[...]",
    'device_type' => 'ios',
]);
```

3. **Pour envoyer une notification:**
```php
use Expo\SDK\Expo;

$user = User::find(1);
$expo = new Expo();

foreach ($user->devices as $device) {
    $expo->send($device->expo_push_token, [
        'title' => 'Hello User',
        'body' => 'You have a new message',
        'data' => ['action' => 'open_message'],
    ]);
}
```

4. **Dans un Job/Queue (asynchrone):**
```php
// app/Jobs/SendNotificationJob.php
class SendNotificationJob implements ShouldQueue
{
    public function handle()
    {
        $user = User::find($this->userId);
        // Envoyer notification...
    }
}

// Dispatche depuis le code
SendNotificationJob::dispatch($user->id_user);
```

---

### Q7: Comment gérer les codes de réinitialisation de mot de passe?

**Réponse:**

3 étapes:

**Étape 1: Envoyer le lien**
```bash
curl -X POST http://localhost:8000/api/auth/send-password-reset-link \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com"}'
```

**Server crée:**
```php
// Dans PasswordResetService
$code = Str::random(6); // "ABC123"
$expires_at = now()->addMinutes(30);

// Sauvegarder
DB::table('password_resets')->insert([
    'email' => $email,
    'code' => $code,
    'expires_at' => $expires_at,
]);

// Envoyer par email
Mail::send('reset-password', [
    'code' => $code,
    'email' => $email,
]);
```

**Étape 2: Vérifier le code**
```bash
curl -X POST http://localhost:8000/api/auth/verify-reset-code \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "code": "ABC123"
  }'
```

**Server vérifie:**
```php
$reset = DB::table('password_resets')
            ->where('email', $email)
            ->where('code', $code)
            ->first();

if (!$reset || $reset->expires_at < now()) {
    throw new Exception('Code invalide ou expiré');
}
```

**Étape 3: Confirmer et reset**
```bash
curl -X POST http://localhost:8000/api/auth/confirm-password-reset \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "code": "ABC123",
    "password": "NewPassword123!",
    "password_confirmation": "NewPassword123!"
  }'
```

**Server:**
```php
// Vérifier le code (redondant mais sûr)
// Mettre à jour le mot de passe
$user->update(['password_hash' => Hash::make($newPassword)]);

// Supprimer le code (one-time use)
DB::table('password_resets')
  ->where('email', $email)
  ->delete();

// Invalider les tokens
$user->tokens()->delete();
```

---

### Q8: Comment ajouter un rôle barbier?

**Réponse:**

Un utilisateur (client) peut devenir barbier:

```json
POST /api/auth/add-barber-role
Authorization: Bearer {token}

{
  "specialties": "Coupe classique, Barbe",
  "bio": "Expert en barbering traditionnel",
  "years_experience": 5,
  "hourly_rate": 50.00,
  "is_available": true
}
```

**Server:**
1. Vérifier utilisateur est authentifié
2. Vérifier qu'il n'a pas déjà le rôle barbier
3. Créer le profil Barber dans la table `barbers`
4. Ajouter 'barber' à `active_roles` JSON array
5. Logger l'action (ActivityLog + SystemLog)

**Résultat:**
```
Avant:
  primary_role: 'client'
  active_roles: ["client"]

Après:
  primary_role: 'client'  (UNCHANGED)
  active_roles: ["client", "barber"]
```

**Validation des inputs:**
```php
'specialties' => 'required|string|min:3',
'years_experience' => 'required|integer|min:0',
'hourly_rate' => 'required|numeric|min:0',
'is_available' => 'boolean',
```

---

### Q9: Comment créer un compte admin?

**Réponse:**

Seulement un admin existant peut créer d'autres admins:

```json
POST /api/auth/create-admin
Authorization: Bearer {admin_token}

{
  "name": "New Admin",
  "email": "newadmin@example.com",
  "password": "SecurePassword123!",
  "password_confirmation": "SecurePassword123!",
  "language": "fr"
}
```

**Vérifications:**
- ✅ Utilisateur authentifié
- ✅ Utilisateur est admin (AdminMiddleware)
- ✅ Email unique (FormRequest validation)
- ✅ Password min 8 characters

**Réponse:**
```json
{
  "success": true,
  "message": "Compte administrateur créé avec succès",
  "data": {
    "admin": {
      "id_user": 5,
      "name": "New Admin",
      "email": "newadmin@example.com",
      "primary_role": "admin"
    }
  }
}
```

**Développement:** Créer le premier admin via migration ou seeder:

```php
// database/seeders/AdminSeeder.php
class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password_hash' => Hash::make('password'),
            'primary_role' => 'admin',
            'active_roles' => json_encode(['admin']),
            'is_active' => true,
        ]);
    }
}

// Lancer:
php artisan db:seed --class=AdminSeeder
```

---

### Q10: Quelle est la structure du JWT token?

**Réponse:**

Sanctum génère les tokens en format: `{userId}|{randomString}`

**Exemple:** `1|wmlk5EF8eCGdNzc3VqVw5x7d0GJgJ1U7H9Jx2K3m`

**Stockage server:**
```sql
-- personal_access_tokens table
id | tokenable_id | name | token | expires_at
1  | 1            | auth | hashed_token | 2026-01-02
```

**Vérification:**
```php
// Client envoie
Authorization: Bearer 1|wmlk5EF8eCGdNzc3VqVw5x7d0GJgJ1U7H9Jx2K3m

// Laravel cherche dans personal_access_tokens
// Compare le hash
// Retourne l'utilisateur correspondant

// Dans le code
$user = auth('sanctum')->user();
```

**Sécurité:**
- ✅ Token hashé en base (pas de plaintext)
- ✅ Signature vérifie l'intégrité
- ✅ Expiration automatique
- ✅ Can be revoked anytime

---

## Troubleshooting par Endpoint

### POST /api/auth/register

#### Erreur: "The email has already been taken"

```
Cause: Email existe déjà
Solution: Utiliser un email différent
Debug:
  SELECT * FROM users WHERE email = 'test@example.com';
  DELETE FROM users WHERE email = 'test@example.com'; // Si dev
```

#### Erreur: "The password must be at least 8 characters"

```
Cause: Password < 8 caractères
Solution: Utiliser minimum 8 caractères
Debug: Vérifier la FormRequest dans RegisterRequest.php
```

#### Erreur: "Role admin cannot be self-assigned"

```
Cause: Tentative d'envoyer role='admin'
Solution: Envoyer role='client','barber' ou 'salon_owner'
Debug:
  SystemLog::where('action_type', 'register_admin_attempt')->get();
```

#### Token non retourné

```
Cause: Enregistrement échoué (exception)
Solution: Vérifier les logs
Debug:
  tail -f storage/logs/laravel.log
  Look for exception in try-catch block
```

---

### POST /api/auth/login

#### Erreur: "Identifiants invalides"

```
Cause: Email/Phone OR password incorrect
Solution: Vérifier credentials
Debug:
  1. L'utilisateur existe? SELECT * FROM users WHERE email = ?;
  2. Mot de passe correct? Hash::check('password', $user->password_hash);
  3. Compte actif? is_active = true;
```

#### Erreur: "Compte désactivé"

```
Cause: is_active = false
Solution: Vérifier que le compte est actif (set is_active = true)
Debug:
  SELECT is_active FROM users WHERE email = ?;
  UPDATE users SET is_active = true WHERE email = ?;
```

#### Token vide

```
Cause: Exception durant token generation
Solution: Vérifier les logs
Debug:
  Vérifier l'authentification AuthService::authenticateUser();
```

---

### GET /api/auth/me

#### Erreur: "Non authentifié"

```
Cause: Token manquant ou invalide
Solution: Inclure Authorization header
Debug:
  curl -H "Authorization: Bearer {token}" http://localhost:8000/api/auth/me
```

#### Données utilisateur obsolètes

```
Cause: User pas rafraîchi après modification
Solution: Appeler $user->refresh();
Debug:
  Vérifier que refresh() est appelé après chaque update
```

---

### POST /api/auth/add-barber-role

#### Erreur: "Cet utilisateur a déjà un profil de barbier"

```
Cause: Barber profile existe déjà
Solution: Pas possible d'ajouter 2 fois, OK comportement
Debug:
  SELECT * FROM barbers WHERE id_user = ?;
```

#### Erreur: "Erreur lors de l'ajout du rôle de barbier"

```
Cause: AuthService::createBarberProfile() échoue
Solution: Vérifier les données envoyées
Debug:
  - specialties présent et min 3 characters?
  - years_experience >= 0?
  - hourly_rate >= 0?
  Vérifier logs: storage/logs/laravel.log
```

#### Active_roles pas à jour

```
Cause: User pas rafraîchi après update
Solution: Appeler $user->refresh();
Debug:
  Vérifier active_roles: json_decode($user->active_roles, true);
```

---

### POST /api/auth/send-password-reset-link

#### Erreur: "Email non trouvé"

```
Cause: L'email n'existe pas en DB
Solution: Vérifier l'email correct
Debug:
  SELECT * FROM users WHERE email = ?;
```

#### Email non reçu

```
Cause: Mail configuration incorrecte
Solution: Vérifier config/mail.php
Debug:
  MAIL_MAILER=smtp
  MAIL_HOST=smtp.mailtrap.io
  MAIL_PORT=2525
  MAIL_USERNAME=...
  MAIL_PASSWORD=...
```

---

### POST /api/auth/verify-reset-code

#### Erreur: "Code invalide ou expiré"

```
Cause: Code n'existe pas ou expiré
Solution: Demander nouveau code
Debug:
  SELECT * FROM password_resets WHERE email = ? AND code = ?;
  SELECT * FROM password_resets WHERE expires_at < now();
```

---

### POST /api/auth/confirm-password-reset

#### Erreur: "Code invalide ou expiré"

```
Cause: Code n'existe pas, expiré, ou déjà utilisé
Solution: Demander nouveau code
Debug:
  Même que verify-reset-code
```

#### Tokens toujours valides après reset

```
Cause: Tokens pas invalidés lors du reset
Solution: Vérifier que $user->tokens()->delete(); est appelé
Debug:
  SELECT * FROM personal_access_tokens WHERE tokenable_id = ?;
  Après reset, ce doit être vide
```

---

### POST /api/auth/create-admin

#### Erreur: "Non authentifié"

```
Cause: Token manquant
Solution: Inclure Authorization header
Debug:
  curl -H "Authorization: Bearer {token}" \
       -X POST http://localhost:8000/api/auth/create-admin
```

#### Erreur: "Unauthorized"

```
Cause: Utilisateur n'est pas admin
Solution: Utiliser un token d'admin
Debug:
  Vérifier que l'utilisateur a primary_role='admin'
  SELECT primary_role FROM users WHERE id_user = ?;
```

#### Erreur: "Email déjà enregistré"

```
Cause: Email existe
Solution: Utiliser email différent
Debug:
  SELECT * FROM users WHERE email = ?;
```

---

## Erreurs Communes

### Erreur: "SQLSTATE[23000]: Integrity constraint violation"

```
Cause: Violation d'unique constraint (email, etc.)
Solution: Vérifier les données dupliquées
Debug:
  SELECT * FROM users WHERE email = ?;
  DELETE FROM users WHERE is_deleted = true;  // Si soft delete
```

### Erreur: "Undefined index: email"

```
Cause: Clé manquante dans request
Solution: Vérifier le JSON envoyé
Debug:
  var_dump($request->all());
```

### Erreur: "Call to a member function... on null"

```
Cause: Variable est null
Exemple:
  $user->profile->name; // $user->profile est null
Solution: Vérifier que la relation existe
Debug:
  if ($user && $user->profile) {
      echo $user->profile->name;
  }
```

### Erreur: "The given data was invalid"

```
Cause: Form Request validation échoue
Solution: Vérifier les données contre les rules
Debug:
  Lire le message d'erreur détaillé
  POST avec données invalides = 422 Unprocessable Entity
```

### Erreur: "Class not found"

```
Cause: Import manquant
Exemple:
  use App\Models\User;  // Missing
  $user = User::create(...);  // Error
Solution: Ajouter le use statement
Debug:
  Vérifier les imports en haut du fichier
```

---

## Debugging Guide

### 1. Activer le debug mode

```php
// .env
APP_DEBUG=true  // Production: false!
LOG_LEVEL=debug
```

### 2. Ajouter du logging

```php
use Illuminate\Support\Facades\Log;

Log::info('User registered', ['user_id' => $user->id_user]);
Log::error('Registration failed', ['error' => $e->getMessage()]);
Log::debug('Debug data', ['data' => $variable]);

// Lire les logs
tail -f storage/logs/laravel.log
```

### 3. Utiliser Tinker (REPL)

```bash
php artisan tinker

# Chercher un utilisateur
$user = User::where('email', 'test@example.com')->first();

# Vérifier les tokens
$user->tokens()->get();

# Vérifier les active_roles
json_decode($user->active_roles, true);

# Créer un token
$token = $user->createToken('test')->plainTextToken;

# Supprimer les tokens
$user->tokens()->delete();
```

### 4. Database inspection

```sql
-- Vérifier les utilisateurs
SELECT id_user, name, email, primary_role, active_roles FROM users;

-- Vérifier les tokens
SELECT id, tokenable_id, name, last_used_at, expires_at 
FROM personal_access_tokens;

-- Vérifier les logs
SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10;
SELECT * FROM system_logs ORDER BY created_at DESC LIMIT 10;

-- Vérifier les devices
SELECT id_user, expo_push_token, device_type, last_active 
FROM user_devices;

-- Vérifier les password resets
SELECT email, code, expires_at FROM password_resets;
```

### 5. API Testing avec Postman

```
1. Register
POST http://localhost:8000/api/auth/register
Body: {
  "name": "Test User",
  "email": "test@example.com",
  "password": "TestPassword123!",
  "password_confirmation": "TestPassword123!",
  "role": "client"
}

2. Save token from response

3. Login
POST http://localhost:8000/api/auth/login
Body: {
  "email_or_phone": "test@example.com",
  "password": "TestPassword123!"
}

4. Save token

5. Get profile
GET http://localhost:8000/api/auth/me
Header: Authorization: Bearer {token}

6. Add barber role
POST http://localhost:8000/api/auth/add-barber-role
Header: Authorization: Bearer {token}
Body: {
  "specialties": "Coupe",
  "years_experience": 5,
  "hourly_rate": 50
}
```

### 6. Vérifier les migrations

```bash
# Voir l'état des migrations
php artisan migrate:status

# Vérifier la structure de la table
php artisan migrate:status

# Réinitialiser la base (DEV SEULEMENT!)
php artisan migrate:refresh

# Seed avec données de test
php artisan db:seed
```

---

## Performance Issues

### Problème: Slow login

```
Cause: Hash::check trop lent
Solution: Acceptable (bcrypt intentionnellement lent)
Debug:
  SELECT * FROM users WHERE email = ?; -- Vérifier l'index
  EXPLAIN SELECT... -- Vérifier la query plan
```

### Problème: Trop de DB queries

```
Cause: N+1 query problem
Exemple:
  $users = User::all();
  foreach ($users as $user) {
      echo $user->profile->name;  // Query par iteration!
  }
Solution:
  $users = User::with('profile')->get();
```

### Problème: Large JSON arrays

```
Cause: Active_roles array très grand
Solution: Garder le array petit (max 5 rôles)
Debug:
  SELECT LENGTH(active_roles) FROM users;
  SELECT active_roles FROM users WHERE LENGTH(active_roles) > 100;
```

---

## Security Issues

### Problème: Tokens volés

```
Mitigation:
  1. Utiliser HTTPS (production)
  2. Tokens shortlived (24h)
  3. Refresh mechanism
  4. Logout invalidates tokens
```

### Problème: SQL injection

```
Solution: Utiliser parameterized queries
  ✅ User::where('email', $email)->first();
  ❌ User::whereRaw("email = '$email'")->first();
```

### Problème: Password brute force

```
Solution: Rate limiting
  Route::post('/auth/login', [AuthController::class, 'login'])
       ->middleware('throttle:login');
```

### Problème: Admin self-assignment

```
Solution: Multiple protection layers
  1. FormRequest validation
  2. Controller check
  3. AdminMiddleware
  4. Logging de tentatives
```

---

## Résumé Debugging

**Checklist rapide:**
- [ ] Les logs montrent quoi?
- [ ] La DB a les données?
- [ ] Le code exécute le bon path?
- [ ] Les validations passent?
- [ ] Les transactions commitent?
- [ ] Les tokens sont valides?
- [ ] Les rôles sont corrects?

**Outils:**
- [ ] Tinker pour tester le code
- [ ] Logs pour tracer l'exécution
- [ ] SQL pour vérifier les données
- [ ] Postman pour tester les APIs
- [ ] Network tab pour voir les requests/responses

