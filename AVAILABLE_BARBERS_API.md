# API: Récupérer les Barbiers Disponibles

## Vue d'ensemble
Endpoint pour récupérer la liste des barbiers disponibles d'un salon spécifique pour un service donné, avec les créneaux horaires disponibles pour une date donnée.

## Endpoint

### Récupérer les barbiers disponibles
```
GET /api/v1/client/salons/{salonId}/available-barbers
```

**Alternative (legacy alias):**
```
GET /api/v1/salons/{salonId}/available-barbers
```

## Paramètres

### URL Parameters
- `salonId` (integer, required) - ID du salon

### Query Parameters
- `service_id` (integer, required) - ID du service pour lequel chercher des barbiers disponibles
- `date` (string, optional) - Date au format `Y-m-d`. Par défaut: date du jour actuel

## Validation

```
service_id: required|integer|exists:services,id_service
date: nullable|date_format:Y-m-d
```

## Réponse

### Succès (200 OK)

**Réponse avec barbiers disponibles:**
```json
{
  "success": true,
  "message": "Barbiers disponibles récupérés avec succès",
  "data": {
    "available_barbers": [
      {
        "id_barber": 1,
        "name": "Ahmed Hassan",
        "biography": "Expert en coupe moderne",
        "specialization": "Coupe homme moderne",
        "years_of_experience": 5,
        "average_rating": 4.8,
        "number_of_reviews": 24,
        "is_owner": false,
        "working_hours": {
          "start": "09:00",
          "end": "18:00",
          "break_start": "12:00",
          "break_end": "13:00"
        },
        "available_slots": [
          {
            "start_time": "09:00",
            "end_time": "09:30",
            "formatted": "09:00 - 09:30"
          },
          {
            "start_time": "09:30",
            "end_time": "10:00",
            "formatted": "09:30 - 10:00"
          },
          {
            "start_time": "10:00",
            "end_time": "10:30",
            "formatted": "10:00 - 10:30"
          }
        ],
        "available_count": 3
      },
      {
        "id_barber": 2,
        "name": "Mohamed Ali",
        "biography": "Spécialiste des coiffures classiques",
        "specialization": "Coupe classique",
        "years_of_experience": 8,
        "average_rating": 4.6,
        "number_of_reviews": 18,
        "is_owner": true,
        "working_hours": {
          "start": "10:00",
          "end": "19:00",
          "break_start": "14:00",
          "break_end": "15:00"
        },
        "available_slots": [
          {
            "start_time": "10:00",
            "end_time": "10:30",
            "formatted": "10:00 - 10:30"
          },
          {
            "start_time": "10:30",
            "end_time": "11:00",
            "formatted": "10:30 - 11:00"
          },
          {
            "start_time": "15:00",
            "end_time": "15:30",
            "formatted": "15:00 - 15:30"
          }
        ],
        "available_count": 3
      }
    ],
    "date": "2026-02-05",
    "service_id": 1,
    "service_name": "Coupe homme",
    "service_duration": 30,
    "total_available": 2
  }
}
```

**Réponse sans barbiers disponibles:**
```json
{
  "success": true,
  "message": "Aucun barbier disponible pour cette date",
  "data": {
    "available_barbers": [],
    "date": "2026-02-05",
    "service_id": 1,
    "service_name": "Coupe homme",
    "service_duration": 30,
    "total_available": 0
  }
}
```

### Erreur 404 - Salon ou Service non trouvé

```json
{
  "success": false,
  "message": "Salon non trouvé ou non actif",
  "data": null
}
```

ou

```json
{
  "success": false,
  "message": "Service non trouvé pour ce salon",
  "data": null
}
```

### Erreur 422 - Paramètres invalides

```json
{
  "success": false,
  "message": "Paramètres invalides",
  "errors": {
    "service_id": ["Le champ service_id est requis."],
    "date": ["Le champ date doit être une date au format Y-m-d."]
  }
}
```

### Erreur 500 - Erreur serveur

```json
{
  "success": false,
  "message": "Erreur lors de la récupération des barbiers disponibles",
  "error": "Error message details (only in debug mode)"
}
```

## Critères de Disponibilité

Un barbier est considéré comme **disponible** pour une date donnée si:

1. ✅ Le barbier est **actif** et associé au salon
2. ✅ Le barbier **offre le service** demandé
3. ✅ Le barbier a des **horaires de travail** pour ce jour
4. ✅ Il y a des **créneaux libres** sans réservations confirmées

### Calcul des créneaux disponibles

- Les créneaux sont générés en fonction de la **durée du service**
- Les créneaux qui **chevauchent une réservation confirmée** sont exclus
- Les pauses du barbier sont **automatiquement exclues**
- Les créneaux sont limités aux **heures de travail** du barbier

## Exemples d'Utilisation

### cURL

```bash
# Récupérer les barbiers disponibles pour le service ID 1 aujourd'hui
curl -X GET "http://localhost:8000/api/v1/client/salons/5/available-barbers?service_id=1" \
  -H "Accept: application/json"

# Récupérer les barbiers disponibles pour une date spécifique
curl -X GET "http://localhost:8000/api/v1/client/salons/5/available-barbers?service_id=1&date=2026-02-10" \
  -H "Accept: application/json"
```

### JavaScript/Fetch

```javascript
// Récupérer les barbiers disponibles
const salonId = 5;
const serviceId = 1;
const date = '2026-02-10';

fetch(`/api/v1/client/salons/${salonId}/available-barbers?service_id=${serviceId}&date=${date}`)
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      console.log('Barbiers disponibles:', data.data.available_barbers);
      console.log(`Total: ${data.data.total_available} barbier(s)`);
      
      // Afficher les créneaux du premier barbier
      const barber = data.data.available_barbers[0];
      console.log(`${barber.name} a ${barber.available_count} créneau(x) disponible(s)`);
    } else {
      console.error(data.message);
    }
  })
  .catch(error => console.error('Erreur:', error));
```

### React Hook

```javascript
import { useState, useEffect } from 'react';

function AvailableBarbersComponent({ salonId, serviceId, date }) {
  const [barbers, setBarbers] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    const fetchBarbers = async () => {
      try {
        const params = new URLSearchParams({
          service_id: serviceId,
          ...(date && { date })
        });
        
        const response = await fetch(
          `/api/v1/client/salons/${salonId}/available-barbers?${params}`
        );
        const data = await response.json();
        
        if (data.success) {
          setBarbers(data.data.available_barbers);
        } else {
          setError(data.message);
        }
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchBarbers();
  }, [salonId, serviceId, date]);

  if (loading) return <div>Chargement...</div>;
  if (error) return <div>Erreur: {error}</div>;
  if (barbers.length === 0) return <div>Aucun barbier disponible</div>;

  return (
    <div>
      {barbers.map(barber => (
        <div key={barber.id_barber}>
          <h3>{barber.name}</h3>
          <p>Note: {barber.average_rating}/5 ({barber.number_of_reviews} avis)</p>
          <p>Créneaux disponibles: {barber.available_count}</p>
          <select>
            {barber.available_slots.map((slot, index) => (
              <option key={index} value={slot.start_time}>
                {slot.formatted}
              </option>
            ))}
          </select>
        </div>
      ))}
    </div>
  );
}
```

## Logique de Filtrage Détaillée

### 1. Vérification du Salon
- Salon doit exister (`id_salon = ?`)
- Salon doit être actif (`is_active = true`)
- Salon doit être approuvé (`status = 'APPROVED'`)

### 2. Vérification du Service
- Service doit exister (`id_service = ?`)
- Service doit appartenir au salon (`id_salon = ?`)

### 3. Récupération des Barbiers
- Barbiers actifs du salon (`status = 'active'`)
- Barbiers qui offrent le service demandé
- Barbiers avec horaires disponibles pour le jour

### 4. Calcul des Créneaux
```
Pour chaque barbier:
  1. Récupérer les horaires de travail du jour
  2. Récupérer les réservations confirmées du jour
  3. Pour chaque créneau (de durée = durée du service):
     - Si le créneau ne chevauche PAS une réservation:
       → Ajouter à la liste des créneaux disponibles
```

## Notes Importantes

1. **Réservations considérées:** Seules les réservations avec les statuts `PENDING`, `CONFIRMED` ou `COMPLETED` sont prises en compte
2. **Pauses:** Les pauses du barbier (`break_start` et `break_end`) sont automatiquement exclues
3. **Date par défaut:** Si aucune date n'est spécifiée, la date du jour actuel est utilisée
4. **Heures fermées:** Aucun créneau n'est proposé si le barbier ne travaille pas ce jour
5. **Performance:** L'endpoint utilise des requêtes optimisées avec `with()` pour éviter les N+1 queries
6. **Throttling:** L'endpoint a un limite de débit (public rate limiting)

## Status Codes

| Code | Signification |
|------|--------------|
| 200 | Succès - Barbiers récupérés (même si liste vide) |
| 404 | Salon ou Service non trouvé |
| 422 | Paramètres de validation invalides |
| 500 | Erreur serveur interne |

## Mise en Cache

Recommandation pour le frontend: mettre en cache les résultats avec une TTL de **5-10 minutes** pour éviter les requêtes répétées pour la même date et service.

```javascript
// Exemple avec TTL de 5 minutes
const cache = new Map();

async function getAvailableBarbers(salonId, serviceId, date) {
  const key = `${salonId}:${serviceId}:${date}`;
  const cached = cache.get(key);
  
  if (cached && Date.now() - cached.time < 5 * 60 * 1000) {
    return cached.data;
  }
  
  const response = await fetch(`/api/v1/client/salons/${salonId}/available-barbers?service_id=${serviceId}&date=${date}`);
  const data = await response.json();
  
  cache.set(key, { data, time: Date.now() });
  return data;
}
```

## Voir Aussi

- [API Réservation](./BARBER_API_ENDPOINTS.md)
- [API Disponibilité Salon](./AVAILABLE_SLOTS_API.md)
- [API Barbiers Salon](./BARBER_API_ENDPOINTS.md#get-salon-barbers)
