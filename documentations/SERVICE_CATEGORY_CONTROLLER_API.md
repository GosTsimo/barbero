# Service Categories Controller API Documentation

## Table of Contents
1. [List Categories](#1-list-categories)
2. [Get Category Details](#2-get-category-details)
3. [Create Category](#3-create-category)
4. [Update Category](#4-update-category)
5. [Delete Category](#5-delete-category)
6. [Category Fields Reference](#category-fields-reference)
7. [Error Codes](#error-codes)

---

## 1. List Categories

Récupère toutes les catégories de services, triées par ordre d'affichage.

**Endpoint:** `GET /api/service-categories`

**Authentication:** Optional (but recommended for tracking)

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**Query Parameters:**
None

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Catégories récupérées avec succès",
  "data": {
    "categories": [
      {
        "id_category": 1,
        "name": "Coupes Hommes",
        "description": "Services de coupe pour hommes",
        "icon_url": "https://example.com/icons/men-cuts.png",
        "display_order": 1,
        "is_active": true,
        "services_count": 5,
        "created_at": "2025-01-01T10:00:00Z"
      },
      {
        "id_category": 2,
        "name": "Coupes Femmes",
        "description": "Services de coupe pour femmes",
        "icon_url": "https://example.com/icons/women-cuts.png",
        "display_order": 2,
        "is_active": true,
        "services_count": 4,
        "created_at": "2025-01-01T10:00:00Z"
      }
    ],
    "total": 2
  }
}
```

**Error Response (500):**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération des catégories",
  "error_code": "LIST_CATEGORIES_ERROR",
  "error": "Error message details"
}
```

---

## 2. Get Category Details

Récupère les détails d'une catégorie spécifique avec ses services associés.

**Endpoint:** `GET /api/service-categories/{id}`

**Authentication:** Optional

**Headers:**
```
Authorization: Bearer YOUR_JWT_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la catégorie |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Catégorie récupérée avec succès",
  "data": {
    "category": {
      "id_category": 1,
      "name": "Coupes Hommes",
      "description": "Services de coupe pour hommes",
      "icon_url": "https://example.com/icons/men-cuts.png",
      "display_order": 1,
      "is_active": true,
      "services_count": 5,
      "created_at": "2025-01-01T10:00:00Z"
    }
  }
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Catégorie non trouvée",
  "error_code": "CATEGORY_NOT_FOUND"
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la récupération de la catégorie",
  "error_code": "SHOW_CATEGORY_ERROR",
  "error": "Error message details"
}
```

---

## 3. Create Category

Crée une nouvelle catégorie de services. **Seuls les administrateurs peuvent créer des catégories.**

**Endpoint:** `POST /api/service-categories`

**Authentication:** Required (auth:sanctum) - Admin Only

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json
```

**Request Body:**
```json
{
  "name": "Colorations",
  "description": "Services de coloration des cheveux",
  "icon_url": "https://example.com/icons/coloring.png",
  "display_order": 5,
  "is_active": true
}
```

**Field Validations:**
| Field | Type | Required | Rules | Example |
|-------|------|----------|-------|---------|
| name | string | Yes | max:255, unique | "Colorations" |
| description | string | No | max:1000 | "Services de coloration" |
| icon_url | string | No | max:500, valid URL | "https://example.com/icon.png" |
| display_order | integer | Yes | min:0, max:9999 | 5 |
| is_active | boolean | No | default:true | true |

**Success Response (201 Created):**
```json
{
  "success": true,
  "message": "Catégorie créée avec succès",
  "data": {
    "category": {
      "id_category": 3,
      "name": "Colorations",
      "description": "Services de coloration des cheveux",
      "icon_url": "https://example.com/icons/coloring.png",
      "display_order": 5,
      "is_active": true,
      "services_count": 0,
      "created_at": "2025-12-15T14:30:00Z"
    }
  }
}
```

**Error Responses:**

**403 Unauthorized (Not admin):**
```json
{
  "success": false,
  "message": "Accès refusé. Seuls les administrateurs peuvent créer des catégories",
  "error_code": "ADMIN_ONLY"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Le nom de la catégorie est requis", "Une catégorie avec ce nom existe déjà"],
    "display_order": ["L'ordre d'affichage est requis"],
    "icon_url": ["L'URL de l'icône doit être une URL valide"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la création de la catégorie",
  "error_code": "CREATE_CATEGORY_ERROR",
  "error": "Error message details"
}
```

---

## 4. Update Category

Modifie une catégorie existante. **Seuls les administrateurs peuvent modifier les catégories.**

**Endpoint:** `PUT /api/service-categories/{id}`

**Authentication:** Required (auth:sanctum) - Admin Only

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la catégorie |

**Request Body (Partial Update):**
```json
{
  "name": "Colorations Avancées",
  "display_order": 6,
  "is_active": true
}
```

**All fields support partial updates:**
- name, description, icon_url
- display_order, is_active

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Catégorie modifiée avec succès",
  "data": {
    "category": {
      "id_category": 3,
      "name": "Colorations Avancées",
      "description": "Services de coloration des cheveux",
      "icon_url": "https://example.com/icons/coloring.png",
      "display_order": 6,
      "is_active": true,
      "services_count": 0,
      "created_at": "2025-12-15T14:30:00Z"
    }
  }
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Catégorie non trouvée",
  "error_code": "CATEGORY_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Accès refusé. Seuls les administrateurs peuvent modifier les catégories",
  "error_code": "ADMIN_ONLY"
}
```

**422 Validation Error:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Une catégorie avec ce nom existe déjà"]
  }
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la modification de la catégorie",
  "error_code": "UPDATE_CATEGORY_ERROR",
  "error": "Error message details"
}
```

---

## 5. Delete Category

Supprime (désactive) une catégorie de services. **Seuls les administrateurs peuvent supprimer les catégories.** Une catégorie ne peut être supprimée que si elle ne contient aucun service.

**Endpoint:** `DELETE /api/service-categories/{id}`

**Authentication:** Required (auth:sanctum) - Admin Only

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json
```

**URL Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| id | integer | Yes | ID de la catégorie à supprimer |

**Success Response (200 OK):**
```json
{
  "success": true,
  "message": "Catégorie supprimée avec succès"
}
```

**Error Responses:**

**404 Not Found:**
```json
{
  "success": false,
  "message": "Catégorie non trouvée",
  "error_code": "CATEGORY_NOT_FOUND"
}
```

**403 Unauthorized:**
```json
{
  "success": false,
  "message": "Accès refusé. Seuls les administrateurs peuvent supprimer les catégories",
  "error_code": "ADMIN_ONLY"
}
```

**409 Conflict (Category has services):**
```json
{
  "success": false,
  "message": "Impossible de supprimer une catégorie contenant 5 service(s)",
  "error_code": "CATEGORY_HAS_SERVICES",
  "services_count": 5
}
```

**500 Server Error:**
```json
{
  "success": false,
  "message": "Erreur lors de la suppression de la catégorie",
  "error_code": "DELETE_CATEGORY_ERROR",
  "error": "Error message details"
}
```

---

## Category Fields Reference

**Identification:**
- `id_category` (integer, read-only) - Unique category identifier
- `name` (string) - Category name (max 255 characters, unique)

**Description & Display:**
- `description` (string) - Optional category description (max 1000 characters)
- `icon_url` (string) - Optional icon URL (max 500 characters, must be valid URL)
- `display_order` (integer) - Display order (0-9999) - used for sorting in UI

**Status:**
- `is_active` (boolean) - Category active status (default: true)

**Relationships:**
- `services_count` (integer, read-only) - Number of services in this category

**Timestamps:**
- `created_at` (datetime, read-only) - Creation timestamp

---

## Error Codes

| Code | HTTP | Description | Solution |
|------|------|-------------|----------|
| CATEGORY_NOT_FOUND | 404 | Category doesn't exist | Check category ID is correct |
| ADMIN_ONLY | 403 | Not authorized (not admin) | Login as admin user |
| CATEGORY_HAS_SERVICES | 409 | Category contains services | Remove or reassign services first |
| LIST_CATEGORIES_ERROR | 500 | Server error listing categories | Retry request |
| SHOW_CATEGORY_ERROR | 500 | Server error getting category | Retry request |
| CREATE_CATEGORY_ERROR | 500 | Server error creating category | Check request data |
| UPDATE_CATEGORY_ERROR | 500 | Server error updating category | Check request data |
| DELETE_CATEGORY_ERROR | 500 | Server error deleting category | Retry request |

---

## Additional Notes

- All timestamps are in ISO 8601 format (UTC)
- Categories are sorted by `display_order` in ascending order when listing
- Categories use soft delete: deleted categories are marked as inactive (`is_active: false`) rather than physically removed
- A category cannot be deleted if it contains services - all services must be reassigned or deleted first
- Category names must be unique within the system
- Only admins can perform CRUD operations on categories
- Categories are global and not specific to any salon
- The `services_count` field is calculated on-the-fly and shows active services only
- Icon URLs should point to valid image files for proper display in the UI
