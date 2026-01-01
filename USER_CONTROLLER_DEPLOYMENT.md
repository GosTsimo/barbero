# UserController Deployment Guide

## Overview

This guide provides step-by-step instructions to deploy and test the UserController for user profile management in the Barbero API.

---

## Prerequisites

Before deploying the UserController, ensure you have:

1. ✅ Laravel 11 installed and configured
2. ✅ Sanctum authentication configured
3. ✅ Rate limiting system in place (RateLimiterServiceProvider)
4. ✅ Database migrations applied
5. ✅ All required models (User, SalonOwner, Client, Barber, Salon)
6. ✅ Authentication working (tokens generated)

---

## Files Created/Modified

### New Files Created

#### 1. **UserController.php**
- **Location:** `app/Http/Controllers/UserController.php`
- **Purpose:** Handle all user profile management endpoints
- **Size:** ~350 lines of code
- **Methods:** 9 public methods + 7 helper methods
- **Dependencies:** User model, UpdateProfileRequest

#### 2. **UpdateProfileRequest.php**
- **Location:** `app/Http/Requests/UpdateProfileRequest.php`
- **Purpose:** Validate user profile update requests
- **Size:** ~70 lines of code
- **Validation Rules:** 10 fields with custom error messages

#### 3. **USER_CONTROLLER_API.md**
- **Location:** Root directory
- **Purpose:** Complete API documentation
- **Size:** 800+ lines
- **Content:** Endpoint documentation, examples, testing guide

#### 4. **USER_CONTROLLER_POSTMAN.json**
- **Location:** Root directory
- **Purpose:** Postman collection for API testing
- **Size:** 400+ lines
- **Requests:** 9 requests covering all endpoints

### Modified Files

#### 1. **routes/api.php**
- **Change:** Added user routes group with 6 endpoints
- **Middleware:** auth:sanctum, throttle:protected
- **Impact:** New routes available: /api/user/*

---

## Step-by-Step Deployment

### Step 1: Verify File Creation

Check that all files were created successfully:

```bash
# Check UserController
ls -la app/Http/Controllers/UserController.php

# Check UpdateProfileRequest
ls -la app/Http/Requests/UpdateProfileRequest.php

# Check documentation
ls -la USER_CONTROLLER_API.md
ls -la USER_CONTROLLER_POSTMAN.json
```

### Step 2: Verify Dependencies

Ensure all dependencies are available:

```bash
# Check User model exists
ls -la app/Models/User.php

# Check SalonOwner model
ls -la app/Models/SalonOwner.php

# Check Client model
ls -la app/Models/Client.php

# Check Barber model
ls -la app/Models/Barber.php

# Check Salon model
ls -la app/Models/Salon.php
```

### Step 3: Clear Laravel Cache

Clear any cached configurations:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:cache --force
```

### Step 4: Verify Routes

List all API routes to confirm new routes are registered:

```bash
php artisan route:list --path=api
```

**Expected Output Should Include:**
```
GET|HEAD   api/user/me .......................... GET User Profile
GET|HEAD   api/users ............................. List All Users
GET|HEAD   api/users/{id} ........................ Get Specific User
PUT|PATCH  api/user/profile ..................... Update User Profile
GET|HEAD   api/user/roles ....................... Get User with Roles
GET|HEAD   api/user/salons ...................... Get User Salons
GET|HEAD   api/user/staff ....................... Get User Staff
GET|HEAD   api/user/loyalty-points ............. Get User Loyalty Points
```

### Step 5: Verify Sanctum Authentication

Ensure Sanctum is properly configured:

```bash
# Check config/sanctum.php exists
ls -la config/sanctum.php

# Test authentication token
php artisan tinker
```

In Tinker, test token generation:
```php
>>> $user = \App\Models\User::first();
>>> $token = $user->createToken('test-token')->plainTextToken;
>>> echo $token;
```

### Step 6: Test Database Relationships

Verify that all model relationships are properly configured:

```php
php artisan tinker

# Test User model relationships
>>> $user = \App\Models\User::with(['salon_owner', 'client', 'barber'])->first();
>>> $user->id_user;
>>> $user->email;

# Test SalonOwner relationship
>>> $user->salon_owner;
>>> $user->salon_owner->salons;

# Test Client relationship
>>> $user->client;
>>> $user->client->loyalty_points;
```

---

## Testing the UserController

### Test 1: Get Current User Profile

```bash
# Get authenticated user's profile
curl -X GET http://localhost:8000/api/user/me \
  -H "Authorization: Bearer {your_token}" \
  -H "Accept: application/json"
```

**Expected Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "first_name": "Jean",
      "last_name": "Dupont",
      "email": "jean@example.com",
      "phone": "+212612345678",
      "avatar": "https://example.com/avatar.jpg",
      "primary_role": "client",
      "is_active": true,
      "language": "fr",
      "created_at": "2024-01-01T10:00:00Z",
      "updated_at": "2024-01-15T14:30:00Z",
      "last_login": "2024-01-20T09:45:00Z"
    }
  }
}
```

### Test 2: List All Users

```bash
curl -X GET "http://localhost:8000/api/users?per_page=5" \
  -H "Authorization: Bearer {your_token}" \
  -H "Accept: application/json"
```

**Expected Response (200 OK):**
```json
{
  "success": true,
  "message": "Utilisateurs récupérés",
  "data": {
    "users": [...],
    "pagination": {
      "total": 45,
      "per_page": 5,
      "current_page": 1,
      "last_page": 9,
      "from": 1,
      "to": 5
    }
  }
}
```

### Test 3: Update User Profile

```bash
curl -X PUT http://localhost:8000/api/user/profile \
  -H "Authorization: Bearer {your_token}" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "first_name": "Jean",
    "last_name": "Martin",
    "phone_number": "+212612345690",
    "language": "fr"
  }'
```

**Expected Response (200 OK):**
```json
{
  "success": true,
  "message": "Profil mis à jour avec succès",
  "data": {
    "user": {
      "id": 1,
      "first_name": "Jean",
      "last_name": "Martin",
      "email": "jean@example.com",
      "phone": "+212612345690",
      "avatar": "https://example.com/avatar.jpg",
      "primary_role": "client",
      "is_active": true,
      "language": "fr",
      "created_at": "2024-01-01T10:00:00Z",
      "updated_at": "2024-01-20T15:30:00Z",
      "last_login": "2024-01-20T09:45:00Z"
    }
  }
}
```

### Test 4: Get User Salons (Salon Owner Only)

```bash
curl -X GET http://localhost:8000/api/user/salons \
  -H "Authorization: Bearer {salon_owner_token}" \
  -H "Accept: application/json"
```

**Expected Response (200 OK - Salon Owner):**
```json
{
  "success": true,
  "message": "Salons récupérés",
  "data": {
    "salons": [
      {
        "id": 5,
        "name": "Salon Prestige",
        "status": "ACTIVE",
        "is_active": true,
        "created_at": "2024-01-10T10:00:00Z"
      }
    ],
    "total": 1
  }
}
```

**Expected Response (403 Forbidden - Not Salon Owner):**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas propriétaire de salon",
  "error_code": "NOT_SALON_OWNER"
}
```

### Test 5: Get User Loyalty Points (Client Only)

```bash
curl -X GET http://localhost:8000/api/user/loyalty-points \
  -H "Authorization: Bearer {client_token}" \
  -H "Accept: application/json"
```

**Expected Response (200 OK - Client):**
```json
{
  "success": true,
  "data": {
    "user_id": 1,
    "loyalty_points": 250,
    "tier": "Silver"
  }
}
```

**Expected Response (403 Forbidden - Not Client):**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas client",
  "error_code": "NOT_CLIENT"
}
```

### Test 6: Search Users

```bash
curl -X GET "http://localhost:8000/api/users?search=jean&role=BARBER&sort_by=name&sort_order=asc" \
  -H "Authorization: Bearer {your_token}" \
  -H "Accept: application/json"
```

---

## Error Handling Testing

### Test Authentication Error

```bash
# Request without token
curl -X GET http://localhost:8000/api/user/me \
  -H "Accept: application/json"
```

**Expected Response (401 Unauthorized):**
```json
{
  "message": "Unauthenticated."
}
```

### Test Validation Error

```bash
# Update with invalid email
curl -X PUT http://localhost:8000/api/user/profile \
  -H "Authorization: Bearer {your_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "invalid-email"
  }'
```

**Expected Response (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "The email must be a valid email address.",
  "errors": {
    "email": ["L'email doit être une adresse email valide"]
  }
}
```

### Test Rate Limiting

Make 100+ requests within a minute to trigger rate limiting:

```bash
# Make multiple requests
for i in {1..105}; do
  curl -X GET http://localhost:8000/api/user/me \
    -H "Authorization: Bearer {your_token}"
done
```

**Expected Response (429 Too Many Requests):**
```json
{
  "success": false,
  "message": "Trop de tentatives. Veuillez réessayer dans quelques instants.",
  "error_code": "RATE_LIMIT_EXCEEDED",
  "retry_after": 60
}
```

---

## Postman Testing

1. **Import Collection:**
   - Open Postman
   - Click "Import"
   - Select `USER_CONTROLLER_POSTMAN.json`

2. **Set Variables:**
   - Set `base_url` to your API URL
   - Set `token` to your authentication token

3. **Run Requests:**
   - Start with "Get Current User Profile"
   - Test each endpoint in order
   - Verify responses match expected format

---

## Verification Checklist

Run through this checklist to verify deployment:

- [ ] All files created without errors
- [ ] Routes listed in `php artisan route:list`
- [ ] Can authenticate and get token
- [ ] GET /api/user/me returns user data
- [ ] GET /api/users returns paginated list
- [ ] PUT /api/user/profile updates profile
- [ ] GET /api/user/roles includes role data
- [ ] GET /api/user/salons works for salon owners
- [ ] GET /api/user/staff works for salon owners
- [ ] GET /api/user/loyalty-points works for clients
- [ ] Rate limiting triggered after 100 requests
- [ ] Error responses match expected format
- [ ] Postman collection imports successfully
- [ ] All validation rules working

---

## Troubleshooting

### Issue: Routes not found (404)

**Solution:**
```bash
# Clear route cache
php artisan route:cache --force

# Verify routes
php artisan route:list --path=api/user
```

### Issue: Model relationships not loading

**Solution:**
```bash
# Verify models have relationships defined
php artisan tinker
>>> $user = \App\Models\User::first();
>>> $user->salon_owner()->exists();
>>> $user->client()->exists();
```

### Issue: Authentication token invalid

**Solution:**
```bash
# Generate new token
php artisan tinker
>>> $user = \App\Models\User::first();
>>> $token = $user->createToken('test')->plainTextToken;
>>> echo $token;
```

### Issue: Rate limiting not working

**Solution:**
```bash
# Check cache driver
php artisan tinker
>>> config('cache.default');

# Clear cache
php artisan cache:clear
```

### Issue: Validation errors not showing

**Solution:**
```bash
# Check FormRequest is imported in controller
grep -n "UpdateProfileRequest" app/Http/Controllers/UserController.php

# Verify validation rules
php artisan tinker
>>> (new \App\Http\Requests\UpdateProfileRequest())->rules();
```

---

## Performance Optimization

### 1. Database Indexing

Ensure these indexes exist for optimal performance:

```sql
-- Users table indexes
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_primary_role ON users(primary_role);
CREATE INDEX idx_users_is_active ON users(is_active);
CREATE INDEX idx_users_created_at ON users(created_at);

-- SalonOwner table indexes
CREATE INDEX idx_salon_owner_user_id ON salon_owners(user_id);

-- Client table indexes
CREATE INDEX idx_client_user_id ON clients(user_id);

-- Barber table indexes
CREATE INDEX idx_barber_user_id ON barbers(user_id);
CREATE INDEX idx_barber_salon_id ON barbers(id_salon);
```

### 2. Eager Loading

The controller uses eager loading to optimize queries:

```php
// Salons are eager loaded in formatUserData()
$user->salon_owner->salons()  // Uses relationship, not query

// Staff is eagerly loaded for all salons
->with('barbers:id_barber,id_user,id_salon,is_active')
```

### 3. Query Optimization

List endpoints use pagination to limit data:

```php
$perPage = $request->input('per_page', 15);  // Default 15
$users = $query->paginate($perPage);         // Automatic offset
```

---

## Security Considerations

1. **Authentication:**
   - All endpoints require Sanctum tokens
   - Tokens are validated before processing

2. **Authorization:**
   - Salon owner endpoints check ownership
   - Client endpoints check client status
   - Role-based access control in place

3. **Data Validation:**
   - All input validated by Form Requests
   - Email uniqueness enforced
   - Phone number format validated

4. **Rate Limiting:**
   - 100 requests per minute per user
   - Throttle middleware applied to all endpoints
   - Cache-based attempt tracking

5. **SQL Injection Prevention:**
   - All database queries use Eloquent ORM
   - Parameterized queries used throughout
   - No raw SQL in controller

---

## Monitoring & Logging

### Monitor Rate Limiting Status

```bash
# Check current rate limit status
php artisan rate-limit:status

# Watch rate limits in real-time
php artisan rate-limit:status --watch

# Clear rate limit cache
php artisan rate-limit:status --clear
```

### View Application Logs

```bash
# Tail log file
tail -f storage/logs/laravel.log

# Filter for errors
grep -i "error" storage/logs/laravel.log

# Filter for user controller
grep -i "UserController" storage/logs/laravel.log
```

---

## Deployment to Production

### 1. Environment Configuration

```bash
# .env file settings
APP_ENV=production
APP_DEBUG=false
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 2. Database Optimization

```bash
# Run migrations on production
php artisan migrate --force

# Seed data if needed
php artisan db:seed --force
```

### 3. Cache Clearing

```bash
# Clear all caches
php artisan optimize:clear

# Optimize for production
php artisan optimize
```

### 4. Security Configuration

```bash
# Generate fresh app key if needed
php artisan key:generate

# Set file permissions
chmod -R 775 storage bootstrap/cache

# Verify environment file
cat .env | grep APP_KEY
```

### 5. Monitoring Setup

```bash
# Enable query logging in production-safe manner
# Add to config/logging.php if needed

# Monitor with external service
# Configure New Relic, DataDog, etc.
```

---

## Rollback Procedure

If issues arise after deployment:

```bash
# Revert to previous version
git checkout HEAD~1

# Clear all caches
php artisan optimize:clear

# Restart services
supervisorctl restart all

# Verify routes are back
php artisan route:list --path=api/user
```

---

## Version Information

- **Laravel Version:** 11.x
- **PHP Version:** 8.1+
- **Sanctum Version:** ^3.0
- **Database:** MySQL/PostgreSQL
- **Cache Driver:** Redis/Database/File

---

## Support & Documentation

- **API Documentation:** [USER_CONTROLLER_API.md](USER_CONTROLLER_API.md)
- **Postman Collection:** [USER_CONTROLLER_POSTMAN.json](USER_CONTROLLER_POSTMAN.json)
- **Rate Limiting:** [RATE_LIMITING.md](RATE_LIMITING.md)
- **User Favorites:** [USER_FAVORITES_API.md](USER_FAVORITES_API.md)
