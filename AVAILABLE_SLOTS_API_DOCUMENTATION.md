# API - Récupérer les Créneaux Disponibles pour un Barber

## Endpoint

```
GET /api/v1/client/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date=YYYY-MM-DD
```

### Routes Alternatives (Legacy Alias)
```
GET /api/v1/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date=YYYY-MM-DD
```

## Description

Récupère tous les créneaux disponibles pour un barber spécifique dans un salon, pour un service spécifique et à une date donnée.

Cette API:
- Vérifie que le salon existe et est actif
- Vérifie que le service appartient au salon
- Vérifie que le barber existe, est actif et travaille au salon
- Vérifie que le barber offre le service sélectionné
- Récupère les heures de travail du barber pour le jour sélectionné
- Récupère toutes les réservations existantes du barber pour cette date
- Calcule les créneaux disponibles en tenant compte des réservations existantes
- Retourne les créneaux disponibles au format HH:MM

## Paramètres

### URL Parameters (obligatoires)

| Paramètre | Type | Description |
|-----------|------|-------------|
| `salonId` | integer | ID du salon |
| `serviceId` | integer | ID du service |
| `barberId` | integer | ID du barber |

### Query Parameters (obligatoires)

| Paramètre | Type | Description |
|-----------|------|-------------|
| `date` | date (YYYY-MM-DD) | Date pour laquelle récupérer les créneaux disponibles |

**Règles:**
- La date doit être dans le format `YYYY-MM-DD`
- La date doit être aujourd'hui ou dans le futur
- La date est obligatoire

## Authentification

- **Requise:** Non
- **Type:** Public

## Réponse - Succès

```json
{
  "success": true,
  "message": "Créneaux disponibles récupérés avec succès",
  "data": {
    "id_salon": 12,
    "id_service": 15,
    "id_barber": 6,
    "service_name": "Coupe Homme",
    "service_duration": 30,
    "barber_name": "Meddd",
    "date": "2026-02-04",
    "working_hours": {
      "start": "09:00",
      "end": "18:00"
    },
    "available_slots": [
      {
        "start_time": "09:00",
        "end_time": "09:30"
      },
      {
        "start_time": "09:30",
        "end_time": "10:00"
      },
      {
        "start_time": "10:00",
        "end_time": "10:30"
      },
      {
        "start_time": "14:00",
        "end_time": "14:30"
      }
    ],
    "total_slots": 4
  },
  "debug": null
}
```

### Réponse Vide (aucun créneau disponible)

```json
{
  "success": true,
  "message": "Aucun créneau disponible pour cette date",
  "data": {
    "id_salon": 12,
    "id_service": 15,
    "id_barber": 6,
    "service_name": "Coupe Homme",
    "service_duration": 30,
    "barber_name": "Meddd",
    "date": "2026-02-04",
    "working_hours": {
      "start": "09:00",
      "end": "18:00"
    },
    "available_slots": [],
    "total_slots": 0
  },
  "debug": null
}
```

## Codes d'Erreur

### 404 - Non Trouvé

**Salon non trouvé:**
```json
{
  "success": false,
  "message": "Salon non trouvé ou non actif",
  "data": null,
  "debug": null
}
```

**Service non trouvé:**
```json
{
  "success": false,
  "message": "Service non trouvé pour ce salon",
  "data": null,
  "debug": null
}
```

**Barber non trouvé:**
```json
{
  "success": false,
  "message": "Barber non trouvé ou ne travaille pas dans ce salon",
  "data": null,
  "debug": null
}
```

**Service non offert par le barber:**
```json
{
  "success": false,
  "message": "Ce barber ne propose pas ce service",
  "data": null,
  "debug": null
}
```

**Barber ne travaille pas ce jour:**
```json
{
  "success": true,
  "message": "Le barber ne travaille pas ce jour-là",
  "data": {
    "id_salon": 12,
    "id_service": 15,
    "id_barber": 6,
    "barber_name": "Meddd",
    "date": "2026-02-04",
    "available_slots": [],
    "total_slots": 0
  },
  "debug": null
}
```

### 422 - Paramètres Invalides

```json
{
  "success": false,
  "message": "Paramètres invalides",
  "errors": {
    "date": [
      "The date field is required.",
      "The date field must be a date in format Y-m-d.",
      "The date must be a date after or equal to today."
    ]
  },
  "debug": null
}
```

### 500 - Erreur Serveur

```json
{
  "success": false,
  "message": "Erreur lors de la récupération des créneaux disponibles",
  "error": "Optional error message if app.debug = true",
  "debug": [
    "Debug logs if app.debug = true"
  ]
}
```

## Logique de Calcul des Créneaux

### Fonctionnement

1. **Récupération des heures de travail** pour le jour de la semaine sélectionné
2. **Création de créneaux de 30 minutes** à partir de l'heure de début jusqu'à l'heure de fin
3. **Récupération des réservations existantes** pour cette date (excluant les réservations annulées et no-show)
4. **Vérification du chevauchement** pour chaque créneau
   - Un créneau est disponible si aucune réservation existante ne chevauche le temps du service
   - Le chevauchement est calculé en fonction de la durée du service (30 min par défaut)
5. **Retour des créneaux disponibles** uniquement

### Exemple de Calcul

**Données:**
- Service: Coupe Homme (30 minutes)
- Heures de travail: 09:00 - 18:00
- Réservations existantes: 10:00-10:30, 14:30-15:00

**Créneaux générés:**
```
09:00-09:30 ✅ Disponible
09:30-10:00 ✅ Disponible
10:00-10:30 ❌ Réservé
10:30-11:00 ✅ Disponible
...
14:00-14:30 ✅ Disponible
14:30-15:00 ❌ Réservé
15:00-15:30 ✅ Disponible
```

## Exemple d'Utilisation

### Request

```bash
curl -X GET 'https://api.barbero.com/api/v1/client/salons/12/services/15/barbers/6/available-slots?date=2026-02-04' \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json'
```

### JavaScript / Fetch

```javascript
const salonId = 12;
const serviceId = 15;
const barberId = 6;
const date = '2026-02-04';

const response = await fetch(
  `/api/v1/client/salons/${salonId}/services/${serviceId}/barbers/${barberId}/available-slots?date=${date}`,
  {
    method: 'GET',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    }
  }
);

const data = await response.json();

if (data.success) {
  console.log('Available slots:', data.data.available_slots);
  console.log('Total slots:', data.data.total_slots);
} else {
  console.error('Error:', data.message);
}
```

### TypeScript / Axios

```typescript
interface AvailableSlot {
  start_time: string;
  end_time: string;
}

interface AvailableSlotsResponse {
  success: boolean;
  message: string;
  data: {
    id_salon: number;
    id_service: number;
    id_barber: number;
    service_name: string;
    service_duration: number;
    barber_name: string;
    date: string;
    working_hours: {
      start: string;
      end: string;
    };
    available_slots: AvailableSlot[];
    total_slots: number;
  };
  debug: string[] | null;
}

async function getAvailableSlots(
  salonId: number,
  serviceId: number,
  barberId: number,
  date: string
): Promise<AvailableSlotsResponse> {
  const response = await axios.get<AvailableSlotsResponse>(
    `/api/v1/client/salons/${salonId}/services/${serviceId}/barbers/${barberId}/available-slots`,
    {
      params: { date }
    }
  );
  return response.data;
}

// Usage
const slots = await getAvailableSlots(12, 15, 6, '2026-02-04');
if (slots.success) {
  slots.data.available_slots.forEach(slot => {
    console.log(`${slot.start_time} - ${slot.end_time}`);
  });
}
```

## Flux Complet Recommandé

### 1. Lister les Salons
```
GET /api/v1/client/salons
```

### 2. Récupérer les Services du Salon
```
GET /api/v1/client/salons/{salonId}/services
```

### 3. Récupérer les Barbers Disponibles pour un Service
```
GET /api/v1/client/salons/{salonId}/available-barbers?service_id={serviceId}
```

### 4. Récupérer les Créneaux Disponibles pour un Barber
```
GET /api/v1/client/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date={date}
```

### 5. Créer une Réservation
```
POST /api/v1/client/reservations
```

## Notes Importantes

### Timezone
- Les dates et heures sont en timezone serveur (défini dans `config/app.php`)
- Les heures sont en format 24h (HH:MM)

### Cas Particuliers

1. **Pas d'heures de travail définies** pour le jour:
   - Retourne un message "Le barber ne travaille pas ce jour-là"
   - Retourne un array `available_slots` vide

2. **Barber complètement réservé**:
   - Retourne un message "Aucun créneau disponible pour cette date"
   - Retourne un array `available_slots` vide

3. **Service avec durée > 30 minutes**:
   - Les créneaux sont toujours générés tous les 30 minutes
   - Mais la validation de disponibilité tient compte de la durée réelle du service
   - Exemple: Service de 60 min, créneau 09:00, il faut que 09:00-10:00 soit libre

### Performance

- Requête optimisée avec eager loading des relations
- Utilise des filtres SQL pour réduire les données en base
- Cache possible: Les créneaux changent souvent, pas de cache recommandé

### Debugging

Si `APP_DEBUG=true` dans `.env`, la réponse inclut:
```json
{
  "debug": [
    "🔄 getAvailableSlots: Starting (salonId=12, serviceId=15, barberId=6)",
    "🔍 getAvailableSlots: Validating parameters...",
    "✅ getAvailableSlots: Parameters validated (date=2026-02-04)",
    "✅ getAvailableSlots: Salon found (id_salon=12, name=Moed)",
    "✅ getAvailableSlots: Service found (id_service=15, name=Coupe Homme, duration=30min)",
    "✅ getAvailableSlots: Barber found (id_barber=6, name=Meddd)",
    "✅ getAvailableSlots: Barber offers this service",
    "🔍 getAvailableSlots: Getting working hours for tuesday",
    "✅ getAvailableSlots: Working hours found (start=09:00, end=18:00)",
    "✅ getAvailableSlots: Parsed working hours (9:0 - 18:0)",
    "🔍 getAvailableSlots: Generating time slots...",
    "✅ getAvailableSlots: Found 2 reservation(s) for this date",
    "✅ getAvailableSlots: Generated 12 available slot(s)",
    "🎉 getAvailableSlots: Completed successfully"
  ]
}
```

## Historique des Versions

| Version | Date | Changements |
|---------|------|-------------|
| 1.0 | 2026-02-04 | Création initiale de l'API |
