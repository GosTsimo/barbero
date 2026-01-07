# Services Controller API Documentation

## Table of Contents
1. [List Services](#1-list-services)
2. [Get Service Details](#2-get-service-details)
3. [Create Service](#3-create-service)
4. [Update Service](#4-update-service)
5. [Delete Service](#5-delete-service)
6. [Service Fields Reference](#service-fields-reference)
7. [Error Codes](#error-codes)

---

## 1. List Services

Récupère tous les services d'un salon.

**Endpoint:** `GET /api/salons/{id_salon}/services`

**Authentication:** Required (auth:sanctum)

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id_salon | integer | Yes | ID du salon |

**Query Parameters:**
None

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Services récupérés avec succès",
  "data": {
    "services": [
      {
        "id_service": 1,
        "id_salon": 1,
        "name": "Coupe Classique",
        "description": "Coupe traditionnelle avec dégradé",
        "duration": 30,
        "price": 25.50,
        "id_category": 2,
        "category": {
          "id_category": 2,
          "name": "Coupes Hommes",
          "icon_url": "https://example.com/icon.png"
        },
        "gender_target": "male",
        "skill_level_required": "intermediate",
        "buffer_before_minutes": 5,
        "buffer_after_minutes": 5,
        "is_active": true,
        "popularity_score": 85,
        "barbers_count": 3,
        "barbers": [
          {
            "id_barber": 1,
            "business_name": "Ahmed",
            "pivot": {
              "rating": 4.8,
              "review_count": 50,
              "is_preferred": true,
              "proficiency_level": "expert"
            }
          }
        ],
        "created_at": "2025-12-15T10:30:00Z",
        "updated_at": "2025-12-15T10:30:00Z"
      }
    ],
    "total": 1
  }
}
```

**Error Responses:**

**404 Not Found (Salon doesn't exist):**
```json
{
  "success": false,
  "message": "Salon non trouvé",
  "error_code": "SALON_NOT_FOUND"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération des services",
  "error_code": "LIST_SERVICES_ERROR",
  "error": "Error message details"
}
```

---

## 2. Get Service Details

Récupère les détails d'un service spécifique.

**Endpoint:** `GET /api/services/{id}`

**Authentication:** Required (auth:sanctum)

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID du service |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Service récupéré avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "id_salon": 1,
      "name": "Coupe Classique",
      "description": "Coupe traditionnelle avec dégradé",
      "duration": 30,
      "price": 25.50,
      "id_category": 2,
      "category": {
        "id_category": 2,
        "name": "Coupes Hommes",
        "icon_url": "https://example.com/icon.png"
      },
      "gender_target": "male",
      "skill_level_required": "intermediate",
      "buffer_before_minutes": 5,
      "buffer_after_minutes": 5,
      "is_active": true,
      "popularity_score": 85,
      "barbers_count": 3,
      "barbers": [
        {
          "id_barber": 1,
          "business_name": "Ahmed",
          "pivot": {
            "rating": 4.8,
            "review_count": 50,
            "is_preferred": true,
            "proficiency_level": "expert"
          }
        }
      ],
      "created_at": "2025-12-15T10:30:00Z",
      "updated_at": "2025-12-15T10:30:00Z"
    }
  }
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Service non trouvé",
  "error_code": "SERVICE_NOT_FOUND"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération du service",
  "error_code": "SHOW_SERVICE_ERROR",
  "error": "Error message details"
}
```

---

## 3. Create Service

Crée un nouveau service pour un salon. **Seul le propriétaire du salon peut créer des services.**

**Endpoint:** `POST /api/salons/{id_salon}/services`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id_salon | integer | Yes | ID du salon |

**Request Body:**
```json
{
  "name": "Coupe Classique",
  "description": "Coupe traditionnelle avec dégradé",
  "duration": 30,
  "price": 25.50,
  "id_category": 2,
  "gender_target": "male",
  "skill_level_required": "intermediate",
  "buffer_before_minutes": 5,
  "buffer_after_minutes": 5,
  "is_active": true,
  "popularity_score": 0
}
```

**Field Validations:**
| Field | Type | Required | Rules | Example |
|-------|------|----------|-------|---------|
| name | string | Yes | max:255 | "Coupe Classique" |
| description | string | No | max:1000 | "Coupe avec dégradé" |
| duration | integer | Yes | min:5, max:480 | 30 |
| price | numeric | Yes | min:0, max:99999.99 | 25.50 |
| id_category | integer | Yes | exists:service_categories | 2 |
| gender_target | string | Yes | in:all,male,female | "male" |
| skill_level_required | string | Yes | in:junior,regular,senior,expert | "regular" |
| buffer_before_minutes | integer | Yes | min:0, max:120 | 5 |
| buffer_after_minutes | integer | Yes | min:0, max:120 | 5 |
| is_active | boolean | No | default:true | true |
| popularity_score | integer | No | min:0, max:100 | 0 |

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Service créé avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "id_salon": 1,
      "name": "Coupe Classique",
      "description": "Coupe traditionnelle avec dégradé",
      "duration": 30,
      "price": 25.50,
      "id_category": 2,
      "category": {
        "id_category": 2,
        "name": "Coupes Hommes",
        "icon_url": "https://example.com/icon.png"
      },
      "gender_target": "male",
      "skill_level_required": "intermediate",
      "buffer_before_minutes": 5,
      "buffer_after_minutes": 5,
      "is_active": true,
      "popularity_score": 0,
      "barbers_count": 0,
      "barbers": [],
      "created_at": "2025-12-15T10:30:00Z",
      "updated_at": "2025-12-15T10:30:00Z"
    }
  }
}
```

**Error Responses:**

**404 Not Found (Salon doesn't exist):**
```json
{
  "success": false,
  "message": "Salon non trouvé",
  "error_code": "SALON_NOT_FOUND"
}
```

**403 Unauthorized (Not salon owner):**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à créer un service pour ce salon",
  "error_code": "UNAUTHORIZED"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Le nom du service est requis"],
    "duration": ["La durée minimale est 5 minutes"],
    "price": ["Le prix ne peut pas être négatif"],
    "id_category": ["La catégorie sélectionnée n'existe pas"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la création du service",
  "error_code": "CREATE_SERVICE_ERROR",
  "error": "Error message details"
}
```

---

## 4. Update Service

Modifie un service existant. **Seul le propriétaire du salon peut modifier les services.**

**Endpoint:** `PUT /api/services/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID du service |

**Request Body (Partial Update - send only fields to update):**
```json
{
  "name": "Coupe Premium",
  "price": 35.00,
  "duration": 45,
  "is_active": true
}
```

**All fields support partial updates (sometimes):**
- name, description, duration, price, id_category
- gender_target, skill_level_required
- buffer_before_minutes, buffer_after_minutes
- is_active, popularity_score

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Service modifié avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "id_salon": 1,
      "name": "Coupe Premium",
      "description": "Coupe traditionnelle avec dégradé",
      "duration": 45,
      "price": 35.00,
      "id_category": 2,
      "category": {
        "id_category": 2,
        "name": "Coupes Hommes",
        "icon_url": "https://example.com/icon.png"
      },
      "gender_target": "male",
      "skill_level_required": "intermediate",
      "buffer_before_minutes": 5,
      "buffer_after_minutes": 5,
      "is_active": true,
      "popularity_score": 85,
      "barbers_count": 3,
      "barbers": [
        {
          "id_barber": 1,
          "business_name": "Ahmed",
          "pivot": {
            "rating": 4.8,
            "review_count": 50,
            "is_preferred": true,
            "proficiency_level": "expert"
          }
        }
      ],
      "created_at": "2025-12-15T10:30:00Z",
      "updated_at": "2025-12-15T11:45:00Z"
    }
  }
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Service non trouvé",
  "error_code": "SERVICE_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à modifier ce service",
  "error_code": "UNAUTHORIZED"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "price": ["Le prix ne doit pas dépasser 99999.99"],
    "duration": ["La durée maximale est 480 minutes (8 heures)"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la modification du service",
  "error_code": "UPDATE_SERVICE_ERROR",
  "error": "Error message details"
}
```

---

## 5. Delete Service

Supprime (désactive) un service. **Seul le propriétaire du salon peut supprimer les services.** Note: C'est une suppression logique (soft delete) - le service est marqué comme inactif.

**Endpoint:** `DELETE /api/services/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID du service à supprimer |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Service supprimé avec succès"
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Service non trouvé",
  "error_code": "SERVICE_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à supprimer ce service",
  "error_code": "UNAUTHORIZED"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la suppression du service",
  "error_code": "DELETE_SERVICE_ERROR",
  "error": "Error message details"
}
```

---

## Service Fields Reference

**Core Fields:**
- `id_service` (integer, read-only) - Unique service identifier
- `id_salon` (integer) - Associated salon ID
- `name` (string) - Service name (max 255 characters)
- `description` (string) - Optional service description (max 1000 characters)

**Duration & Price:**
- `duration` (integer) - Service duration in minutes (5-480)
- `price` (numeric) - Service price (0-99999.99)

**Category & Target:**
- `id_category` (integer) - Service category ID
- `gender_target` (enum) - Target gender: "all", "male", "female"

**Skill Level:**
- `skill_level_required` (enum) - Required skill: "junior", "regular", "senior", "expert"

**Buffers:**
- `buffer_before_minutes` (integer) - Buffer time before service (0-120 minutes)
- `buffer_after_minutes` (integer) - Buffer time after service (0-120 minutes)

**Status & Popularity:**
- `is_active` (boolean) - Service active status
- `popularity_score` (integer) - Popularity rating (0-100)

**Related Data:**
- `category` (object) - Service category details (nested)
- `barbers_count` (integer) - Number of barbers offering this service
- `barbers` (array) - Barbers offering this service with proficiency data

**Timestamps:**
- `created_at` (datetime, read-only) - Creation timestamp
- `updated_at` (datetime, read-only) - Last update timestamp

---

## Error Codes

| Code | HTTP | Description | Solution |
|------|------|-------------|----------|
| SERVICE_NOT_FOUND | 404 | Service doesn't exist | Check service ID is correct |
| SALON_NOT_FOUND | 404 | Salon doesn't exist | Check salon ID is correct |
| UNAUTHORIZED | 403 | Not authorized (not salon owner) | Login as salon owner |
| LIST_SERVICES_ERROR | 500 | Server error listing services | Retry request |
| SHOW_SERVICE_ERROR | 500 | Server error getting service | Retry request |
| CREATE_SERVICE_ERROR | 500 | Server error creating service | Check request data |
| UPDATE_SERVICE_ERROR | 500 | Server error updating service | Check request data |
| DELETE_SERVICE_ERROR | 500 | Server error deleting service | Retry request |

---

## Additional Notes

- All timestamps are in ISO 8601 format (UTC)
- Prices are stored and returned as floating-point numbers with 2 decimal places
- Services use soft delete: deleted services remain in the database but are marked as inactive (`is_active: false`)
- Only salon owners can manage services for their own salons
- Service categories must exist before creating/updating services
- All requests must include valid JWT authentication token
