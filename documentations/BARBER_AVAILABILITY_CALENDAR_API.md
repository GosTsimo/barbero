# API - Disponibilités & Calendrier (Coiffeur Connecté)

## Endpoints pour le coiffeur connecté

Tous les endpoints utilisent l'authentification **Sanctum** (Bearer Token).
Base URL: `/api/barber/me/`

### Table des matières

1. [GET - Horaires de travail](#1-get---horaires-de-travail)
2. [PUT - Mettre à jour les horaires](#2-put---mettre-à-jour-les-horaires)
3. [PUT - Pauses automatiques](#3-put---pauses-automatiques)
4. [GET - Jours de congés](#4-get---jours-de-congés)
5. [POST - Ajouter un congé](#5-post---ajouter-un-congé)
6. [DELETE - Supprimer un congé](#6-delete---supprimer-un-congé)
7. [PUT - Synchronisation calendrier](#7-put---synchronisation-calendrier)
8. [GET - Planning complet](#8-get---planning-complet)

---

## 1. GET - Horaires de travail

**Endpoint:** `GET /api/barber/me/working-hours`

**Description:** Récupère les horaires de travail de chaque jour (lun-dim) avec le statut actif/fermé et les heures.

**Authentification:** Oui (Bearer Token)

**Paramètres:** Aucun

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Working hours retrieved successfully",
  "data": {
    "barber_id": 1,
    "barber_name": "Jean Dupont",
    "working_hours": [
      {
        "day": "Sunday",
        "day_of_week": 0,
        "start_time": null,
        "end_time": null,
        "is_active": false
      },
      {
        "day": "Monday",
        "day_of_week": 1,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Tuesday",
        "day_of_week": 2,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Wednesday",
        "day_of_week": 3,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Thursday",
        "day_of_week": 4,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Friday",
        "day_of_week": 5,
        "start_time": "09:00",
        "end_time": "20:00",
        "is_active": true
      },
      {
        "day": "Saturday",
        "day_of_week": 6,
        "start_time": "10:00",
        "end_time": "18:00",
        "is_active": true
      }
    ]
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| GET_WORKING_HOURS_ERROR | 500 | Erreur serveur lors de la récupération |

---

## 2. PUT - Mettre à jour les horaires

**Endpoint:** `PUT /api/barber/me/working-hours`

**Description:** Met à jour les horaires de travail pour chaque jour.

**Authentification:** Oui (Bearer Token)

**Body (JSON):**

```json
{
  "working_hours": [
    {
      "day_of_week": 0,
      "is_active": false,
      "start_time": null,
      "end_time": null
    },
    {
      "day_of_week": 1,
      "is_active": true,
      "start_time": "09:00",
      "end_time": "18:00"
    },
    {
      "day_of_week": 2,
      "is_active": true,
      "start_time": "09:00",
      "end_time": "18:00"
    },
    {
      "day_of_week": 5,
      "is_active": true,
      "start_time": "09:00",
      "end_time": "20:00"
    },
    {
      "day_of_week": 6,
      "is_active": true,
      "start_time": "10:00",
      "end_time": "18:00"
    }
  ]
}
```

**Validation:**

| Champ | Règles | Description |
|-------|--------|-------------|
| working_hours | required\|array | Tableau des horaires |
| working_hours.*.day_of_week | required\|integer\|min:0\|max:6 | Jour de la semaine (0=Dimanche, 6=Samedi) |
| working_hours.*.is_active | required\|boolean | Jour actif ou fermé |
| working_hours.*.start_time | required_if(is_active,true)\|date_format:H:i | Heure d'ouverture (format 24h) |
| working_hours.*.end_time | required_if(is_active,true)\|date_format:H:i | Heure de fermeture (format 24h) |

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Working hours updated successfully",
  "data": {
    "barber_id": 1,
    "updated_at": "2026-01-18T15:30:45.000000Z"
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| UPDATE_WORKING_HOURS_ERROR | 500 | Erreur lors de la mise à jour |

---

## 3. PUT - Pauses automatiques

**Endpoint:** `PUT /api/barber/me/auto-breaks`

**Description:** Configure les pauses automatiques (ex: 15min toutes les 4h).

**Authentification:** Oui (Bearer Token)

**Body (JSON):**

```json
{
  "enable_auto_breaks": true,
  "break_duration": 15,
  "break_interval_hours": 4
}
```

**Validation:**

| Champ | Règles | Description |
|-------|--------|-------------|
| enable_auto_breaks | required\|boolean | Activer/désactiver les pauses auto |
| break_duration | required_if(enable_auto_breaks,true)\|integer\|min:5\|max:120 | Durée de la pause en minutes (5-120) |
| break_interval_hours | required_if(enable_auto_breaks,true)\|integer\|min:1\|max:8 | Intervalle en heures entre chaque pause (1-8) |

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Auto breaks configuration updated successfully",
  "data": {
    "barber_id": 1,
    "enable_auto_breaks": true,
    "break_duration": 15,
    "break_interval_hours": 4
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| UPDATE_AUTO_BREAKS_ERROR | 500 | Erreur lors de la mise à jour |

---

## 4. GET - Jours de congés

**Endpoint:** `GET /api/barber/me/holidays`

**Description:** Liste tous les congés planifiés avec date début/fin et raison.

**Authentification:** Oui (Bearer Token)

**Paramètres:** Aucun

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Holidays retrieved successfully",
  "data": {
    "barber_id": 1,
    "total_holidays": 2,
    "holidays": [
      {
        "id": 1,
        "start_date": "2026-02-10",
        "end_date": "2026-02-15",
        "reason": "Vacances",
        "description": "Vacances en montagne",
        "created_at": "2026-01-18T10:00:00.000000Z"
      },
      {
        "id": 2,
        "start_date": "2026-03-01",
        "end_date": "2026-03-01",
        "reason": "Jour férié",
        "description": "Dimanche de Pâques",
        "created_at": "2026-01-18T11:30:00.000000Z"
      }
    ]
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| GET_HOLIDAYS_ERROR | 500 | Erreur lors de la récupération |

---

## 5. POST - Ajouter un congé

**Endpoint:** `POST /api/barber/me/holidays`

**Description:** Crée une nouvelle période de congé/absence.

**Authentification:** Oui (Bearer Token)

**Body (JSON):**

```json
{
  "start_date": "2026-02-10",
  "end_date": "2026-02-15",
  "reason": "Vacances",
  "description": "Vacances en montagne avec la famille"
}
```

**Validation:**

| Champ | Règles | Description |
|-------|--------|-------------|
| start_date | required\|date_format:Y-m-d\|after_or_equal:today | Date de début (format YYYY-MM-DD) |
| end_date | required\|date_format:Y-m-d\|after_or_equal:start_date | Date de fin (format YYYY-MM-DD) |
| reason | required\|string\|max:100 | Raison du congé |
| description | nullable\|string\|max:500 | Description optionnelle |

**Réponse réussie (201):**

```json
{
  "success": true,
  "message": "Holiday created successfully",
  "data": {
    "id": 1,
    "start_date": "2026-02-10",
    "end_date": "2026-02-15",
    "reason": "Vacances"
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| CREATE_HOLIDAY_ERROR | 500 | Erreur lors de la création |

---

## 6. DELETE - Supprimer un congé

**Endpoint:** `DELETE /api/barber/me/holidays/{holidayId}`

**Description:** Supprime une période de congé.

**Authentification:** Oui (Bearer Token)

**Paramètres URL:**

| Paramètre | Type | Description |
|-----------|------|-------------|
| holidayId | integer | ID du congé à supprimer |

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Holiday deleted successfully",
  "data": {
    "deleted_id": 1
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| HOLIDAY_NOT_FOUND | 404 | Le congé n'existe pas |
| DELETE_HOLIDAY_ERROR | 500 | Erreur lors de la suppression |

---

## 7. PUT - Synchronisation calendrier

**Endpoint:** `PUT /api/barber/me/calendar-sync`

**Description:** Active/désactive la synchronisation avec Google Calendar, Outlook ou Apple Calendar.

**Authentification:** Oui (Bearer Token)

**Body (JSON):**

```json
{
  "google_calendar_enabled": true,
  "outlook_calendar_enabled": false,
  "apple_calendar_enabled": false,
  "google_calendar_token": "ya29.a0AfH6SMB...",
  "outlook_calendar_token": null,
  "apple_calendar_token": null
}
```

**Validation:**

| Champ | Règles | Description |
|-------|--------|-------------|
| google_calendar_enabled | sometimes\|boolean | Activer Google Calendar |
| outlook_calendar_enabled | sometimes\|boolean | Activer Outlook Calendar |
| apple_calendar_enabled | sometimes\|boolean | Activer Apple Calendar |
| google_calendar_token | nullable\|string | Token d'authentification Google |
| outlook_calendar_token | nullable\|string | Token d'authentification Outlook |
| apple_calendar_token | nullable\|string | Token d'authentification Apple |

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Calendar sync updated successfully",
  "data": {
    "barber_id": 1,
    "google_enabled": true,
    "outlook_enabled": false,
    "apple_enabled": false
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| UPDATE_CALENDAR_SYNC_ERROR | 500 | Erreur lors de la mise à jour |

---

## 8. GET - Planning complet

**Endpoint:** `GET /api/barber/me/schedule`

**Description:** Récupère le planning complet avec créneaux, rendez-vous et jours de congés.

**Authentification:** Oui (Bearer Token)

**Paramètres:** Aucun

**Réponse réussie (200):**

```json
{
  "success": true,
  "message": "Schedule retrieved successfully",
  "data": {
    "barber_id": 1,
    "barber_name": "Jean Dupont",
    "working_hours": [
      {
        "day": "Sunday",
        "day_of_week": 0,
        "start_time": null,
        "end_time": null,
        "is_working": false
      },
      {
        "day": "Monday",
        "day_of_week": 1,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_working": true
      },
      {
        "day": "Tuesday",
        "day_of_week": 2,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_working": true
      },
      {
        "day": "Wednesday",
        "day_of_week": 3,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_working": true
      },
      {
        "day": "Thursday",
        "day_of_week": 4,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_working": true
      },
      {
        "day": "Friday",
        "day_of_week": 5,
        "start_time": "09:00",
        "end_time": "20:00",
        "is_working": true
      },
      {
        "day": "Saturday",
        "day_of_week": 6,
        "start_time": "10:00",
        "end_time": "18:00",
        "is_working": true
      }
    ],
    "upcoming_reservations": [
      {
        "id": 1,
        "date": "2026-01-20",
        "time": "10:00",
        "client_name": "Marie Martin",
        "service": "Coupe classique",
        "status": "CONFIRMED"
      },
      {
        "id": 2,
        "date": "2026-01-20",
        "time": "11:00",
        "client_name": "Pierre Durand",
        "service": "Barbe + coupe",
        "status": "CONFIRMED"
      },
      {
        "id": 3,
        "date": "2026-01-21",
        "time": "14:30",
        "client_name": "Sophie Bernard",
        "service": "Coloration",
        "status": "PENDING"
      }
    ],
    "holidays": [
      {
        "id": 1,
        "start_date": "2026-02-10",
        "end_date": "2026-02-15",
        "reason": "Vacances"
      }
    ],
    "total_reservations_next_7_days": 3
  }
}
```

**Erreurs possibles:**

| Code | HTTP | Message |
|------|------|---------|
| BARBER_NOT_FOUND | 404 | Le coiffeur n'existe pas |
| GET_SCHEDULE_ERROR | 500 | Erreur lors de la récupération |

---

## Exemples d'utilisation cURL

### 1. Récupérer les horaires de travail

```bash
curl -X GET "http://localhost:8000/api/barber/me/working-hours" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

### 2. Mettre à jour les horaires

```bash
curl -X PUT "http://localhost:8000/api/barber/me/working-hours" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "working_hours": [
      {"day_of_week": 1, "is_active": true, "start_time": "09:00", "end_time": "18:00"},
      {"day_of_week": 2, "is_active": true, "start_time": "09:00", "end_time": "18:00"},
      {"day_of_week": 6, "is_active": true, "start_time": "10:00", "end_time": "18:00"}
    ]
  }'
```

### 3. Configurer les pauses automatiques

```bash
curl -X PUT "http://localhost:8000/api/barber/me/auto-breaks" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "enable_auto_breaks": true,
    "break_duration": 15,
    "break_interval_hours": 4
  }'
```

### 4. Créer un congé

```bash
curl -X POST "http://localhost:8000/api/barber/me/holidays" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "start_date": "2026-02-10",
    "end_date": "2026-02-15",
    "reason": "Vacances",
    "description": "Vacances en montagne"
  }'
```

### 5. Récupérer le planning complet

```bash
curl -X GET "http://localhost:8000/api/barber/me/schedule" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

---

## Notes importantes

- ✅ Tous les endpoints nécessitent une authentification Sanctum
- ✅ Les horaires utilisent le format 24h (HH:mm)
- ✅ Les dates utilisent le format ISO (YYYY-MM-DD)
- ✅ Les jours de la semaine vont de 0 (dimanche) à 6 (samedi)
- ✅ Les actions créent automatiquement des logs d'activité
- ✅ Les erreurs sont loggées dans les logs système
- ⚠️ Les congés ne peuvent pas être créés pour des dates passées
- ⚠️ La suppression d'un congé ne peut être faite que par le coiffeur propriétaire

---

## Code d'erreur complets

| Code | HTTP | Description |
|------|------|-------------|
| BARBER_NOT_FOUND | 404 | Coiffeur non trouvé |
| HOLIDAY_NOT_FOUND | 404 | Congé non trouvé |
| GET_WORKING_HOURS_ERROR | 500 | Erreur récupération horaires |
| UPDATE_WORKING_HOURS_ERROR | 500 | Erreur mise à jour horaires |
| UPDATE_AUTO_BREAKS_ERROR | 500 | Erreur mise à jour pauses |
| GET_HOLIDAYS_ERROR | 500 | Erreur récupération congés |
| CREATE_HOLIDAY_ERROR | 500 | Erreur création congé |
| DELETE_HOLIDAY_ERROR | 500 | Erreur suppression congé |
| UPDATE_CALENDAR_SYNC_ERROR | 500 | Erreur mise à jour sync |
| GET_SCHEDULE_ERROR | 500 | Erreur récupération planning |
