# 📅 API: Créneaux disponibles pour un coiffeur - Available Slots

## 🎯 Endpoint

```
GET /api/salons/{id_salon}/services/{id_service}/barbers/{id_barber}/available-slots?date=2026-01-31
```

---

## 📋 Description

Récupère **tous les créneaux horaires disponibles** pour un **coiffeur spécifique** pour un **service donné** à une **date donnée**.

**Contexte:** Avant de créer une réservation, vous avez besoin de savoir quels créneaux sont libres pour un coiffeur particulier.

---

## 🔗 Route Laravel

```php
// routes/api.php - Ligne 315
Route::get('/{id_salon}/services/{id_service}/barbers/{id_barber}/available-slots', 
    [ReservationController::class, 'getBarberServiceAvailableSlots']
)->name('barber-service-slots');
```

---

## 📝 Paramètres

### Path Parameters

| Paramètre | Type | Obligatoire | Description |
|-----------|------|-------------|-------------|
| `id_salon` | integer | ✅ | ID du salon |
| `id_service` | integer | ✅ | ID du service |
| `id_barber` | integer | ✅ | ID du coiffeur |

### Query Parameters

| Paramètre | Type | Obligatoire | Default | Description |
|-----------|------|-------------|---------|-------------|
| `date` | string (Y-m-d) | ✅ | - | Date pour laquelle trouver les créneaux (ex: 2026-01-31) |
| `duration` | integer | ❌ | 30 | Durée du créneau en minutes (par défaut: 30 min) |

---

## 📨 Exemple de Request

### URL
```
GET /api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31&duration=30
```

### cURL
```bash
curl -X GET "http://localhost:8000/api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31&duration=30" \
  -H "Accept: application/json"
```

### Postman
```
Method: GET
URL: http://localhost:8000/api/salons/2/services/5/barbers/8/available-slots
Params:
  - date: 2026-01-31
  - duration: 30
```

---

## ✅ Response Succès (200)

```json
{
  "success": true,
  "message": "Créneaux disponibles récupérés",
  "data": {
    "date": "2026-01-31",
    "barber": {
      "id_barber": 8,
      "name": "Ahmed Hassan"
    },
    "service": {
      "id_service": 5,
      "name": "Coupe homme",
      "duration": 30
    },
    "salon_hours": {
      "opening_time": "09:00:00",
      "closing_time": "20:00:00",
      "break_start": "13:00:00",
      "break_end": "14:00:00"
    },
    "available_slots": [
      {
        "start_time": "09:00:00",
        "end_time": "09:30:00",
        "duration": 30,
        "is_available": true
      },
      {
        "start_time": "09:30:00",
        "end_time": "10:00:00",
        "duration": 30,
        "is_available": true
      },
      {
        "start_time": "10:00:00",
        "end_time": "10:30:00",
        "duration": 30,
        "is_available": true
      },
      {
        "start_time": "14:00:00",
        "end_time": "14:30:00",
        "duration": 30,
        "is_available": true
      }
    ],
    "total_available": 15,
    "total_busy": 2
  }
}
```

---

## ❌ Response Erreurs

### 1️⃣ Date manquante (422)
```json
{
  "success": false,
  "message": "La date est requise",
  "error_code": "DATE_REQUIRED"
}
```

### 2️⃣ Salon non trouvé (404)
```json
{
  "success": false,
  "message": "Salon non trouvé",
  "error_code": "SALON_NOT_FOUND"
}
```

### 3️⃣ Service non trouvé (404)
```json
{
  "success": false,
  "message": "Service non trouvé dans ce salon",
  "error_code": "SERVICE_NOT_FOUND"
}
```

### 4️⃣ Coiffeur non trouvé (404)
```json
{
  "success": false,
  "message": "Coiffeur non trouvé dans ce salon",
  "error_code": "BARBER_NOT_FOUND"
}
```

### 5️⃣ Coiffeur n'offre pas ce service (404)
```json
{
  "success": false,
  "message": "Ce coiffeur n'offre pas ce service",
  "error_code": "SERVICE_NOT_OFFERED"
}
```

### 6️⃣ Salon fermé ce jour (200 - mais slots vides)
```json
{
  "success": true,
  "message": "Aucun créneau disponible",
  "data": {
    "date": "2026-01-31",
    "available_slots": [],
    "total_available": 0
  }
}
```

---

## 🔄 Flux de l'API

```
┌──────────────────────────────────────────────────┐
│ 1. Valider les paramètres (id_salon, id_service, │
│    id_barber, date)                              │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 2. Vérifier que le salon existe                  │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 3. Vérifier que le service existe dans le salon  │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 4. Vérifier que le coiffeur existe dans le salon │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 5. Vérifier que le coiffeur offre ce service     │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 6. Vérifier les horaires du salon pour ce jour   │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 7. Vérifier s'il y a une fermeture ce jour       │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 8. Récupérer les réservations existantes         │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 9. Calculer les créneaux libres                  │
│    (horaires - réservations - pauses)            │
└───────────────┬────────────────────────────────┘
                ▼
┌──────────────────────────────────────────────────┐
│ 10. Retourner la liste des créneaux disponibles  │
└──────────────────────────────────────────────────┘
```

---

## 💡 Exemple d'Utilisation Complète

### Étape 1: Obtenir les créneaux disponibles
```bash
curl -X GET "http://localhost:8000/api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31" \
  -H "Accept: application/json"
```

**Response:**
```json
{
  "success": true,
  "data": {
    "available_slots": [
      { "start_time": "09:00:00", "end_time": "09:30:00" },
      { "start_time": "09:30:00", "end_time": "10:00:00" }
    ]
  }
}
```

### Étape 2: Créer une réservation avec un créneau disponible
```bash
curl -X POST "http://localhost:8000/api/reservations" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer {TOKEN}" \
  -d '{
    "id_salon": 2,
    "id_service": 5,
    "id_barber": 8,
    "reservation_date": "2026-01-31",
    "start_time": "09:00:00",
    "end_time": "09:30:00"
  }'
```

---

## 🔍 Points Importants

### ✅ Ce que l'API vérifie

1. ✅ Salon existe
2. ✅ Service existe ET appartient au salon
3. ✅ Coiffeur existe ET appartient au salon
4. ✅ Coiffeur offre ce service
5. ✅ Salon est ouvert ce jour
6. ✅ Pas de fermeture salon ce jour
7. ✅ Créneau n'est pas réservé
8. ✅ Créneau n'est pas en pause

### ⏱️ Calcul des créneaux

```php
// Exemple: Salon 09:00-20:00, Pause 13:00-14:00

Créneaux générés:
09:00-09:30
09:30-10:00
10:00-10:30
...
12:30-13:00  (arrête à la pause)
[PAUSE 13:00-14:00]
14:00-14:30  (recommence après pause)
14:30-15:00
...
19:30-20:00  (derniers 30 min)
```

---

## 🎯 Cas d'Utilisation

### 1️⃣ Frontend - Client réserve une coupe
```javascript
// Afficher les créneaux disponibles
fetch(`/api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31`)
  .then(r => r.json())
  .then(data => {
    // Afficher les créneaux dans un dropdown/calendar
    data.data.available_slots.forEach(slot => {
      console.log(`${slot.start_time} - ${slot.end_time}`);
    });
  });
```

### 2️⃣ Frontend - Dashboard coiffeur
```javascript
// Afficher les créneaux libres de la journée
fetch(`/api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31`)
  .then(r => r.json())
  .then(data => {
    console.log(`Créneaux disponibles: ${data.data.total_available}`);
    console.log(`Créneaux occupés: ${data.data.total_busy}`);
  });
```

### 3️⃣ Walk-in Guest System (Réservation immédiate)
```php
// Dans ReservationController::createWalkIn()
$slots = $this->getBarberServiceAvailableSlots(
    $request->id_salon,
    $request->services[0],  // Premier service
    $request->id_barber
);

// Vérifier que le créneau demandé est disponible
if (!in_array([$request->start_time, $request->end_time], $slots)) {
    return response()->json(['error' => 'Slot not available'], 422);
}
```

---

## 📊 Performance

- **Requête DB**: ~3-4 queries (salon, service, barber, réservations)
- **Calcul créneaux**: O(n) où n = nombre de réservations du jour
- **Response time**: ~50-150ms en conditions normales

---

## 🚀 Utilisation sur Heroku

```bash
# URL Heroku
curl -X GET "https://barbero-app-4db5a46448a3.herokuapp.com/api/salons/2/services/5/barbers/8/available-slots?date=2026-01-31" \
  -H "Accept: application/json"
```

---

## 🔐 Sécurité

- ✅ Aucune authentification requise (endpoint public)
- ✅ SQL Injection: Protégé par Eloquent ORM
- ✅ XSS: Response JSON uniquement
- ✅ Rate limiting: Selon configuration API générale

---

Voilà! C'est l'API pour afficher les créneaux disponibles 🎯
