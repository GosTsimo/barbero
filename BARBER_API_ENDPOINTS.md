# 📝 Résumé des Endpoints Créés - Barbero Barber APIs

## ✅ Endpoints Implémentés

### 1. **GET /api/barber/appointments**
- **Description**: Récupère les rendez-vous d'un coiffeur filtrés par date
- **Paramètres**:
  - `startDate` (requis): Date de début au format `YYYY-MM-DD`
  - `endDate` (requis): Date de fin au format `YYYY-MM-DD`
  - `page` (optionnel): Numéro de page (défaut: 1)
  - `pageSize` (optionnel): Nombre d'éléments par page (défaut: 50)
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "appointment_date": "2026-01-15",
        "appointment_time": "09:00",
        "duration": 45,
        "client_name": "Karim Benzema",
        "client_phone": "+33612345678",
        "is_vip": true,
        "service_name": "Coupe Premium + Barbe",
        "price": 35.00,
        "status": "confirmed",
        "is_paid": true,
        "notes": "Préfère les ciseaux vintage"
      }
    ],
    "pagination": {
      "page": 1,
      "pageSize": 50,
      "total": 8
    }
  }
}
```

---

### 2. **GET /api/barber/available-slots**
- **Description**: Récupère les créneaux disponibles d'un coiffeur pour une date donnée
- **Paramètres**:
  - `date` (requis): Date au format `YYYY-MM-DD`
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "startTime": "08:00",
        "endTime": "09:00",
        "duration": 60,
        "isUrgent": false
      },
      {
        "startTime": "11:00",
        "endTime": "12:00",
        "duration": 60,
        "isUrgent": true
      }
    ]
  }
}
```

---

### 3. **GET /api/barber/calendar/stats**
- **Description**: Récupère les statistiques mensuelles du calendrier du coiffeur
- **Paramètres**:
  - `month` (optionnel): Mois (1-12, défaut: mois actuel)
  - `year` (optionnel): Année (défaut: année actuelle)
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse**:
```json
{
  "success": true,
  "data": {
    "data": {
      "totalAppointments": 8,
      "completedAppointments": 5,
      "cancelledAppointments": 1,
      "noShowAppointments": 1,
      "totalRevenue": 255.00,
      "occupancyRate": 78.5
    }
  }
}
```

---

### 4. **GET /api/barber/unavailable-dates**
- **Description**: Récupère les dates indisponibles du coiffeur (congés, formations, etc.)
- **Paramètres**: Aucun
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "date": "2026-01-25",
        "reason": "Congé",
        "type": "vacation",
        "endDate": "2026-01-30"
      },
      {
        "date": "2026-01-20",
        "reason": "Formation",
        "type": "training",
        "endDate": "2026-01-20"
      }
    ]
  }
}
```

---

### 5. **POST /api/barber/slots**
- **Description**: Crée un nouveau créneau disponible pour le coiffeur
- **Body (JSON)**:
```json
{
  "startTime": "08:00",
  "endTime": "09:00",
  "date": "2026-01-15",
  "isUrgent": false
}
```
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse** (201 Created):
```json
{
  "success": true,
  "data": {
    "id": 123,
    "startTime": "08:00",
    "endTime": "09:00",
    "date": "2026-01-15",
    "isUrgent": false,
    "createdAt": "2026-01-15T10:30:00Z"
  }
}
```

---

### 6. **POST /api/barber/flash-promo**
- **Description**: Crée une promotion flash pour certains services
- **Body (JSON)**:
```json
{
  "discountPercentage": 20,
  "services": ["Coupe", "Barbe"],
  "validUntil": "2026-01-20",
  "description": "Promo spéciale"
}
```
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse** (201 Created):
```json
{
  "success": true,
  "data": {
    "id": 456,
    "discountPercentage": 20,
    "services": ["Coupe", "Barbe"],
    "validUntil": "2026-01-20",
    "createdAt": "2026-01-15T10:30:00Z"
  }
}
```

---

### 7. **PATCH /api/barber/appointments/{appointmentId}**
- **Description**: Met à jour les détails d'un rendez-vous
- **Body (JSON)**:
```json
{
  "status": "confirmed",
  "is_paid": true,
  "notes": "Mis à jour"
}
```
- **Authentification**: Sanctum (Barber uniquement)
- **Réponse**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "appointment_date": "2026-01-15",
    "appointment_time": "09:00",
    "duration": 45,
    "client_name": "Karim Benzema",
    "client_phone": "+33612345678",
    "is_vip": true,
    "service_name": "Coupe Premium + Barbe",
    "price": 35.00,
    "status": "confirmed",
    "is_paid": true,
    "notes": "Mis à jour",
    "updatedAt": "2026-01-15T10:30:00Z"
  }
}
```

---

## 📊 Fichiers Créés/Modifiés

### Routes
- **[routes/api.php](routes/api.php)** - Ajout du groupe `barber` avec 7 routes

### Contrôleurs
- **[app/Http/Controllers/BarberController.php](app/Http/Controllers/BarberController.php)** - 7 nouvelles méthodes implémentées

### Modèles
- **[app/Models/FlashPromo.php](app/Models/FlashPromo.php)** - Modèle pour les promotions flash
- **[app/Models/BarberSlot.php](app/Models/BarberSlot.php)** - Modèle pour les créneaux disponibles

### Migrations
- **[database/migrations/2026_01_15_create_flash_promos_table.php](database/migrations/2026_01_15_create_flash_promos_table.php)** - Table pour les promos
- **[database/migrations/2026_01_15_create_barber_slots_table.php](database/migrations/2026_01_15_create_barber_slots_table.php)** - Table pour les créneaux

---

## 🚀 Installation

Exécutez les migrations:
```bash
php artisan migrate
```

---

## 🔐 Authentification

Tous les endpoints nécessitent une authentification Sanctum avec le rôle `barber`:
- Header: `Authorization: Bearer {token}`
- Le utilisateur doit avoir `primary_role === 'barber'` ou `'barber'` dans `active_roles`

---

## ✨ Statuts Acceptés

Pour le paramètre `status` dans PATCH /api/barber/appointments/{appointmentId}:
- `confirmed` - Confirmé
- `pending` - En attente
- `cancelled` - Annulé
- `completed` - Complété
- `noshow` - Non présenté

---

## 📈 Données de Réponse

Tous les endpoints retournent:
```json
{
  "success": boolean,
  "message": "string (optionnel)",
  "data": { /* contenu spécifique */ },
  "error_code": "string (en cas d'erreur)"
}
```

---

## 🛠️ Notes Techniques

1. **Gestion des dates**: Format `YYYY-MM-DD` pour toutes les dates
2. **Gestion des heures**: Format `HH:mm` (24h)
3. **Pagination**: Basée sur les paramètres `page` et `pageSize`
4. **Validation**: Toutes les entrées sont validées côté serveur
5. **Autorisation**: Vérification stricte que le coiffeur n'accède qu'à ses propres données

---

## 🐛 Gestion des Erreurs

Tous les endpoints gèrent:
- Validation des entrées (422 Unprocessable Entity)
- Authentification (401 Unauthorized)
- Autorisation (403 Forbidden)
- Ressources non trouvées (404 Not Found)
- Erreurs serveur (500 Internal Server Error)

Exemple d'erreur:
```json
{
  "success": false,
  "message": "Description de l'erreur",
  "error_code": "ERROR_CODE",
  "error": "Details techniques (dev)"
}
```

