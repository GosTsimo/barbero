# 🚶 Walk-In Guest API - Documentation Complète

## 📋 Vue d'ensemble

Deux APIs complètes pour gérer les clients invités (walk-in) et la fusion de compte:

1. **Créer une réservation walk-in** - Profil invité temporaire
2. **Fusionner compte guest** - Convertir guest → client enregistré

---

## 🔐 Authentification

- ✅ **Requise** pour les deux endpoints
- ✅ Bearer token (Sanctum)
- ✅ Teste l'autorisation dans le controller

---

## API 1️⃣ - Créer une Réservation Walk-In

### Endpoint
```
POST /api/reservations/walk-in
```

### Authentification
```
Authorization: Bearer {token}
```

### Autorisation
- ✅ **Salon Owner** du salon
- ✅ **Barbier** lui-même (pour ses propres walk-ins)
- ❌ **Clients** ne peuvent pas créer
- ❌ **Barbiers d'autres salons** ne peuvent pas créer

### Corps de Requête

```json
{
  "id_salon": 5,
  "id_barber": 12,
  "services": [10, 11],
  "guest_name": "Ahmed Hassan",
  "guest_phone": "+212612345678",
  "reservation_date": "2026-01-29",
  "start_time": "14:00:00",
  "end_time": "15:30:00",
  "status_notes": "Client VIP insistant"
}
```

### Paramètres

| Champ | Type | Requis | Exemple | Validation |
|-------|------|--------|---------|-----------|
| `id_salon` | int | ✓ | 5 | Doit exister dans la table salons |
| `id_barber` | int | ✓ | 12 | Doit exister ET appartenir au salon |
| `services` | array | ✓ | [10, 11] | Min 1 service, tous doivent exister |
| `guest_name` | string | ✓ | "Ahmed Hassan" | min:2, max:255 |
| `guest_phone` | string | ✓ | "+212612345678" | Format e164 international |
| `reservation_date` | date | ✓ | "2026-01-29" | Format Y-m-d, after_or_equal:today |
| `start_time` | time | ✓ | "14:00:00" | Format H:i:s |
| `end_time` | time | ✓ | "15:30:00" | Format H:i:s, after:start_time |
| `status_notes` | string | - | "Note importante" | max:500 |

### Réponse Succès (201 Created)

```json
{
  "success": true,
  "message": "Réservation walk-in créée avec succès",
  "data": {
    "guest_profile": {
      "id_clients": 105,
      "id_user": null,
      "is_guest": true,
      "name": "Ahmed Hassan",
      "phone": "+212612345678",
      "guest_created_at": "2026-01-29T14:30:00Z"
    },
    "reservation": {
      "id_reservation": 250,
      "id_client": 105,
      "id_salon": 5,
      "reservation_date": "2026-01-29",
      "start_time": "14:00:00",
      "end_time": "15:30:00",
      "total_price": 65.00,
      "status": "CONFIRMED",
      "is_walk_in": true,
      "source": "walk_in",
      "services": [
        {
          "id_service": 10,
          "name": "Coupe Classique",
          "price": 45.00
        },
        {
          "id_service": 11,
          "name": "Barbe",
          "price": 20.00
        }
      ]
    }
  }
}
```

### Réponses d'Erreur

| Code | HTTP | Raison |
|------|------|--------|
| `UNAUTHORIZED` | 403 | Pas salon owner ni barbier du salon |
| `SALON_NOT_FOUND` | 404 | Salon inexistant |
| `BARBER_NOT_FOUND` | 404 | Barbier inexistant ou pas dans le salon |
| `SALON_CLOSED` | 422 | Salon fermé à cette date |
| `TIME_SLOT_CONFLICT` | 422 | Créneau déjà réservé |
| `SERVICE_NOT_AVAILABLE` | 422 | Service inexistant ou pas au salon |
| `BARBER_SERVICE_UNAVAILABLE` | 422 | Barbier n'offre pas ce service |
| `VALIDATION_ERROR` | 422 | Données invalides |

### Exemples cURL

**Salon Owner créant walk-in:**
```bash
curl -X POST http://localhost:8000/api/reservations/walk-in \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "id_salon": 5,
    "id_barber": 12,
    "services": [10, 11],
    "guest_name": "Ahmed Hassan",
    "guest_phone": "+212612345678",
    "reservation_date": "2026-01-29",
    "start_time": "14:00:00",
    "end_time": "15:30:00",
    "status_notes": "Client important"
  }'
```

**Barbier créant walk-in pour lui-même:**
```bash
curl -X POST http://localhost:8000/api/reservations/walk-in \
  -H "Authorization: Bearer {barber_token}" \
  -H "Content-Type: application/json" \
  -d '{
    "id_salon": 5,
    "id_barber": 12,
    "services": [10],
    "guest_name": "Fatima Ahmed",
    "guest_phone": "+212698765432",
    "reservation_date": "2026-01-29",
    "start_time": "16:00:00",
    "end_time": "17:00:00"
  }'
```

---

## API 2️⃣ - Fusionner Compte Guest avec Utilisateur Enregistré

### Endpoint
```
POST /api/auth/merge-guest-account
```

### Authentification
```
Authorization: Bearer {token}
```

### Description
Un utilisateur enregistré peut réclamer l'historique d'un profil guest en utilisant le même numéro de téléphone.

### Corps de Requête

```json
{
  "guest_phone": "+212612345678"
}
```

### Paramètres

| Champ | Type | Requis | Validation |
|-------|------|--------|-----------|
| `guest_phone` | string | ✓ | Format e164 international |

### Réponse Succès (200 OK)

```json
{
  "success": true,
  "message": "Historique fusionné avec succès",
  "data": {
    "user": {
      "id_user": 1,
      "name": "Ahmed Hassan",
      "email": "ahmed@example.com",
      "phone_number": "+212612345678",
      "primary_role": "client",
      "active_roles": ["client"]
    },
    "merged_data": {
      "reservations_count": 3,
      "total_spent": 195.50,
      "visits": 3,
      "last_visit_date": "2026-01-29",
      "guest_profile_id": 105
    }
  }
}
```

### Réponses d'Erreur

| Code | HTTP | Raison |
|------|------|--------|
| `UNAUTHENTICATED` | 401 | Pas authentifié |
| `GUEST_NOT_FOUND` | 404 | Aucun profil guest avec ce numéro |
| `PHONE_MISMATCH` | 422 | Numéro ne correspond pas à l'utilisateur |
| `CLIENT_ALREADY_EXISTS` | 422 | Utilisateur a déjà un profil client enregistré |
| `MERGE_ERROR` | 500 | Erreur lors de la fusion |

### Exemple cURL

```bash
curl -X POST http://localhost:8000/api/auth/merge-guest-account \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "guest_phone": "+212612345678"
  }'
```

---

## 🔄 Processus Complet: Du Walk-In au Client Fidélisé

### Étape 1️⃣ - Walk-In Arrive en Salon
```
SALON OWNER/BARBIER
POST /api/reservations/walk-in
├─ id_salon: 5
├─ id_barber: 12
├─ guest_name: "Ahmed Hassan"
├─ guest_phone: "+212612345678"
└─ services: [10, 11]

RÉSULTAT:
├─ ✅ Profil guest créé (id_clients: 105, id_user: NULL)
├─ ✅ Réservation confirmée (is_walk_in: true)
├─ ✅ Créneau bloqué
└─ ✅ Accès complet aux services du salon
```

### Étape 2️⃣ - Service Effectué et Paiement Traité
```
SYSTÈME
├─ Traite le paiement
├─ Enregistre le revenu au barbier
└─ Met à jour les statistiques du salon

CLIENT GUEST:
├─ total_spent: 65.00
├─ number_of_visits: 1
└─ last_visit_date: "2026-01-29"
```

### Étape 3️⃣ - Client Crée un Compte (OPTIONNEL)
```
CLIENT
POST /api/auth/register
├─ name: "Ahmed Hassan"
├─ email: "ahmed@example.com"
├─ phone_number: "+212612345678"
└─ role: "client"

RÉSULTAT:
├─ ✅ Utilisateur créé
├─ ✅ Profile client enregistré
└─ Prêt pour la fusion d'historique
```

### Étape 4️⃣ - Fusion Intelligente
```
CLIENT (ENREGISTRÉ)
POST /api/auth/merge-guest-account
└─ guest_phone: "+212612345678"

SYSTÈME:
├─ ✅ Cherche profil guest avec ce numéro
├─ ✅ Vérifie correspondance phone
├─ ✅ Lie le profil guest à id_user
├─ ✅ Met is_guest = false
├─ ✅ Copie historique & fidélité
└─ ✅ Logs l'action

RÉSULTAT FINAL:
├─ Client a accès à son historique complet
├─ Réservations fusionnées
├─ Points fidélité conservés
└─ Zéro perte de données
```

---

## 🧪 Cas d'Usage Pratiques

### Cas 1: Salon Owner créant walk-in pour client insistant
```
Scénario: Client se présente sans rendez-vous
Action: Salon owner crée walk-in directement depuis le tableau de bord
Résultat: Réservation confirmée, créneau bloqué, client fidélisé
```

### Cas 2: Barbier créant walk-in pour lui-même
```
Scénario: Barbier a un client au téléphone, pas de compte
Action: Barbier créé la réservation via walk-in API
Résultat: Profil temporaire créé, réservation confirmée
```

### Cas 3: Guest devient client fidèle
```
Scénario: Client marche-in revient, crée un compte après
Action: 
  1. Register avec même numéro de téléphone
  2. Appel merge-guest-account
Résultat: Historique fusionné, fidélité conservée
```

---

## ✅ Validations Côté Client

### Walk-In Creation
```javascript
const validation = {
  id_salon: 'required|integer',
  id_barber: 'required|integer',
  services: 'required|array|min:1',
  guest_name: 'required|string|min:2|max:255',
  guest_phone: 'required|regex:/^\+?[1-9]\d{1,14}$/',
  reservation_date: 'required|date|Y-m-d|future',
  start_time: 'required|time|H:i:s',
  end_time: 'required|time|H:i:s|after:start_time',
  status_notes: 'nullable|max:500'
};
```

### Guest Merge
```javascript
const validation = {
  guest_phone: 'required|regex:/^\+?[1-9]\d{1,14}$/'
};
```

---

## 📊 Modèle de Données Utilisé

### Table `clients` (Modifiée)
```
id_clients          | bigint unsigned | PK
id_user             | bigint unsigned | FK, NULLABLE (pour guests)
is_guest            | boolean         | DEFAULT false
guest_phone         | varchar(20)     | NULLABLE
guest_created_at    | timestamp       | NULLABLE
...autres champs existants...
```

### Indexes
```
- idx_is_guest
- idx_guest_phone
```

---

## 🛡️ Sécurité

### Autorisation Walk-In
```
✅ Vérifie: User est Salon Owner OU Barbier
✅ Vérifie: Salon Owner possède ce salon
✅ Vérifie: Barbier appartient au salon
❌ Rejette: Clients lambda
❌ Rejette: Barbiers d'autres salons
```

### Merge Account
```
✅ Vérifie: Utilisateur authentifié
✅ Vérifie: Profile guest existe
✅ Vérifie: Numéro correspond à l'utilisateur
✅ Vérifie: Pas de client enregistré existant
❌ Rejette: Tentative fusion sans match
```

---

## 📈 Statistiques & Analytics

### Walk-In Tracking
```
ActivityLog:
├─ action: 'walk_in_created'
├─ causer: User (salon owner/barber)
├─ subject: Reservation
└─ properties: { guest_phone, guest_name }

SystemLog:
├─ action_type: 'walk_in_creation_error' (si erreur)
└─ error_message: Details
```

### Merge Tracking
```
ActivityLog:
├─ action: 'guest_account_merged'
├─ causer: User (client)
├─ subject: Client
└─ properties: { guest_phone, reservations_merged }

SystemLog:
├─ action_type: 'guest_account_merged'
└─ record_id: guest_client_id
```

---

## 🚀 Rate Limiting

```
POST /api/reservations/walk-in
└─ Middleware: throttle:walk-in-creation (par défaut: 60/min)

POST /api/auth/merge-guest-account
└─ Middleware: throttle:merge-guest (par défaut: 60/min)
```

---

## ✨ Points Clés

✅ **Zéro Friction:** Pas de création de compte en salon  
✅ **Traçabilité Complète:** Tous les walk-ins loggés  
✅ **Intégration Fluide:** Utilise les APIs existantes  
✅ **Fusion Intelligente:** Historique conservé 100%  
✅ **Sécurité:** Vérifications d'autorisation strictes  
✅ **Scalabilité:** Index optimisés pour les requêtes  
✅ **Audit Trail:** ActivityLog + SystemLog complets  

