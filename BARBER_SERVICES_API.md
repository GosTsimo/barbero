# 🎯 API des Services du Coiffeur (Barber Services)

## 📌 Résumé

Il y a **2 endpoints** responsables pour afficher les services d'un coiffeur:

1. **`GET /api/barbers/{id}/services`** - Services d'un coiffeur spécifique (public)
2. **`GET /api/barbers/me/services`** - Services du coiffeur authentifié (protégé)

---

## 1️⃣ GET /api/barbers/{id}/services

### Description
Récupère **tous les services** auxquels un coiffeur spécifique est inscrit/inscrit. Endpoint **PUBLIC**, accessible à tous.

### Route
```php
// routes/api.php - Ligne 104
Route::get('/{id}/services', [\App\Http\Controllers\BarberController::class, 'getBarberServices'])
    ->name('services');
```

### Contrôleur
```php
// app/Http/Controllers/BarberController.php - Ligne 523
public function getBarberServices($id): JsonResponse
```

### Utilisation

#### Request
```bash
curl -X GET "http://localhost:8000/api/barbers/1/services" \
  -H "Accept: application/json"
```

#### Parameters
| Paramètre | Type | Où | Obligatoire | Description |
|-----------|------|-----|-------------|-------------|
| `id` | integer | URL Path | ✅ | ID du coiffeur |

#### Response Succès (200)
```json
{
  "success": true,
  "message": "Services récupérés avec succès",
  "data": {
    "barber": {
      "id_barber": 1,
      "name": "Ahmed Hassan"
    },
    "services": [
      {
        "id_service": 5,
        "name": "Coupe homme",
        "description": "Coupe classique homme",
        "price": 15.00,
        "duration": 30,
        "category": {
          "id_category": 1,
          "name": "Coupes"
        }
      },
      {
        "id_service": 6,
        "name": "Coupe + Barbe",
        "description": "Coupe + entretien barbe",
        "price": 25.00,
        "duration": 45,
        "category": {
          "id_category": 1,
          "name": "Coupes"
        }
      }
    ],
    "count": 2
  }
}
```

#### Response Erreur
```json
{
  "success": false,
  "message": "Coiffeur non trouvé",
  "error_code": "BARBER_NOT_FOUND"
}
```

### Cas d'usage
- ✅ Afficher les services disponibles pour un coiffeur spécifique
- ✅ Filtre de services lors de la réservation
- ✅ Page profil du coiffeur
- ✅ Affichage dans le frontend (sans authentification requise)

### Logic dans le contrôleur

```php
public function getBarberServices($id): JsonResponse
{
    try {
        // 1️⃣ Récupérer le coiffeur par ID
        $barber = Barber::find($id);
        
        // 2️⃣ Vérifier que le coiffeur existe
        if (!$barber) {
            return response()->json([...], 404);
        }
        
        // 3️⃣ Récupérer les services du coiffeur via la relation belongsToMany
        $services = $barber->services()
            ->with('service_category')  // ✅ Eager load la catégorie
            ->get()
            ->map(function ($service) {
                return [
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'description' => $service->description,
                    'price' => $service->price,
                    'duration' => $service->duration,
                    'category' => $service->service_category ? [...] : null,
                ];
            });
        
        // 4️⃣ Retourner les services
        return response()->json([
            'success' => true,
            'data' => [
                'barber' => [...],
                'services' => $services,
                'count' => $services->count(),
            ],
        ]);
    } catch (\Exception $e) {
        // Logging erreur...
        return response()->json([...], 500);
    }
}
```

---

## 2️⃣ GET /api/barbers/me/services

### Description
Récupère **les services du coiffeur authentifié**. Endpoint **PROTÉGÉ**, uniquement pour le coiffeur connecté.

### Route
```php
// routes/api.php - Ligne 123
Route::get('/services', [\App\Http\Controllers\BarberController::class, 'getMyServices'])
    ->name('services')
    ->middleware('auth:sanctum');  // ✅ Authentification requise
```

### Contrôleur
```php
// app/Http/Controllers/BarberController.php - Ligne 916
public function getMyServices(Request $request): JsonResponse
```

### Utilisation

#### Request
```bash
curl -X GET "http://localhost:8000/api/barbers/me/services" \
  -H "Authorization: Bearer {TOKEN}" \
  -H "Accept: application/json"
```

#### Headers Obligatoires
| Header | Valeur |
|--------|--------|
| `Authorization` | `Bearer {access_token}` |
| `Accept` | `application/json` |

#### Response Succès (200)
```json
{
  "success": true,
  "data": {
    "barber": {
      "id": 1,
      "name": "Ahmed Hassan",
      "salon": {
        "id": 2,
        "name": "Wahda"
      }
    },
    "services": [
      {
        "id": 5,
        "name": "Coupe homme",
        "description": "Coupe classique homme",
        "price": 15.00,
        "duration": 30,
        "category": {
          "id": 1,
          "name": "Coupes"
        },
        "is_active": true
      },
      {
        "id": 6,
        "name": "Coupe + Barbe",
        "description": "Coupe + entretien barbe",
        "price": 25.00,
        "duration": 45,
        "category": {
          "id": 1,
          "name": "Coupes"
        },
        "is_active": true
      }
    ],
    "count": 2
  }
}
```

#### Response Erreur - Pas authentifié (401)
```json
{
  "success": false,
  "message": "Unauthenticated",
  "error_code": "UNAUTHENTICATED"
}
```

#### Response Erreur - Pas coiffeur (403)
```json
{
  "success": false,
  "message": "Accès refusé. Seuls les coiffeurs peuvent accéder à cette ressource",
  "error_code": "FORBIDDEN"
}
```

### Cas d'usage
- ✅ Dashboard coiffeur - afficher ses services
- ✅ Gérer ses services actifs/inactifs
- ✅ Modifier les prix/durées des services
- ✅ Affichage pour le coiffeur authentifié uniquement

### Logic dans le contrôleur

```php
public function getMyServices(Request $request): JsonResponse
{
    try {
        // 1️⃣ Récupérer l'utilisateur authentifié
        $user = Auth::user();
        
        // 2️⃣ Vérifier que l'utilisateur est un coiffeur
        if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
            return response()->json([...], 403);
        }
        
        // 3️⃣ Récupérer le profil coiffeur de cet utilisateur
        $barber = Barber::where('id_user', $user->id_user)->firstOrFail();
        
        // 4️⃣ Récupérer les services ACTIFS du coiffeur
        $services = $barber->services()
            ->where('is_active', true)  // ✅ Filtre services actifs uniquement
            ->with('service_category')
            ->get()
            ->map(function ($service) {
                return [
                    'id' => $service->id_service,
                    'name' => $service->name,
                    'description' => $service->description,
                    'price' => $service->price,
                    'duration' => $service->duration,
                    'category' => [...],
                    'is_active' => $service->is_active,
                ];
            });
        
        // 5️⃣ Retourner les services avec info coiffeur + salon
        return response()->json([
            'success' => true,
            'data' => [
                'barber' => [
                    'id' => $barber->id_barber,
                    'name' => $user->name,
                    'salon' => [
                        'id' => $barber->salon->id_salon,
                        'name' => $barber->salon->name,
                    ],
                ],
                'services' => $services,
                'count' => $services->count(),
            ],
        ], 200);
    } catch (\Exception $e) {
        return response()->json([...], 500);
    }
}
```

---

## 📊 Comparaison des deux endpoints

| Aspect | **GET /api/barbers/{id}/services** | **GET /api/barbers/me/services** |
|--------|-----------------------------------|----------------------------------|
| **Accès** | Public | Protégé (token requis) |
| **Authentification** | ❌ Non requise | ✅ Requise |
| **Paramètre** | ID du coiffeur en URL | Token de l'utilisateur |
| **Qui peut appeler** | N'importe qui | Seulement le coiffeur authentifié |
| **Filtre services** | Tous les services | Services actifs uniquement (`is_active: true`) |
| **Données retournées** | Coiffeur minimal + services | Coiffeur complet + salon + services détaillés |
| **Cas d'usage** | Frontend public, réservation client | Dashboard coiffeur, gestion services |

---

## 🔗 Relations et Modèles

### Modèle Barber
```php
// app/Models/Barber.php - Ligne 117
public function services()
{
    return $this->belongsToMany(
        Service::class, 
        'barber_services',      // ✅ Table pivot
        'id_barber',            // Foreign key côté barber
        'id_service'            // Foreign key côté service
    )->withPivot('rating', 'review_count', 'is_preferred', 'proficiency_level');
}
```

### Table Pivot - barber_services
```sql
CREATE TABLE barber_services (
    id_barber INT UNSIGNED NOT NULL,
    id_service INT UNSIGNED NOT NULL,
    rating DECIMAL(3,2),
    review_count INT,
    is_preferred BOOLEAN,
    proficiency_level VARCHAR(50),
    PRIMARY KEY (id_barber, id_service),
    FOREIGN KEY (id_barber) REFERENCES barbers(id_barber),
    FOREIGN KEY (id_service) REFERENCES services(id_service)
);
```

---

## 🚀 Exemples complets

### Example 1: Afficher services d'un coiffeur spécifique (frontend client)

```javascript
// Frontend - React/Vue
const getBarberServices = async (barberId) => {
    const response = await fetch(`/api/barbers/${barberId}/services`);
    const data = await response.json();
    
    if (data.success) {
        console.log(`Services de ${data.data.barber.name}:`);
        data.data.services.forEach(service => {
            console.log(`- ${service.name}: ${service.price}€ (${service.duration}min)`);
        });
    }
};
```

### Example 2: Dashboard coiffeur (afficher mes services)

```javascript
// Frontend - Dashboard coiffeur
const getMyServices = async (token) => {
    const response = await fetch(`/api/barbers/me/services`, {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    });
    const data = await response.json();
    
    if (data.success) {
        console.log(`Mon salon: ${data.data.barber.salon.name}`);
        console.log(`Mes services actifs (${data.data.count}):`);
        data.data.services.forEach(service => {
            console.log(`- ${service.name}: ${service.price}€`);
        });
    }
};
```

### Example 3: Utilisation lors d'une réservation walk-in

```php
// ReservationController.php - Vérification services du barbier
public function createWalkIn(CreateWalkInReservationRequest $request): JsonResponse
{
    // ... validation ...
    
    // ✅ Récupérer les services du barbier via l'API interne
    $barberServices = $barberToReserve->services()
        ->select('services.id_service')
        ->pluck('services.id_service')
        ->toArray();
    
    // ✅ Vérifier que tous les services demandés existent
    foreach ($request->services as $serviceId) {
        if (!in_array($serviceId, $barberServices)) {
            return response()->json([
                'error_code' => 'BARBER_SERVICE_UNAVAILABLE'
            ], 422);
        }
    }
    
    // ... créer la réservation ...
}
```

---

## 🔐 Sécurité

### Protection GET /api/barbers/{id}/services
- ✅ SQL Injection: Protégé par Eloquent ORM
- ✅ XSS: Données retournées en JSON (pas HTML)
- ✅ Authorization: Accessible à tous (endpoint public)
- ✅ Rate limiting: Selon configuration générale API

### Protection GET /api/barbers/me/services
- ✅ SQL Injection: Protégé par Eloquent ORM
- ✅ XSS: Données retournées en JSON
- ✅ Authorization: ✅ **Sanctum token required**
- ✅ Role check: Vérification que l'utilisateur a le rôle `barber`
- ✅ Rate limiting: Limité par Sanctum

---

## 📝 Résumé

**Pour afficher les services d'un coiffeur:**

1. **Si c'est un client/utilisateur public** → `GET /api/barbers/{id}/services`
   - Pas d'authentification requise
   - Affiche tous les services du coiffeur
   
2. **Si c'est le coiffeur connecté** → `GET /api/barbers/me/services`
   - Authentification Sanctum requise
   - Affiche seulement les services actifs
   - Retourne aussi les infos du salon

Voilà! 🎯
