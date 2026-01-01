# SalonController - Documentation API

## 📋 Table des matières

1. [Vue d'ensemble](#vue-densemble)
2. [Modèles et Relations](#modèles-et-relations)
3. [Endpoints](#endpoints)
4. [Validation des Requêtes](#validation-des-requêtes)
5. [Format des Réponses](#format-des-réponses)
6. [Codes d'Erreur](#codes-derreur)
7. [Exemples d'Utilisation](#exemples-dutilisation)
8. [Authentification et Autorisations](#authentification-et-autorisations)

---

## Vue d'ensemble

Le **SalonController** gère tous les aspects relatifs aux salons de coiffure dans l'application Barbero. Il fournit des endpoints pour :

- **Lister** les salons avec filtrage et pagination
- **Créer** de nouveaux salons
- **Consulter** les détails d'un salon
- **Mettre à jour** les informations d'un salon
- **Désactiver** un salon
- **Activer** un salon désactivé
- **Récupérer** les salons de propriétaires
- **Consulter** les statistiques d'un salon

### Middleware Appliqués
- `auth:sanctum` - Authentification par token JWT
- `throttle:protected` - Limitation de débit (100 requêtes/minute)

---

## Modèles et Relations

### Modèle Salon

```php
class Salon extends Model
{
    protected $table = 'salons';
    protected $primaryKey = 'id_salon';
    
    // Relations
    - belongsTo(SalonOwner) - Le propriétaire du salon
    - hasMany(Barber) - Les barbiers du salon
    - hasMany(Service) - Les services du salon
    - hasMany(Reservation) - Les réservations
    - hasMany(Review) - Les avis/évaluations
    - hasMany(SalonAvailability) - Les disponibilités
    - hasMany(SalonClosure) - Les fermetures
    - hasMany(Inventory) - Les inventaires
}
```

### Champs du Modèle Salon

| Champ | Type | Description | Nullable |
|-------|------|-------------|----------|
| `id_salon` | int (PK) | Identifiant unique | Non |
| `id_owner` | int (FK) | Propriétaire du salon | Non |
| `name` | string | Nom du salon | Non |
| `description` | string | Description du salon | Oui |
| `logo_url` | string | URL du logo | Oui |
| `address` | string | Adresse | Non |
| `city` | string | Ville | Non |
| `latitude` | float | Latitude (GPS) | Oui |
| `longitude` | float | Longitude (GPS) | Oui |
| `phone` | string | Numéro de téléphone | Non |
| `email` | string | Email du salon | Non |
| `currency` | string | Devise (code ISO) | Non |
| `cancellation_window_hours` | int | Fenêtre d'annulation en heures | Non |
| `is_active` | boolean | État actif/inactif | Non |
| `status` | enum | État du salon (PENDING, APPROVED, REJECTED, SUSPENDED) | Non (default: PENDING) |
| `rating` | float | Note moyenne (0-5) | Non |
| `total_reviews` | int | Nombre total d'avis | Non |
| `price_range` | string | Gamme de prix | Oui |
| `capacity` | int | Capacité du salon | Oui |
| `created_at` | timestamp | Date de création | Non |
| `updated_at` | timestamp | Date de mise à jour | Non |

---

## Endpoints

### 1. Lister les salons

```
GET /api/salons
```

**Description :** Récupère la liste des salons avec pagination et filtres optionnels.

**Paramètres de requête :**
- `per_page` (int, default: 15) - Nombre de salons par page
- `page` (int, default: 1) - Numéro de page
- `city` (string) - Filtrer par ville
- `status` (string, default: 'active') - Filtrer par statut (active/inactive)
- `search` (string) - Rechercher par nom, email ou téléphone

**Authentification :** Requise (auth:sanctum)

**Exemple de requête :**
```bash
GET /api/salons?city=Paris&status=active&per_page=20&page=1
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "data": {
        "salons": [
            {
                "id_salon": 1,
                "id_owner": 5,
                "name": "Barbero Premium Paris",
                "description": "Salon haut de gamme au centre de Paris",
                "logo_url": "https://example.com/logo1.png",
                "address": "123 Avenue des Champs",
                "city": "Paris",
                "latitude": 48.8699,
                "longitude": 2.3077,
                "phone": "+33123456789",
                "email": "contact@barbero.fr",
                "currency": "EUR",
                "cancellation_window_hours": 24,
                "is_active": true,
                "status": "active",
                "rating": 4.8,
                "total_reviews": 152,
                "price_range": "premium",
                "capacity": 12,
                "barbers_count": 8,
                "services_count": 12,
                "created_at": "2025-01-15T10:30:00Z",
                "updated_at": "2025-01-20T14:20:00Z"
            }
        ],
        "pagination": {
            "total": 50,
            "per_page": 15,
            "current_page": 1,
            "last_page": 4,
            "from": 1,
            "to": 15
        }
    }
}
```

---

### 2. Créer un salon

```
POST /api/salons
```

**Description :** Crée un nouveau salon. Seuls les propriétaires de salon peuvent créer des salons.

**Authentification :** Requise (auth:sanctum)

**Requête :**
```json
{
    "name": "Barbero Premium Paris",
    "description": "Salon haut de gamme au centre de Paris",
    "logo_url": "https://example.com/logo.png",
    "address": "123 Avenue des Champs",
    "city": "Paris",
    "latitude": 48.8699,
    "longitude": 2.3077,
    "phone": "+33123456789",
    "email": "contact@barbero.fr",
    "currency": "EUR",
    "cancellation_window_hours": 24,
    "price_range": "premium",
    "capacity": 12
}
```

**Réponse (201 Created) :**
```json
{
    "success": true,
    "message": "Salon créé avec succès",
    "data": {
        "salon": {
            "id_salon": 1,
            "id_owner": 5,
            "name": "Barbero Premium Paris",
            "description": "Salon haut de gamme au centre de Paris",
            "logo_url": "https://example.com/logo.png",
            "address": "123 Avenue des Champs",
            "city": "Paris",
            "latitude": 48.8699,
            "longitude": 2.3077,
            "phone": "+33123456789",
            "email": "contact@barbero.fr",
            "currency": "EUR",
            "cancellation_window_hours": 24,
            "is_active": true,
            "status": "PENDING",
            "rating": 0,
            "total_reviews": 0,
            "price_range": "premium",
            "capacity": 12,
            "owner": {
                "id_owner": 5,
                "business_name": "Barbero SARL",
                "verified": true
            },
            "barbers_count": 0,
            "services_count": 0,
            "created_at": "2025-01-20T14:20:00Z",
            "updated_at": "2025-01-20T14:20:00Z"
        }
    }
}
```

---

### 3. Obtenir les détails d'un salon

```
GET /api/salons/{id}
```

**Description :** Récupère les détails complets d'un salon incluant les barbiers, services et avis.

**Paramètres URL :**
- `id` (int) - ID du salon

**Authentification :** Requise (auth:sanctum)

**Exemple de requête :**
```bash
GET /api/salons/1
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "data": {
        "salon": {
            "id_salon": 1,
            "id_owner": 5,
            "name": "Barbero Premium Paris",
            "description": "Salon haut de gamme au centre de Paris",
            "logo_url": "https://example.com/logo.png",
            "address": "123 Avenue des Champs",
            "city": "Paris",
            "latitude": 48.8699,
            "longitude": 2.3077,
            "phone": "+33123456789",
            "email": "contact@barbero.fr",
            "currency": "EUR",
            "cancellation_window_hours": 24,
            "is_active": true,
            "status": "active",
            "rating": 4.8,
            "total_reviews": 152,
            "price_range": "premium",
            "capacity": 12,
            "owner": {
                "id_owner": 5,
                "business_name": "Barbero SARL",
                "verified": true
            },
            "barbers_count": 8,
            "services_count": 12,
            "created_at": "2025-01-15T10:30:00Z",
            "updated_at": "2025-01-20T14:20:00Z"
        }
    }
}
```

---

### 4. Mettre à jour un salon

```
PUT /api/salons/{id}
```

**Description :** Met à jour les informations d'un salon. Seul le propriétaire peut modifier.

**Authentification :** Requise (auth:sanctum)

**Paramètres URL :**
- `id` (int) - ID du salon

**Requête :**
```json
{
    "name": "Barbero Premium Paris - Updated",
    "description": "Salon haut de gamme au centre de Paris avec nouveaux services",
    "cancellation_window_hours": 48,
    "price_range": "luxury",
    "capacity": 15
}
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "message": "Salon mis à jour avec succès",
    "data": {
        "salon": {
            "id_salon": 1,
            "id_owner": 5,
            "name": "Barbero Premium Paris - Updated",
            "description": "Salon haut de gamme au centre de Paris avec nouveaux services",
            "logo_url": "https://example.com/logo.png",
            "address": "123 Avenue des Champs",
            "city": "Paris",
            "latitude": 48.8699,
            "longitude": 2.3077,
            "phone": "+33123456789",
            "email": "contact@barbero.fr",
            "currency": "EUR",
            "cancellation_window_hours": 48,
            "is_active": true,
            "status": "active",
            "rating": 4.8,
            "total_reviews": 152,
            "price_range": "luxury",
            "capacity": 15,
            "owner": {
                "id_owner": 5,
                "business_name": "Barbero SARL",
                "verified": true
            },
            "barbers_count": 8,
            "services_count": 12,
            "created_at": "2025-01-15T10:30:00Z",
            "updated_at": "2025-01-20T15:45:00Z"
        }
    }
}
```

---

### 5. Supprimer (Désactiver) un salon

```
DELETE /api/salons/{id}
```

**Description :** Désactive un salon (soft delete). Seul le propriétaire peut désactiver.

**Authentification :** Requise (auth:sanctum)

**Paramètres URL :**
- `id` (int) - ID du salon

**Exemple de requête :**
```bash
DELETE /api/salons/1
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "message": "Salon désactivé avec succès"
}
```

---

### 6. Activer un salon

```
POST /api/salons/{id}/activate
```

**Description :** Active un salon désactivé. **Seul un administrateur peut activer un salon.**

**Authentification :** Requise (auth:sanctum + rôle admin)

**Paramètres URL :**
- `id` (int) - ID du salon

**Exemple de requête :**
```bash
POST /api/salons/1/activate
Authorization: Bearer ADMIN_TOKEN
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "message": "Salon activé avec succès",
    "data": {
        "salon": {
            "id_salon": 1,
            "id_owner": 5,
            "name": "Barbero Premium Paris",
            "is_active": true,
            "status": "APPROVED",
            // ... autres champs
        }
    }
}
```

**Erreurs possibles:**
```json
{
    "success": false,
    "message": "Accès refusé. Seuls les administrateurs peuvent activer les salons",
    "error_code": "ADMIN_ONLY",
    "status": 403
}
```

---

### 7. Récupérer mes salons

```
GET /api/salons/owner/my-salons
```

**Description :** Récupère tous les salons de l'utilisateur propriétaire actuel.

**Authentification :** Requise (auth:sanctum)

**Exemple de requête :**
```bash
GET /api/salons/owner/my-salons
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "data": {
        "salons": [
            {
                "id_salon": 1,
                "id_owner": 5,
                "name": "Barbero Premium Paris",
                // ... autres champs
            },
            {
                "id_salon": 2,
                "id_owner": 5,
                "name": "Barbero Essentials Lyon",
                // ... autres champs
            }
        ]
    }
}
```

---

### 8. Obtenir les statistiques d'un salon

```
GET /api/salons/{id}/stats
```

**Description :** Récupère les statistiques d'un salon. Seul le propriétaire peut consulter.

**Authentification :** Requise (auth:sanctum)

**Paramètres URL :**
- `id` (int) - ID du salon

**Exemple de requête :**
```bash
GET /api/salons/1/stats
```

**Réponse (200 OK) :**
```json
{
    "success": true,
    "data": {
        "stats": {
            "salon_id": 1,
            "name": "Barbero Premium Paris",
            "total_barbers": 8,
            "total_services": 12,
            "total_reviews": 152,
            "rating": 4.8,
            "total_reservations": 542,
            "active_reservations": 18,
            "inventory_items": 245,
            "status": "active",
            "is_active": true
        }
    }
}
```

---

## Validation des Requêtes

### CreateSalonRequest

Règles de validation pour la création d'un salon :

| Champ | Règles | Messages |
|-------|--------|----------|
| `name` | required, string, max:255 | Nom obligatoire |
| `address` | required, string, max:500 | Adresse obligatoire |
| `city` | required, string, max:100 | Ville obligatoire |
| `phone` | required, string, max:20 | Téléphone obligatoire |
| `email` | required, email, max:255 | Email valide obligatoire |
| `currency` | required, string, size:3 | Code ISO 4217 requise (3 chars) |
| `cancellation_window_hours` | required, integer, min:0, max:720 | Entier entre 0 et 720 |
| `description` | nullable, string, max:1000 | Max 1000 caractères |
| `logo_url` | nullable, string, max:500, url | URL valide |
| `postal_code` | nullable, string, max:20 | Max 20 caractères |
| `latitude` | nullable, numeric, between:-90,90 | Entre -90 et 90 |
| `longitude` | nullable, numeric, between:-180,180 | Entre -180 et 180 |
| `website` | nullable, string, max:500, url | URL valide |
| `price_range` | nullable, string, in:budget,standard,premium,luxury | Valeur spécifique |

### UpdateSalonRequest

Les mêmes règles que CreateSalonRequest mais avec `sometimes` pour les champs obligatoires (permet les mises à jour partielles).

---

## Format des Réponses

### Réponse de Succès

```json
{
    "success": true,
    "message": "Message optionnel",
    "data": {
        "salon": { /* Objet salon */ },
        "pagination": { /* Infos de pagination si applicable */ }
    }
}
```

### Réponse d'Erreur

```json
{
    "success": false,
    "message": "Description de l'erreur",
    "error_code": "CODE_ERREUR",
    "error": "Détail technique (en développement)"
}
```

---

## Codes d'Erreur

| Code | HTTP | Description |
|------|------|-------------|
| `SALON_NOT_FOUND` | 404 | Salon non trouvé |
| `NOT_SALON_OWNER` | 403 | Utilisateur n'est pas propriétaire |
| `UNAUTHORIZED` | 403 | Non autorisé à modifier/consulter |
| `FETCH_SALONS_ERROR` | 500 | Erreur lors de la récupération |
| `CREATE_SALON_ERROR` | 500 | Erreur lors de la création |
| `UPDATE_SALON_ERROR` | 500 | Erreur lors de la mise à jour |
| `DELETE_SALON_ERROR` | 500 | Erreur lors de la suppression |
| `ACTIVATE_SALON_ERROR` | 500 | Erreur lors de l'activation |
| `FETCH_STATS_ERROR` | 500 | Erreur lors de la récupération des stats |

---

## Exemples d'Utilisation

### Exemple 1 : Créer un salon avec curl

```bash
curl -X POST http://localhost:8000/api/salons \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Barbero Premium",
    "address": "123 Main Street",
    "city": "Paris",
    "phone": "+33123456789",
    "email": "contact@barbero.fr",
    "currency": "EUR",
    "cancellation_window_hours": 24,
    "description": "Premium barbershop"
  }'
```

### Exemple 2 : Obtenir les salons avec filtrage

```bash
curl -X GET "http://localhost:8000/api/salons?city=Paris&status=active&per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Exemple 3 : Mettre à jour un salon

```bash
curl -X PUT http://localhost:8000/api/salons/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Barbero Premium - Updated",
    "cancellation_window_hours": 48
  }'
```

### Exemple 4 : Obtenir les stats d'un salon

```bash
curl -X GET http://localhost:8000/api/salons/1/stats \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Authentification et Autorisations

### Token Sanctum

Tous les endpoints nécessitent un token JWT valide obtenu via l'authentification :

```bash
POST /api/auth/login
Authorization: Bearer YOUR_TOKEN
```

### Rôles et Permissions

| Rôle | Permissions |
|------|-----------|
| `CLIENT` | Lister les salons, voir les détails |
| `BARBER` | Lister les salons, voir les détails |
| `SALON_OWNER` | Créer, modifier, supprimer, voir stats de ses salons |
| `ADMIN` | Accès complet à tous les salons |

### Exemple d'Header d'Authentification

```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

---

## Notes Importantes

1. **Soft Delete** : Les salons sont désactivés et non supprimés physiquement
2. **Autorisations** : Seul le propriétaire peut modifier/supprimer son salon
3. **GPS** : Les coordonnées GPS (latitude/longitude) sont optionnelles mais recommandées
4. **Currency** : Doit être un code ISO 4217 valide (EUR, USD, GBP, etc.)
5. **Rate Limiting** : 100 requêtes par minute par utilisateur
6. **Pagination** : Par défaut 15 salons par page

---

**Version :** 1.0  
**Date** : Janvier 2026  
**Auteur** : Barbero Development Team
