# API Favoris - Documentation Complète

## 📌 Vue d'Ensemble

Le système de favoris permet aux utilisateurs de:
- ✅ Ajouter/supprimer des salons en favoris
- ✅ Ajouter des notes personnelles
- ✅ Donner des notes personnelles (1-5 étoiles)
- ✅ Suivre les visites (compteur et dernière visite)
- ✅ Gérer les notifications par salon
- ✅ Catégoriser les salons (Favoris, Récents, Recommandés)
- ✅ Obtenir des recommandations basées sur l'historique

---

## 🗄️ Structure de la Base de Données

### Table: `user_favorites`

```sql
CREATE TABLE `user_favorites` (
  `id_favorite` BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `salon_id` BIGINT UNSIGNED NOT NULL,
  
  -- Catégories de favoris
  `category` ENUM('FAVORITE', 'RECENT', 'RECOMMENDED') DEFAULT 'FAVORITE',
  
  -- Données personnalisées
  `notes` TEXT NULL,                    -- Notes du client sur le salon
  `rating_personal` TINYINT NULL,       -- Note personnelle (1-5)
  
  -- Suivi des visites
  `visit_count` INT DEFAULT 0,          -- Nombre de visites
  `last_visited` TIMESTAMP NULL,        -- Dernière visite
  
  -- Préférences
  `is_notified` BOOLEAN DEFAULT TRUE,   -- Recevoir les notifications
  
  `created_at` TIMESTAMP,
  `updated_at` TIMESTAMP,
  
  UNIQUE INDEX `uq_user_salon` (`user_id`, `salon_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id_user`) ON DELETE CASCADE,
  FOREIGN KEY (`salon_id`) REFERENCES `salons`(`id_salon`) ON DELETE CASCADE
);
```

### Relations

**User → UserFavorite → Salon**

```
User (1) ──── (Many) UserFavorite (Many) ──── (1) Salon
```

---

## 🔌 Endpoints API

### 1️⃣ **GET /api/favorites**
Récupérer tous les favoris de l'utilisateur

**Authentification:** ✅ Requise (Sanctum)

**Paramètres Query:**

| Param | Type | Description | Exemple |
|-------|------|-------------|---------|
| `category` | string | Filtrer par catégorie | `FAVORITE`, `RECENT` |
| `sort` | string | Trier les résultats | `recent`, `rating`, `visits` |
| `per_page` | int | Nombre par page | `15` (défaut) |
| `page` | int | Numéro de page | `1` |

**Exemple:**
```bash
curl -X GET "http://localhost:8000/api/favorites?category=FAVORITE&sort=recent&per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Favoris récupérés",
  "data": {
    "current_page": 1,
    "data": [
      {
        "id_favorite": 1,
        "user_id": 12,
        "salon_id": 5,
        "category": "FAVORITE",
        "notes": "Excellent service, à recommander!",
        "rating_personal": 5,
        "visit_count": 3,
        "last_visited": "2026-01-01 10:30:00",
        "is_notified": true,
        "created_at": "2025-12-25 08:00:00",
        "updated_at": "2026-01-01 10:30:00",
        "salon": {
          "id_salon": 5,
          "name": "Barbier Excellence",
          "city": "Paris",
          "rating": 4.8
        }
      }
    ],
    "total": 15,
    "last_page": 1
  }
}
```

---

### 2️⃣ **GET /api/favorites/salons**
Récupérer les salons favoris avec données du salon

**Authentification:** ✅ Requise

**Paramètres Query:**

| Param | Type | Description |
|-------|------|-------------|
| `search` | string | Chercher par nom du salon |
| `city` | string | Filtrer par ville |
| `per_page` | int | Nombre par page |

**Exemple:**
```bash
curl -X GET "http://localhost:8000/api/favorites/salons?search=barbier&city=Paris" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Salons favoris récupérés",
  "data": {
    "data": [
      {
        "id_salon": 5,
        "name": "Barbier Excellence",
        "city": "Paris",
        "phone": "01-23-45-67-89",
        "rating": 4.8,
        "pivot": {
          "category": "FAVORITE",
          "notes": "Excellent!",
          "rating_personal": 5,
          "visit_count": 3,
          "last_visited": "2026-01-01 10:30:00"
        }
      }
    ],
    "total": 5
  }
}
```

---

### 3️⃣ **POST /api/favorites**
Ajouter un salon aux favoris

**Authentification:** ✅ Requise

**Body JSON:**

```json
{
  "salon_id": 5,
  "category": "FAVORITE",
  "notes": "Excellent service, à recommander!",
  "rating_personal": 5
}
```

**Validation:**

| Field | Rule | Message |
|-------|------|---------|
| `salon_id` | required\|exists:salons,id_salon | Le salon n'existe pas |
| `category` | nullable\|in:FAVORITE,RECENT,RECOMMENDED | Catégorie invalide |
| `notes` | nullable\|string\|max:1000 | Notes trop longues |
| `rating_personal` | nullable\|integer\|min:1\|max:5 | Note entre 1 et 5 |

**Exemple:**
```bash
curl -X POST "http://localhost:8000/api/favorites" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "salon_id": 5,
    "category": "FAVORITE",
    "notes": "Excellent service",
    "rating_personal": 5
  }'
```

**Réponse (201 Created):**
```json
{
  "success": true,
  "message": "Salon ajouté aux favoris",
  "data": {
    "id_favorite": 1,
    "user_id": 12,
    "salon_id": 5,
    "category": "FAVORITE",
    "notes": "Excellent service",
    "rating_personal": 5,
    "visit_count": 0,
    "is_notified": true,
    "salon": { ... }
  }
}
```

**Erreur (422 Unprocessable Entity):**
```json
{
  "success": false,
  "message": "Ce salon est déjà dans vos favoris",
  "error_code": "ALREADY_FAVORITED"
}
```

---

### 4️⃣ **PUT /api/favorites/{id_favorite}**
Mettre à jour un favori

**Authentification:** ✅ Requise

**Paramètres URL:**
- `id_favorite` - ID du favori à mettre à jour

**Body JSON:**
```json
{
  "category": "RECOMMENDED",
  "notes": "Nouvelle note",
  "rating_personal": 4,
  "is_notified": false
}
```

**Exemple:**
```bash
curl -X PUT "http://localhost:8000/api/favorites/1" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "category": "RECOMMENDED",
    "rating_personal": 4
  }'
```

**Réponse:**
```json
{
  "success": true,
  "message": "Favori mis à jour",
  "data": {
    "id_favorite": 1,
    "category": "RECOMMENDED",
    "rating_personal": 4,
    "is_notified": true
  }
}
```

---

### 5️⃣ **DELETE /api/favorites/{id_favorite}**
Supprimer un favori

**Authentification:** ✅ Requise

**Paramètres URL:**
- `id_favorite` - ID du favori à supprimer

**Exemple:**
```bash
curl -X DELETE "http://localhost:8000/api/favorites/1" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Favori supprimé"
}
```

---

### 6️⃣ **DELETE /api/favorites/salons/{salon_id}**
Supprimer un salon des favoris (par ID salon)

**Authentification:** ✅ Requise

**Paramètres URL:**
- `salon_id` - ID du salon à supprimer des favoris

**Exemple:**
```bash
curl -X DELETE "http://localhost:8000/api/favorites/salons/5" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Salon supprimé des favoris"
}
```

---

### 7️⃣ **POST /api/favorites/salons/{salon_id}/visit**
Enregistrer une visite à un salon

**Authentification:** ✅ Requise

**Paramètres URL:**
- `salon_id` - ID du salon visité

**Body JSON:**
```json
{
  "salon_id": 5
}
```

**Exemple:**
```bash
curl -X POST "http://localhost:8000/api/favorites/salons/5/visit" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"salon_id": 5}'
```

**Réponse:**
```json
{
  "success": true,
  "message": "Visite enregistrée",
  "data": {
    "id_favorite": 1,
    "visit_count": 4,
    "last_visited": "2026-01-01 14:30:00"
  }
}
```

**Notes:**
- Si le salon n'est pas en favori, crée automatiquement un favori avec catégorie RECENT
- Incrémente le compteur de visites et met à jour `last_visited`

---

### 8️⃣ **GET /api/favorites/recommendations**
Obtenir des recommandations de salons

**Authentification:** ✅ Requise

**Logique:**
1. Si aucun salon visité → Recommande les salons mieux notés
2. Si salons visités → Recommande les salons dans les mêmes villes

**Exemple:**
```bash
curl -X GET "http://localhost:8000/api/favorites/recommendations" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Réponse:**
```json
{
  "success": true,
  "message": "Recommandations générées",
  "data": [
    {
      "id_salon": 8,
      "name": "Barbier Moderne",
      "city": "Paris",
      "rating": 4.9,
      "address": "123 Rue de Paris"
    }
  ]
}
```

---

## 🔄 Relations et Structures

### Model: User

```php
// Relations
$user->user_favorites()        // hasMany(UserFavorite)
$user->favorite_salons()       // belongsToMany(Salon) avec pivot data

// Exemple d'utilisation
$user->favorite_salons()->with('pivot')->get();
// Accès au pivot:
$salon->pivot->category
$salon->pivot->rating_personal
$salon->pivot->visit_count
```

### Model: Salon

```php
// Relations
$salon->user_favorites()       // hasMany(UserFavorite)
$salon->favorited_by_users()   // belongsToMany(User) avec pivot data

// Attributs calculés
$salon->favorites_count        // Nombre de favoris
$salon->unique_visitors_count  // Nombre de visiteurs uniques
```

### Model: UserFavorite

```php
// Relations
$favorite->user()              // belongsTo(User)
$favorite->salon()             // belongsTo(Salon)

// Methods
$favorite->recordVisit()       // Enregistre une visite

// Scopes
UserFavorite::active()         // Filtrer les notifiés
UserFavorite::recentlyVisited($days)
UserFavorite::topRated()
UserFavorite::mostVisited()
UserFavorite::byCategory('FAVORITE')
```

---

## 📊 Exemples d'Utilisation

### Scénario 1: Ajouter un salon aux favoris

```bash
# 1. POST pour ajouter aux favoris
curl -X POST "http://localhost:8000/api/favorites" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "salon_id": 5,
    "category": "FAVORITE",
    "rating_personal": 5
  }'

# Réponse: 201 Created avec les données du favori
```

### Scénario 2: Enregistrer une visite

```bash
# Après une visite au salon
curl -X POST "http://localhost:8000/api/favorites/salons/5/visit" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"salon_id": 5}'

# La visite est enregistrée:
# - visit_count += 1
# - last_visited = now()
# - Si pas en favori, crée un favori automatiquement
```

### Scénario 3: Voir les favoris triés par recency

```bash
curl -X GET "http://localhost:8000/api/favorites?sort=recent" \
  -H "Authorization: Bearer $TOKEN"

# Affiche les favoris ordonnés par last_visited DESC
```

### Scénario 4: Filtrer par catégorie

```bash
curl -X GET "http://localhost:8000/api/favorites?category=RECENT" \
  -H "Authorization: Bearer $TOKEN"

# Affiche uniquement les salons "récemment visités"
```

---

## 🛡️ Sécurité et Permissions

✅ **Authentification:** Tous les endpoints requièrent Sanctum  
✅ **Autorisation:** Utilisateurs ne peuvent voir/modifier que leurs propres favoris  
✅ **Validation:** Tous les inputs validés côté serveur  
✅ **Rate Limiting:** `throttle:protected` (100 req/min)  
✅ **CORS:** À configurer selon domaines frontaux  

---

## ❌ Codes d'Erreur

| Code | Message | Status |
|------|---------|--------|
| `ALREADY_FAVORITED` | Ce salon est déjà en favori | 422 |
| `NOT_FOUND` | Favori ou salon non trouvé | 404 |
| `VALIDATION_ERROR` | Erreur de validation | 422 |
| `UNAUTHORIZED` | Non authentifié | 401 |

---

## 📝 Notes d'Implémentation

1. **Unicité:** Un utilisateur ne peut avoir qu'un seul favori par salon (UNIQUE INDEX)
2. **Cascade:** Supprimer un utilisateur → supprime tous ses favoris
3. **Notifications:** `is_notified` permet l'opt-in/out des notifications par salon
4. **Visites:** Automatiquement enregistrées lors du premier visit record
5. **Recommandations:** Basées sur géolocalisation (ville) des favoris existants

---

## 🚀 Prochaines Étapes Potentielles

- [ ] Notifications push quand un salon favori a une nouvelle promo
- [ ] Intégration avec le système d'avis (lier rating_personal aux reviews)
- [ ] Export des favoris (PDF, CSV)
- [ ] Partage de liste de favoris avec d'autres utilisateurs
- [ ] Statistiques personnelles (salons les plus visités, etc.)
- [ ] Wishlist partage avec amis

---

**Dernière mise à jour:** 1er janvier 2026  
**Version:** 1.0.0  
**Status:** ✅ Production Ready
