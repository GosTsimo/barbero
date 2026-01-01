# UserController Integration & Usage Guide

## Table of Contents
1. [Quick Start](#quick-start)
2. [Authentication](#authentication)
3. [Endpoint Usage Examples](#endpoint-usage-examples)
4. [Error Handling](#error-handling)
5. [Integration with Frontend](#integration-with-frontend)
6. [Advanced Usage](#advanced-usage)

---

## Quick Start

### 1. Get Authentication Token

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "user@example.com",
    "password": "password123"
  }'

# Response will include token
```

**Response:**
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "token": "12|abcdef...",
    "user": {...}
  }
}
```

### 2. Use Token in Requests

```bash
# Set token in Authorization header
curl -X GET http://localhost:8000/api/user/me \
  -H "Authorization: Bearer 12|abcdef..." \
  -H "Accept: application/json"
```

---

## Authentication

### Sanctum Token Authentication

All UserController endpoints require a valid Sanctum authentication token.

### Token Generation

**Automatic (via Login):**
```bash
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}
```

**Manual (via Tinker):**
```php
php artisan tinker
>>> $user = \App\Models\User::first();
>>> $token = $user->createToken('app-token')->plainTextToken;
>>> echo $token;
```

### Token Usage

**In cURL:**
```bash
curl -H "Authorization: Bearer {token}"
```

**In Postman:**
```
Header: Authorization
Value: Bearer {token}
```

**In JavaScript/Fetch:**
```javascript
fetch('/api/user/me', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
})
```

**In Axios:**
```javascript
axios.get('/api/user/me', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
})
```

---

## Endpoint Usage Examples

### 1. Get Current User Profile

**Request:**
```bash
GET /api/user/me
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET http://localhost:8000/api/user/me \
  -H "Authorization: Bearer {token}"
```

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

### 2. Update User Profile

**Request:**
```bash
PUT /api/user/profile
Authorization: Bearer {token}
Content-Type: application/json

{
  "first_name": "Jean",
  "last_name": "Dupont",
  "email": "jean.dupont@example.com",
  "phone_number": "+212612345678",
  "language": "fr"
}
```

**cURL:**
```bash
curl -X PUT http://localhost:8000/api/user/profile \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Jean",
    "last_name": "Dupont",
    "phone_number": "+212612345678"
  }'
```

**JavaScript (Fetch):**
```javascript
const response = await fetch('/api/user/profile', {
  method: 'PUT',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    first_name: 'Jean',
    last_name: 'Dupont',
    phone_number: '+212612345678'
  })
});

const data = await response.json();
console.log(data);
```

**JavaScript (Axios):**
```javascript
const response = await axios.put('/api/user/profile', {
  first_name: 'Jean',
  last_name: 'Dupont',
  phone_number: '+212612345678'
}, {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});

console.log(response.data);
```

### 3. List All Users

**Request:**
```bash
GET /api/users?search=jean&role=BARBER&sort_by=name&sort_order=asc&per_page=20
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET "http://localhost:8000/api/users?search=jean&role=BARBER&per_page=20" \
  -H "Authorization: Bearer {token}"
```

**JavaScript:**
```javascript
const params = new URLSearchParams({
  search: 'jean',
  role: 'BARBER',
  sort_by: 'name',
  sort_order: 'asc',
  per_page: 20
});

const response = await fetch(`/api/users?${params}`, {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});

const data = await response.json();
console.log(data.data.users);
console.log(data.data.pagination);
```

### 4. Get User with Roles

**Request:**
```bash
GET /api/user/roles
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET http://localhost:8000/api/user/roles \
  -H "Authorization: Bearer {token}"
```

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

### 5. Get User Salons (Salon Owner Only)

**Request:**
```bash
GET /api/user/salons
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET http://localhost:8000/api/user/salons \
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

**Response (Error - Not Salon Owner):**
```json
{
  "success": false,
  "message": "Utilisateur n'est pas propriétaire de salon",
  "error_code": "NOT_SALON_OWNER"
}
```

### 6. Get User Staff/Barbers

**Request:**
```bash
GET /api/user/staff
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET http://localhost:8000/api/user/staff \
  -H "Authorization: Bearer {token}"
```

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
      }
    ],
    "total": 1
  }
}
```

### 7. Get User Loyalty Points

**Request:**
```bash
GET /api/user/loyalty-points
Authorization: Bearer {token}
Accept: application/json
```

**cURL:**
```bash
curl -X GET http://localhost:8000/api/user/loyalty-points \
  -H "Authorization: Bearer {token}"
```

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

---

## Error Handling

### Common Error Responses

#### 1. Unauthorized (401)

```json
{
  "message": "Unauthenticated."
}
```

**Solution:** Ensure token is included in Authorization header

```bash
curl -X GET http://localhost:8000/api/user/me \
  -H "Authorization: Bearer {valid_token}"
```

#### 2. Not Found (404)

```json
{
  "success": false,
  "message": "Utilisateur non trouvé",
  "error_code": "USER_NOT_FOUND"
}
```

**Solution:** Verify the user ID exists

#### 3. Validation Error (422)

```json
{
  "success": false,
  "message": "The email has already been taken.",
  "errors": {
    "email": ["Cet email est déjà utilisé"]
  }
}
```

**Solution:** Check validation rules and fix input data

#### 4. Forbidden (403)

```json
{
  "success": false,
  "message": "Utilisateur n'est pas propriétaire de salon",
  "error_code": "NOT_SALON_OWNER"
}
```

**Solution:** User doesn't have required role/permission

#### 5. Rate Limited (429)

```json
{
  "success": false,
  "message": "Trop de tentatives. Veuillez réessayer dans quelques instants.",
  "error_code": "RATE_LIMIT_EXCEEDED",
  "retry_after": 60
}
```

**Solution:** Wait for the `retry_after` seconds before making new request

### Error Handling in JavaScript

```javascript
async function getUserProfile(token) {
  try {
    const response = await fetch('/api/user/me', {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    });

    if (!response.ok) {
      const error = await response.json();
      
      switch (response.status) {
        case 401:
          console.error('Not authenticated');
          // Redirect to login
          break;
        case 404:
          console.error('User not found');
          break;
        case 422:
          console.error('Validation errors:', error.errors);
          break;
        case 429:
          console.error('Rate limited, retry after:', error.retry_after);
          break;
        default:
          console.error('Error:', error.message);
      }
      return null;
    }

    return await response.json();
  } catch (error) {
    console.error('Network error:', error);
    return null;
  }
}
```

---

## Integration with Frontend

### Vue.js Example

```javascript
// services/userService.js
export const userService = {
  async getProfile(token) {
    const response = await fetch('/api/user/me', {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    });
    
    if (!response.ok) throw new Error('Failed to get profile');
    return response.json();
  },

  async updateProfile(token, data) {
    const response = await fetch('/api/user/profile', {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    if (!response.ok) throw new Error('Failed to update profile');
    return response.json();
  },

  async getUsers(token, query = {}) {
    const params = new URLSearchParams(query);
    const response = await fetch(`/api/users?${params}`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    });
    
    if (!response.ok) throw new Error('Failed to get users');
    return response.json();
  }
};
```

### Vue Component

```vue
<template>
  <div class="profile">
    <h1>My Profile</h1>
    
    <div v-if="loading" class="loading">Loading...</div>
    
    <div v-else-if="error" class="error">
      {{ error }}
    </div>
    
    <form v-else @submit.prevent="updateProfile">
      <input v-model="form.first_name" placeholder="First Name" required />
      <input v-model="form.last_name" placeholder="Last Name" required />
      <input v-model="form.email" type="email" placeholder="Email" required />
      <input v-model="form.phone_number" placeholder="Phone" />
      
      <select v-model="form.language">
        <option value="fr">Français</option>
        <option value="en">English</option>
        <option value="ar">العربية</option>
      </select>
      
      <button type="submit">Save Changes</button>
    </form>
  </div>
</template>

<script>
import { userService } from '@/services/userService';

export default {
  name: 'Profile',
  data() {
    return {
      loading: true,
      error: null,
      form: {}
    };
  },
  computed: {
    token() {
      return this.$store.getters['auth/token'];
    }
  },
  methods: {
    async loadProfile() {
      try {
        const response = await userService.getProfile(this.token);
        this.form = {
          first_name: response.data.user.first_name,
          last_name: response.data.user.last_name,
          email: response.data.user.email,
          phone_number: response.data.user.phone,
          language: response.data.user.language
        };
      } catch (err) {
        this.error = err.message;
      } finally {
        this.loading = false;
      }
    },
    async updateProfile() {
      try {
        const response = await userService.updateProfile(this.token, this.form);
        this.$message.success('Profile updated successfully');
      } catch (err) {
        this.$message.error(err.message);
      }
    }
  },
  mounted() {
    this.loadProfile();
  }
};
</script>
```

### React Example

```javascript
// hooks/useUserProfile.js
import { useState, useEffect } from 'react';

export const useUserProfile = (token) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchProfile = async () => {
      try {
        const response = await fetch('/api/user/me', {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
          }
        });

        if (!response.ok) throw new Error('Failed to fetch profile');
        
        const data = await response.json();
        setUser(data.data.user);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchProfile();
  }, [token]);

  const updateProfile = async (data) => {
    try {
      const response = await fetch('/api/user/profile', {
        method: 'PUT',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(data)
      });

      if (!response.ok) throw new Error('Failed to update profile');
      
      const result = await response.json();
      setUser(result.data.user);
      return result;
    } catch (err) {
      setError(err.message);
      throw err;
    }
  };

  return { user, loading, error, updateProfile };
};
```

---

## Advanced Usage

### Pagination

```javascript
// Get page 2 with 20 items per page
const response = await fetch('/api/users?page=2&per_page=20', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

const data = await response.json();
console.log(data.data.pagination);
// {
//   "total": 100,
//   "per_page": 20,
//   "current_page": 2,
//   "last_page": 5,
//   "from": 21,
//   "to": 40
// }
```

### Filtering & Sorting

```bash
# Filter by role and search
curl "http://localhost:8000/api/users?role=BARBER&search=marie&sort_by=name&sort_order=asc" \
  -H "Authorization: Bearer {token}"
```

### Conditional Requests

```javascript
// Load salons only if user is salon owner
const response = await fetch('/api/user/roles', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

const data = await response.json();

if (data.data.user.roles.some(r => r.name === 'salon_owner')) {
  // User is salon owner, can fetch salons
  const salonsResponse = await fetch('/api/user/salons', {
    headers: {
      'Authorization': `Bearer ${token}`
    }
  });
  const salonsData = await salonsResponse.json();
  console.log(salonsData.data.salons);
}
```

---

## Best Practices

### 1. Token Management
- Store token securely (httpOnly cookie or secure storage)
- Refresh token before expiry
- Clear token on logout

### 2. Error Handling
- Always handle different status codes
- Show user-friendly error messages
- Log errors for debugging

### 3. Rate Limiting
- Respect rate limit headers
- Implement exponential backoff for retries
- Cache frequently accessed data

### 4. Performance
- Paginate large lists
- Use filtering to reduce data
- Cache user profile locally

### 5. Security
- Never expose tokens in logs
- Use HTTPS in production
- Validate all user input
- Sanitize displayed data

---

## Troubleshooting

### Token Expired
```javascript
if (error.status === 401) {
  // Token expired, refresh or redirect to login
  localStorage.removeItem('token');
  window.location.href = '/login';
}
```

### Network Timeout
```javascript
const fetchWithTimeout = (url, options, timeout = 5000) => {
  return Promise.race([
    fetch(url, options),
    new Promise((_, reject) =>
      setTimeout(() => reject(new Error('Timeout')), timeout)
    )
  ]);
};
```

### CORS Issues
Ensure your frontend domain is configured in CORS settings.

---

## Support

For issues or questions:
1. Check [USER_CONTROLLER_API.md](USER_CONTROLLER_API.md)
2. Review [USER_CONTROLLER_DEPLOYMENT.md](USER_CONTROLLER_DEPLOYMENT.md)
3. Check application logs in `storage/logs/laravel.log`
4. Contact API support team
