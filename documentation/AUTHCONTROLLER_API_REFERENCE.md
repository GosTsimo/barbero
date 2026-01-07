# AuthController - API Reference (OpenAPI 3.0)

## Authentication Endpoints

### POST /api/auth/register

Crée un nouveau compte utilisateur.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** None

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| name | string | ✓ | min:2, max:255 | Full name |
| email | string | ✓ | email, unique | Email address |
| phone | string | | e164 format | Phone number |
| password | string | ✓ | min:8, confirmed | Password |
| password_confirmation | string | ✓ | - | Password confirmation |
| role | string | ✓ | in:client,barber,salon_owner | Initial role (NOT admin) |
| language | string | | in:en,fr,es,de | Language (default: en) |
| device_token | string | | - | Expo push token (optional) |
| device_type | string | | - | Device type (default: mobile) |
| referral_code | string | | - | Referral code (optional) |

#### Success Response

**Status Code:** `201 Created`

```json
{
  "success": true,
  "message": "Inscription réussie",
  "data": {
    "user": {
      "id_user": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "phone": "+33612345678",
      "primary_role": "client",
      "active_roles": "[\"client\"]",
      "is_active": true,
      "language": "fr",
      "created_at": "2026-01-01T10:00:00Z"
    },
    "token": "1|wmlk5EF8eCGdNzc3VqVw5x7d0GJgJ1U7H9Jx2K3m",
    "role": "client"
  }
}
```

#### Error Responses

**400 - Validation Error**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password must be at least 8 characters."]
  }
}
```

**400 - Admin Self-Assignment (Blocked)**
```json
{
  "success": false,
  "message": "Erreur lors de l'inscription",
  "error": "Role admin cannot be self-assigned"
}
```

**500 - Server Error**
```json
{
  "success": false,
  "message": "Erreur lors de l'inscription",
  "error": "Exception message"
}
```

#### Notes

- Admin role is blocked at multiple levels (FormRequest + Controller)
- Passwords are hashed using bcrypt
- Active_roles is initialized as JSON array: `["client"]`
- Device registration is optional
- Referral code triggers loyalty points (50 for new user, 25 for referrer)

---

### POST /api/auth/login

Authentifie un utilisateur et génère un JWT token.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** None

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| email_or_phone | string | ✓ | - | Email OR phone number |
| password | string | ✓ | - | Password |
| device_token | string | | - | Expo push token (optional) |
| device_type | string | | - | Device type (default: mobile) |

#### Success Response

**Status Code:** `200 OK`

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
    "token": "1|wmlk5EF8eCGdNzc3VqVw5x7d0GJgJ1U7H9Jx2K3m",
    "role": "client"
  }
}
```

#### Error Responses

**401 - Invalid Credentials**
```json
{
  "success": false,
  "message": "Identifiants invalides"
}
```

**403 - Account Inactive**
```json
{
  "success": false,
  "message": "Compte désactivé"
}
```

**500 - Server Error**
```json
{
  "success": false,
  "message": "Erreur lors de la connexion",
  "error": "Exception message"
}
```

#### Notes

- Email and phone are checked (OR logic)
- Device tokens are managed intelligently (no duplicates, multiple devices supported)
- last_login timestamp is updated
- All logins are logged (ActivityLog + SystemLog)

---

### GET /api/auth/me

Récupère le profil de l'utilisateur authentifié.

#### Request

**Method:** `GET`  
**Authentication:** ✓ Bearer Token (Sanctum)

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "data": {
    "id_user": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "+33612345678",
    "primary_role": "client",
    "active_roles": "[\"client\", \"barber\"]",
    "is_active": true,
    "is_deleted": false,
    "language": "fr",
    "last_login": "2026-01-01T12:00:00Z",
    "created_at": "2026-01-01T10:00:00Z",
    "updated_at": "2026-01-01T11:00:00Z"
  }
}
```

#### Error Response

**401 - Unauthenticated**
```json
{
  "success": false,
  "message": "Non authentifié"
}
```

---

### POST /api/auth/logout

Déconnecte l'utilisateur en invalidant son token JWT.

#### Request

**Method:** `POST`  
**Authentication:** ✓ Bearer Token (Sanctum)

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

#### Notes

- All tokens for the user are deleted
- User must re-login to get new token

---

### POST /api/auth/refresh

Génère un nouveau JWT token après invalidation de l'ancien.

#### Request

**Method:** `POST`  
**Authentication:** ✓ Bearer Token (Sanctum)

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "message": "Token rafraîchi",
  "data": {
    "token": "1|newTokenHere"
  }
}
```

#### Notes

- Old token is invalidated
- New token must be used immediately

---

### POST /api/auth/add-barber-role

Ajoute le rôle de barbier à un utilisateur existant.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** ✓ Bearer Token (Sanctum)

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| specialties | string | ✓ | min:3 | Barber specialties |
| bio | string | | max:500 | Bio/description |
| years_experience | integer | ✓ | min:0 | Years of experience |
| hourly_rate | decimal | ✓ | min:0 | Hourly rate |
| is_available | boolean | | - | Availability status |

#### Success Response

**Status Code:** `201 Created`

```json
{
  "success": true,
  "message": "Rôle de barbier ajouté avec succès",
  "data": {
    "user": {
      "id_user": 1,
      "name": "John Doe",
      "primary_role": "client",
      "active_roles": "[\"client\", \"barber\"]"
    },
    "barber": {
      "id_barber": 1,
      "id_user": 1,
      "specialties": "Coupe, Barbe",
      "bio": "Expert en barbering traditionnel",
      "years_experience": 5,
      "hourly_rate": 50.00,
      "is_available": true,
      "created_at": "2026-01-01T12:00:00Z"
    },
    "primary_role": "barber"
  }
}
```

#### Error Responses

**400 - Already Has Barber Role**
```json
{
  "success": false,
  "message": "Cet utilisateur a déjà un profil de barbier"
}
```

**500 - Server Error**
```json
{
  "success": false,
  "message": "Erreur lors de l'ajout du rôle de barbier",
  "error": "Exception message"
}
```

#### Notes

- User must be authenticated
- Transaction is atomic (rollback on error)
- active_roles is updated with 'barber'
- Barber profile is created linked to User

---

### POST /api/auth/add-salon-owner-role

Ajoute le rôle de propriétaire de salon à un utilisateur existant.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** ✓ Bearer Token (Sanctum)

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| business_registration | string | ✓ | unique | SIRET or registration number |
| legal_name | string | ✓ | min:2 | Legal business name |
| phone | string | ✓ | e164 | Business phone |
| verified | boolean | | - | Verification status |

#### Success Response

**Status Code:** `201 Created`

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
      "legal_name": "Salon Name LLC",
      "phone": "+33612345678",
      "verified": false,
      "created_at": "2026-01-01T12:00:00Z"
    },
    "primary_role": "salon_owner"
  }
}
```

#### Error Responses

**400 - Already Has Owner Role**
```json
{
  "success": false,
  "message": "Cet utilisateur a déjà un profil de propriétaire de salon"
}
```

**500 - Server Error**
```json
{
  "success": false,
  "message": "Erreur lors de l'ajout du rôle de propriétaire de salon",
  "error": "Exception message"
}
```

#### Notes

- Salon is NOT created automatically (create separately via SalonController)
- Transaction is atomic
- Verified defaults to false (admin approval needed)

---

## Password Reset Endpoints

### POST /api/auth/send-password-reset-link

**Étape 1/3** - Envoie un lien de réinitialisation par email.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** None

#### Parameters

| Name | Type | Required | Description |
|---|---|---|---|
| email | string | ✓ | User email |

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "message": "Lien de réinitialisation envoyé",
  "data": {
    "expires_in": 30
  }
}
```

#### Error Response

**400 - Email Not Found**
```json
{
  "success": false,
  "message": "Email non trouvé"
}
```

#### Notes

- Email is sent with reset code
- Code expires in 30 minutes (configurable)
- IP address and user agent are logged

---

### POST /api/auth/verify-reset-code

**Étape 2/3** - Vérifie le code de réinitialisation.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** None

#### Parameters

| Name | Type | Required | Description |
|---|---|---|---|
| email | string | ✓ | User email |
| code | string | ✓ | Reset code (6 digits) |

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "message": "Code valide",
  "data": {
    "verified": true
  }
}
```

#### Error Response

**400 - Invalid or Expired Code**
```json
{
  "success": false,
  "message": "Code invalide ou expiré"
}
```

---

### POST /api/auth/confirm-password-reset

**Étape 3/3** - Confirme la réinitialisation du mot de passe.

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** None

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| email | string | ✓ | - | User email |
| code | string | ✓ | - | Reset code |
| password | string | ✓ | min:8, confirmed | New password |
| password_confirmation | string | ✓ | - | Password confirmation |

#### Success Response

**Status Code:** `200 OK`

```json
{
  "success": true,
  "message": "Mot de passe réinitialisé avec succès"
}
```

#### Error Response

**400 - Invalid Code**
```json
{
  "success": false,
  "message": "Code invalide ou expiré"
}
```

#### Notes

- Code is invalidated after use
- All previous tokens are revoked (user must re-login)
- New password must be at least 8 characters

---

## Admin Endpoints

### POST /api/auth/create-admin

Crée un nouveau compte administrateur (admin only).

#### Request

**Method:** `POST`  
**Content-Type:** `application/json`  
**Authentication:** ✓ Bearer Token (Sanctum) + AdminMiddleware

#### Parameters

| Name | Type | Required | Rules | Description |
|---|---|---|---|---|
| name | string | ✓ | min:2, max:255 | Admin name |
| email | string | ✓ | email, unique | Admin email |
| password | string | ✓ | min:8, confirmed | Password |
| password_confirmation | string | ✓ | - | Password confirmation |
| language | string | | in:en,fr,es | Language (default: en) |

#### Success Response

**Status Code:** `201 Created`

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

#### Error Responses

**401 - Unauthenticated**
```json
{
  "success": false,
  "message": "Non authentifié"
}
```

**403 - Not Admin**
```json
{
  "success": false,
  "message": "Unauthorized"
}
```

**422 - Validation Error**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

**500 - Server Error**
```json
{
  "success": false,
  "message": "Erreur lors de la création du compte administrateur",
  "error_code": "CREATE_ADMIN_ERROR",
  "error": "Exception message"
}
```

#### Notes

- Requires AdminMiddleware
- Transaction is atomic
- Admin creating is logged (who created whom)

---

## Route Configuration

```php
// routes/api.php

// Public routes (no auth required)
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/send-password-reset-link', [AuthController::class, 'sendPasswordResetLink']);
Route::post('/auth/verify-reset-code', [AuthController::class, 'verifyResetCode']);
Route::post('/auth/confirm-password-reset', [AuthController::class, 'confirmPasswordReset']);

// Protected routes (auth required)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::post('/auth/add-barber-role', [AuthController::class, 'addBarberRole']);
    Route::post('/auth/add-salon-owner-role', [AuthController::class, 'addSalonOwnerRole']);
    
    // Admin only
    Route::middleware('admin')->group(function () {
        Route::post('/auth/create-admin', [AuthController::class, 'createAdmin']);
    });
});
```

---

## Status Codes Summary

| Code | Meaning | When |
|---|---|---|
| 200 | OK | Successful GET, POST (no creation) |
| 201 | Created | Successful POST with resource creation |
| 400 | Bad Request | Validation error, business logic error |
| 401 | Unauthorized | Invalid credentials or token |
| 403 | Forbidden | Account inactive, no permission |
| 422 | Unprocessable Entity | Validation error (FormRequest) |
| 500 | Server Error | Exception during processing |

---

## Authentication Header

All protected endpoints require:

```
Authorization: Bearer <token>
```

**Example:**
```bash
curl -H "Authorization: Bearer 1|wmlk5EF8eCGdNzc3VqVw5x7d0GJgJ1U7H9Jx2K3m" \
  http://localhost:8000/api/auth/me
```

---

## Rate Limiting

Consider implementing rate limiting for:
- `POST /api/auth/register` - 5 requests per minute per IP
- `POST /api/auth/login` - 10 requests per minute per email
- `POST /api/auth/send-password-reset-link` - 3 requests per minute per email

Example middleware:
```php
Route::post('/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');
```

---

## Form Requests (Validation)

### RegisterRequest

```php
public function rules()
{
    return [
        'name' => 'required|string|min:2|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:client,barber,salon_owner|not_in:admin',
        'language' => 'nullable|in:en,fr,es,de',
        'device_token' => 'nullable|string',
        'device_type' => 'nullable|string',
        'referral_code' => 'nullable|string',
    ];
}
```

### LoginRequest

```php
public function rules()
{
    return [
        'email_or_phone' => 'required|string',
        'password' => 'required|string',
        'device_token' => 'nullable|string',
        'device_type' => 'nullable|string',
    ];
}
```

### CreateAdminRequest

```php
public function rules()
{
    return [
        'name' => 'required|string|min:2|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'language' => 'nullable|in:en,fr,es',
    ];
}
```

---

## Events & Logging

All operations are logged in:
- `activity_logs` table - User-friendly actions
- `system_logs` table - Technical system events

