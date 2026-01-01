# User Controller Documentation

## Overview

The `UserController` is responsible for managing user profile information, including retrieving, updating, and managing user relationships with roles, salons, and staff members.

## Endpoints

### 1. Get Current User Profile

**Endpoint:** `GET /api/user/me`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Description:** Get the complete profile of the authenticated user with all relationships.

**Response:**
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

**Status Codes:**
- `200 OK` - Success
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 2. Get Specific User Profile

**Endpoint:** `GET /api/users/{id}`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Parameters:**
- `id` (path, required) - User ID

**Description:** Get the profile of a specific user.

**Response:**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 2,
      "first_name": "Marie",
      "last_name": "Martin",
      "email": "marie@example.com",
      "phone": "+212612345679",
      "avatar": "https://example.com/avatar2.jpg",
      "primary_role": "barber",
      "is_active": true,
      "language": "fr",
      "created_at": "2024-01-02T10:00:00Z",
      "updated_at": "2024-01-15T14:30:00Z",
      "last_login": "2024-01-20T10:45:00Z"
    }
  }
}
```

**Error Responses:**
```json
{
  "success": false,
  "message": "Utilisateur non trouvé",
  "error_code": "USER_NOT_FOUND"
}
```

**Status Codes:**
- `200 OK` - Success
- `404 Not Found` - User not found
- `401 Unauthorized` - No valid token

---

### 3. List All Users

**Endpoint:** `GET /api/users`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Query Parameters:**
- `search` (string, optional) - Search by name, email, or phone
- `role` (string, optional) - Filter by role: CLIENT, BARBER, SALON_OWNER, ADMIN
- `is_active` (boolean, optional) - Filter by active status
- `sort_by` (string, optional, default: created_at) - Sort field
- `sort_order` (string, optional, default: desc) - asc or desc
- `per_page` (integer, optional, default: 15) - Results per page

**Description:** Get paginated list of all users with filtering and sorting.

**Request Examples:**
```
GET /api/users?search=jean&role=BARBER&sort_by=name&sort_order=asc&per_page=20
GET /api/users?is_active=true&role=CLIENT
```

**Response:**
```json
{
  "success": true,
  "message": "Utilisateurs récupérés",
  "data": {
    "users": [
      {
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
    ],
    "pagination": {
      "total": 45,
      "per_page": 15,
      "current_page": 1,
      "last_page": 3,
      "from": 1,
      "to": 15
    }
  }
}
```

**Status Codes:**
- `200 OK` - Success
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 4. Update User Profile

**Endpoint:** `PUT /api/user/profile`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Request Body:**
```json
{
  "first_name": "Jean",
  "last_name": "Dupont",
  "email": "jean.dupont@example.com",
  "phone_number": "+212612345678",
  "language": "fr",
  "profile_picture_url": "https://example.com/avatar.jpg"
}
```

**Validation Rules:**
- `name` - optional, string, max 255
- `first_name` - optional, string, max 100
- `last_name` - optional, string, max 100
- `email` - optional, email, unique
- `phone_number` - optional, string, max 20
- `language` - optional, in: en, fr, ar
- `profile_picture_url` - optional, string, max 500, valid URL

**Response:**
```json
{
  "success": true,
  "message": "Profil mis à jour avec succès",
  "data": {
    "user": {
      "id": 1,
      "first_name": "Jean",
      "last_name": "Dupont",
      "email": "jean.dupont@example.com",
      "phone": "+212612345678",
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

**Error Responses:**
```json
{
  "success": false,
  "message": "The email has already been taken.",
  "errors": {
    "email": ["Cet email est déjà utilisé"]
  }
}
```

**Status Codes:**
- `200 OK` - Success
- `422 Unprocessable Entity` - Validation error
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 5. Get User with Roles

**Endpoint:** `GET /api/user/roles`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Description:** Get the authenticated user profile with detailed role and relationship information.

**Response:**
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
      "last_login": "2024-01-20T09:45:00Z",
      "roles": [
        {
          "id": 1,
          "name": "client"
        }
      ],
      "salons": [
        {
          "id": 5,
          "name": "Salon Prestige",
          "status": "ACTIVE",
          "is_active": true
        }
      ],
      "staff": [
        {
          "id": 10,
          "user_id": 2,
          "salon_id": 5,
          "is_active": true
        }
      ]
    },
    "roles": [
      {
        "id": 1,
        "name": "client"
      }
    ]
  }
}
```

**Status Codes:**
- `200 OK` - Success
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 6. Get User Salons

**Endpoint:** `GET /api/user/salons`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Description:** Get all salons owned by the authenticated user. Only available for salon owners.

**Response:**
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
      },
      {
        "id": 6,
        "name": "Salon Moderne",
        "status": "ACTIVE",
        "is_active": true,
        "created_at": "2024-01-12T14:00:00Z"
      }
    ],
    "total": 2
  }
}
```

**Error Responses:**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas propriétaire de salon",
  "error_code": "NOT_SALON_OWNER"
}
```

**Status Codes:**
- `200 OK` - Success
- `403 Forbidden` - User is not a salon owner
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 7. Get User Staff/Barbers

**Endpoint:** `GET /api/user/staff`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Description:** Get all barbers/staff managed by the authenticated user across all their salons.

**Response:**
```json
{
  "success": true,
  "message": "Équipe récupérée",
  "data": {
    "staff": [
      {
        "id": 10,
        "user_id": 2,
        "user_name": "Marie Martin",
        "user_email": "marie@example.com",
        "salon_id": 5,
        "salon_name": "Salon Prestige",
        "is_active": true,
        "user": {
          "id": 2,
          "name": "Marie Martin",
          "email": "marie@example.com",
          "phone": "+212612345679"
        }
      },
      {
        "id": 11,
        "user_id": 3,
        "user_name": "Pierre Leblanc",
        "user_email": "pierre@example.com",
        "salon_id": 6,
        "salon_name": "Salon Moderne",
        "is_active": true,
        "user": {
          "id": 3,
          "name": "Pierre Leblanc",
          "email": "pierre@example.com",
          "phone": "+212612345680"
        }
      }
    ],
    "total": 2
  }
}
```

**Error Responses:**
```json
{
  "success": false,
  "message": "Utilisateur n'a pas de salons",
  "error_code": "NO_SALONS"
}
```

**Status Codes:**
- `200 OK` - Success
- `403 Forbidden` - User has no salons
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 8. Get User Loyalty Points

**Endpoint:** `GET /api/user/loyalty-points`

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Description:** Get loyalty points information for the authenticated user. Only available for clients.

**Response:**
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

**Loyalty Tiers:**
- Standard: 0-99 points
- Bronze: 100-499 points
- Silver: 500-999 points
- Gold: 1000+ points

**Error Responses:**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas client",
  "error_code": "NOT_CLIENT"
}
```

**Status Codes:**
- `200 OK` - Success
- `403 Forbidden` - User is not a client
- `401 Unauthorized` - No valid token
- `429 Too Many Requests` - Rate limit exceeded

---

### 9. Toggle User Active Status

**Endpoint:** `PUT /api/users/{id}/toggle-active` (Future Enhancement)

**Authentication:** Required (Sanctum)

**Rate Limit:** 100 requests per minute

**Parameters:**
- `id` (path, required) - User ID to toggle

**Description:** Toggle the active status of a user. Admin only.

**Response:**
```json
{
  "success": true,
  "message": "Statut utilisateur modifié",
  "data": {
    "user_id": 1,
    "is_active": false
  }
}
```

**Status Codes:**
- `200 OK` - Success
- `404 Not Found` - User not found
- `401 Unauthorized` - No valid token
- `403 Forbidden` - Admin access required

---

## Authentication

All endpoints require Sanctum authentication. Include the token in the Authorization header:

```
Authorization: Bearer {token}
```

## Rate Limiting

All UserController endpoints are protected with the `throttle:protected` middleware, which allows:
- **100 requests per minute per user**

When rate limit is exceeded, the response will be:

```json
{
  "success": false,
  "message": "Trop de tentatives. Veuillez réessayer dans quelques instants.",
  "error_code": "RATE_LIMIT_EXCEEDED",
  "retry_after": 60
}
```

The `retry_after` header will indicate seconds to wait before retrying.

---

## Error Handling

All error responses follow a standard format:

```json
{
  "success": false,
  "message": "Description de l'erreur",
  "error_code": "ERROR_CODE",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

**Common Error Codes:**
- `USER_NOT_FOUND` - User doesn't exist
- `NOT_SALON_OWNER` - User is not a salon owner
- `NOT_CLIENT` - User is not a client
- `NO_SALONS` - User has no associated salons
- `RATE_LIMIT_EXCEEDED` - Too many requests
- `UNAUTHORIZED` - No valid authentication token
- `VALIDATION_ERROR` - Input validation failed

---

## Request/Response Examples

### Example 1: Update Profile with First/Last Name

**Request:**
```bash
curl -X PUT http://localhost/api/user/profile \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Jean",
    "last_name": "Dupont",
    "phone_number": "+212612345678",
    "language": "fr"
  }'
```

**Response:**
```json
{
  "success": true,
  "message": "Profil mis à jour avec succès",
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
      "updated_at": "2024-01-20T15:30:00Z",
      "last_login": "2024-01-20T09:45:00Z"
    }
  }
}
```

### Example 2: Search Users by Name

**Request:**
```bash
curl -X GET "http://localhost/api/users?search=jean&sort_by=name&sort_order=asc" \
  -H "Authorization: Bearer {token}"
```

**Response:**
```json
{
  "success": true,
  "message": "Utilisateurs récupérés",
  "data": {
    "users": [
      {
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
    ],
    "pagination": {
      "total": 1,
      "per_page": 15,
      "current_page": 1,
      "last_page": 1,
      "from": 1,
      "to": 1
    }
  }
}
```

### Example 3: Get User Salons (Salon Owner Only)

**Request:**
```bash
curl -X GET http://localhost/api/user/salons \
  -H "Authorization: Bearer {token}"
```

**Response (Success):**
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

**Response (Not Salon Owner):**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas propriétaire de salon",
  "error_code": "NOT_SALON_OWNER"
}
```

---

## Design Patterns Used

### 1. **Formatting Method Pattern**
The `formatUserData()` method centralizes user data formatting to ensure consistency across all endpoints.

### 2. **Conditional Data Loading**
Extended data (roles, salons, staff) is only loaded when requested via specific endpoints to optimize performance.

### 3. **Form Request Validation**
The `UpdateProfileRequest` class encapsulates validation logic and error messages.

### 4. **Query Optimization**
- Pagination for list endpoints
- Filtering and sorting capabilities
- Proper use of eager loading for relationships

### 5. **Error Handling**
Consistent error response format with specific error codes and messages in French.

---

## Testing the UserController

### Test 1: Get Current User
```bash
# Get the authenticated user's profile
curl -X GET http://localhost/api/user/me \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test 2: Update Profile
```bash
# Update current user's profile
curl -X PUT http://localhost/api/user/profile \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Jean",
    "last_name": "Martin",
    "email": "jean.martin@example.com",
    "phone_number": "+212612345690"
  }'
```

### Test 3: Get User Loyalty Points
```bash
# Get loyalty points (if user is a client)
curl -X GET http://localhost/api/user/loyalty-points \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test 4: List All Users
```bash
# List users with filtering
curl -X GET "http://localhost/api/users?role=BARBER&is_active=true" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test 5: Get User Salons
```bash
# Get user's salons (if salon owner)
curl -X GET http://localhost/api/user/salons \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test 6: Get User Staff
```bash
# Get staff managed by user (if salon owner)
curl -X GET http://localhost/api/user/staff \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Best Practices

1. **Always include authentication token** in requests
2. **Handle rate limiting** - Check `retry_after` header on 429 responses
3. **Use pagination** for list endpoints to improve performance
4. **Filter results** when possible to reduce data transfer
5. **Validate input** before sending requests
6. **Handle error codes** appropriately in your client application
7. **Cache user profile** data when appropriate to reduce requests

---

## Future Enhancements

1. **Avatar Upload:** Support for profile picture uploads
2. **Two-Factor Authentication:** Additional security layer
3. **Activity Logging:** Track user actions and login history
4. **Account Settings:** Additional user preferences
5. **Bulk User Operations:** Batch updates and deletions
6. **Export User Data:** GDPR compliance for data export
7. **Account Deletion:** Secure account removal with data retention options

---

## Migration & Database

**Related Models:**
- `User` - Main user model with id_user as primary key
- `SalonOwner` - Salon ownership relationship
- `Client` - Client profile with loyalty_points
- `Barber` - Barber/staff profile
- `Salon` - Salon information

**Key Database Fields:**
- `users.id_user` - Primary key
- `users.name` - Full name (combined first + last)
- `users.email` - Email address (unique)
- `users.phone_number` - Phone number
- `users.primary_role` - Primary user role
- `users.active_roles` - JSON array of all roles
- `users.profile_picture_url` - Avatar URL
- `users.language` - Preferred language (en, fr, ar)
- `users.is_active` - Active status (boolean)
- `users.password_hash` - Hashed password
- `users.last_login` - Last login timestamp

---

## Version History

- **v1.0.0** - Initial UserController implementation
  - 8 endpoints for user profile management
  - Form Request validation
  - Rate limiting integration
  - Multi-role support
  - Loyalty points integration
  - Staff management for salon owners
