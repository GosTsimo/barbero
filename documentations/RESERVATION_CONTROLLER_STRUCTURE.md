# Reservation/Appointment Controller Structure

## Overview
Le contrôleur `ReservationController` gère les rendez-vous (appointments) des clients dans les salons.

---

## Table of Contents
1. [Endpoints](#endpoints)
2. [Status Values](#status-values)
3. [Source Values](#source-values)
4. [API Documentation](#api-documentation)
5. [Database Schema](#database-schema)
6. [Implementation Notes](#implementation-notes)

---

## Endpoints

### Core CRUD Operations
```
GET    /api/reservations                    - List all reservations (user's own)
POST   /api/reservations                    - Create new reservation
GET    /api/reservations/{id}               - Get reservation details
PUT    /api/reservations/{id}               - Update reservation
DELETE /api/reservations/{id}               - Cancel reservation

GET    /api/salons/{id_salon}/reservations  - List salon's reservations
GET    /api/clients/{id_client}/reservations - List client's reservations
```

### Additional Operations
```
PATCH  /api/reservations/{id}/status        - Update reservation status
POST   /api/reservations/{id}/confirm       - Confirm pending reservation
POST   /api/reservations/{id}/reschedule    - Reschedule reservation
POST   /api/reservations/{id}/cancel        - Cancel reservation
GET    /api/reservations/{id}/slots         - Get available time slots
POST   /api/reservations/{id}/sync-calendar - Sync to external calendar
```

---

## Status Values

| Status | Description | Transitions |
|--------|-------------|-------------|
| PENDING | Initial status when created | → CONFIRMED, CANCELLED |
| CONFIRMED | Confirmed by salon/client | → COMPLETED, CANCELLED, NO_SHOW, RESCHEDULED |
| CANCELLED | Cancelled by client | Terminal state |
| REJECTED | Rejected by salon | Terminal state |
| COMPLETED | Service completed | Terminal state |
| NO_SHOW | Client didn't show up | Terminal state |
| RESCHEDULED | Moved to different time | → CONFIRMED, CANCELLED |

---

## Source Values

| Value | Description |
|-------|-------------|
| mobile_app | Booked via mobile application |
| web | Booked via web platform |
| phone | Booked via phone call |
| walk_in | Walk-in customer (no prior booking) |

---

## API Documentation

### 1. List All User's Reservations

**Endpoint:** `GET /api/reservations`

**Authentication:** Required (auth:sanctum)

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| status | string | Filter by status |
| salon_id | integer | Filter by salon ID |
| date_from | date | Filter from date |
| date_to | date | Filter to date |
| per_page | integer | Pagination limit (default: 15) |
| page | integer | Page number |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservations récupérées avec succès",
  "data": {
    "reservations": [
      {
        "id_reservation": 1,
        "id_client": 5,
        "id_salon": 1,
        "reservation_date": "2026-01-15",
        "start_time": "10:00:00",
        "end_time": "11:30:00",
        "total_price": 45.50,
        "status": "CONFIRMED",
        "status_notes": null,
        "is_walk_in": false,
        "source": "mobile_app",
        "client": {
          "id_clients": 5,
          "user": {
            "name": "Ahmed Hassan",
            "phone_number": "+1234567890"
          }
        },
        "salon": {
          "id_salon": 1,
          "name": "Elite Barber Shop"
        },
        "services": [
          {
            "id_service": 1,
            "name": "Coupe Classique",
            "price": 25.50
          },
          {
            "id_service": 2,
            "name": "Barbe",
            "price": 20.00
          }
        ],
        "created_at": "2025-12-15T10:30:00Z",
        "updated_at": "2025-12-15T10:30:00Z"
      }
    ],
    "pagination": {
      "total": 50,
      "per_page": 15,
      "current_page": 1,
      "last_page": 4
    }
  }
}
```

---

### 2. Create New Reservation

**Endpoint:** `POST /api/reservations`

**Authentication:** Required (auth:sanctum)

**Request Body:**
```json
{
  "id_salon": 1,
  "reservation_date": "2026-01-15",
  "start_time": "10:00:00",
  "end_time": "11:30:00",
  "services": [1, 2],
  "is_walk_in": false,
  "source": "mobile_app",
  "status_notes": null
}
```

**Field Validations:**
| Field | Type | Required | Rules |
|-------|------|----------|-------|
| id_salon | integer | Yes | exists:salons |
| reservation_date | date | Yes | format:Y-m-d, after_or_equal:today |
| start_time | time | Yes | format:H:i:s |
| end_time | time | Yes | format:H:i:s, after:start_time |
| services | array | Yes | array of service IDs |
| is_walk_in | boolean | No | default:false |
| source | enum | No | in:mobile_app,web,phone,walk_in |
| status_notes | string | No | max:500 |

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Réservation créée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "id_client": 5,
      "id_salon": 1,
      "reservation_date": "2026-01-15",
      "start_time": "10:00:00",
      "end_time": "11:30:00",
      "total_price": 45.50,
      "status": "PENDING",
      "services": [
        {
          "id_service": 1,
          "name": "Coupe Classique"
        }
      ],
      "created_at": "2025-12-15T10:30:00Z",
      "updated_at": "2025-12-15T10:30:00Z"
    }
  }
}
```

**Error Response (422 Validation Error):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "reservation_date": ["La date doit être aujourd'hui ou dans le futur"],
    "end_time": ["L'heure de fin doit être après l'heure de début"],
    "services": ["Au moins un service est requis"]
  }
}
```

---

### 3. Get Reservation Details

**Endpoint:** `GET /api/reservations/{id}`

**Authentication:** Required (auth:sanctum)

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservation récupérée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "id_client": 5,
      "id_salon": 1,
      "reservation_date": "2026-01-15",
      "start_time": "10:00:00",
      "end_time": "11:30:00",
      "total_price": 45.50,
      "status": "CONFIRMED",
      "status_notes": null,
      "is_walk_in": false,
      "source": "mobile_app",
      "google_event_id": null,
      "client": {
        "id_clients": 5,
        "name": "Ahmed Hassan",
        "phone_number": "+1234567890"
      },
      "salon": {
        "id_salon": 1,
        "name": "Elite Barber Shop",
        "phone": "+1987654321"
      },
      "services": [
        {
          "id_service": 1,
          "name": "Coupe Classique",
          "pivot": {
            "price_at_booking": 25.50,
            "discounted_price": null,
            "duration_at_booking": 30,
            "status": "completed"
          }
        }
      ],
      "created_at": "2025-12-15T10:30:00Z",
      "updated_at": "2025-12-15T10:30:00Z"
    }
  }
}
```

---

### 4. Update Reservation

**Endpoint:** `PUT /api/reservations/{id}`

**Authentication:** Required (auth:sanctum)

**Request Body (Partial Update):**
```json
{
  "reservation_date": "2026-01-16",
  "start_time": "11:00:00",
  "end_time": "12:30:00",
  "status_notes": "Client requested later time"
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservation modifiée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "reservation_date": "2026-01-16",
      "start_time": "11:00:00",
      "end_time": "12:30:00",
      "status": "CONFIRMED",
      "updated_at": "2025-12-15T11:45:00Z"
    }
  }
}
```

---

### 5. Update Reservation Status

**Endpoint:** `PATCH /api/reservations/{id}/status`

**Authentication:** Required (auth:sanctum) - Salon Owner or Admin

**Request Body:**
```json
{
  "status": "CONFIRMED",
  "status_notes": "Approved by salon"
}
```

**Valid Status Transitions:**
- PENDING → CONFIRMED, CANCELLED, REJECTED
- CONFIRMED → COMPLETED, CANCELLED, NO_SHOW, RESCHEDULED
- RESCHEDULED → CONFIRMED, CANCELLED

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Statut de la réservation mis à jour",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "status": "CONFIRMED",
      "status_notes": "Approved by salon",
      "updated_at": "2025-12-15T11:45:00Z"
    }
  }
}
```

---

### 6. Reschedule Reservation

**Endpoint:** `POST /api/reservations/{id}/reschedule`

**Authentication:** Required (auth:sanctum)

**Request Body:**
```json
{
  "reservation_date": "2026-01-20",
  "start_time": "14:00:00",
  "end_time": "15:30:00",
  "reason": "Client requested change"
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservation reprogrammée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "reservation_date": "2026-01-20",
      "start_time": "14:00:00",
      "end_time": "15:30:00",
      "status": "RESCHEDULED",
      "updated_at": "2025-12-15T11:45:00Z"
    }
  }
}
```

---

### 7. Cancel Reservation

**Endpoint:** `POST /api/reservations/{id}/cancel`

**Authentication:** Required (auth:sanctum)

**Request Body:**
```json
{
  "reason": "Client requested cancellation",
  "refund_notes": "Full refund processed"
}
```

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservation annulée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "status": "CANCELLED",
      "status_notes": "Client requested cancellation",
      "updated_at": "2025-12-15T11:45:00Z"
    }
  }
}
```

---

### 8. Delete Reservation

**Endpoint:** `DELETE /api/reservations/{id}`

**Authentication:** Required (auth:sanctum) - Admin or Reservation Owner

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Réservation supprimée avec succès"
}
```

---

### 9. Get Available Time Slots

**Endpoint:** `GET /api/salons/{id_salon}/availability-slots`

**Authentication:** Required (auth:sanctum)

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| date | date | Required: Y-m-d format |
| duration | integer | Optional: duration in minutes (default: 30) |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Créneaux disponibles récupérés",
  "data": {
    "date": "2026-01-15",
    "salon_hours": {
      "opening_time": "09:00:00",
      "closing_time": "18:00:00"
    },
    "available_slots": [
      {
        "start_time": "09:00:00",
        "end_time": "09:30:00",
        "available": true
      },
      {
        "start_time": "09:30:00",
        "end_time": "10:00:00",
        "available": true
      },
      {
        "start_time": "10:00:00",
        "end_time": "10:30:00",
        "available": false,
        "reason": "Already booked"
      }
    ],
    "total_available": 15
  }
}
```

---

## Database Schema

**Table: reservations**

| Column | Type | Nullable | Default | Key |
|--------|------|----------|---------|-----|
| id_reservation | BIGINT UNSIGNED | No | AUTO_INCREMENT | PRIMARY |
| id_client | BIGINT UNSIGNED | No | - | FK |
| id_salon | BIGINT UNSIGNED | No | - | FK |
| reservation_date | DATE | No | - | INDEX |
| start_time | TIME | No | - | INDEX |
| end_time | TIME | No | - | - |
| total_price | DECIMAL(10,2) | No | - | - |
| status | ENUM | No | PENDING | INDEX |
| id_reason | INT UNSIGNED | Yes | NULL | FK |
| status_notes | TEXT | Yes | NULL | - |
| is_walk_in | BOOLEAN | No | FALSE | - |
| source | ENUM | No | mobile_app | - |
| google_event_id | VARCHAR(255) | Yes | NULL | - |
| outlook_event_id | VARCHAR(255) | Yes | NULL | - |
| apple_event_id | VARCHAR(255) | Yes | NULL | - |
| external_sync_last_at | TIMESTAMP | Yes | NULL | - |
| created_at | TIMESTAMP | No | CURRENT_TIMESTAMP | - |
| updated_at | TIMESTAMP | No | CURRENT_TIMESTAMP | - |

**Relationships:**
- `belongsTo` Client (id_client → clients.id_clients)
- `belongsTo` Salon (id_salon → salons.id_salon)
- `belongsTo` ReasonCode (id_reason → reason_codes.id_reason)
- `belongsToMany` Service (via reservation_services pivot table)

**Unique Constraints:**
- PRIMARY KEY (id_reservation)

**Indexes:**
- idx_reservation_datetime (reservation_date, start_time)
- idx_status (status)
- fk_reservations_clients_idx (id_client)
- fk_reservations_salons_idx (id_salon)

---

## Implementation Notes

### Key Features to Implement

1. **Authorization**
   - Clients can view/edit only their own reservations
   - Salon owners can view/edit reservations for their salons
   - Admins can view/edit all reservations

2. **Availability Check**
   - Verify salon is open on requested date
   - Check for conflicts with other reservations
   - Verify available barber capacity
   - Check salon closures

3. **Pricing Calculation**
   - Sum service prices
   - Apply discounts/promotions
   - Calculate total_price before saving

4. **Status Management**
   - PENDING → automatic notification to salon
   - CONFIRMED → notification to client
   - CANCELLED → refund processing if applicable
   - COMPLETED → trigger review request

5. **Calendar Synchronization**
   - Optional: sync to Google Calendar
   - Optional: sync to Outlook Calendar
   - Optional: sync to Apple Calendar
   - Store event IDs for reference

6. **Notifications**
   - Reservation created → notify salon
   - Reservation confirmed → notify client
   - Reminder 24h before → notify client
   - Reschedule → notify both parties
   - Cancellation → notify both parties

7. **Logging & Audit**
   - Log all status changes
   - Track who made changes (user ID)
   - Log cancellation reasons
   - Track external calendar syncs

8. **Validation Rules**
   - Date must be in future
   - Time range must be valid
   - End time > start time
   - At least one service required
   - Services must belong to salon
   - Total duration must fit salon hours

### Error Codes

| Code | HTTP | Description |
|------|------|-------------|
| RESERVATION_NOT_FOUND | 404 | Reservation doesn't exist |
| SALON_NOT_FOUND | 404 | Salon doesn't exist |
| CLIENT_NOT_FOUND | 404 | Client doesn't exist |
| UNAUTHORIZED | 403 | Not authorized to perform action |
| INVALID_STATUS_TRANSITION | 422 | Invalid status change |
| NO_AVAILABLE_SLOTS | 422 | No slots available at requested time |
| SERVICE_NOT_AVAILABLE | 422 | Service not available in salon |
| SALON_CLOSED | 422 | Salon closed on requested date |
| CONFLICT_RESERVATION | 422 | Time slot already booked |
| INVALID_TIME_RANGE | 422 | Invalid start/end time |
| RESERVATION_NOT_CANCELABLE | 422 | Reservation cannot be cancelled |
| RESERVATION_NOT_UPDATABLE | 422 | Reservation cannot be updated |

