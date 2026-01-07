# Salon Closures Controller API Documentation

## Table of Contents
1. [List Closures](#1-list-closures)
2. [Get Closure Details](#2-get-closure-details)
3. [Create Closure](#3-create-closure)
4. [Update Closure](#4-update-closure)
5. [Delete Closure](#5-delete-closure)
6. [Closure Fields Reference](#closure-fields-reference)
7. [Closure Reasons Reference](#closure-reasons-reference)
8. [Error Codes](#error-codes)

---

## 1. List Closures

Récupère tous les jours de fermeture d'un salon.

**Endpoint:** `GET /api/salons/{id_salon}/closures`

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
  "message": "Fermetures récupérées avec succès",
  "data": {
    "closures": [
      {
        "id_closure": 1,
        "id_salon": 1,
        "closure_date": "2026-01-15",
        "start_time": null,
        "end_time": null,
        "reason": "holiday",
        "reason_label": "Jour Férié",
        "description": "Nouvel An Chinois",
        "created_at": "2025-12-15T10:30:00Z",
        "updated_at": "2025-12-15T10:30:00Z"
      },
      {
        "id_closure": 2,
        "id_salon": 1,
        "closure_date": "2026-02-20",
        "start_time": "14:00:00",
        "end_time": "17:00:00",
        "reason": "maintenance",
        "reason_label": "Maintenance",
        "description": "Entretien des équipements",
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
  "message": "Erreur lors de la récupération des fermetures",
  "error_code": "LIST_CLOSURES_ERROR",
  "error": "Error message details"
}
```

---

## 2. Get Closure Details

Récupère les détails d'une fermeture spécifique.

**Endpoint:** `GET /api/closures/{id}`

**Authentication:** Required (auth:sanctum)

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la fermeture |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Fermeture récupérée avec succès",
  "data": {
    "closure": {
      "id_closure": 1,
      "id_salon": 1,
      "closure_date": "2026-01-15",
      "start_time": null,
      "end_time": null,
      "reason": "holiday",
      "reason_label": "Jour Férié",
      "description": "Nouvel An Chinois",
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
  "message": "Fermeture non trouvée",
  "error_code": "CLOSURE_NOT_FOUND"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération de la fermeture",
  "error_code": "SHOW_CLOSURE_ERROR",
  "error": "Error message details"
}
```

---

## 3. Create Closure

Crée un nouveau jour de fermeture pour un salon. **Seul le propriétaire du salon peut créer des fermetures.**

**Endpoint:** `POST /api/salons/{id_salon}/closures`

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

**Request Body (Full Day Closure):**
```json
{
  "closure_date": "2026-01-15",
  "reason": "holiday",
  "description": "Nouvel An Chinois"
}
```

**Request Body (Partial Closure):**
```json
{
  "closure_date": "2026-02-20",
  "start_time": "14:00:00",
  "end_time": "17:00:00",
  "reason": "maintenance",
  "description": "Entretien des équipements"
}
```

**Field Validations:**
| Field | Type | Required | Rules | Example |
|-------|------|----------|-------|---------|
| closure_date | string | Yes | format:Y-m-d, after_or_equal:today | "2026-01-15" |
| start_time | string | No | format:H:i:s | "14:00:00" |
| end_time | string | No | format:H:i:s, after:start_time | "17:00:00" |
| reason | string | Yes | in:holiday,maintenance,private_event,emergency,other | "holiday" |
| description | string | No | max:255 | "Nouvel An Chinois" |

**Closure Reasons:**
- `holiday` - Jour Férié
- `maintenance` - Maintenance
- `private_event` - Événement Privé
- `emergency` - Urgence
- `other` - Autre

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Fermeture créée avec succès",
  "data": {
    "closure": {
      "id_closure": 1,
      "id_salon": 1,
      "closure_date": "2026-01-15",
      "start_time": null,
      "end_time": null,
      "reason": "holiday",
      "reason_label": "Jour Férié",
      "description": "Nouvel An Chinois",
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
  "message": "Vous n'êtes pas autorisé à créer une fermeture pour ce salon",
  "error_code": "UNAUTHORIZED"
}
```

**422 Closure Already Exists:**
```json
{
  "success": false,
  "message": "Une fermeture existe déjà pour cette date",
  "error_code": "CLOSURE_ALREADY_EXISTS"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "closure_date": ["La date doit être aujourd'hui ou dans le futur"],
    "reason": ["La raison doit être l'une de: holiday, maintenance, private_event, emergency, other"],
    "end_time": ["L'heure de fin doit être après l'heure de début"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la création de la fermeture",
  "error_code": "CREATE_CLOSURE_ERROR",
  "error": "Error message details"
}
```

---

## 4. Update Closure

Modifie un jour de fermeture existant. **Seul le propriétaire du salon peut modifier les fermetures.**

**Endpoint:** `PUT /api/closures/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la fermeture |

**Request Body (Partial Update - send only fields to update):**
```json
{
  "start_time": "15:00:00",
  "end_time": "18:00:00",
  "description": "Maintenance système"
}
```

**All fields support partial updates:**
- closure_date, start_time, end_time, reason, description

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Fermeture modifiée avec succès",
  "data": {
    "closure": {
      "id_closure": 2,
      "id_salon": 1,
      "closure_date": "2026-02-20",
      "start_time": "15:00:00",
      "end_time": "18:00:00",
      "reason": "maintenance",
      "reason_label": "Maintenance",
      "description": "Maintenance système",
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
  "message": "Fermeture non trouvée",
  "error_code": "CLOSURE_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à modifier cette fermeture",
  "error_code": "UNAUTHORIZED"
}
```

**422 Closure Already Exists (when changing closure_date):**
```json
{
  "success": false,
  "message": "Une fermeture existe déjà pour cette date",
  "error_code": "CLOSURE_ALREADY_EXISTS"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "closure_date": ["La date doit être aujourd'hui ou dans le futur"],
    "end_time": ["L'heure de fin doit être après l'heure de début"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la modification de la fermeture",
  "error_code": "UPDATE_CLOSURE_ERROR",
  "error": "Error message details"
}
```

---

## 5. Delete Closure

Supprime un jour de fermeture. **Seul le propriétaire du salon peut supprimer les fermetures.**

**Endpoint:** `DELETE /api/closures/{id}`

**Authentication:** Required (auth:sanctum) - Salon Owner

**Headers:**
```
Authorization: Bearer SALON_OWNER_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la fermeture à supprimer |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Fermeture supprimée avec succès"
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Fermeture non trouvée",
  "error_code": "CLOSURE_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à supprimer cette fermeture",
  "error_code": "UNAUTHORIZED"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la suppression de la fermeture",
  "error_code": "DELETE_CLOSURE_ERROR",
  "error": "Error message details"
}
```

---

## Closure Fields Reference

**Core Fields:**
- `id_closure` (integer, read-only) - Unique closure identifier
- `id_salon` (integer) - Associated salon ID
- `closure_date` (string, date format Y-m-d) - Date of closure

**Time Fields (Optional):**
- `start_time` (string, time format HH:mm:ss) - Optional start time for partial closure
- `end_time` (string, time format HH:mm:ss) - Optional end time for partial closure

**Details:**
- `reason` (enum) - Reason for closure
- `reason_label` (string, read-only) - French label for the reason
- `description` (string) - Optional description (max 255 characters)

**Timestamps:**
- `created_at` (datetime, read-only) - Creation timestamp
- `updated_at` (datetime, read-only) - Last update timestamp

---

## Closure Reasons Reference

| Value | Label (FR) | Description |
|-------|-----------|-------------|
| holiday | Jour Férié | Public holiday or special day |
| maintenance | Maintenance | Maintenance work or repairs |
| private_event | Événement Privé | Private event or exclusive booking |
| emergency | Urgence | Emergency closure |
| other | Autre | Other reason |

---

## Error Codes

| Code | HTTP | Description | Solution |
|------|------|-------------|----------|
| CLOSURE_NOT_FOUND | 404 | Closure doesn't exist | Check closure ID is correct |
| SALON_NOT_FOUND | 404 | Salon doesn't exist | Check salon ID is correct |
| UNAUTHORIZED | 403 | Not authorized (not salon owner) | Login as salon owner |
| CLOSURE_ALREADY_EXISTS | 422 | Closure already exists for this date | Delete or update existing closure first |
| LIST_CLOSURES_ERROR | 500 | Server error listing closures | Retry request |
| SHOW_CLOSURE_ERROR | 500 | Server error getting closure | Retry request |
| CREATE_CLOSURE_ERROR | 500 | Server error creating closure | Check request data |
| UPDATE_CLOSURE_ERROR | 500 | Server error updating closure | Check request data |
| DELETE_CLOSURE_ERROR | 500 | Server error deleting closure | Retry request |

---

## Additional Notes

- All timestamps are in ISO 8601 format (UTC)
- Date format is YYYY-MM-DD (ISO 8601)
- Time format is 24-hour format (HH:mm:ss)
- Only one closure record per date per salon is allowed
- Only salon owners can manage closures for their own salons
- If start_time and end_time are null, the entire day is considered closed
- If both start_time and end_time are provided, only that time window is closed
- Closure dates must be today or in the future
- A unique constraint exists on (id_salon, closure_date) combination
- All requests must include valid JWT authentication token

---

## Example Usage

### Create full day holiday closure:

```bash
curl -X POST http://localhost:8000/api/salons/1/closures \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"closure_date\": \"2026-01-15\",
    \"reason\": \"holiday\",
    \"description\": \"Nouvel An Chinois\"
  }"
```

### Create partial day maintenance closure:

```bash
curl -X POST http://localhost:8000/api/salons/1/closures \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"closure_date\": \"2026-02-20\",
    \"start_time\": \"14:00:00\",
    \"end_time\": \"17:00:00\",
    \"reason\": \"maintenance\",
    \"description\": \"Entretien des équipements\"
  }"
```

### Create emergency closure:

```bash
curl -X POST http://localhost:8000/api/salons/1/closures \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"closure_date\": \"2026-03-10\",
    \"reason\": \"emergency\",
    \"description\": \"Fermeture d'urgence due à des problèmes techniques\"
  }"
```

### Update closure to extend time window:

```bash
curl -X PUT http://localhost:8000/api/closures/2 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d "{
    \"start_time\": \"13:00:00\",
    \"end_time\": \"19:00:00\"
  }"
```

### Delete a closure:

```bash
curl -X DELETE http://localhost:8000/api/closures/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```
