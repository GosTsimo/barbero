# AuthController - Developer Guide & Best Practices

## Table des Matières

1. [Architecture Pattern](#architecture-pattern)
2. [Code Patterns](#code-patterns)
3. [Best Practices](#best-practices)
4. [Common Pitfalls](#common-pitfalls)
5. [Testing Guide](#testing-guide)
6. [Performance Considerations](#performance-considerations)
7. [Security Checklist](#security-checklist)
8. [Troubleshooting](#troubleshooting)

---

## Architecture Pattern

### Service Layer Pattern

Le AuthController utilise le pattern Service Layer pour séparer les responsabilités:

```
HTTP Request
    ↓
AuthController (HTTP/Request-Response handling)
    ↓
AuthService (Business logic)
    ↓
Database Models (Data persistence)
    ↓
Database
```

### Avantages

✅ **Séparation des préoccupations**
- Controller gère HTTP, Request, Response
- Service gère la logique métier
- Model gère la persistence

✅ **Testabilité**
```php
// Test Service sans HTTP
$authService = app(AuthService::class);
$user = $authService->registerUser($data);
```

✅ **Réutilisabilité**
```php
// AuthService peut être appelé par:
// - AuthController
// - Command (CLI)
// - Queue Job (Background task)
// - API interne
```

### Dependency Injection

```php
class AuthController extends Controller
{
    public function __construct(
        AuthService $authService,
        PasswordResetService $passwordResetService
    ) {
        $this->authService = $authService;
        $this->passwordResetService = $passwordResetService;
    }
}
```

**Avantages:**
- Services sont testables (mock facilement)
- Code couplé faiblement
- Container Laravel gère les instances

---

## Code Patterns

### 1. Pattern Try-Catch avec Logging

**Utilisé dans:** Tous les endpoints

```php
public function register(RegisterRequest $request)
{
    try {
        DB::beginTransaction();
        
        // Logique métier
        $user = $this->authService->registerUser($request->validated());
        
        // Logging
        ActivityLog::create([
            'action' => 'registration',
            'status' => 'success',
        ]);
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'data' => $user
        ], 201);
        
    } catch (\Exception $e) {
        DB::rollBack();
        
        // Logging de l'erreur
        SystemLog::create([
            'action_type' => 'user_creation_failed',
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'inscription',
            'error' => $e->getMessage()
        ], 500);
    }
}
```

**Points clés:**
- Logging AVANT et APRÈS
- Try-catch enveloppe les opérations
- DB::beginTransaction() assure l'atomicité
- Response structure cohérente

### 2. Pattern Form Request Validation

```php
// app/Http/Requests/RegisterRequest.php

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Public route
    }
    
    public function rules()
    {
        return [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:client,barber,salon_owner|not_in:admin',
        ];
    }
    
    public function messages()
    {
        return [
            'email.unique' => 'This email is already registered',
            'role.not_in' => 'Admin role cannot be self-assigned',
        ];
    }
}
```

**Dans le contrôleur:**
```php
public function register(RegisterRequest $request)
{
    // $request->validated() a déjà validé tous les inputs
    $validated = $request->validated();
    // $validated est safe à utiliser
}
```

**Avantages:**
- Validation centralisée
- Messages d'erreur personnalisés
- Validation réutilisable

### 3. Pattern JSON Response Cohérent

```php
// Succès
return response()->json([
    'success' => true,
    'message' => 'Action successful',
    'data' => [...]
], 200);

// Erreur
return response()->json([
    'success' => false,
    'message' => 'Error message',
    'error' => 'Technical details',
], 400);
```

### 4. Pattern Device Management

```php
private function updateOrCreateDevice($user, $request)
{
    $expoToken = $request->input('device_token');
    
    // CAS 1: Token existe déjà
    $existing = UserDevice::where('id_user', $user->id_user)
                           ->where('expo_push_token', $expoToken)
                           ->first();
    
    if ($existing) {
        // Juste refresh
        $existing->update(['last_active' => now()]);
        return;
    }
    
    // CAS 2: Nouveau token
    // Ajouter sans remplacer
    UserDevice::create([
        'id_user' => $user->id_user,
        'expo_push_token' => $expoToken,
        'device_type' => $request->input('device_type', 'mobile'),
        'last_active' => now(),
    ]);
}
```

**Points clés:**
- Pas de doublon (même token)
- Multiple devices autorisés
- Last_active = timestamp du device actif

### 5. Pattern Active Roles Management

```php
// Décoder active_roles (peut être JSON ou array)
$activeRoles = json_decode($user->active_roles, true) ?? [];

// Vérifier si rôle existe
if (!in_array('barber', $activeRoles)) {
    // Ajouter le rôle
    $activeRoles[] = 'barber';
    
    // Re-encoder et sauvegarder
    $user->update(['active_roles' => json_encode($activeRoles)]);
}
```

**Pattern complète:**
```php
// Ajouter rôle
public static function addRole($user, $role)
{
    $roles = json_decode($user->active_roles, true) ?? [];
    if (!in_array($role, $roles)) {
        $roles[] = $role;
        $user->update(['active_roles' => json_encode($roles)]);
    }
}

// Vérifier rôle
public static function hasRole($user, $role)
{
    if ($user->primary_role === $role) return true;
    
    $roles = json_decode($user->active_roles, true) ?? [];
    return in_array($role, $roles);
}

// Utilisation
if (RoleChecker::hasRole($user, 'admin')) {
    // User is admin
}
```

---

## Best Practices

### 1. Validation en 2 couches

**Couche 1: FormRequest**
```php
'role' => 'in:client,barber,salon_owner|not_in:admin'
```

**Couche 2: Controller (défense en profondeur)**
```php
if ($request->filled('role') && $request->input('role') === 'admin') {
    SystemLog::create(['action_type' => 'register_admin_attempt']);
}
```

**Avantage:** Même si quelqu'un contourne FormRequest (possible), le controller l'arrête.

### 2. Logging Systématique

```php
// SUCCÈS
ActivityLog::create([
    'log_name' => 'auth',
    'action' => 'registration',
    'description' => 'User registered',
    'causer_id' => $user->id_user,
    'subject_id' => $user->id_user,
    'status' => 'success',
    'ip_address' => $request->ip(),
    'user_agent' => $request->userAgent(),
]);

// ERREUR
ActivityLog::create([
    'log_name' => 'auth',
    'action' => 'login',
    'description' => 'Failed login attempt',
    'status' => 'failed',
    'ip_address' => $request->ip(),
]);

SystemLog::create([
    'action_type' => 'user_creation_failed',
    'ip_address' => $request->ip(),
    'user_agent' => $request->userAgent(),
]);
```

**Checklist:**
- ✅ Log AVANT (tentative)
- ✅ Log APRÈS (succès/échec)
- ✅ Inclure: IP, User-Agent, User ID
- ✅ Message descriptif
- ✅ Status (success/failed)

### 3. Transactions Atomiques

```php
try {
    DB::beginTransaction();
    
    // Opération 1
    $user = User::create([...]);
    
    // Opération 2
    ActivityLog::create([...]);
    
    // Opération 3
    LoyaltyPoint::create([...]);
    
    // Tout réussi
    DB::commit();
    
} catch (\Exception $e) {
    // Tout est rollback
    DB::rollBack();
    throw $e;
}
```

**Quand utiliser:**
- Opérations multi-tables
- Business logic sensible
- Garantir la cohérence des données

### 4. Hachage des mots de passe

**Enregistrement:**
```php
'password_hash' => Hash::make($request->password)
```

**Vérification:**
```php
if (!Hash::check($providedPassword, $user->password_hash)) {
    throw new Exception('Invalid password');
}
```

**Ne JAMAIS faire:**
```php
// ❌ MAUVAIS
if ($password === $user->password_hash) { ... }

// ❌ MAUVAIS
if (Hash::make($password) === $user->password_hash) { ... }
```

### 5. Gestion des erreurs utilisateur vs système

```php
// Erreur utilisateur (400)
return response()->json([
    'success' => false,
    'message' => 'Email already registered',  // Utilisateur-friendly
], 400);

// Erreur système (500)
catch (\Exception $e) {
    return response()->json([
        'success' => false,
        'message' => 'An error occurred',      // Vague pour sécurité
        'error' => $e->getMessage(),           // Details en debug
    ], 500);
}
```

### 6. Notification Push Tokens

```php
// Multi-device support
UserDevice::create([
    'id_user' => $user->id_user,
    'expo_push_token' => $token,
    'device_type' => 'ios',      // Important pour ciblage
    'device_id' => null,
    'last_active' => now(),
]);

// Envoyer une notification
$user->devices()->each(function ($device) {
    // Envoyer via Expo SDK
    $expo = new Expo();
    $expo->send($device->expo_push_token, [
        'title' => 'Hello',
        'body' => 'Message content',
    ]);
});
```

### 7. Timestamps et timezones

```php
// ✅ BON: now() retourne timestamp actuel
$user->update(['last_login' => now()]);

// ✅ BON: Carbon instance
$user->last_login = \Carbon\Carbon::now();

// ❌ MAUVAIS: String hardcoded
$user->last_login = '2026-01-01 12:00:00'; // Not timezone aware
```

---

## Common Pitfalls

### 1. Oublier d'invalider les anciens tokens

```php
// ❌ MAUVAIS: Reset mot de passe mais ancien token toujours valide
public function confirmPasswordReset($request)
{
    $user->update(['password_hash' => Hash::make($newPassword)]);
    // ❌ Ancien token est toujours utilisable!
}

// ✅ BON: Invalider tous les tokens
public function confirmPasswordReset($request)
{
    $user->update(['password_hash' => Hash::make($newPassword)]);
    $user->tokens()->delete(); // Forcer re-login
}
```

### 2. Accepter role=admin en registration

```php
// ❌ MAUVAIS
'role' => 'in:client,barber,salon_owner,admin'

// ✅ BON
'role' => 'in:client,barber,salon_owner|not_in:admin'
```

### 3. Vérifier JSON array sans try-catch

```php
// ❌ MAUVAIS: Peut échouer si JSON invalide
$activeRoles = json_decode($user->active_roles);

// ✅ BON: Avec fallback
$activeRoles = json_decode($user->active_roles, true) ?? [];
```

### 4. Oublier de refresh après modification

```php
// ❌ MAUVAIS: $user a des données obsolètes
$user->update(['active_roles' => json_encode($roles)]);
return $user; // Vieilles données!

// ✅ BON: Rafraîchir du DB
$user->update(['active_roles' => json_encode($roles)]);
$user->refresh();
return $user;
```

### 5. Ne pas logger les tentatives échouées

```php
// ❌ MAUVAIS
if (!$user || !Hash::check($password, $user->password)) {
    return response()->json(['error' => 'Invalid'], 401);
}

// ✅ BON
if (!$user || !Hash::check($password, $user->password)) {
    ActivityLog::create([
        'action' => 'login_failed',
        'description' => 'Invalid credentials',
        'status' => 'failed',
        'ip_address' => $request->ip(),
    ]);
    return response()->json(['error' => 'Invalid'], 401);
}
```

### 6. Stocker plaintext passwords

```php
// ❌ MAUVAIS
$user->password = $request->password; // ❌ JAMAIS!

// ✅ BON
$user->password_hash = Hash::make($request->password);
```

### 7. Mélanger roles verification

```php
// ❌ MAUVAIS: Inconsistent role checking
if ($user->primary_role === 'admin') { ... }
// Ailleurs...
if (in_array('admin', json_decode($user->active_roles))) { ... }

// ✅ BON: Centralized avec RoleChecker
if (RoleChecker::hasRole($user, 'admin')) { ... }
```

---

## Testing Guide

### Unit Tests

```php
// tests/Unit/AuthControllerTest.php

class AuthControllerTest extends TestCase
{
    /** @test */
    public function register_creates_user()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'client',
        ]);
        
        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
        ]);
    }
    
    /** @test */
    public function register_blocks_admin_role()
    {
        $response = $this->postJson('/api/auth/register', [
            'role' => 'admin', // Blocked!
        ]);
        
        $response->assertStatus(422);
        $this->assertDatabaseMissing('users', [
            'primary_role' => 'admin',
        ]);
    }
    
    /** @test */
    public function login_generates_token()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password_hash' => Hash::make('password'),
        ]);
        
        $response = $this->postJson('/api/auth/login', [
            'email_or_phone' => 'test@example.com',
            'password' => 'password',
        ]);
        
        $response->assertStatus(200);
        $this->assertNotNull($response->json('data.token'));
    }
    
    /** @test */
    public function authenticated_user_can_get_profile()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user, 'sanctum')
                         ->getJson('/api/auth/me');
        
        $response->assertStatus(200);
        $response->assertJsonPath('data.email', $user->email);
    }
    
    /** @test */
    public function add_barber_role_updates_active_roles()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user, 'sanctum')
                         ->postJson('/api/auth/add-barber-role', [
                             'specialties' => 'Coupe',
                             'years_experience' => 5,
                             'hourly_rate' => 50,
                         ]);
        
        $response->assertStatus(201);
        $user->refresh();
        
        $activeRoles = json_decode($user->active_roles, true);
        $this->assertContains('barber', $activeRoles);
    }
}
```

### Feature Tests

```php
// tests/Feature/PasswordResetTest.php

class PasswordResetTest extends TestCase
{
    /** @test */
    public function password_reset_flow_works()
    {
        // Étape 1
        $response = $this->postJson('/api/auth/send-password-reset-link', [
            'email' => 'user@example.com',
        ]);
        $response->assertStatus(200);
        
        // Récupérer le code de la DB/mail
        $resetToken = DB::table('password_resets')
                         ->where('email', 'user@example.com')
                         ->first();
        
        // Étape 2
        $response = $this->postJson('/api/auth/verify-reset-code', [
            'email' => 'user@example.com',
            'code' => $resetToken->code,
        ]);
        $response->assertStatus(200);
        
        // Étape 3
        $response = $this->postJson('/api/auth/confirm-password-reset', [
            'email' => 'user@example.com',
            'code' => $resetToken->code,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);
        $response->assertStatus(200);
    }
}
```

### Running Tests

```bash
# Tous les tests
php artisan test

# Fichier spécifique
php artisan test tests/Unit/AuthControllerTest.php

# Test spécifique
php artisan test tests/Unit/AuthControllerTest.php --filter register_blocks_admin_role

# Avec couverture de code
php artisan test --coverage

# Watch mode (re-run on file change)
php artisan test --watch
```

---

## Performance Considerations

### 1. Database Queries

```php
// ❌ MAUVAIS: N+1 query problem
$users = User::all();
foreach ($users as $user) {
    echo $user->profile->name; // Query par iteration!
}

// ✅ BON: Eager loading
$users = User::with('profile')->get();
foreach ($users as $user) {
    echo $user->profile->name; // No extra queries
}
```

### 2. Caching Tokens

```php
// ❌ MAUVAIS: Query DB à chaque fois
public function me()
{
    $user = auth('sanctum')->user(); // DB query
    return $user;
}

// ✅ BON: Token déjà authenticé
public function me()
{
    $user = auth('sanctum')->user(); // From token, pas DB
    return $user;
}
```

### 3. Indexing

**Recommandations pour migration:**
```php
// users table
$table->unique('email');
$table->index('primary_role');

// user_devices table
$table->index('id_user');
$table->unique(['id_user', 'expo_push_token']);

// activity_logs table
$table->index('causer_id');
$table->index('subject_id');
$table->index(['log_name', 'created_at']);
```

### 4. Query Optimization

```php
// ❌ MAUVAIS: Select toutes les colonnes
$user = User::where('email', $email)->first();

// ✅ BON: Select colonnes nécessaires
$user = User::select('id_user', 'email', 'password_hash', 'is_active')
             ->where('email', $email)
             ->first();
```

---

## Security Checklist

- [ ] Passwords hachés avec bcrypt
- [ ] Admin role bloqué en registration (2 couches)
- [ ] Tous les tokens invalidés lors du password reset
- [ ] Validation des inputs via FormRequest
- [ ] Logging de toutes les tentatives
- [ ] IP address et User-Agent loggés
- [ ] Transactions atomiques pour les opérations multi-tables
- [ ] Middleware de rôle pour les endpoints admin
- [ ] HTTPS forcé en production
- [ ] Rate limiting sur les endpoints sensibles
- [ ] CORS configuré correctement
- [ ] Secrets (tokens, keys) pas en hardcoded
- [ ] Database encryption pour les champs sensibles
- [ ] Audit trail complet (ActivityLog + SystemLog)
- [ ] Tokens JWT expiration configurée

---

## Troubleshooting

### Problème: "Token invalid or expired"

**Cause:** Token JWT expiré ou invalide

**Solutions:**
```php
// Vérifier la configuration dans sanctum.php
'expiration' => 60 * 24, // Minutes

// Vérifier le secret key
echo config('app.key');

// Régénérer token
$newToken = $user->createToken('auth_token')->plainTextToken;
```

### Problème: "This email has already been taken"

**Cause:** Email existe déjà en DB

**Solutions:**
```php
// Vérifier si utilisateur existe
$user = User::where('email', 'test@example.com')->first();

// Supprimer l'enregistrement (si développement)
User::where('email', 'test@example.com')->delete();

// Ou utiliser un nouvel email
```

### Problème: "Role admin cannot be self-assigned"

**Cause:** Tentative de créer admin en registration

**Expected behavior:** Bloquer toute tentative
- FormRequest rejette
- Logs la tentative
- SystemLog créé

**Vérifier les logs:**
```php
// Chercher les tentatives
SystemLog::where('action_type', 'register_admin_attempt')->get();
```

### Problème: Active roles vide ou null

**Cause:** JSON decode échoue

**Solutions:**
```php
// Vérifier le format
echo $user->active_roles; // "[\"client\"]" ou ["client"]?

// Corriger le décodage
$roles = json_decode($user->active_roles, true) ?? [];

// Re-encoder et sauvegarder
$user->update(['active_roles' => json_encode(['client'])]);
```

### Problème: Device notifications ne fonctionnent pas

**Cause:** Token Expo invalide ou expiré

**Solutions:**
```php
// Vérifier le token dans user_devices
$device = UserDevice::where('id_user', $userId)->first();
echo $device->expo_push_token;

// Re-enregistrer le device
// (Client doit envoyer nouveau token lors login)

// Tester l'envoi
$expo = new Expo();
$result = $expo->send('ExponentPushToken[fake]', [
    'title' => 'Test',
    'body' => 'Message',
]);
```

### Problème: Database transaction rollback

**Cause:** Exception durant DB::beginTransaction()

**Solutions:**
```php
try {
    DB::beginTransaction();
    // Opération 1
    // Opération 2
    DB::commit();
} catch (\Exception $e) {
    DB::rollBack(); // Tout est annulé
    
    // Debug
    Log::error('Transaction failed: ' . $e->getMessage());
    
    return response()->json(['error' => 'Failed'], 500);
}

// Vérifier les logs
tail -f storage/logs/laravel.log
```

---

## Résumé

Le AuthController suit des patterns Laravel prouvés:

✅ Service Layer pour logique métier  
✅ Form Requests pour validation  
✅ Try-catch systématique  
✅ Logging complet (ActivityLog + SystemLog)  
✅ Transactions atomiques  
✅ Sécurité en profondeur (multiple layers)  
✅ Gestion des erreurs consistante  
✅ Support multi-device  
✅ Active roles management  

Suivez ce guide pour maintenir la qualité du code et la sécurité de l'application.

