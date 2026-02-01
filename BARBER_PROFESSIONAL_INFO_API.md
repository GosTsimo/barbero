# Barber Professional Info API Documentation

## New Endpoints - Professional Information Management

Three new endpoints have been added to the Barber Profile API for managing professional information.

---

## 1. Update Specializations

**PUT** `/api/v1/barber/profile/specializations`

Update the barber's specializations with details about certifications and experience.

**Authentication:** Required (Bearer Token)

**Request Body:**
```json
{
  "specializations": [
    {
      "name": "Coupe Classique",
      "description": "Spécialiste des coupes classiques et intemporelles",
      "experience_years": 15,
      "is_certified": true,
      "certification_number": "CERT-2020-001",
      "certification_date": "2020-05-15",
      "is_featured": true,
      "display_order": 1,
      "is_active": true
    },
    {
      "name": "Barbe Traditionnelle",
      "description": "Expert en rasage traditionnel et entretien de barbe",
      "experience_years": 12,
      "is_certified": true,
      "certification_number": "CERT-2021-002",
      "certification_date": "2021-03-20",
      "is_featured": true,
      "display_order": 2,
      "is_active": true
    }
  ]
}
```

**Validation Rules:**
```
specializations: required|array|min:1
specializations.*.name: required|string|max:255
specializations.*.description: nullable|string|max:1000
specializations.*.experience_years: nullable|integer|min:0|max:100
specializations.*.is_certified: nullable|boolean
specializations.*.certification_number: nullable|string|max:255
specializations.*.certification_date: nullable|date_format:Y-m-d
specializations.*.is_featured: nullable|boolean
specializations.*.display_order: nullable|integer|min:0
specializations.*.is_active: nullable|boolean
```

**Response:**
```json
{
  "success": true,
  "message": "Spécialisations mises à jour avec succès",
  "data": {
    "id_barber": 1,
    "specializations": [
      {
        "id": 1,
        "name": "Coupe Classique",
        "description": "Spécialiste des coupes classiques et intemporelles",
        "experience_years": 15,
        "is_certified": true,
        "certification_number": "CERT-2020-001",
        "certification_date": "2020-05-15",
        "is_featured": true,
        "display_order": 1,
        "is_active": true,
        "created_at": "2026-02-01T10:30:00.000000Z",
        "updated_at": "2026-02-01T10:30:00.000000Z"
      },
      {
        "id": 2,
        "name": "Barbe Traditionnelle",
        "description": "Expert en rasage traditionnel et entretien de barbe",
        "experience_years": 12,
        "is_certified": true,
        "certification_number": "CERT-2021-002",
        "certification_date": "2021-03-20",
        "is_featured": true,
        "display_order": 2,
        "is_active": true,
        "created_at": "2026-02-01T10:30:00.000000Z",
        "updated_at": "2026-02-01T10:30:00.000000Z"
      }
    ],
    "total_specializations": 2
  },
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**Status Codes:**
- `200`: Specializations updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error
- `500`: Server error

**Example with curl:**
```bash
curl -X PUT "http://localhost:8000/api/v1/barber/profile/specializations" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "specializations": [
      {
        "name": "Coupe Classique",
        "description": "Spécialiste des coupes classiques",
        "experience_years": 15,
        "is_certified": true,
        "certification_number": "CERT-2020-001",
        "certification_date": "2020-05-15",
        "is_featured": true,
        "display_order": 1,
        "is_active": true
      }
    ]
  }'
```

---

## 2. Update Proficiency Level

**PUT** `/api/v1/barber/profile/proficiency`

Update the barber's proficiency levels for specific services.

**Authentication:** Required (Bearer Token)

**Request Body:**
```json
{
  "service_proficiencies": [
    {
      "id_service": 1,
      "proficiency_level": "expert",
      "rating": 4.9,
      "review_count": 45,
      "is_preferred": true
    },
    {
      "id_service": 2,
      "proficiency_level": "senior",
      "rating": 4.7,
      "review_count": 38,
      "is_preferred": false
    }
  ]
}
```

**Validation Rules:**
```
service_proficiencies: required|array|min:1
service_proficiencies.*.id_service: required|integer|exists:services,id_service
service_proficiencies.*.proficiency_level: required|in:junior,regular,senior,expert
service_proficiencies.*.rating: nullable|numeric|min:0|max:5
service_proficiencies.*.review_count: nullable|integer|min:0
service_proficiencies.*.is_preferred: nullable|boolean
```

**Response:**
```json
{
  "success": true,
  "message": "Niveaux de compétence mis à jour avec succès",
  "data": {
    "id_barber": 1,
    "service_proficiencies": [
      {
        "id_service": 1,
        "name": "Coupe Homme",
        "proficiency_level": "expert",
        "rating": 4.9,
        "review_count": 45,
        "is_preferred": true
      },
      {
        "id_service": 2,
        "name": "Rasage Traditionnel",
        "proficiency_level": "senior",
        "rating": 4.7,
        "review_count": 38,
        "is_preferred": false
      }
    ],
    "total_services": 2
  },
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**Proficiency Levels:**
- `junior`: Beginning level with limited experience
- `regular`: Standard level with moderate experience
- `senior`: Advanced level with significant experience
- `expert`: Highest level with extensive expertise

**Status Codes:**
- `200`: Proficiency levels updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error (invalid service or proficiency level)
- `500`: Server error

**Example with curl:**
```bash
curl -X PUT "http://localhost:8000/api/v1/barber/profile/proficiency" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "service_proficiencies": [
      {
        "id_service": 1,
        "proficiency_level": "expert",
        "rating": 4.9,
        "review_count": 45,
        "is_preferred": true
      }
    ]
  }'
```

---

## 3. Update Years of Experience

**PUT** `/api/v1/barber/profile/experience`

Update the barber's total years of professional experience.

**Authentication:** Required (Bearer Token)

**Request Body:**
```json
{
  "years_of_experience": 15
}
```

**Validation Rules:**
```
years_of_experience: required|integer|min:0|max:100
```

**Response:**
```json
{
  "success": true,
  "message": "Années d'expérience mises à jour avec succès",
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
      "biography": "Expert en coupe classique et barbe traditionnelle.",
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
      "updated_at": "2026-02-01T10:30:00.000000Z"
    }
  },
  "timestamp": "2026-02-01T10:30:00.000000Z"
}
```

**Status Codes:**
- `200`: Years of experience updated successfully
- `401`: Unauthorized
- `404`: Barber profile not found
- `422`: Validation error
- `500`: Server error

**Example with curl:**
```bash
curl -X PUT "http://localhost:8000/api/v1/barber/profile/experience" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "years_of_experience": 15
  }'
```

---

## Database Tables Used

### barber_specializations
| Field | Type | Description |
|-------|------|-------------|
| `id` | BIGINT | Primary key |
| `barber_id` | BIGINT | Foreign key to barbers table |
| `name` | VARCHAR | Specialization name |
| `description` | TEXT | Detailed description |
| `experience_years` | INT | Years of experience in this specialty |
| `is_certified` | BOOLEAN | Whether certified |
| `certification_number` | VARCHAR | Certification reference number |
| `certification_date` | DATE | Date of certification |
| `is_featured` | BOOLEAN | Display prominently |
| `display_order` | INT | Order of display |
| `is_active` | BOOLEAN | Is active |
| `created_at` | TIMESTAMP | Creation timestamp |
| `updated_at` | TIMESTAMP | Last update timestamp |

### barber_services (Pivot Table)
| Field | Type | Description |
|-------|------|-------------|
| `id_barber` | BIGINT | Foreign key to barbers |
| `id_service` | BIGINT | Foreign key to services |
| `proficiency_level` | ENUM | Level: junior, regular, senior, expert |
| `rating` | DECIMAL | Service rating |
| `review_count` | INT | Number of reviews |
| `is_preferred` | BOOLEAN | Whether this is a preferred service |

---

## API Endpoints Summary

| Method | Endpoint | Purpose |
|--------|----------|---------|
| PUT | `/api/v1/barber/profile/specializations` | Update specializations |
| PUT | `/api/v1/barber/profile/proficiency` | Update service proficiency levels |
| PUT | `/api/v1/barber/profile/experience` | Update years of experience |

---

## Notes

- **Specializations:** When updating, existing specializations are deleted and replaced with new ones
- **Proficiency Levels:** Updates use `syncWithoutDetaching` to preserve existing service relationships
- **Experience:** Updates only the `years_of_experience` field on the barber record
- All endpoints return the updated profile data for confirmation
- Professional information is organized separately for better API structure
- All dates must be in ISO 8601 format (YYYY-MM-DD)
