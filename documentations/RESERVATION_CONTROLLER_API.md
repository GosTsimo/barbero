# ReservationController - Documentation API Complète

## Vue d'ensemble
Le `ReservationController` gère l'ensemble du cycle de vie des réservations dans l'application Barbero. Il fournit les endpoints pour créer, consulter, modifier et annuler des réservations de services dans les salons de coiffure.

## Authentification
Tous les endpoints nécessitent une authentification via **Sanctum** (Bearer Token).

```
Authorization: Bearer {token}
```

---

## Endpoints

### 1. Lister les réservations de l'utilisateur
**GET** `/api/reservations`

Liste toutes les réservations de l'utilisateur connecté.

#### Paramètres de Requête
| Paramètre | Type | Description |
|-----------|------|-------------|
| `status` | string | Filtrer par statut (PENDING, CONFIRMED, COMPLETED, CANCELLED, etc.) |
| `salon_id` | integer | Filtrer par salon |
| `date_from` | date | Filtrer par date de début (Y-m-d) |
| `date_to` | date | Filtrer par date de fin (Y-m-d) |
| `per_page` | integer | Nombre de résultats par page (défaut: 15) |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservations récupérées avec succès",
  "data": {
    "reservations": [
      {
        "id_reservation": 1,
        "id_client": 5,
        "id_salon": 3,
        "reservation_date": "2025-01-20",
        "start_time": "14:00:00",
        "end_time": "15:00:00",
        "total_price": 45.00,
        "status": "CONFIRMED",
        "status_notes": "Cliente confirmée",
        "is_walk_in": false,
        "source": "mobile_app",
        "client": {
          "id_clients": 5,
          "name": "Ahmed El Bahri",
          "phone_number": "+212612345678"
        },
        "salon": {
          "id_salon": 3,
          "name": "Coiffure Excellence",
          "phone": "+212523456789"
        },
        "services": [
          {
            "id_service": 10,
            "name": "Coupe Classique",
            "price": 45.00
          }
        ],
        "created_at": "2025-01-10T10:30:00Z",
        "updated_at": "2025-01-10T10:30:00Z"
      }
    ],
    "pagination": {
      "total": 15,
      "per_page": 15,
      "current_page": 1,
      "last_page": 1
    }
  }
}
```

#### Réponse Erreur
- **500**: Erreur serveur lors de la récupération

---

### 2. Consulter une réservation
**GET** `/api/reservations/{id}`

Récupère les détails complets d'une réservation spécifique.

#### Paramètres de Route
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | ID de la réservation (id_reservation) |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation récupérée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "id_client": 5,
      "id_salon": 3,
      "reservation_date": "2025-01-20",
      "start_time": "14:00:00",
      "end_time": "15:00:00",
      "total_price": 45.00,
      "status": "CONFIRMED",
      "status_notes": "Cliente confirmée",
      "is_walk_in": false,
      "source": "mobile_app",
      "client": {
        "id_clients": 5,
        "name": "Ahmed El Bahri",
        "phone_number": "+212612345678"
      },
      "salon": {
        "id_salon": 3,
        "name": "Coiffure Excellence",
        "phone": "+212523456789"
      },
      "services": [
        {
          "id_service": 10,
          "name": "Coupe Classique",
          "price": 45.00
        }
      ],
      "created_at": "2025-01-10T10:30:00Z",
      "updated_at": "2025-01-10T10:30:00Z"
    }
  }
}
```

#### Réponses d'Erreur
- **403 Unauthorized**: Vous n'êtes pas autorisé à accéder à cette réservation
- **404 Not Found**: Réservation non trouvée
- **500**: Erreur serveur

---

### 3. Créer une réservation
**POST** `/api/reservations`

Crée une nouvelle réservation pour l'utilisateur connecté.

#### Validation des Conditions
- La date ne peut pas être dans le passé
- Le salon doit exister
- Le salon doit être ouvert à cette date (vérification availabilities)
- Pas de fermeture salon (salon_closures) à cette date
- Les créneaux horaires ne doivent pas être en conflit
- Les services doivent appartenir au salon
- L'heure de fin doit être après l'heure de début

#### Corps de la Requête
```json
{
  "id_salon": 3,
  "reservation_date": "2025-01-20",
  "start_time": "14:00:00",
  "end_time": "15:30:00",
  "services": [10, 11],
  "is_walk_in": false,
  "source": "mobile_app",
  "status_notes": "Réservation importante"
}
```

| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `id_salon` | integer | ✓ | ID du salon |
| `reservation_date` | date | ✓ | Date (Y-m-d) |
| `start_time` | time | ✓ | Heure de début (H:i:s) |
| `end_time` | time | ✓ | Heure de fin (H:i:s) |
| `services` | array | ✓ | Tableau d'IDs de services |
| `is_walk_in` | boolean | - | Client sans rendez-vous (défaut: false) |
| `source` | string | - | Source (mobile_app, web, phone, walk_in) |
| `status_notes` | string | - | Notes (max 500 caractères) |

#### Réponse Succès (201)
```json
{
  "success": true,
  "message": "Réservation créée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "id_client": 5,
      "id_salon": 3,
      "reservation_date": "2025-01-20",
      "start_time": "14:00:00",
      "end_time": "15:30:00",
      "total_price": 75.00,
      "status": "PENDING",
      "status_notes": "Réservation importante",
      "is_walk_in": false,
      "source": "mobile_app",
      "client": {...},
      "salon": {...},
      "services": [
        {"id_service": 10, "name": "Coupe Classique", "price": 45.00},
        {"id_service": 11, "name": "Rasage", "price": 30.00}
      ],
      "created_at": "2025-01-10T10:30:00Z",
      "updated_at": "2025-01-10T10:30:00Z"
    }
  }
}
```

#### Réponses d'Erreur
- **404 Not Found**: 
  - CLIENT_NOT_FOUND: Profil client non trouvé
  - SALON_NOT_FOUND: Salon non trouvé
  - SERVICE_NOT_AVAILABLE: Un ou plusieurs services ne sont pas disponibles
- **422 Unprocessable Entity**:
  - SALON_CLOSED: Le salon est fermé à cette date
  - CONFLICT_RESERVATION: Ce créneau horaire est déjà réservé
  - Erreurs de validation
- **500**: Erreur serveur

---

### 4. Modifier une réservation
**PUT** `/api/reservations/{id}`

Modifie une réservation existante (date, heure, notes).

#### Conditions
- La réservation doit être en statut PENDING ou CONFIRMED
- Les nouveaux créneaux ne doivent pas être en conflit

#### Corps de la Requête
```json
{
  "reservation_date": "2025-01-21",
  "start_time": "15:00:00",
  "end_time": "16:00:00",
  "status_notes": "Déplacé par client"
}
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation modifiée avec succès",
  "data": {
    "reservation": {...}
  }
}
```

#### Réponses d'Erreur
- **403 Unauthorized**: Vous n'êtes pas autorisé à modifier cette réservation
- **404 Not Found**: Réservation non trouvée
- **422 Unprocessable Entity**:
  - RESERVATION_NOT_UPDATABLE: Cette réservation ne peut pas être modifiée
  - CONFLICT_RESERVATION: Ce créneau horaire est déjà réservé
  - Erreurs de validation
- **500**: Erreur serveur

---

### 5. Mettre à jour le statut
**PATCH** `/api/reservations/{id}/status`

Change le statut d'une réservation avec validation des transitions.

#### Transitions Valides
```
PENDING     → CONFIRMED, CANCELLED, REJECTED
CONFIRMED   → COMPLETED, CANCELLED, NO_SHOW, RESCHEDULED
RESCHEDULED → CONFIRMED, CANCELLED
```

#### Corps de la Requête
```json
{
  "status": "CONFIRMED",
  "status_notes": "Confirmé par le salon"
}
```

| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `status` | string | ✓ | Nouveau statut |
| `status_notes` | string | - | Notes supplémentaires |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Statut de la réservation mis à jour",
  "data": {
    "reservation": {...}
  }
}
```

#### Réponses d'Erreur
- **404 Not Found**: Réservation non trouvée
- **422 Unprocessable Entity**: INVALID_STATUS_TRANSITION
- **500**: Erreur serveur

---

### 6. Confirmer une réservation
**POST** `/api/reservations/{id}/confirm`

Confirme rapidement une réservation en attente.

#### Corps de la Requête
```json
{}
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation confirmée avec succès",
  "data": {
    "reservation": {...}
  }
}
```

#### Réponses d'Erreur
- **404 Not Found**: Réservation non trouvée
- **422 Unprocessable Entity**: INVALID_STATUS_TRANSITION
- **500**: Erreur serveur

---

### 7. Reprogrammer une réservation
**POST** `/api/reservations/{id}/reschedule`

Reprogramme une réservation pour une autre date/heure.

#### Conditions
- La réservation doit être PENDING ou CONFIRMED
- Les nouveaux créneaux doivent être disponibles

#### Corps de la Requête
```json
{
  "reservation_date": "2025-01-25",
  "start_time": "16:00:00",
  "end_time": "17:00:00",
  "reason": "Client demande changement de date"
}
```

| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `reservation_date` | date | ✓ | Nouvelle date (Y-m-d) |
| `start_time` | time | ✓ | Nouvelle heure de début |
| `end_time` | time | ✓ | Nouvelle heure de fin |
| `reason` | string | - | Raison du changement |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation reprogrammée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "status": "RESCHEDULED",
      "reservation_date": "2025-01-25",
      "start_time": "16:00:00",
      "end_time": "17:00:00",
      ...
    }
  }
}
```

#### Réponses d'Erreur
- **404 Not Found**: Réservation non trouvée
- **422 Unprocessable Entity**:
  - RESERVATION_NOT_UPDATABLE: Réservation ne peut pas être reprogrammée
  - CONFLICT_RESERVATION: Créneau déjà réservé
- **500**: Erreur serveur

---

### 8. Annuler une réservation
**POST** `/api/reservations/{id}/cancel`

Annule une réservation.

#### Conditions
- La réservation doit être PENDING, CONFIRMED ou RESCHEDULED

#### Corps de la Requête
```json
{
  "reason": "Client ne peut pas venir",
  "refund_notes": "Remboursement complet à traiter"
}
```

| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `reason` | string | - | Raison de l'annulation |
| `refund_notes` | string | - | Notes concernant le remboursement |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation annulée avec succès",
  "data": {
    "reservation": {
      "id_reservation": 1,
      "status": "CANCELLED",
      "status_notes": "Client ne peut pas venir",
      ...
    }
  }
}
```

#### Réponses d'Erreur
- **403 Unauthorized**: Vous n'êtes pas autorisé à annuler cette réservation
- **404 Not Found**: Réservation non trouvée
- **422 Unprocessable Entity**: RESERVATION_NOT_CANCELABLE
- **500**: Erreur serveur

---

### 9. Supprimer une réservation
**DELETE** `/api/reservations/{id}`

Supprime définitivement une réservation de la base de données.

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Réservation supprimée avec succès"
}
```

#### Réponses d'Erreur
- **403 Unauthorized**: Vous n'êtes pas autorisé à supprimer cette réservation
- **404 Not Found**: Réservation non trouvée
- **500**: Erreur serveur

---

### 10. Obtenir les créneaux disponibles
**GET** `/api/salons/{id_salon}/availability-slots`

Récupère les créneaux horaires disponibles pour un salon à une date donnée.

#### Paramètres de Requête
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `date` | date | ✓ | Date au format Y-m-d |
| `duration` | integer | - | Durée en minutes (défaut: 30) |

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Créneaux disponibles récupérés",
  "data": {
    "date": "2025-01-20",
    "salon_hours": {
      "opening_time": "09:00:00",
      "closing_time": "19:00:00"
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
        "available": false
      },
      {
        "start_time": "10:00:00",
        "end_time": "10:30:00",
        "available": true
      }
    ],
    "total_available": 8
  }
}
```

#### Réponses d'Erreur
- **404 Not Found**: 
  - DATE_REQUIRED: La date est requise
  - SALON_NOT_FOUND: Salon non trouvé
- **500**: Erreur serveur

---

## Statuts de Réservation

| Statut | Description | Transitions Possibles |
|--------|-------------|----------------------|
| **PENDING** | En attente de confirmation | CONFIRMED, CANCELLED, REJECTED |
| **CONFIRMED** | Confirmée par le salon | COMPLETED, CANCELLED, NO_SHOW, RESCHEDULED |
| **COMPLETED** | Complétée (service rendu) | - |
| **CANCELLED** | Annulée par le client | - |
| **REJECTED** | Rejetée par le salon | - |
| **NO_SHOW** | Client absent | - |
| **RESCHEDULED** | Reprogrammée | CONFIRMED, CANCELLED |

---

## Sources de Réservation

| Source | Description |
|--------|-------------|
| `mobile_app` | Application mobile |
| `web` | Site web |
| `phone` | Par téléphone |
| `walk_in` | Sans rendez-vous |

---

## Erreurs Communes

### CONFLICT_RESERVATION
**Description**: Le créneau horaire demandé est déjà réservé.

**Solution**: Utiliser l'endpoint `/api/salons/{id_salon}/availability-slots` pour vérifier les créneaux disponibles.

### SALON_CLOSED
**Description**: Le salon est fermé à cette date.

**Causes**:
- La disponibilité (availability) n'existe pas ou est marquée comme fermée
- Une fermeture salon (closure) existe pour cette date

**Solution**: Vérifier les availabilities et closures du salon.

### INVALID_STATUS_TRANSITION
**Description**: Le changement de statut demandé n'est pas autorisé.

**Solution**: Vérifier le statut actuel et les transitions valides.

### UNAUTHORIZED
**Description**: Vous n'êtes pas autorisé à accéder/modifier cette ressource.

**Causes**:
- Vous essayez d'accéder à une réservation d'un autre client
- Vous n'êtes pas propriétaire du salon

---

## Logging et Audit

Chaque action est enregistrée dans la table `activity_logs`:
- **create**: Création de réservation
- **update**: Modification de réservation
- **update_status**: Changement de statut
- **confirm**: Confirmation
- **reschedule**: Reprogrammation
- **cancel**: Annulation
- **delete**: Suppression

---

## Exemple Complet d'Utilisation

### 1. Créer une réservation
```bash
curl -X POST http://localhost:8000/api/reservations \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "id_salon": 3,
    "reservation_date": "2025-01-20",
    "start_time": "14:00:00",
    "end_time": "15:00:00",
    "services": [10, 11],
    "source": "mobile_app"
  }'
```

### 2. Vérifier les créneaux disponibles
```bash
curl -X GET 'http://localhost:8000/api/salons/3/availability-slots?date=2025-01-20&duration=30' \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 3. Confirmer la réservation
```bash
curl -X POST http://localhost:8000/api/reservations/1/confirm \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

### 4. Lister les réservations
```bash
curl -X GET 'http://localhost:8000/api/reservations?status=CONFIRMED' \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Notes Importants

1. **Prix Total**: Calculé automatiquement à partir des services sélectionnés lors de la création
2. **Dates/Heures**: Format ISO 8601 (Y-m-d pour dates, H:i:s pour heures)
3. **Pagination**: Par défaut 15 résultats par page
4. **Timezone**: Utiliser le fuseau horaire du serveur (généralement UTC)
5. **Rate Limiting**: Le middleware `throttle:protected` s'applique à tous les endpoints protégés

