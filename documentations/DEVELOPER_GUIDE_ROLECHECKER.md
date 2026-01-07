# Developer Guide: Using RoleChecker in Your Code

## Quick Reference

### Import RoleChecker
```php
use App\Utils\RoleChecker;
```

### Check Single Role
```php
// In controller or service
$user = Auth::user();
if (RoleChecker::hasRole($user, 'admin')) {
    // User is admin
}
```

### Check Multiple Roles (ANY)
```php
// User has admin OR salon_owner
if (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
    // Proceed
}
```

### Check Multiple Roles (ALL)
```php
// User has admin AND barber
if (RoleChecker::hasAllRoles($user, ['admin', 'barber'])) {
    // User is admin-barber (rare case)
}
```

### Get All Roles
```php
$roles = RoleChecker::getActiveRoles($user);
// Returns: ['client', 'barber', 'admin']
```

### Add Role
```php
// Promote user to admin
RoleChecker::addRole($user, 'admin');
```

### Remove Role
```php
// Remove barber role (but keep primary)
RoleChecker::removeRole($user, 'barber');
```

---

## Common Use Cases

### 1. Protecting a Route (Middleware)

```php
// routes/api.php

// Admin-only endpoint
Route::post('/admin/create-user', [AdminController::class, 'createUser'])
    ->middleware(['auth:sanctum', 'admin']);

// Register 'admin' middleware in: app/Http/Kernel.php
protected $routeMiddleware = [
    'admin' => \App\Http\Middleware\AdminMiddleware::class,
    'salon_owner' => \App\Http\Middleware\SalonOwnerMiddleware::class,
    'barber' => \App\Http\Middleware\BarberMiddleware::class,
    'client' => \App\Http\Middleware\ClientMiddleware::class,
];
```

### 2. Authorization Inside Controller

```php
<?php
namespace App\Http\Controllers;

use App\Utils\RoleChecker;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function createUser(Request $request)
    {
        $user = Auth::user();
        
        // Double-check authorization
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json([
                'error' => 'ADMIN_ONLY',
                'message' => 'Admin access required'
            ], 403);
        }
        
        // Proceed with action
        // ...
    }
}
```

### 3. Conditional Features Based on Role

```php
public function getUserProfile()
{
    $user = Auth::user();
    $profile = [
        'id' => $user->id_user,
        'name' => $user->name,
        'email' => $user->email,
    ];
    
    // Add role-specific data
    if (RoleChecker::hasRole($user, 'barber')) {
        $profile['barber'] = $user->barber;
    }
    
    if (RoleChecker::hasRole($user, 'salon_owner')) {
        $profile['salon'] = $user->salon_owner?->salon;
    }
    
    if (RoleChecker::hasRole($user, 'admin')) {
        $profile['permissions'] = ['create_admin', 'manage_users'];
    }
    
    return response()->json($profile);
}
```

### 4. Promoting a User to New Role

```php
public function promoteToAdmin(User $user)
{
    // Check they're not already admin
    if (RoleChecker::hasRole($user, 'admin')) {
        return response()->json(['error' => 'Already admin'], 400);
    }
    
    // Add admin role
    RoleChecker::addRole($user, 'admin');
    
    // Log the action
    ActivityLog::create([
        'action' => 'role_added',
        'description' => 'User promoted to admin',
        'causer_id' => Auth::id(),
        'subject_id' => $user->id_user,
        'status' => 'success'
    ]);
    
    return response()->json([
        'message' => 'User promoted to admin',
        'roles' => RoleChecker::getActiveRoles($user)
    ]);
}
```

### 5. Filtering Query by Role

```php
// Get all users with admin role (primary or active)
$admins = User::get()->filter(function ($user) {
    return RoleChecker::hasRole($user, 'admin');
});

// Or more efficient with direct query:
$admins = User::where('primary_role', 'admin')
    ->orWhereRaw("JSON_CONTAINS(active_roles, '\"admin\"')")
    ->get();
```

### 6. Creating User with Initial Role

```php
public function registerClient(Request $request)
{
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password_hash' => Hash::make($request->password),
        'primary_role' => 'client',  // Initial role
        'active_roles' => json_encode(['client']),  // Same as primary
        'language' => 'en',
        'is_active' => true,
    ]);
    
    return response()->json([
        'message' => 'User created',
        'user' => $user
    ], 201);
}
```

### 7. Revoking a Secondary Role

```php
public function revokeBarberRole(User $user)
{
    // Can't revoke primary_role, only secondary roles
    if ($user->primary_role === 'barber') {
        return response()->json([
            'error' => 'Cannot revoke primary role'
        ], 400);
    }
    
    if (!RoleChecker::hasRole($user, 'barber')) {
        return response()->json([
            'error' => 'User does not have barber role'
        ], 400);
    }
    
    // Remove role
    RoleChecker::removeRole($user, 'barber');
    
    // Delete barber profile if exists
    if ($user->barber) {
        $user->barber->delete();
    }
    
    return response()->json([
        'message' => 'Barber role revoked',
        'roles' => RoleChecker::getActiveRoles($user)
    ]);
}
```

### 8. Authorization in Service Class

```php
<?php
namespace App\Services;

use App\Utils\RoleChecker;

class AdminService
{
    public function canManageUsers(User $user): bool
    {
        return RoleChecker::hasRole($user, 'admin');
    }
    
    public function canManageSalon(User $user, Salon $salon): bool
    {
        return RoleChecker::hasRole($user, 'admin') || 
               ($user->salon_owner?->id_owner === $salon->id_owner);
    }
}
```

### 9. Authorization in Resource Controller

```php
<?php
namespace App\Http\Controllers;

use App\Utils\RoleChecker;
use App\Models\ServiceCategory;

class ServiceCategoryController extends Controller
{
    // List all categories (public)
    public function index()
    {
        return response()->json(ServiceCategory::all());
    }
    
    // Create category (admin only)
    public function store(Request $request)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        $category = ServiceCategory::create($request->validated());
        return response()->json($category, 201);
    }
    
    // Update category (admin only)
    public function update(Request $request, ServiceCategory $category)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        $category->update($request->validated());
        return response()->json($category);
    }
    
    // Delete category (admin only)
    public function destroy(ServiceCategory $category)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        $category->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
```

### 10. Complex Authorization Logic

```php
public function manageSalon(Salon $salon)
{
    $user = Auth::user();
    
    // Admin can manage any salon
    if (RoleChecker::hasRole($user, 'admin')) {
        return true;
    }
    
    // Salon owner can manage their salon
    if (RoleChecker::hasRole($user, 'salon_owner')) {
        return $user->salon_owner?->salon_id === $salon->id_salon;
    }
    
    // Only these roles can manage
    return false;
}

public function updateSalon(Request $request, Salon $salon)
{
    if (!$this->manageSalon($salon)) {
        return response()->json(['error' => 'UNAUTHORIZED'], 403);
    }
    
    $salon->update($request->validated());
    return response()->json($salon);
}
```

---

## Testing Examples

### Test: User with Multi-Role Access

```php
<?php
namespace Tests\Feature;

use App\Models\User;
use App\Utils\RoleChecker;
use Tests\TestCase;

class MultiRoleAccessTest extends TestCase
{
    public function test_user_with_admin_in_active_roles_can_access_admin_endpoint()
    {
        // Create client
        $user = User::factory()->create(['primary_role' => 'client']);
        
        // Add admin role
        RoleChecker::addRole($user, 'admin');
        
        // Test access to admin endpoint
        $response = $this->actingAs($user)
            ->postJson('/api/service-categories', [
                'name' => 'New Category'
            ]);
        
        $response->assertStatus(201);
    }
    
    public function test_user_without_role_cannot_access_endpoint()
    {
        $user = User::factory()->create(['primary_role' => 'client']);
        
        $response = $this->actingAs($user)
            ->postJson('/api/service-categories', [
                'name' => 'New Category'
            ]);
        
        $response->assertStatus(403);
    }
}
```

### Test: Role Management

```php
public function test_can_add_and_remove_roles()
{
    $user = User::factory()->create(['primary_role' => 'client']);
    
    // Initially only client
    $this->assertTrue(RoleChecker::hasRole($user, 'client'));
    $this->assertFalse(RoleChecker::hasRole($user, 'admin'));
    
    // Add admin
    RoleChecker::addRole($user, 'admin');
    $this->assertTrue(RoleChecker::hasRole($user, 'admin'));
    
    // Remove admin
    RoleChecker::removeRole($user, 'admin');
    $this->assertFalse(RoleChecker::hasRole($user, 'admin'));
    
    // Client still exists
    $this->assertTrue(RoleChecker::hasRole($user, 'client'));
}
```

---

## Debugging

### Check User Roles
```php
$user = User::find(1);

// See primary role
dd($user->primary_role);  // 'client'

// See active roles
dd($user->active_roles);  // '["client", "admin"]'

// Use RoleChecker to verify
dd(RoleChecker::getActiveRoles($user));  // ['client', 'admin']

// Check specific role
dd(RoleChecker::hasRole($user, 'admin'));  // true/false
```

### View Audit Log
```php
// See who created admins
$adminCreations = ActivityLog::where([
    ['action', 'admin_created'],
    ['status', 'success']
])->get();

// See failed attempts
$failures = ActivityLog::where([
    ['status', 'failed']
])->orderByDesc('created_at')->limit(10)->get();

// See all actions by user
$userActions = ActivityLog::where('causer_id', $userId)->get();
```

### Monitor System Logs
```php
// See system events
$logs = SystemLog::orderByDesc('created_at')->limit(100)->get();

// See errors
$errors = SystemLog::where('action_type', 'like', '%error%')->get();

// See admin actions
$adminActions = SystemLog::where([
    ['id_user', $userId],
    ['action_type', 'like', '%admin%']
])->get();
```

---

## Troubleshooting

### Issue: "Call to undefined method hasRole"
**Solution:** Make sure you imported RoleChecker:
```php
use App\Utils\RoleChecker;
```

### Issue: User can't access endpoint with secondary role
**Solution:** Check that middleware is using RoleChecker:
```php
// ❌ Wrong
if ($user->primary_role !== 'admin') { ... }

// ✅ Correct
if (!RoleChecker::hasRole($user, 'admin')) { ... }
```

### Issue: Active roles not being saved
**Solution:** Make sure to encode as JSON:
```php
$user->update([
    'active_roles' => json_encode(['client', 'admin'])
]);
```

### Issue: Role check fails for secondary roles
**Solution:** Refresh user after modifying roles:
```php
RoleChecker::addRole($user, 'admin');
$user->refresh();  // Reload from database
RoleChecker::hasRole($user, 'admin');  // Now true
```

---

## Performance Tips

### 1. Avoid N+1 Queries
```php
// ❌ Bad - will query user N times
$users = User::all();
foreach ($users as $user) {
    if (RoleChecker::hasRole($user, 'admin')) { ... }
}

// ✅ Better - load all at once
$users = User::all();  // Single query
foreach ($users as $user) {
    if (RoleChecker::hasRole($user, 'admin')) { ... }  // No queries
}
```

### 2. Use Direct Queries for Large Datasets
```php
// ❌ Slow - loads all users, filters in PHP
$admins = User::all()->filter(function ($user) {
    return RoleChecker::hasRole($user, 'admin');
});

// ✅ Fast - filters at database level
$admins = User::where('primary_role', 'admin')
    ->orWhereRaw("JSON_CONTAINS(active_roles, '\"admin\"')")
    ->get();
```

### 3. Cache Role Checks
```php
// Check once per request
$isAdmin = RoleChecker::hasRole(Auth::user(), 'admin');

// Use variable instead of rechecking
if ($isAdmin) { ... }
if ($isAdmin) { ... }
if ($isAdmin) { ... }
```

---

## Best Practices

### ✅ DO

1. Always import RoleChecker
   ```php
   use App\Utils\RoleChecker;
   ```

2. Use middleware for route protection
   ```php
   ->middleware(['auth:sanctum', 'admin'])
   ```

3. Add controller-level check for defense in depth
   ```php
   if (!RoleChecker::hasRole($user, 'admin')) {
       return 403;
   }
   ```

4. Log authorization decisions
   ```php
   ActivityLog::create([...]);
   ```

5. Use hasRole for single role, hasAnyRole for multiple
   ```php
   RoleChecker::hasRole($user, 'admin');  // Single
   RoleChecker::hasAnyRole($user, ['admin', 'owner']);  // Multiple
   ```

### ❌ DON'T

1. Don't check primary_role directly
   ```php
   // ❌ BAD
   if ($user->primary_role !== 'admin') { ... }
   ```

2. Don't forget middleware
   ```php
   // ❌ BAD - No protection
   Route::post('/admin/action', [Controller::class, 'action']);
   ```

3. Don't skip logging
   ```php
   // ❌ BAD - No audit trail
   // Make changes with no log
   ```

4. Don't modify roles directly
   ```php
   // ❌ BAD
   $user->primary_role = 'admin';
   $user->save();
   
   // ✅ GOOD
   RoleChecker::addRole($user, 'admin');
   ```

5. Don't trust client input
   ```php
   // ❌ BAD
   $role = $request->input('role');
   
   // ✅ GOOD
   $request->validate([
       'role' => 'in:client,barber,salon_owner|not_in:admin'
   ]);
   ```

---

## Further Reading

- [ROLE_MANAGEMENT_SYSTEM.md](ROLE_MANAGEMENT_SYSTEM.md) - Complete role system guide
- [SECURITY_MULTI_ROLE_AUTHORIZATION.md](SECURITY_MULTI_ROLE_AUTHORIZATION.md) - Security details
- [SECURITY_AUDIT_CHECKLIST.md](SECURITY_AUDIT_CHECKLIST.md) - Audit findings
- `app/Utils/RoleChecker.php` - Source code
- `tests/Unit/RoleCheckerTest.php` - Unit tests

---

## Need Help?

1. Check the [RoleChecker source code](../../app/Utils/RoleChecker.php)
2. Look at [unit tests](../../tests/Unit/RoleCheckerTest.php) for examples
3. Review [controller examples](../../app/Http/Controllers/) for real-world usage
4. Check middleware in [app/Http/Middleware/](../../app/Http/Middleware/)

Happy coding! 🚀
