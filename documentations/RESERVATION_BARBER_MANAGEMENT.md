# Barber Management in Reservations - API Documentation

**Date:** January 7, 2026  
**Status:** ✅ Implemented

---

## Overview

Added three new methods to manage barber assignments in reservations:
1. Get available barbers for a service
2. Assign a barber to a reservation
3. Change an assigned barber

---

## Endpoints

### 1. Get Available Barbers
**GET** `/api/salons/{id_salon}/services/{id_service}/available-barbers`

Get all barbers who offer a specific service in a salon.

#### Parameters
| Name | Type | Location | Required | Description |
|------|------|----------|----------|-------------|
| `id_salon` | integer | URL | Yes | Salon ID |
| `id_service` | integer | URL | Yes | Service ID |

#### Response Success (200)
```json
{
  "success": true,
  "message": "Coiffeurs disponibles récupérés avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "name": "Coupe Classique"
    },
    "salon": {
      "id_salon": 1,
      "name": "Barbero Premium Paris"
    },
    "barbers": [
      {
        "id_barber": 1,
        "name": "Ahmed Habib",
        "phone_number": "+212612345678",
        "years_of_experience": 8,
        "biography": "Coiffeur expérimenté",
        "status": "ACTIVE"
      },
      {
        "id_barber": 2,
        "name": "Karim Oudadi",
        "phone_number": "+212687654321",
        "years_of_experience": 5,
        "biography": "Spécialiste rasage",
        "status": "ACTIVE"
      }
    ],
    "count": 2
  }
}
```

#### Error Responses

**Salon Not Found (404):**
```json
{
  "success": false,
  "message": "Salon non trouvé",
  "error_code": "SALON_NOT_FOUND"
}
```

**Service Not Found (404):**
```json
{
  "success": false,
  "message": "Service non trouvé dans ce salon",
  "error_code": "SERVICE_NOT_FOUND"
}
```

---

### 2. Assign Barber to Reservation
**POST** `/api/reservations/{id}/assign-barber`

Assign a barber to an existing reservation without barber.

#### Authentication
Required: Bearer Token (Client or Salon Owner)

#### Parameters
| Name | Type | Location | Required | Description |
|------|------|----------|----------|-------------|
| `id` | integer | URL | Yes | Reservation ID |
| `id_barber` | integer | Body | Yes | Barber ID |

#### Request Body
```json
{
  "id_barber": 5
}
```

#### Response Success (200)
```json
{
  "success": true,
  "message": "Coiffeur assigné avec succès",
  "data": {
    "id_reservation": 1,
    "barber": {
      "id_barber": 5,
      "name": "Ahmed Habib"
    }
  }
}
```

#### Error Responses

**Reservation Not Found (404):**
```json
{
  "success": false,
  "message": "Réservation non trouvée",
  "error_code": "RESERVATION_NOT_FOUND"
}
```

**Unauthorized (403):**
```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé",
  "error_code": "UNAUTHORIZED"
}
```

**Barber Not in Salon (422):**
```json
{
  "success": false,
  "message": "Le coiffeur ne travaille pas dans ce salon",
  "error_code": "BARBER_NOT_IN_SALON"
}
```

**Barber Service Mismatch (422):**
```json
{
  "success": false,
  "message": "Le coiffeur n'offre pas tous les services",
  "error_code": "BARBER_SERVICE_MISMATCH"
}
```

---

### 3. Change Assigned Barber
**PUT** `/api/reservations/{id}/change-barber`

Change the barber assigned to a reservation.

#### Authentication
Required: Bearer Token (Client or Salon Owner)

#### Parameters
| Name | Type | Location | Required | Description |
|------|------|----------|----------|-------------|
| `id` | integer | URL | Yes | Reservation ID |
| `id_barber` | integer | Body | Yes | New Barber ID |

#### Request Body
```json
{
  "id_barber": 2
}
```

#### Response Success (200)
```json
{
  "success": true,
  "message": "Coiffeur changé avec succès",
  "data": {
    "id_reservation": 1,
    "old_barber": {
      "id_barber": 5,
      "name": "Ahmed Habib"
    },
    "new_barber": {
      "id_barber": 2,
      "name": "Karim Oudadi"
    }
  }
}
```

#### Error Responses

**Reservation Not Found (404):**
```json
{
  "success": false,
  "message": "Réservation non trouvée",
  "error_code": "RESERVATION_NOT_FOUND"
}
```

**No Barber Assigned (422):**
```json
{
  "success": false,
  "message": "Aucun coiffeur n'est actuellement assigné",
  "error_code": "NO_BARBER_ASSIGNED"
}
```

**Barber Not in Salon (422):**
```json
{
  "success": false,
  "message": "Le coiffeur ne travaille pas dans ce salon",
  "error_code": "BARBER_NOT_IN_SALON"
}
```

**Barber Service Mismatch (422):**
```json
{
  "success": false,
  "message": "Le nouveau coiffeur n'offre pas tous les services",
  "error_code": "BARBER_SERVICE_MISMATCH"
}
```

---

## Implementation Details

### Database Updates

All three methods use `reservation_services` table:
- `id_barber` - Barber assigned to the service
- Updates via `updateExistingPivot()` for pivot table relationships

### Validation Logic

#### getAvailableBarbers()
- ✅ Salon must exist
- ✅ Service must belong to salon
- ✅ Barber must have service in their portfolio

#### assignBarber()
- ✅ Reservation must exist
- ✅ User must be client owner or salon owner
- ✅ Barber must exist and work in salon
- ✅ Barber must offer all services in reservation

#### changeBarber()
- ✅ Reservation must exist
- ✅ User must be authorized
- ✅ Current barber must be assigned
- ✅ New barber must exist and work in salon
- ✅ New barber must offer all services

### Activity Logging

All operations create activity logs:
- **assignBarber**: `'action' => 'assign_barber'`
- **changeBarber**: `'action' => 'change_barber'`

---

## Use Cases

### Scenario 1: Client selects barber during reservation
```
1. Client creates reservation WITHOUT id_barber
2. Client gets available barbers: GET /api/salons/1/services/1/available-barbers
3. Client chooses barber and assigns: POST /api/reservations/1/assign-barber
```

### Scenario 2: Client changes their preferred barber
```
1. Client views reservation with barber assigned
2. Client wants different barber: PUT /api/reservations/1/change-barber
3. New barber is assigned
```

### Scenario 3: Salon automatically assigns barber
```
1. Salon receives reservation without barber
2. Salon checks available barbers: GET /api/salons/1/services/1/available-barbers
3. Salon assigns best barber: POST /api/reservations/1/assign-barber
```

---

## Integration Points

### With Reservation Creation
- Client can specify `id_barber` during creation
- If not specified, can assign later using `assignBarber()`

### With Reservation Details
- Barber info included in response
- Can be updated using `changeBarber()`

### With Service Selection
- `getAvailableBarbers()` filters by service
- Ensures barber-service compatibility

---

## API Examples

### Example 1: Get Available Barbers
```bash
curl -X GET "http://localhost:8000/api/salons/1/services/1/available-barbers" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Example 2: Assign Barber
```bash
curl -X POST "http://localhost:8000/api/reservations/1/assign-barber" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "id_barber": 5
  }'
```

### Example 3: Change Barber
```bash
curl -X PUT "http://localhost:8000/api/reservations/1/change-barber" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "id_barber": 2
  }'
```

---

## Benefits

### For Clients
- 👤 Select their preferred barber
- 🔄 Change barber if needed
- 📊 See available options

### For Salons
- 📋 Control barber assignments
- 💼 Optimize barber utilization
- 📈 Track barber-specific metrics

### For System
- ✅ Validates all relationships
- 🔐 Maintains data integrity
- 📝 Complete audit trail

---

## Related Documentation
- [BARBER_SELECTION_FEATURE.md](BARBER_SELECTION_FEATURE.md)
- [DATABASE_MIGRATIONS_2026.md](DATABASE_MIGRATIONS_2026.md)
- [RESERVATION_CONTROLLER_API.md](RESERVATION_CONTROLLER_API.md)
