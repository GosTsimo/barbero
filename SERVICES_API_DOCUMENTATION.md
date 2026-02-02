# Services Management - API Documentation

## Overview
Ce document décrit les endpoints pour la gestion des services dans la plateforme Barbero. Tous les endpoints requièrent une authentification via Sanctum.

## Base URL
```
POST/GET/PUT/DELETE http://yourdomain.com/api/v1/salon-owner/services
```

## Authentication
Tous les endpoints requièrent le header:
```
Authorization: Bearer {TOKEN}
```

---

## 1️⃣ GET /api/v1/salon-owner/services
### Liste tous les services du salon de l'utilisateur authentifié

**Route Name:** `v1.salon-owner.services.list`

### Query Parameters
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `page` | integer | No | Numéro de page (défaut: 1) |
| `per_page` | integer | No | Nombre d'éléments par page (défaut: 15, max: 100) |
| `search` | string | No | Rechercher par nom ou description |
| `category_id` | integer | No | Filtrer par catégorie |
| `status` | string | No | Filtre: `active`, `inactive` ou `all` (défaut: all) |
| `sort_by` | string | No | Trier par: `name`, `price`, `duration`, `popularity`, `created_at` |
| `sort_direction` | string | No | Direction du tri: `asc` ou `desc` (défaut: desc) |

### Example Request
```bash
curl -X GET "http://yourdomain.com/api/v1/salon-owner/services?page=1&per_page=15&status=active&sort_by=created_at" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json"
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Services récupérés avec succès",
  "data": {
    "services": [
      {
        "id_service": 1,
        "id_salon": 1,
        "name": "Coupe de cheveux",
        "description": "Coupe classique",
        "duration": 30,
        "price": 15.00,
        "id_category": 1,
        "gender_target": "male",
        "skill_level_required": "regular",
        "buffer_before_minutes": 5,
        "buffer_after_minutes": 5,
        "is_active": true,
        "popularity_score": 10,
        "created_at": "2026-02-02T12:00:00Z",
        "updated_at": "2026-02-02T12:00:00Z",
        "service_category": {
          "id_category": 1,
          "name": "Haircut",
          "description": "Services de coupe"
        }
      }
    ],
    "pagination": {
      "total": 25,
      "per_page": 15,
      "current_page": 1,
      "last_page": 2,
      "from": 1,
      "to": 15
    }
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 2️⃣ GET /api/v1/salon-owner/services/{serviceId}
### Récupère les détails d'un service spécifique

**Route Name:** `v1.salon-owner.services.details`

### URL Parameters
| Parameter | Type | Required |
|-----------|------|----------|
| `serviceId` | integer | Yes |

### Example Request
```bash
curl -X GET "http://yourdomain.com/api/v1/salon-owner/services/1" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json"
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Détails du service récupérés avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "id_salon": 1,
      "name": "Coupe de cheveux",
      "description": "Coupe classique",
      "duration": 30,
      "price": 15.00,
      "id_category": 1,
      "gender_target": "male",
      "skill_level_required": "regular",
      "buffer_before_minutes": 5,
      "buffer_after_minutes": 5,
      "is_active": true,
      "popularity_score": 10,
      "created_at": "2026-02-02T12:00:00Z",
      "updated_at": "2026-02-02T12:00:00Z"
    },
    "variants": [
      {
        "id": 1,
        "service_id": 1,
        "name": "Coupe seule",
        "description": "Coupe sans styling",
        "price": 12.00,
        "duration_minutes": 25,
        "display_order": 1,
        "is_active": true
      }
    ],
    "features": [
      {
        "id_feature": 1,
        "service_id": 1,
        "feature_name": "hot_towel",
        "feature_value": "true"
      }
    ],
    "barber_count": 3,
    "lookbook_posts_count": 5
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 3️⃣ POST /api/v1/salon-owner/services
### Crée un nouveau service

**Route Name:** `v1.salon-owner.services.create`

### Request Body
```json
{
  "name": "Coupe de cheveux",
  "price": 15.00,
  "duration": 30,
  "id_category": 1,
  "description": "Coupe classique avec styling",
  "gender_target": "unisex",
  "skill_level_required": "regular",
  "buffer_before_minutes": 5,
  "buffer_after_minutes": 5,
  "is_active": true
}
```

### Validation Rules
| Field | Type | Rules |
|-------|------|-------|
| `name` | string | Required, max 100, min 2 |
| `price` | decimal | Required, min 0 |
| `duration` | integer | Required, min 5 (minutes) |
| `id_category` | integer | Required, exists in service_categories |
| `description` | string | Optional, max 2000 |
| `gender_target` | string | Optional, values: male, female, unisex (défaut: unisex) |
| `skill_level_required` | string | Optional, values: junior, regular, senior, expert (défaut: regular) |
| `buffer_before_minutes` | integer | Optional, min 0, max 180 (défaut: 0) |
| `buffer_after_minutes` | integer | Optional, min 0, max 180 (défaut: 0) |
| `is_active` | boolean | Optional (défaut: true) |

### Example Request
```bash
curl -X POST "http://yourdomain.com/api/v1/salon-owner/services" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Coupe de cheveux",
    "price": 15.00,
    "duration": 30,
    "id_category": 1,
    "description": "Coupe classique avec styling",
    "gender_target": "unisex",
    "skill_level_required": "regular",
    "buffer_before_minutes": 5,
    "buffer_after_minutes": 5,
    "is_active": true
  }'
```

### Response (201 Created)
```json
{
  "success": true,
  "message": "Service créé avec succès",
  "data": {
    "id_service": 1,
    "id_salon": 1,
    "name": "Coupe de cheveux",
    "description": "Coupe classique avec styling",
    "duration": 30,
    "price": 15.00,
    "id_category": 1,
    "gender_target": "unisex",
    "skill_level_required": "regular",
    "buffer_before_minutes": 5,
    "buffer_after_minutes": 5,
    "is_active": true,
    "popularity_score": 0,
    "created_at": "2026-02-02T12:00:00Z",
    "updated_at": "2026-02-02T12:00:00Z"
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 4️⃣ PUT /api/v1/salon-owner/services/{serviceId}
### Met à jour un service existant

**Route Name:** `v1.salon-owner.services.update`

### URL Parameters
| Parameter | Type | Required |
|-----------|------|----------|
| `serviceId` | integer | Yes |

### Request Body (tous les champs sont optionnels)
```json
{
  "name": "Coupe de cheveux Premium",
  "price": 20.00,
  "duration": 45,
  "id_category": 1,
  "description": "Coupe premium avec massage du cuir chevelu",
  "gender_target": "male",
  "skill_level_required": "senior",
  "buffer_before_minutes": 10,
  "buffer_after_minutes": 10,
  "is_active": true
}
```

### Validation Rules
Mêmes règles que pour la création (tous optionnels)

### Example Request
```bash
curl -X PUT "http://yourdomain.com/api/v1/salon-owner/services/1" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Coupe de cheveux Premium",
    "price": 20.00,
    "duration": 45
  }'
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Service mis à jour avec succès",
  "data": {
    "id_service": 1,
    "name": "Coupe de cheveux Premium",
    "price": 20.00,
    "duration": 45,
    ...
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 5️⃣ DELETE /api/v1/salon-owner/services/{serviceId}
### Supprime (soft delete) un service

**Route Name:** `v1.salon-owner.services.delete`

### URL Parameters
| Parameter | Type | Required |
|-----------|------|----------|
| `serviceId` | integer | Yes |

### Example Request
```bash
curl -X DELETE "http://yourdomain.com/api/v1/salon-owner/services/1" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json"
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Service supprimé avec succès",
  "data": null,
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 6️⃣ PATCH /api/v1/salon-owner/services/{serviceId}/toggle-status
### Active/désactive un service

**Route Name:** `v1.salon-owner.services.toggle-status`

### URL Parameters
| Parameter | Type | Required |
|-----------|------|----------|
| `serviceId` | integer | Yes |

### Example Request
```bash
curl -X PATCH "http://yourdomain.com/api/v1/salon-owner/services/1/toggle-status" \
  -H "Authorization: Bearer your_token_here" \
  -H "Content-Type: application/json"
```

### Response (200 OK)
```json
{
  "success": true,
  "message": "Service activé avec succès",
  "data": {
    "id_service": 1,
    "name": "Coupe de cheveux",
    "is_active": true
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 📋 Error Responses

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Non authentifié",
  "data": null,
  "timestamp": "2026-02-02T12:00:00Z"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Service non trouvé",
  "data": null,
  "timestamp": "2026-02-02T12:00:00Z"
}
```

### 422 Validation Error
```json
{
  "success": false,
  "message": "Erreur de validation",
  "errors": {
    "name": [
      "Le nom du service est obligatoire"
    ],
    "price": [
      "Le prix doit être un nombre"
    ]
  },
  "timestamp": "2026-02-02T12:00:00Z"
}
```

### 500 Server Error
```json
{
  "success": false,
  "message": "Erreur lors de la création du service",
  "error": "Error details (only in debug mode)",
  "timestamp": "2026-02-02T12:00:00Z"
}
```

---

## 🗂️ Database Tables Used
- `services` - Table principale des services
- `service_categories` - Catégories de services
- `service_variants` - Variantes de services
- `service_features` - Fonctionnalités des services
- `audit_logs` - Piste d'audit des modifications

## 📝 Features
✅ Authentification Sanctum requise
✅ Soft delete avec `deleted_at`
✅ Piste d'audit complète
✅ Pagination avec filtres
✅ Gestion du statut actif/inactif
✅ Validation complète des données
✅ Gestion des erreurs cohérente
✅ Logging des activités
✅ Récupération des variants et features

---

## 🔐 Security Notes
- Tous les endpoints vérifient que le service appartient au salon de l'utilisateur authentifié
- Utilisation de transactions DB pour l'intégrité des données
- Piste d'audit complète des modifications
- IP logging pour la sécurité
- Messages d'erreur différenciés entre mode debug et production
