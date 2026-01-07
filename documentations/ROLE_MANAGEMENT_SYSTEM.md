# Role Management System - RoleChecker

## Table of Contents
1. [Overview](#overview)
2. [RoleChecker Class](#rolechecker-class)
3. [Primary Role vs Active Roles](#primary-role-vs-active-roles)
4. [Usage Examples](#usage-examples)
5. [Middleware Integration](#middleware-integration)
6. [Role Hierarchy](#role-hierarchy)

---

## Overview

Le système de rôles supporte deux niveaux :

1. **primary_role** - Le rôle principal de l'utilisateur (immuable)
   - `client`, `barber`, `salon_owner`, `admin`

2. **active_roles** - Rôles supplémentaires (JSON array)
   - Un utilisateur peut avoir plusieurs rôles actifs
   - Exemple: `["client", "admin"]` pour un utilisateur qui est client ET admin

**Classe RoleChecker** - Centralise la logique de vérification des rôles

---

## RoleChecker Class

**File:** `app/Utils/RoleChecker.php`

### Méthodes disponibles

#### 1. `hasRole(User $user, string $role): bool`
Vérifie si l'utilisateur a un rôle spécifique (primary OU active).

```php
use App\Utils\RoleChecker;

$user = Auth::user();

if (RoleChecker::hasRole($user, 'admin')) {
    // Utilisateur est admin (soit primary_role, soit dans active_roles)
}
```

#### 2. `hasAnyRole(User $user, array $roles): bool`
Vérifie si l'utilisateur a AU MOINS UN des rôles fournis.

```php
// Vérifier si l'utilisateur est admin OU salon_owner
if (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
    // Autorisé
}
```

#### 3. `hasAllRoles(User $user, array $roles): bool`
Vérifie si l'utilisateur a TOUS les rôles fournis.

```php
// Vérifier si l'utilisateur est admin ET barber (très rare)
if (RoleChecker::hasAllRoles($user, ['admin', 'barber'])) {
    // Autorisé
}
```

#### 4. `getActiveRoles(User $user): array`
Retourne tous les rôles actifs de l'utilisateur.

```php
$allRoles = RoleChecker::getActiveRoles($user);
// Retourne: ['client', 'admin']
```

#### 5. `addRole(User $user, string $role): void`
Ajoute un rôle supplémentaire à l'utilisateur.

```php
// Promouvoir un utilisateur client en admin
RoleChecker::addRole($user, 'admin');
// Maintenant: primary_role='client', active_roles=['client', 'admin']
```

#### 6. `removeRole(User $user, string $role): void`
Retire un rôle supplémentaire (ne peut pas retirer primary_role).

```php
// Retirer le rôle admin
RoleChecker::removeRole($user, 'admin');
// Maintenant: primary_role='client', active_roles=['client']
```

---

## Primary Role vs Active Roles

### Exemple : User Progression

**Étape 1: Inscription (client)**
```
primary_role: "client"
active_roles: ["client"]
```

**Étape 2: Devient barbier**
```
primary_role: "client"  (inchangé)
active_roles: ["client", "barber"]
```

**Étape 3: Devient salon owner**
```
primary_role: "client"  (inchangé)
active_roles: ["client", "barber", "salon_owner"]
```

**Étape 4: Devient admin**
```
primary_role: "client"  (inchangé)
active_roles: ["client", "barber", "salon_owner", "admin"]
```

**Important:** Le `primary_role` ne change **JAMAIS**. Il représente le rôle initial.

---

## Usage Examples

### In Controllers

```php
use App\Utils\RoleChecker;

class SalonController extends Controller
{
    public function activate($id, Request $request)
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur est admin
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        // ... rest of logic
    }
}
```

### In Middleware

```php
use App\Utils\RoleChecker;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        return $next($request);
    }
}
```

### In Services

```php
use App\Utils\RoleChecker;

class UserService
{
    public function promoteToAdmin(User $user)
    {
        if (!RoleChecker::hasRole($user, 'admin')) {
            RoleChecker::addRole($user, 'admin');
        }
    }
}
```

### In Queries

```php
// Find all users who have admin role (primary OR active)
$admins = User::get()->filter(function ($user) {
    return RoleChecker::hasRole($user, 'admin');
});

// Note: For better performance, use direct queries:
User::where('primary_role', 'admin')
    ->orWhereRaw("JSON_CONTAINS(active_roles, '\"admin\"')")
    ->get();
```

---

## Middleware Integration

### AdminMiddleware
```php
// app/Http/Middleware/AdminMiddleware.php
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user || !RoleChecker::hasRole($user, 'admin')) {
            return response()->json([
                'error_code' => 'ADMIN_ONLY',
                'message' => 'Seuls les admins'
            ], 403);
        }
        
        return $next($request);
    }
}
```

### SalonOwnerMiddleware
```php
class SalonOwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if (!$user || !RoleChecker::hasRole($user, 'salon_owner')) {
            return response()->json([
                'error_code' => 'SALON_OWNER_ONLY',
                'message' => 'Seuls les salon owners'
            ], 403);
        }
        
        return $next($request);
    }
}
```

### Applying Middleware to Routes

```php
// Only admins
Route::post('/admin/create-user', [AdminController::class, 'createUser'])
    ->middleware([
        'auth:sanctum',
        \App\Http\Middleware\AdminMiddleware::class
    ]);

// Only salon owners
Route::post('/salons/{id}/services', [ServicesController::class, 'store'])
    ->middleware([
        'auth:sanctum',
        \App\Http\Middleware\SalonOwnerMiddleware::class
    ]);
```

---

## Role Hierarchy

### Implicit Access (Downward)

The system allows implicit access down the hierarchy:
- **Admin** can do what **Salon Owner** can do
- **Salon Owner** can do what **Barber** can do
- **Barber** can do what **Client** can do

Implementation:

```php
class AdminMiddleware
{
    // Admins get access to admin-only routes
    if (RoleChecker::hasRole($user, 'admin')) {
        // ✅ Allowed
    }
}

class SalonOwnerMiddleware
{
    // Salon owners + admins get access
    if (RoleChecker::hasAnyRole($user, ['salon_owner', 'admin'])) {
        // ✅ Allowed
    }
}
```

---

## Data Model

### Database Structure

```sql
CREATE TABLE users (
    id_user INT PRIMARY KEY,
    email VARCHAR(255) UNIQUE,
    password_hash VARCHAR(255),
    primary_role ENUM('client', 'barber', 'salon_owner', 'admin'),
    active_roles JSON,  -- ["client", "admin"]
    name VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### User Object Example

```php
$user = User::find(1);

// Primary role (initial role, never changes)
$user->primary_role; // "client"

// Active roles (can have multiple)
$user->active_roles; // ["client", "admin"]

// Check roles
RoleChecker::hasRole($user, 'client');  // true
RoleChecker::hasRole($user, 'admin');   // true
RoleChecker::hasRole($user, 'barber');  // false
```

---

## Security Considerations

### ✅ Safe Operations

1. **Using RoleChecker**
   ```php
   // ✅ SAFE - Checks both primary_role and active_roles
   if (RoleChecker::hasRole($user, 'admin')) {
       // Proceed
   }
   ```

2. **Using Middleware**
   ```php
   // ✅ SAFE - Middleware runs before controller
   ->middleware(AdminMiddleware::class)
   ```

### ❌ Unsafe Operations

1. **Only checking primary_role**
   ```php
   // ❌ UNSAFE - Misses active_roles
   if ($user->primary_role === 'admin') {
       // Someone with active_roles=['admin'] bypasses this
   }
   ```

2. **Trusting client-sent roles**
   ```php
   // ❌ UNSAFE - Always verify server-side
   $role = $request->input('role');
   ```

---

## Migration Example

If you need to add admin privileges to existing users:

```php
// Add admin role to specific user
$user = User::find(1);
RoleChecker::addRole($user, 'admin');

// Add admin to multiple users
User::where('primary_role', 'salon_owner')
    ->get()
    ->each(fn($user) => RoleChecker::addRole($user, 'admin'));
```

---

## Testing

```php
public function testAdminCanAccessAdminRoute()
{
    $user = User::factory()->create(['primary_role' => 'admin']);
    
    $this->actingAs($user)
        ->postJson('/api/auth/create-admin', [...])
        ->assertStatus(201);
}

public function testClientCannotAccessAdminRoute()
{
    $user = User::factory()->create(['primary_role' => 'client']);
    
    $this->actingAs($user)
        ->postJson('/api/auth/create-admin', [...])
        ->assertStatus(403);
}

public function testClientWithAdminRoleCanAccess()
{
    $user = User::factory()->create(['primary_role' => 'client']);
    RoleChecker::addRole($user, 'admin');
    
    $this->actingAs($user)
        ->postJson('/api/auth/create-admin', [...])
        ->assertStatus(201);
}
```

---

## Performance Optimization

For queries checking roles, use JSON_CONTAINS for better performance:

```php
// Get all users with admin role (including active_roles)
User::where('primary_role', 'admin')
    ->orWhereRaw("JSON_CONTAINS(active_roles, '\"admin\"')")
    ->get();

// Get users with barber role
$barbers = User::where('primary_role', 'barber')
    ->orWhereRaw("JSON_CONTAINS(active_roles, '\"barber\"')")
    ->get();
```

---

## Summary

| Aspect | Details |
|--------|---------|
| **Location** | `app/Utils/RoleChecker.php` |
| **Middleware** | `app/Http/Middleware/*Middleware.php` |
| **Database** | `users.primary_role` + `users.active_roles` (JSON) |
| **Check Method** | `RoleChecker::hasRole()` |
| **Add Role** | `RoleChecker::addRole()` |
| **Remove Role** | `RoleChecker::removeRole()` |
| **Get All Roles** | `RoleChecker::getActiveRoles()` |
| **Safety** | ✅ Covers both primary and active roles |
