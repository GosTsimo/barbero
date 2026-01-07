# Security: Multi-Role Support & Authorization

## Overview

This document explains how the Barbero API handles role-based authorization with support for multi-role users.

## Problem Statement

**Scenario:** A user has:
- `primary_role: 'client'` (initial role at registration)
- `active_roles: ['client', 'admin']` (gained admin later)

**Issue (Before):** Old code only checked `primary_role === 'admin'`, so this admin would be denied access to admin endpoints!

```php
// ❌ BAD - Only checks primary_role
if ($user->primary_role !== 'admin') {
    return 403; // Client with admin in active_roles gets blocked
}
```

**Solution:** Use `RoleChecker` to verify both `primary_role` AND `active_roles`.

```php
// ✅ GOOD - Checks both primary_role and active_roles
if (!RoleChecker::hasRole($user, 'admin')) {
    return 403; // Now correctly allows admin
}
```

---

## Role System Architecture

### User Model: Two Role Attributes

```php
class User extends Model
{
    // Primary role (never changes)
    // Values: 'client', 'barber', 'salon_owner', 'admin'
    public string $primary_role;
    
    // Active roles (JSON array - can change)
    // Example: ["client", "admin"] or ["barber", "salon_owner"]
    public string $active_roles; // JSON
}
```

### RoleChecker Utility

**Location:** `app/Utils/RoleChecker.php`

**Purpose:** Centralized role verification supporting multi-role scenarios

**Key Methods:**
- `hasRole(User, role)` - Check if user has specific role
- `hasAnyRole(User, [roles])` - Check if has ANY of specified roles
- `hasAllRoles(User, [roles])` - Check if has ALL specified roles
- `getActiveRoles(User)` - Get all roles (handles JSON + array)
- `addRole(User, role)` - Add role to active_roles
- `removeRole(User, role)` - Remove role (except primary)

---

## Authorization Levels

### Level 1: JWT Token Validation (Sanctum)

```php
// Route middleware
->middleware('auth:sanctum')
```

**Checks:**
- Token exists and is valid
- Token belongs to active user
- Token hasn't expired

**If fails:** 401 Unauthorized

---

### Level 2: Role Verification (Middleware)

```php
// Route middleware
->middleware(\App\Http\Middleware\AdminMiddleware::class)
```

**Checks:**
- User has required role
- Uses RoleChecker for comprehensive verification

**If fails:** 403 Forbidden

**Example: AdminMiddleware**
```php
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        // Check both primary_role and active_roles
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json([
                'error_code' => 'ADMIN_ONLY',
                'message' => 'Admin access required'
            ], 403);
        }
        
        return $next($request);
    }
}
```

---

### Level 3: Controller Validation (Defense in Depth)

```php
// Secondary check inside controller
public function activate(Request $request)
{
    $user = Auth::user();
    
    // Double-check authorization (should never fail if middleware works)
    if (!RoleChecker::hasRole($user, 'admin')) {
        return 403;
    }
    
    // Proceed with action
}
```

**Why?** Defense in depth - if middleware is accidentally bypassed, controller check prevents unauthorized action.

---

### Level 4: Action Logging (Audit Trail)

All authorization decisions are logged:

```php
ActivityLog::create([
    'action' => 'action_name',
    'description' => 'Action description',
    'causer_id' => $user->id_user,
    'status' => 'success', // or 'failed'
]);

SystemLog::create([
    'action_type' => 'admin_action',
    'id_user' => $user->id_user,
    'ip_address' => $request->ip(),
]);
```

---

## Protected Routes

### Admin-Only Routes

```php
// Create admin account
Route::post('/auth/create-admin', [AuthController::class, 'createAdmin'])
    ->middleware(['auth:sanctum', AdminMiddleware::class]);

// Activate salon
Route::post('/salons/{id}/activate', [SalonController::class, 'activate'])
    ->middleware(['auth:sanctum', AdminMiddleware::class]);

// Manage service categories
Route::post('/service-categories', [ServiceCategoryController::class, 'store'])
    ->middleware(['auth:sanctum', AdminMiddleware::class]);
Route::put('/service-categories/{id}', [ServiceCategoryController::class, 'update'])
    ->middleware(['auth:sanctum', AdminMiddleware::class]);
Route::delete('/service-categories/{id}', [ServiceCategoryController::class, 'destroy'])
    ->middleware(['auth:sanctum', AdminMiddleware::class]);
```

### Salon Owner Routes

```php
Route::post('/salons/{id}/services', [ServicesController::class, 'store'])
    ->middleware(['auth:sanctum', SalonOwnerMiddleware::class]);
Route::put('/services/{id}', [ServicesController::class, 'update'])
    ->middleware(['auth:sanctum', SalonOwnerMiddleware::class]);
Route::delete('/services/{id}', [ServicesController::class, 'destroy'])
    ->middleware(['auth:sanctum', SalonOwnerMiddleware::class]);
```

### Barber Routes

```php
Route::post('/barbers/{id}/availability', [BarberController::class, 'setAvailability'])
    ->middleware(['auth:sanctum', BarberMiddleware::class]);
```

### Client Routes

```php
Route::post('/reservations', [ReservationController::class, 'store'])
    ->middleware(['auth:sanctum', ClientMiddleware::class]);
```

---

## Real-World Scenario: User Role Evolution

### Registration: Client Sign Up
```
POST /auth/register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "secure123",
    "role": "client"
}

Response:
{
    "user": {
        "id_user": 1,
        "primary_role": "client",
        "active_roles": ["client"]
    }
}
```

### Step 1: Becomes Barber
```
POST /auth/add-barber-role
{
    "phone": "123456789",
    "bio": "Professional barber"
}

User state AFTER:
{
    "primary_role": "client",  // ❌ Never changes
    "active_roles": ["client", "barber"]  // ✅ Barber added
}
```

### Step 2: Becomes Salon Owner
```
POST /auth/add-salon-owner-role
{
    "salon_name": "John's Barbershop"
}

User state AFTER:
{
    "primary_role": "client",  // ❌ Still client
    "active_roles": ["client", "barber", "salon_owner"]  // ✅ All added
}
```

### Step 3: Promoted to Admin
```
POST /auth/create-admin (by existing admin)
{
    "email": "admin@example.com",
    "password": "secure123"
}

Or: RoleChecker::addRole($user, 'admin');

User state AFTER:
{
    "primary_role": "client",  // ❌ Still original role
    "active_roles": ["client", "barber", "salon_owner", "admin"]  // ✅ Admin added
}
```

### Authorization Now Works
```php
// User now has access to all admin endpoints
RoleChecker::hasRole($user, 'admin'); // ✅ true
RoleChecker::hasRole($user, 'barber'); // ✅ true
RoleChecker::hasRole($user, 'salon_owner'); // ✅ true
RoleChecker::hasRole($user, 'client'); // ✅ true
```

---

## Security Best Practices

### ✅ DO

1. **Use Middleware for Route Protection**
   ```php
   Route::post('/admin/action', [Controller::class, 'action'])
       ->middleware(AdminMiddleware::class);
   ```

2. **Use RoleChecker for Verification**
   ```php
   if (!RoleChecker::hasRole($user, 'admin')) {
       return 403;
   }
   ```

3. **Log Authorization Decisions**
   ```php
   ActivityLog::create([...]);
   SystemLog::create([...]);
   ```

4. **Use Defense in Depth**
   - Middleware check
   - Controller-level check
   - Action-level check

5. **Validate Request Input**
   ```php
   $request->validate([
       'role' => 'in:client,barber,salon_owner|not_in:admin'
   ]);
   ```

### ❌ DON'T

1. **Don't Trust Client Role Sent in Request**
   ```php
   // ❌ BAD
   $role = $request->input('role');
   if ($role === 'admin') { ... }
   ```

2. **Don't Only Check primary_role**
   ```php
   // ❌ BAD
   if ($user->primary_role !== 'admin') { ... }
   ```

3. **Don't Skip Middleware Protection**
   ```php
   // ❌ BAD - No middleware
   Route::post('/admin/action', [Controller::class, 'action']);
   ```

4. **Don't Forget to Log**
   ```php
   // ❌ BAD - No audit trail
   // Make admin change with no logging
   ```

5. **Don't Allow Role Assignment in Registration**
   ```php
   // ❌ BAD - User can specify role in signup
   $user->role = $request->input('role'); // User says "make me admin"!
   ```

---

## Audit Trail

Every authorization decision and role change is logged:

### ActivityLog
```php
// When: User action successful or failed
// Who: The user (causer_id)
// What: Action performed (role_added, admin_created, etc.)
// Status: success or failed

ActivityLog::create([
    'log_name' => 'auth',
    'action' => 'role_added',
    'description' => 'Admin role added to user',
    'causer_type' => 'App\Models\User',
    'causer_id' => $admin_id,
    'subject_type' => 'App\Models\User',
    'subject_id' => $user_id,
    'status' => 'success'
]);
```

### SystemLog
```php
// When: System action
// Where: From which IP
// What: Action type

SystemLog::create([
    'action_type' => 'admin_role_added',
    'id_user' => $user_id,
    'ip_address' => $request->ip(),
    'user_agent' => $request->userAgent()
]);
```

### Retrieving Audit Trail
```php
// Find all admin creation attempts
ActivityLog::where('action', 'admin_created')->get();

// Find failed authorization attempts
ActivityLog::where('status', 'failed')->where('action', 'create_admin')->get();

// Find all actions by specific user
ActivityLog::where('causer_id', $user_id)->get();

// Timeline of role changes for specific user
ActivityLog::where([
    ['action', 'role_added'],
    ['subject_id', $user_id]
])->orderBy('created_at')->get();
```

---

## Testing Multi-Role Authorization

```php
public function test_admin_created_as_client_can_access_admin_endpoints()
{
    // Create client
    $user = User::factory()->create(['primary_role' => 'client']);
    
    // Manually add admin role (simulating admin promotion)
    RoleChecker::addRole($user, 'admin');
    
    // Test can access admin endpoint
    $this->actingAs($user)
        ->postJson('/api/auth/create-admin', [
            'name' => 'New Admin',
            'email' => 'admin@example.com',
            'password' => 'secure123'
        ])
        ->assertStatus(201);
}
```

---

## Summary

| Component | Purpose | Location |
|-----------|---------|----------|
| **RoleChecker** | Centralized role verification | `app/Utils/RoleChecker.php` |
| **Middleware** | Route-level authorization | `app/Http/Middleware/*Middleware.php` |
| **Controller Check** | Action-level authorization | Inside controller methods |
| **ActivityLog** | User action audit trail | `app/Models/ActivityLog.php` |
| **SystemLog** | System event audit trail | `app/Models/SystemLog.php` |
| **Database** | Role storage | `users.primary_role`, `users.active_roles` |

**Result:** Complete, secure, auditable multi-role system! ✅
