# Salon Availabilities Controller API Documentation

## Table of Contents
1. [List Availabilities](#1-list-availabilities)
2. [Get Availability Details](#2-get-availability-details)
3. [Create Availability](#3-create-availability)
4. [Update Availability](#4-update-availability)
5. [Delete Availability](#5-delete-availability)
6. [Availability Fields Reference](#availability-fields-reference)
7. [Days of Week Reference](#days-of-week-reference)
8. [Error Codes](#error-codes)

---

## 1. List Availabilities

Récupère tous les horaires de disponibilité d'un salon.

**Endpoint:** `GET /api/salons/{id_salon}/availabilities`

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
  "message": "Disponibilités récupérées avec succès",
  "data": {
    "availabilities": [
      {
        "id_salon_availability": 1,
        "id_salon": 1,
        "day_of_week": 1,
        "day_name": "Lundi",
        "opening_time": "09:00:00",
        "closing_time": "18:00:00",
        "is_closed": false,
        "created_at": "2025-12-15T10:30:00Z",
        "updated_at": "2025-12-15T10:30:00Z"
      },
      {
        "id_salon_availability": 2,
        "id_salon": 1,
        "day_of_week": 2,
        "day_name": "Mardi",
        "opening_time": "09:00:00",
        "closing_time": "18:00:00",
        "is_closed": false,
        "created_at": "2025-12-15T10:30:00Z",
        "updated_at": "2025-12-15T10:30:00Z"
      }
    ],
    "total": 2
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
  "message": "Erreur lors de la récupération des disponibilités",
  "error_code": "LIST_AVAILABILITIES_ERROR",
  "error": "Error message details"
}
```

---

## 2. Get Availability Details

Récupère les détails d'une disponibilité spécifique.

**Endpoint:** `GET /api/availabilities/{id}`

**Authentication:** Required (auth:sanctum)

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la disponibilité |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Disponibilité récupérée avec succès",
  "data": {
    "availability": {
      "id_salon_availability": 1,
      "id_salon": 1,
      "day_of_week": 1,
      "day_name": "Lundi",
      "opening_time": "09:00:00",
      "closing_time": "18:00:00",
      "is_closed": false,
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
  "message": "Disponibilité non trouvée",
  "error_code": "AVAILABILITY_NOT_FOUND"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération de la disponibilité",
  "error_code": "SHOW_AVAILABILITY_ERROR",
  "error": "Error message details"
}
```

---

## 3. Create Availability

Crée un nouvel horaire de disponibilité pour un salon. **Seul le propriétaire du salon peut créer des disponibilités.**

**Endpoint:** `POST /api/salons/{id_salon}/availabilities`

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
  "day_of_week": 1,
  "opening_time": "09:00:00",
  "closing_time": "18:00:00",
  "is_closed": false
}
```

**Field Validations:**
| Field | Type | Required | Rules | Example |
|-------|------|----------|-------|---------|
| day_of_week | integer | Yes | min:0, max:6 | 1 |
| opening_time | string | Yes | format:H:i:s | "09:00:00" |
| closing_time | string | Yes | format:H:i:s, after:opening_time | "18:00:00" |
| is_closed | boolean | No | default:false | false |

**Day of Week Values:**
- 0 = Dimanche (Sunday)
- 1 = Lundi (Monday)
- 2 = Mardi (Tuesday)
- 3 = Mercredi (Wednesday)
- 4 = Jeudi (Thursday)
- 5 = Vendredi (Friday)
- 6 = Samedi (Saturday)

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Disponibilité créée avec succès",
  "data": {
    "availability": {
      "id_salon_availability": 1,
      "id_salon": 1,
      "day_of_week": 1,
      "day_name": "Lundi",
      "opening_time": "09:00:00",
      "closing_time": "18:00:00",
      "is_closed": false,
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
  "message": "Vous n'êtes pas autorisé à créer une disponibilité pour ce salon",
  "error_code": "UNAUTHORIZED"
}
```

**422 Availability Already Exists:**
```json
{
  "success": false,
  "message": "Une disponibilité existe déjà pour ce jour",
  "error_code": "AVAILABILITY_ALREADY_EXISTS"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "day_of_week": ["Le jour de la semaine doit être entre 0 et 6"],
    "opening_time": ["L'heure d'ouverture doit être au format HH:mm:ss"],
    "closing_time": ["L'heure de fermeture doit être après l'heure d'ouverture"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la création de la disponibilité",
  "error_code": "CREATE_AVAILABILITY_ERROR",
  "error": "Error message details"
}
```

---

## 4. Update Availability

Modifie un horaire de disponibilité existant. **Seul le propriétaire du salon peut modifier les disponibilités.**

**Endpoint:** `PUT /api/availabilities/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la disponibilité |

**Request Body (Partial Update - send only fields to update):**
```json
{
  "opening_time": "08:30:00",
  "closing_time": "19:00:00",
  "is_closed": false
}
```

**All fields support partial updates:**
- day_of_week, opening_time, closing_time, is_closed

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Disponibilité modifiée avec succès",
  "data": {
    "availability": {
      "id_salon_availability": 1,
      "id_salon": 1,
      "day_of_week": 1,
      "day_name": "Lundi",
      "opening_time": "08:30:00",
      "closing_time": "19:00:00",
      "is_closed": false,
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
  "message": "Disponibilité non trouvée",
  "error_code": "AVAILABILITY_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à modifier cette disponibilité",
  "error_code": "UNAUTHORIZED"
}
```

**422 Availability Already Exists (when changing day_of_week):**
```json
{
  "success": false,
  "message": "Une disponibilité existe déjà pour ce jour",
  "error_code": "AVAILABILITY_ALREADY_EXISTS"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "opening_time": ["L'heure d'ouverture doit être au format HH:mm:ss"],
    "closing_time": ["L'heure de fermeture doit être après l'heure d'ouverture"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la modification de la disponibilité",
  "error_code": "UPDATE_AVAILABILITY_ERROR",
  "error": "Error message details"
}
```

---

## 5. Delete Availability

Supprime un horaire de disponibilité. **Seul le propriétaire du salon peut supprimer les disponibilités.**

**Endpoint:** `DELETE /api/availabilities/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la disponibilité à supprimer |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Disponibilité supprimée avec succès"
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Disponibilité non trouvée",
  "error_code": "AVAILABILITY_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à supprimer cette disponibilité",
  "error_code": "UNAUTHORIZED"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la suppression de la disponibilité",
  "error_code": "DELETE_AVAILABILITY_ERROR",
  "error": "Error message details"
}
```

---

## Availability Fields Reference

**Core Fields:**
- `id_salon_availability` (integer, read-only) - Unique availability identifier
- `id_salon` (integer) - Associated salon ID
- `day_of_week` (integer) - Day of week (0-6: Sunday-Saturday)
- `day_name` (string, read-only) - Day name in French

**Time Fields:**
- `opening_time` (string, time format HH:mm:ss) - Opening time for the day
- `closing_time` (string, time format HH:mm:ss) - Closing time for the day

**Status:**
- `is_closed` (boolean) - Whether the salon is closed on this day

**Timestamps:**
- `created_at` (datetime, read-only) - Creation timestamp
- `updated_at` (datetime, read-only) - Last update timestamp

---

## Days of Week Reference

| Value | Day Name (FR) | Day Name (EN) |
|-------|---------------|---------------|
| 0 | Dimanche | Sunday |
| 1 | Lundi | Monday |
| 2 | Mardi | Tuesday |
| 3 | Mercredi | Wednesday |
| 4 | Jeudi | Thursday |
| 5 | Vendredi | Friday |
| 6 | Samedi | Saturday |

---

## Error Codes

| Code | HTTP | Description | Solution |
|------|------|-------------|----------|
| AVAILABILITY_NOT_FOUND | 404 | Availability doesn't exist | Check availability ID is correct |
| SALON_NOT_FOUND | 404 | Salon doesn't exist | Check salon ID is correct |
| UNAUTHORIZED | 403 | Not authorized (not salon owner) | Login as salon owner |
| AVAILABILITY_ALREADY_EXISTS | 422 | Availability already exists for this day | Delete or update existing availability first |
| LIST_AVAILABILITIES_ERROR | 500 | Server error listing availabilities | Retry request |
| SHOW_AVAILABILITY_ERROR | 500 | Server error getting availability | Retry request |
| CREATE_AVAILABILITY_ERROR | 500 | Server error creating availability | Check request data |
| UPDATE_AVAILABILITY_ERROR | 500 | Server error updating availability | Check request data |
| DELETE_AVAILABILITY_ERROR | 500 | Server error deleting availability | Retry request |

---

## Additional Notes

- All timestamps are in ISO 8601 format (UTC)
- Time format is 24-hour format (HH:mm:ss)
- Only one availability record per day of week per salon is allowed
- Only salon owners can manage availabilities for their own salons
- If `is_closed` is set to `true`, the salon is closed for that entire day regardless of opening/closing times
- All requests must include valid JWT authentication token
- A unique constraint exists on (id_salon, day_of_week) combination

---

## Example Usage

### Create availabilities for all week days:

```bash
# Monday - Friday
for day in 1 2 3 4 5; do
  curl -X POST http://localhost:8000/api/salons/1/availabilities \
    -H "Authorization: Bearer YOUR_TOKEN" \
    -H "Content-Type: application/json" \
    -d "{
      \"day_of_week\": $day,
      \"opening_time\": \"09:00:00\",
      \"closing_time\": \"18:00:00\",
      \"is_closed\": false
    }"
done

# Saturday - Short hours
curl -X POST http://localhost:8000/api/salons/1/availabilities \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"day_of_week\": 6,
    \"opening_time\": \"10:00:00\",
    \"closing_time\": \"16:00:00\",
    \"is_closed\": false
  }"

# Sunday - Closed
curl -X POST http://localhost:8000/api/salons/1/availabilities \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"day_of_week\": 0,
    \"opening_time\": \"00:00:00\",
    \"closing_time\": \"00:00:00\",
    \"is_closed\": true
  }"
```
