# ServiceController - Implémentation Complète

## 📌 Vue d'ensemble
Le `ServiceController` gère tous les opérations CRUD pour les services d'un salon. Toutes les méthodes requièrent une authentification Sanctum.

## 🔧 Méthodes Implémentées

### 1. `getServices(ListServicesRequest $request)`
**Récupère la liste paginée des services du salon**

#### Fonctionnalités:
- ✅ Pagination (défaut: 15 par page, max: 100)
- ✅ Recherche par nom ou description
- ✅ Filtrage par catégorie
- ✅ Filtrage par statut (actif/inactif)
- ✅ Tri configurable (name, price, duration, popularity, created_at)
- ✅ Chargement des catégories associées
- ✅ Logging des activités

#### Routes disponibles:
```
GET /api/v1/salon-owner/services
```

#### Paramètres de requête:
```php
[
    'page' => integer,              // Numéro de page
    'per_page' => integer,          // Éléments par page (1-100)
    'search' => string,             // Recherche par nom/description
    'category_id' => integer,       // Filtrer par catégorie
    'status' => 'active|inactive|all',
    'sort_by' => 'name|price|duration|popularity|created_at',
    'sort_direction' => 'asc|desc',
]
```

---

### 2. `getServiceDetails($serviceId)`
**Récupère les détails complets d'un service**

#### Fonctionnalités:
- ✅ Récupère le service avec ses relations
- ✅ Charge les variantes (variants)
- ✅ Charge les fonctionnalités (features)
- ✅ Charge les barbiers associés
- ✅ Charge les posts lookbook
- ✅ Vérifie la propriété du service
- ✅ Logging des accès

#### Données retournées:
```php
[
    'service' => Service,           // Objet service complet
    'variants' => Collection,       // Variantes du service
    'features' => Collection,       // Fonctionnalités
    'barber_count' => integer,      // Nombre de barbiers
    'lookbook_posts_count' => integer,
]
```

---

### 3. `createService(CreateServiceRequest $request)`
**Crée un nouveau service pour le salon**

#### Fonctionnalités:
- ✅ Validation stricte des données
- ✅ Création transactionnelle (ACID)
- ✅ Valeurs par défaut intelligentes
- ✅ Logging complet de la création
- ✅ Enregistrement dans audit_logs
- ✅ Gestion des erreurs avec rollback

#### Données requises:
```php
[
    'name' => string,                     // Obligatoire, 2-100 caractères
    'price' => decimal,                   // Obligatoire, >= 0
    'duration' => integer,                // Obligatoire, >= 5 minutes
    'id_category' => integer,             // Obligatoire, existe dans DB
]
```

#### Données optionnelles:
```php
[
    'description' => string,              // Max 2000 caractères
    'gender_target' => 'male|female|unisex',  // Défaut: unisex
    'skill_level_required' => 'junior|regular|senior|expert',  // Défaut: regular
    'buffer_before_minutes' => integer,   // 0-180, défaut: 0
    'buffer_after_minutes' => integer,    // 0-180, défaut: 0
    'is_active' => boolean,               // Défaut: true
]
```

#### Réponse:
```json
{
    "success": true,
    "message": "Service créé avec succès",
    "data": {
        "id_service": 1,
        "id_salon": 1,
        "name": "...",
        ...
    }
}
```

---

### 4. `updateService($serviceId, UpdateServiceRequest $request)`
**Met à jour un service existant**

#### Fonctionnalités:
- ✅ Mise à jour transactionnelle
- ✅ Validation des champs fournis
- ✅ Sauvegarde des anciennes valeurs
- ✅ Enregistrement audit trail
- ✅ Logging des modifications
- ✅ Rollback en cas d'erreur

#### Données optionnelles:
```php
[
    'name' => string,
    'price' => decimal,
    'duration' => integer,
    'id_category' => integer,
    'description' => string,
    'gender_target' => string,
    'skill_level_required' => string,
    'buffer_before_minutes' => integer,
    'buffer_after_minutes' => integer,
    'is_active' => boolean,
]
```

#### Audit Trail:
```php
// Enregistre:
- id_user (qui a fait la modification)
- table_name = 'services'
- record_id = $serviceId
- action = 'update'
- old_values = les anciennes valeurs
- new_values = les nouvelles valeurs
- ip_address (pour la sécurité)
```

---

### 5. `deleteService($serviceId)`
**Supprime (soft delete) un service**

#### Fonctionnalités:
- ✅ Soft delete (ajoute deleted_at)
- ✅ Suppression transactionnelle
- ✅ Logging complet
- ✅ Enregistrement audit trail
- ✅ Sauvegarde des données supprimées
- ✅ Récupérable si besoin

#### Opération:
```sql
UPDATE services 
SET deleted_at = NOW(), updated_at = NOW()
WHERE id_service = $serviceId
```

---

### 6. `toggleServiceStatus($serviceId)`
**Active/désactive un service**

#### Fonctionnalités:
- ✅ Basculement du statut is_active
- ✅ Opération transactionnelle
- ✅ Logging détaillé (ancien/nouveau statut)
- ✅ Enregistrement audit trail
- ✅ Message retour adapté (activé/désactivé)

#### Opération:
```sql
UPDATE services 
SET is_active = NOT is_active, updated_at = NOW()
WHERE id_service = $serviceId
```

#### Réponse:
```json
{
    "success": true,
    "message": "Service activé avec succès",  // ou "désactivé"
    "data": {
        "id_service": 1,
        "name": "...",
        "is_active": true
    }
}
```

---

## 🔐 Sécurité

### Authentification
- ✅ Middleware `auth:sanctum` sur toutes les routes
- ✅ Vérification de l'utilisateur authentifié
- ✅ Vérification de la propriété du salon

### Validation
- ✅ Utilisation de FormRequest pour validation
- ✅ Messages d'erreur en français
- ✅ Règles strictes pour chaque champ
- ✅ Vérification de l'intégrité référentielle

### Logging
- ✅ Logging de toutes les opérations
- ✅ IP logging pour traçabilité
- ✅ Piste d'audit complète
- ✅ Messages différenciés selon le mode debug

### Transactions
- ✅ `DB::beginTransaction()`
- ✅ `DB::commit()` au succès
- ✅ `DB::rollBack()` en cas d'erreur
- ✅ Atomicité garantie des opérations

---

## 📊 Interactions avec la Base de Données

### Tables utilisées:
```
- services              (table principale)
- service_categories    (relation)
- service_variants      (variantes)
- service_features      (fonctionnalités)
- salon_owners         (vérification propriété)
- salons               (vérification salon)
- audit_logs           (piste d'audit)
```

### Relations:
```
Service
  ├── belongsTo(Salon)
  ├── belongsTo(ServiceCategory)
  ├── hasMany(ServiceVariant)
  ├── hasMany(ServiceFeature)
  ├── belongsToMany(Barber)
  └── belongsToMany(LookbookPost)
```

---

## 🎯 Utilisation des Request Classes

### ListServicesRequest
```php
Route::get('/services', [ServiceController::class, 'getServices'])
    ->name('services.list');

// Valide les paramètres de filtrage et pagination
```

### CreateServiceRequest
```php
Route::post('/services', [ServiceController::class, 'createService'])
    ->name('services.create');

// Valide:
// - Champs obligatoires (name, price, duration, id_category)
// - Types de données
// - Longueurs min/max
// - Existence des catégories
```

### UpdateServiceRequest
```php
Route::put('/services/{serviceId}', [ServiceController::class, 'updateService'])
    ->name('services.update');

// Même validation que CreateServiceRequest mais tous les champs optionnels
```

---

## 🛣️ Routes Ajoutées

```php
Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', 'getServices')                      // List
    Route::post('/', 'createService')                   // Create
    Route::get('/{serviceId}', 'getServiceDetails')     // Read
    Route::put('/{serviceId}', 'updateService')         // Update
    Route::delete('/{serviceId}', 'deleteService')      // Delete
    Route::patch('/{serviceId}/toggle-status', 'toggleServiceStatus')  // Toggle
});
```

---

## 📋 Codes de Réponse HTTP

| Code | Signification | Cas d'usage |
|------|---------------|-----------|
| 200 | OK | Opérations réussies (GET, PUT, DELETE, PATCH) |
| 201 | Created | Service créé avec succès (POST) |
| 401 | Unauthorized | Utilisateur non authentifié |
| 404 | Not Found | Service/Salon non trouvé |
| 422 | Validation Error | Données invalides |
| 500 | Server Error | Erreur serveur |

---

## 🔍 Exemple Complet de Flux

```bash
# 1. Créer un service
curl -X POST http://localhost/api/v1/salon-owner/services \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Coupe Premium",
    "price": 25.00,
    "duration": 45,
    "id_category": 1
  }'

# 2. Lister les services
curl -X GET "http://localhost/api/v1/salon-owner/services?status=active&sort_by=price" \
  -H "Authorization: Bearer {token}"

# 3. Récupérer les détails
curl -X GET http://localhost/api/v1/salon-owner/services/1 \
  -H "Authorization: Bearer {token}"

# 4. Mettre à jour
curl -X PUT http://localhost/api/v1/salon-owner/services/1 \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{"price": 30.00}'

# 5. Toggle statut
curl -X PATCH http://localhost/api/v1/salon-owner/services/1/toggle-status \
  -H "Authorization: Bearer {token}"

# 6. Supprimer
curl -X DELETE http://localhost/api/v1/salon-owner/services/1 \
  -H "Authorization: Bearer {token}"
```

---

## ✅ Checklist d'implémentation

- [x] Méthode `getServices()` avec filtres et pagination
- [x] Méthode `getServiceDetails()` avec relations
- [x] Méthode `createService()` avec validation
- [x] Méthode `updateService()` avec audit trail
- [x] Méthode `deleteService()` avec soft delete
- [x] Méthode `toggleServiceStatus()` pour activation/désactivation
- [x] Classes FormRequest pour validation
- [x] Routes API configurées
- [x] Logging et audit trail
- [x] Sécurité (authentification, vérification propriété)
- [x] Gestion des erreurs et rollback
- [x] Documentation API complète
