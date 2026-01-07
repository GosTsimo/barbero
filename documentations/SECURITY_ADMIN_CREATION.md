# Sécurité - Admin Creation & Role Management

## Table of Contents
1. [Admin Account Creation](#admin-account-creation)
2. [Role-Based Access Control](#role-based-access-control)
3. [Security Measures](#security-measures)
4. [Middleware Protection](#middleware-protection)
5. [Logging & Audit Trail](#logging--audit-trail)

---

## Admin Account Creation

### ✅ Sécurité Double

**Admin accounts ne peuvent ÊTRE créés QUE de 2 façons :**

#### **1. Via API Endpoint (Admin-Only)**
- **Endpoint:** `POST /api/auth/create-admin`
- **Authentification:** Required (JWT Token)
- **Authorization:** Admin Role Required (Middleware)
- **Protection:** AdminMiddleware vérifie `primary_role === 'admin'` au niveau des routes

**Flux de sécurité :**
```
1. Utilisateur envoie requête avec token
2. Sanctum valide le token JWT
3. AdminMiddleware vérifie que user.primary_role === 'admin'
4. Si pas admin → 403 ADMIN_ONLY (bloqué avant le contrôleur)
5. Si admin → AuthController.createAdmin() exécute
6. Nouvel admin créé avec rôle 'admin'
7. Tous les appels sont loggés (ActivityLog + SystemLog)
```

**Exemple Request :**
```bash
curl -X POST http://localhost:8000/api/auth/create-admin \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New Admin",
    "email": "newadmin@example.com",
    "password": "SecurePassword123",
    "password_confirmation": "SecurePassword123",
    "language": "en"
  }'
```

**Erreurs possibles :**
- 401 Unauthorized - Token invalide ou expiré
- 403 ADMIN_ONLY - Utilisateur pas admin (vérifié par middleware)
- 422 Validation Error - Email invalide ou déjà utilisé
- 500 Server Error - Erreur serveur

#### **2. Via Laravel Tinker (Bootstrap Initial Admin)**
```bash
php artisan tinker

use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Initial Admin',
    'email' => 'admin@example.com',
    'password_hash' => Hash::make('SecurePassword123'),
    'primary_role' => 'admin',
    'language' => 'en',
    'is_active' => true,
    'is_deleted' => false,
]);

exit
```

---

### ❌ Registration Endpoint REFUSES Admin Role

**Endpoint:** `POST /api/auth/register`

**POURQUOI :** N'importe qui pourrait envoyer `"role": "admin"` et se créer un compte admin.

**PROTECTIONS :**

1. **RegisterRequest Validation (Whitelist)**
   ```php
   'role' => 'nullable|in:client,barber,salon_owner|not_in:admin',
   ```
   - ✅ Accepte: `client`, `barber`, `salon_owner`
   - ❌ Refuse: `admin` ou autre

2. **Custom Error Message**
   ```php
   'role.not_in' => 'Le rôle admin ne peut pas être donné lors de l\'inscription'
   ```

3. **AuthService Double-Check**
   ```php
   $validRoles = ['client', 'barber', 'salon_owner'];
   if (!in_array($primaryRole, $validRoles)) {
       throw new \Exception('Rôle invalide...');
   }
   ```

4. **Tentative Logging**
   ```php
   if ($request->filled('role') && $request->input('role') === 'admin') {
       SystemLog::create([
           'action_type' => 'register_admin_attempt',
           ...
       ]);
   }
   ```

**Test :**
```bash
# Cette requête sera rejetée
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Hacker",
    "email": "hacker@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "admin"
  }'
```

**Réponse (422) :**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "role": ["Le rôle admin ne peut pas être donné lors de l'inscription"]
  }
}
```

---

## Role-Based Access Control

### Middleware Protection by Role

| Role | Middleware | Routes | Exemple |
|------|-----------|--------|---------|
| **admin** | `AdminMiddleware` | `/auth/create-admin`, `/service-categories/*` | Gestion système |
| **salon_owner** | `SalonOwnerMiddleware` | `/salons/*`, `/services/*` | Gestion du salon |
| **barber** | `BarberMiddleware` | `/appointments/*`, `/schedule/*` | Gestion des services |
| **client** | `ClientMiddleware` | `/reservations/*`, `/favorites/*` | Réservations |

### Middleware Chain

```php
// Exemple : Route protégée par rôle
Route::post('/auth/create-admin', [AuthController::class, 'createAdmin'])
    ->middleware([
        'auth:sanctum',                              // 1. Verify JWT Token
        \App\Http\Middleware\AdminMiddleware::class  // 2. Verify Role
    ]);
```

**Ordre d'exécution :**
1. ✅ JWT Token validation (Sanctum)
2. ✅ Role verification (AdminMiddleware)
3. ✅ Controller logic
4. ✅ Audit logging

---

## Security Measures

### 1. **Validation Layer**
- ✅ RegisterRequest refuses `admin` role
- ✅ CreateAdminRequest requires secure password (min 8 chars)
- ✅ Email uniqueness validation
- ✅ Password confirmation required

### 2. **Authorization Layer**
- ✅ AdminMiddleware blocks non-admin users (403)
- ✅ Double-check in AuthService
- ✅ No role escalation possible via API

### 3. **Audit Trail**
- ✅ ActivityLog records every admin creation
- ✅ SystemLog records failed attempts
- ✅ User IP and User Agent logged
- ✅ Timestamp for every operation

### 4. **Error Handling**
- ✅ Detailed error messages for debugging
- ✅ Error codes for client apps
- ✅ Transaction rollback on failure
- ✅ Exception handling with logging

---

## Middleware Protection

### AdminMiddleware
```php
// File: app/Http/Middleware/AdminMiddleware.php

public function handle(Request $request, Closure $next): Response
{
    $user = $request->user();

    // Check authentication
    if (!$user) {
        return 401 Unauthorized;
    }

    // Check admin role
    if ($user->primary_role !== 'admin') {
        return 403 ADMIN_ONLY;
    }

    return $next($request);
}
```

**Returns:**
- 401 - User not authenticated
- 403 - User not admin
- 200 - Proceed to controller

### Other Role Middlewares

Similar implementations exist for:
- `SalonOwnerMiddleware` - Requires `primary_role === 'salon_owner'`
- `BarberMiddleware` - Requires `primary_role === 'barber'`
- `ClientMiddleware` - Requires `primary_role === 'client'`

---

## Logging & Audit Trail

### Admin Creation Success
```json
{
  "table": "activity_logs",
  "fields": {
    "log_name": "auth",
    "action": "create_admin",
    "description": "Compte admin créé: newadmin@example.com",
    "causer_id": 1,
    "subject_type": "App\Models\User",
    "subject_id": 2,
    "ip_address": "192.168.1.1",
    "user_agent": "Mozilla/5.0...",
    "status": "success",
    "created_at": "2026-01-01T10:30:00Z"
  }
}
```

### Admin Creation Failure
```json
{
  "table": "system_logs",
  "fields": {
    "id_user": 5,
    "action_type": "admin_create_error",
    "table_name": "users",
    "ip_address": "192.168.1.5",
    "user_agent": "Mozilla/5.0...",
    "created_at": "2026-01-01T10:31:00Z"
  }
}
```

### Admin Registration Attempt
```json
{
  "table": "system_logs",
  "fields": {
    "id_user": null,
    "action_type": "register_admin_attempt",
    "table_name": "users",
    "ip_address": "192.168.1.10",
    "user_agent": "Mozilla/5.0...",
    "created_at": "2026-01-01T10:32:00Z"
  }
}
```

---

## Security Checklist

| Check | Status | Details |
|-------|--------|---------|
| ✅ Registration refuses `admin` role | IMPLEMENTED | Validation + not_in:admin |
| ✅ Create-admin needs admin role | IMPLEMENTED | AdminMiddleware checks |
| ✅ Middleware protects routes | IMPLEMENTED | Applied to /auth/create-admin |
| ✅ Double-check in controller | REMOVED | Redundant (done by middleware) |
| ✅ Admin attempts logged | IMPLEMENTED | SystemLog on register attempt |
| ✅ All creation logged | IMPLEMENTED | ActivityLog + SystemLog |
| ✅ Password requirements enforced | IMPLEMENTED | Min 8 characters |
| ✅ Email uniqueness validated | IMPLEMENTED | Unique constraint |
| ✅ Transaction handling | IMPLEMENTED | DB::beginTransaction/rollBack |
| ✅ Error messages safe | IMPLEMENTED | No sensitive info leaked |

---

## Attack Prevention

### Scenario 1: User tries to register as admin
```bash
curl -X POST /api/auth/register \
  -d '{"role": "admin", ...}'
```

**Result:** 422 - Validation Error
```
"role": ["Le rôle admin ne peut pas être donné lors de l'inscription"]
```

### Scenario 2: Non-admin user calls create-admin
```bash
curl -X POST /api/auth/create-admin \
  -H "Authorization: Bearer CLIENT_TOKEN" \
  -d '{...}'
```

**Result:** 403 - Forbidden (blocked by AdminMiddleware)
```json
{
  "success": false,
  "message": "Accès refusé. Seuls les administrateurs peuvent accéder à cette ressource",
  "error_code": "ADMIN_ONLY"
}
```

### Scenario 3: Stolen token from regular user
```bash
curl -X POST /api/auth/create-admin \
  -H "Authorization: Bearer STOLEN_CLIENT_TOKEN" \
  -d '{...}'
```

**Result:** 403 - Middleware checks role from DB
```
AdminMiddleware checks user.primary_role in database
Even if token is valid, role is not 'admin' → 403
```

---

## Best Practices

1. **Never give admin role to users registering normally**
   - ✅ RegisterRequest validation prevents this
   - ✅ Logged if someone tries

2. **Always verify role via middleware, not just controller**
   - ✅ Middleware runs first, faster failure
   - ✅ Prevents controller logic execution
   - ✅ Cleaner separation of concerns

3. **Log all privilege escalation attempts**
   - ✅ SystemLog tracks registration attempts with admin role
   - ✅ Helps identify attack patterns

4. **Use strong passwords for admin accounts**
   - ✅ Min 8 characters required
   - ✅ Password confirmation required

5. **Audit all admin operations**
   - ✅ ActivityLog tracks who created which admin
   - ✅ IP and User Agent logged for forensics

---

## Endpoints Summary

| Endpoint | Method | Auth | Role | Protected By |
|----------|--------|------|------|--------------|
| `/auth/register` | POST | ❌ No | - | Validation (no admin) |
| `/auth/create-admin` | POST | ✅ Yes | Admin | AdminMiddleware |
| `/auth/login` | POST | ❌ No | - | Rate limiting |
| `/auth/me` | GET | ✅ Yes | Any | Sanctum |
