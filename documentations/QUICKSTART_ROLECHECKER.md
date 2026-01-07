# RoleChecker Quickstart - 5 Minutes

## Installation ✅

RoleChecker is already installed! It's located at:
```
app/Utils/RoleChecker.php
```

---

## Import (Always Do This)

```php
use App\Utils\RoleChecker;
```

---

## 3 Essential Methods

### 1. Check Single Role
```php
if (RoleChecker::hasRole($user, 'admin')) {
    // User is admin
}
```

### 2. Check Multiple Roles
```php
// User has admin OR salon_owner
if (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
    // Proceed
}

// User has admin AND barber (very rare)
if (RoleChecker::hasAllRoles($user, ['admin', 'barber'])) {
    // Proceed
}
```

### 3. Manage Roles
```php
// Add role
RoleChecker::addRole($user, 'admin');

// Remove role (except primary)
RoleChecker::removeRole($user, 'admin');

// Get all roles
$roles = RoleChecker::getActiveRoles($user);
// Returns: ['client', 'admin']
```

---

## Protect a Route (Middleware)

```php
// routes/api.php
Route::post('/admin/action', [AdminController::class, 'action'])
    ->middleware(['auth:sanctum', 'admin']);
```

That's it! The middleware already uses RoleChecker.

---

## Authorization in Controller

```php
<?php
namespace App\Http\Controllers;

use App\Utils\RoleChecker;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function action(Request $request)
    {
        $user = Auth::user();
        
        // Check authorization
        if (!RoleChecker::hasRole($user, 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        // Your code here
    }
}
```

---

## Test It

```php
<?php
namespace Tests\Feature;

use App\Models\User;
use App\Utils\RoleChecker;

class AdminTest extends TestCase
{
    public function test_admin_can_access_endpoint()
    {
        $user = User::factory()->create(['primary_role' => 'admin']);
        
        $response = $this->actingAs($user)
            ->postJson('/api/admin/action', []);
        
        $response->assertStatus(200);
    }
    
    public function test_client_cannot_access_endpoint()
    {
        $user = User::factory()->create(['primary_role' => 'client']);
        
        $response = $this->actingAs($user)
            ->postJson('/api/admin/action', []);
        
        $response->assertStatus(403);
    }
    
    public function test_client_with_admin_role_can_access()
    {
        $user = User::factory()->create(['primary_role' => 'client']);
        RoleChecker::addRole($user, 'admin');
        
        $response = $this->actingAs($user)
            ->postJson('/api/admin/action', []);
        
        $response->assertStatus(200);
    }
}
```

---

## Real Example: Service Category Controller

```php
<?php
namespace App\Http\Controllers;

use App\Utils\RoleChecker;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Auth;

class ServiceCategoryController extends Controller
{
    // List (public)
    public function index()
    {
        return ServiceCategory::all();
    }
    
    // Create (admin only)
    public function store(Request $request)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        return ServiceCategory::create($request->validated());
    }
    
    // Update (admin only)
    public function update(Request $request, ServiceCategory $category)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        $category->update($request->validated());
        return $category;
    }
    
    // Delete (admin only)
    public function destroy(ServiceCategory $category)
    {
        if (!RoleChecker::hasRole(Auth::user(), 'admin')) {
            return response()->json(['error' => 'ADMIN_ONLY'], 403);
        }
        
        $category->delete();
        return ['message' => 'Deleted'];
    }
}
```

---

## Key Concepts

### Primary Role (Never Changes)
```php
$user->primary_role;  // 'client' (set at registration)
```

### Active Roles (Can Change)
```php
$user->active_roles;  // '["client", "admin"]' (JSON)
```

### User Progression
```
Registration:  primary='client'  active=['client']
Add Barber:    primary='client'  active=['client', 'barber']
Add Owner:     primary='client'  active=['client', 'barber', 'owner']
Add Admin:     primary='client'  active=['client', 'barber', 'owner', 'admin']
```

### RoleChecker Checks Both
```php
// ✅ Checks both primary_role and active_roles
RoleChecker::hasRole($user, 'admin');

// ❌ Only checks primary_role (wrong!)
$user->primary_role === 'admin';
```

---

## Common Patterns

### Pattern 1: Admin-Only Endpoint
```php
if (!RoleChecker::hasRole($user, 'admin')) {
    return 403;
}
```

### Pattern 2: Owner-Only Operation
```php
if (!RoleChecker::hasRole($user, 'salon_owner')) {
    return 403;
}
```

### Pattern 3: Multiple Roles (OR)
```php
if (!RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
    return 403;
}
```

### Pattern 4: Conditional Features
```php
$profile = ['id' => $user->id, 'name' => $user->name];

if (RoleChecker::hasRole($user, 'barber')) {
    $profile['barber'] = $user->barber;
}

if (RoleChecker::hasRole($user, 'admin')) {
    $profile['permissions'] = ['create_user', 'delete_user'];
}

return $profile;
```

### Pattern 5: Role Assignment
```php
if (RoleChecker::hasRole($user, 'admin')) {
    // Already admin
    return 400;
}

RoleChecker::addRole($user, 'admin');
return ['message' => 'User promoted to admin'];
```

---

## API Endpoints Summary

### Admin Endpoints
```
POST   /api/salons/{id}/activate           (Activate salon)
POST   /api/service-categories             (Create category)
PUT    /api/service-categories/{id}        (Update category)
DELETE /api/service-categories/{id}        (Delete category)
POST   /api/auth/create-admin              (Create admin)
```

### Salon Owner Endpoints
```
POST   /api/salons                         (Create salon)
PUT    /api/salons/{id}                    (Update salon)
DELETE /api/salons/{id}                    (Delete salon)
POST   /api/salons/{id}/services           (Create service)
PUT    /api/services/{id}                  (Update service)
DELETE /api/services/{id}                  (Delete service)
```

### Public Endpoints
```
GET    /api/salons                         (List salons)
GET    /api/salons/{id}                    (Get salon)
GET    /api/services/{id}                  (Get service)
GET    /api/service-categories             (List categories)
GET    /api/service-categories/{id}        (Get category)
POST   /auth/register                      (Register)
POST   /auth/login                         (Login)
```

### Authenticated Endpoints
```
POST   /auth/logout                        (Logout)
POST   /auth/add-barber-role               (Become barber)
POST   /auth/add-salon-owner-role          (Become salon owner)
```

---

## Debugging Tips

### Check User Roles
```php
$user = User::find(1);
dd($user->primary_role);                    // 'client'
dd($user->active_roles);                    // '["client", "admin"]'
dd(RoleChecker::getActiveRoles($user));    // ['client', 'admin']
```

### Test Role Check
```php
$user = User::find(1);
dd(RoleChecker::hasRole($user, 'admin'));  // true or false
```

### Check Middleware is Applied
```php
// routes/api.php
Route::post('/admin/action', ...)
    ->middleware(['auth:sanctum', 'admin'])  // ✅ Good
    ->middleware('auth:sanctum');             // ❌ Bad - missing 'admin'
```

---

## Most Important Rules

### ✅ DO
1. Always import RoleChecker
   ```php
   use App\Utils\RoleChecker;
   ```

2. Use RoleChecker for authorization
   ```php
   if (!RoleChecker::hasRole($user, 'admin')) {
       return 403;
   }
   ```

3. Apply middleware to routes
   ```php
   ->middleware(['auth:sanctum', 'admin'])
   ```

### ❌ DON'T
1. Don't check primary_role directly
   ```php
   // ❌ WRONG
   if ($user->primary_role !== 'admin') { return 403; }
   ```

2. Don't skip middleware
   ```php
   // ❌ WRONG - No middleware
   Route::post('/admin/action', [Controller::class, 'action']);
   ```

3. Don't trust client role input
   ```php
   // ❌ WRONG
   $role = $request->input('role');
   ```

---

## Need More?

- **Full Details:** [Role Management System](ROLE_MANAGEMENT_SYSTEM.md)
- **Security Info:** [Security Multi-Role Authorization](SECURITY_MULTI_ROLE_AUTHORIZATION.md)
- **Code Examples:** [Developer Guide](DEVELOPER_GUIDE_ROLECHECKER.md)
- **All Docs:** [Documentation Index](INDEX.md)

---

## Run Tests

```bash
# Run RoleChecker tests
./vendor/bin/phpunit tests/Unit/RoleCheckerTest.php

# Run with coverage
./vendor/bin/phpunit tests/Unit/RoleCheckerTest.php --coverage-html
```

---

## That's It! 🎉

You now know RoleChecker. Start using it in your code!

**Questions?** Check the full documentation or look at existing controllers for examples.

Happy coding! 🚀
