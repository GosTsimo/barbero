# API Barber Profile Documentation

## Overview
Complete barber profile management API for the Barbero application. All endpoints require Sanctum authentication and are protected by the `auth:sanctum` middleware.

---

## Endpoints

### 1. Get Profile
**GET** `/api/v1/barber/profile`

Retrieve the authenticated barber's complete profile with all information fields.

**Authentication:** Required (Bearer Token)

**Response:**
```json
{
  "success": true,
  "message": "Profil barbier récupéré avec succès",
  "data": {
    "id_barber": 1,
    "id_user": 2,
    "id_salon": 1,
    "personal_info": {
      "first_name": "Jean",
      "last_name": "Dupont",
      "email": "jean.dupont@example.com",
      "phone": "+33612345678",
      "profile_picture_url": "http://localhost:8000/storage/profile-pictures/barber_2_1234567890.jpg"
    },
    "professional_info": {
      "years_of_experience": 15,
      "biography": "Expert en coupe classique et barbe traditionnelle. 12 ans d'expérience.",
      "specialization": "Coupe Classique, Barbe Traditionnelle",
      "status": "active",
      "is_owner": false
    },
    "performance_metrics": {
      "average_rating": 4.9,
      "number_of_reviews": 45
    },
    "settings": {
      "commission_rate": 70.0,
      "max_daily_appointments": 12,
      "min_booking_delay_hours": 24,
      "walk_in_enabled": true,
      "daily_objective_amount": 2000.0
    },
    "salon_info": {
      "id_salon": 1,
      "name": "Le Barbier Classique"
    },
    "additional_info": {
      "qr_code_url": "http://example.com/qr/barber_1.png",
      "created_at": "2026-01-15T18:16:21.000000Z",
      "updated_at": "2026-01-20T11:24:49.000000Z"
    }
  },
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**Status Codes:**
- `200`: Profile retrieved successfully
- `401`: Unauthorized (missing or invalid token)
- `404`: Barber profile not found
- `500`: Server error

---

### 2. Update Profile
**PUT** `/api/v1/barber/profile`

Update the authenticated barber's profile information. Only provided fields are updated.

**Authentication:** Required (Bearer Token)

**Request Body:**
```json
{
  "years_of_experience": 15,
  "specialization": "Coupe Moderne, Design Créatif",
  "status": "active",
  "commission_rate": 70.0,
  "max_daily_appointments": 12,
  "min_booking_delay_hours": 24,
  "walk_in_enabled": true,
  "daily_objective_amount": 2500.0
}
```

**Validation Rules:**
```
years_of_experience: nullable|integer|min:0|max:100
specialization: nullable|string|max:255
status: nullable|in:active,inactive,on_leave
commission_rate: nullable|numeric|min:0.01|max:100
max_daily_appointments: nullable|integer|min:1|max:100
min_booking_delay_hours: nullable|integer|min:0|max:168
walk_in_enabled: nullable|boolean
daily_objective_amount: nullable|numeric|min:0
```

**Response:** Same as Get Profile endpoint

**Status Codes:**
- `200`: Profile updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error
- `500`: Server error

**Example with curl:**
```bash
curl -X PUT "http://localhost:8000/api/v1/barber/profile" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "years_of_experience": 15,
    "specialization": "Coupe Moderne",
    "status": "active"
  }'
```

---

### 3. Update Profile Picture
**POST** `/api/v1/barber/profile/picture`

Upload and update the barber's profile picture. Supports image files up to 10MB.

**Authentication:** Required (Bearer Token)

**Request Body:** multipart/form-data
- `profile_picture`: image file (required)
  - Formats: JPEG, PNG, JPG, GIF, WebP
  - Max size: 10MB

**Response:** Same as Get Profile endpoint

**Status Codes:**
- `200`: Profile picture updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error (invalid file)
- `500`: Server error

**Example with curl:**
```bash
curl -X POST "http://localhost:8000/api/v1/barber/profile/picture" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "profile_picture=@/path/to/image.jpg"
```

**Validation Rules:**
```
profile_picture: required|image|mimes:jpeg,png,jpg,gif,webp|max:10240
```

---

### 4. Update Biography
**PUT** `/api/v1/barber/profile/biography`

Update the barber's biography text field.

**Authentication:** Required (Bearer Token)

**Request Body:**
```json
{
  "biography": "Spécialiste en coupe moderne avec 15 ans d'expérience. Passionné par les nouvelles techniques de design créatif et les tendances actuelles en coiffure masculine."
}
```

**Validation Rules:**
```
biography: required|string|max:5000
```

**Response:** Same as Get Profile endpoint

**Status Codes:**
- `200`: Biography updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error
- `500`: Server error

**Example with curl:**
```bash
curl -X PUT "http://localhost:8000/api/v1/barber/profile/biography" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "biography": "Spécialiste en coupe moderne avec 15 ans d'\''expérience..."
  }'
```

---

## Status Values
The `status` field can have these values:
- `active`: The barber is active and accepting bookings
- `inactive`: The barber is temporarily unavailable
- `on_leave`: The barber is on leave

## Error Responses

All error responses follow this format:

```json
{
  "success": false,
  "message": "Error description in French",
  "data": null,
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

### Common Errors

**401 Unauthorized:**
```json
{
  "success": false,
  "message": "Non authentifié",
  "data": null,
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**404 Not Found:**
```json
{
  "success": false,
  "message": "Profil de barbier non trouvé",
  "data": null,
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**422 Validation Error:**
```json
{
  "success": false,
  "message": "Validation error",
  "data": {
    "errors": {
      "years_of_experience": ["Les années d'expérience doivent être un nombre entier"],
      "commission_rate": ["Le taux de commission ne peut pas dépasser 100"]
    }
  },
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération du profil",
  "data": null,
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

---

## Field Descriptions

### Personal Info
- `first_name`: Barber's first name
- `last_name`: Barber's last name
- `email`: Email address
- `phone`: Phone number (format: +33...)
- `profile_picture_url`: URL to the profile picture

### Professional Info
- `years_of_experience`: Years of professional experience (0-100)
- `biography`: Long-form biography (max 5000 characters)
- `specialization`: Areas of specialization (max 255 characters)
- `status`: Current status (active, inactive, on_leave)
- `is_owner`: Whether the barber is also the salon owner

### Performance Metrics
- `average_rating`: Average rating from reviews (0-5)
- `number_of_reviews`: Total number of reviews received

### Settings
- `commission_rate`: Percentage commission (0.01-100)
- `max_daily_appointments`: Maximum appointments per day (1-100)
- `min_booking_delay_hours`: Minimum hours before booking (0-168)
- `walk_in_enabled`: Whether walk-ins are enabled (boolean)
- `daily_objective_amount`: Daily revenue objective (≥0)

### Salon Info
- `id_salon`: Salon identifier
- `name`: Salon name

---

## Notes
- All timestamps are in ISO 8601 format (UTC timezone)
- Profile pictures are stored in `storage/app/public/profile-pictures/`
- Old profile pictures are automatically deleted when uploading new ones
- All monetary values use decimals with 2 decimal places
- The API uses Sanctum tokens for authentication
