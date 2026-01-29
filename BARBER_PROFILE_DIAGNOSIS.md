# 🔍 Comment on trouve le coiffeur dans /api/barbers/me/services

## 📊 Flux de recherche du coiffeur

```
┌─────────────────────────────────────────────────────────────┐
│ 1. Request: GET /api/barbers/me/services                   │
│    Header: Authorization: Bearer {TOKEN}                   │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 2. Laravel Sanctum valide le TOKEN                         │
│    ✅ Token valide → récupère l'utilisateur                │
│    ❌ Token invalide → 401 Unauthenticated                 │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 3. $user = Auth::user()                                     │
│    Retourne: User object avec id_user                      │
│                                                             │
│    Exemple: User {                                         │
│      id_user: 5,                                           │
│      name: "Ahmed Hassan",                                 │
│      email: "ahmed@example.com",                           │
│      primary_role: "barber"                                │
│    }                                                        │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 4. Vérification: Est-ce un coiffeur?                       │
│                                                             │
│    if ($user->primary_role !== 'barber' &&                │
│        !$this->hasBarberRole($user)) {                    │
│        return 403 FORBIDDEN                               │
│    }                                                        │
│                                                             │
│    ✅ user.primary_role === 'barber'                       │
│    ✅ Ou user has role 'barber' en base                    │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 5. RECHERCHE CRITIQUE: Barber::where('id_user', 5)->first()│
│                                                             │
│    SQL GÉNÉRÉ:                                             │
│    SELECT * FROM barbers WHERE id_user = 5 LIMIT 1        │
│                                                             │
│    ✅ TROUVÉ: Retourne Barber object                       │
│       Barber {                                             │
│         id_barber: 2,                                      │
│         id_user: 5,                                        │
│         id_salon: 1,                                       │
│         ...                                                │
│       }                                                     │
│                                                             │
│    ❌ PAS TROUVÉ: Retourne null                            │
│       → Message: "BARBER_PROFILE_NOT_FOUND" (404)         │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 6. Si Barber trouvé: récupérer les services               │
│                                                             │
│    $services = $barber->services()                         │
│      ->where('is_active', true)                            │
│      ->with('service_category')                            │
│      ->get();                                              │
│                                                             │
│    SQL GÉNÉRÉ:                                             │
│    SELECT services.* FROM services                         │
│    INNER JOIN barber_services                              │
│      ON services.id_service = barber_services.id_service  │
│    WHERE barber_services.id_barber = 2                    │
│      AND services.is_active = 1                            │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│ 7. Retourner la réponse (200 OK)                           │
│                                                             │
│    {                                                        │
│      "success": true,                                      │
│      "data": {                                             │
│        "barber": {...},                                    │
│        "services": [...]                                   │
│      }                                                      │
│    }                                                        │
└─────────────────────────────────────────────────────────────┘
```

---

## 🎯 Code exact de recherche (dans BarberController.php)

```php
public function getMyServices(Request $request): JsonResponse
{
    try {
        // ✅ ÉTAPE 1: Récupérer l'utilisateur authentifié
        $user = Auth::user();
        // Résultat: User { id_user: 5, name: "Ahmed", ... }
        
        // ✅ ÉTAPE 2: Vérifier que c'est un coiffeur
        if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
            // Si ce n'est pas un coiffeur → 403
            return response()->json([...], 403);
        }
        
        // ✅ ÉTAPE 3: CHERCHER LE PROFIL COIFFEUR
        $barber = Barber::where('id_user', $user->id_user)->first();
        //        ↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑↑
        //        Requête: SELECT * FROM barbers WHERE id_user = ? LIMIT 1
        
        // ✅ ÉTAPE 4: Si pas trouvé
        if (!$barber) {
            // $barber est NULL → profil coiffeur n'existe pas!
            return response()->json([
                'success' => false,
                'message' => 'Profil coiffeur non trouvé...',
                'error_code' => 'BARBER_PROFILE_NOT_FOUND',
            ], 404);
        }
        
        // ✅ ÉTAPE 5: Récupérer les services
        $services = $barber->services()  // Via relation belongsToMany
            ->where('is_active', true)
            ->with('service_category')
            ->get();
        
        // ✅ ÉTAPE 6: Retourner succès
        return response()->json([
            'success' => true,
            'data' => [
                'barber' => [...],
                'services' => $services
            ]
        ], 200);
        
    } catch (\Exception $e) {
        // Si exception → 500 error
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la récupération des services',
            'error' => $e->getMessage(),
        ], 500);
    }
}
```

---

## 🚨 POURQUOI C'EST NULL? (Diagnostic)

Le message d'erreur **"BARBER_NOT_FOUND"** (pas "BARBER_PROFILE_NOT_FOUND") signifie que l'erreur vient d'une **exception elsewhere** ou du code **before my fix**.

### Vérifiez ces conditions:

#### ❌ PROBLÈME 1: Pas de profil Barber en base
```sql
-- Vérifier que vous avez un enregistrement dans 'barbers'
SELECT * FROM barbers WHERE id_user = YOUR_USER_ID;

-- Si aucun résultat → C'EST LE PROBLÈME!
-- Vous n'avez pas de profil coiffeur
```

#### ❌ PROBLÈME 2: id_user ne correspond pas
```php
// Ce que on cherche:
$user->id_user = 5;

// Ce qui existe en BD:
// barbers table a: id_user = 3 (PAS 5!)
// Donc: SELECT * FROM barbers WHERE id_user = 5 → NULL
```

#### ❌ PROBLÈME 3: Colonne id_user existe pas ou vide dans barbers
```sql
-- Vérifier que la table barbers a la colonne id_user
DESC barbers;

-- Vérifier qu'elle n'est pas NULL pour vos coiffeurs
SELECT id_barber, id_user, id_salon FROM barbers;
```

---

## 🔧 Comment vérifier en base de données

### Option 1: Avec SQL directement

```sql
-- 1. Vérifier votre utilisateur
SELECT id_user, name, email, primary_role FROM users WHERE id_user = YOUR_USER_ID;

-- 2. Vérifier si vous avez un profil coiffeur
SELECT id_barber, id_user, id_salon FROM barbers WHERE id_user = YOUR_USER_ID;

-- 3. Si vous êtes coiffeur mais pas de profil:
-- Créer le profil manuellement
INSERT INTO barbers (id_user, id_salon) VALUES (YOUR_USER_ID, SALON_ID);
```

### Option 2: Via Tinker (PHP Shell)

```bash
php artisan tinker
```

```php
// Dans Tinker:

// 1. Récupérer votre utilisateur
$user = Auth::user();
// ou
$user = App\Models\User::find(5);  // Votre USER_ID

// 2. Afficher les infos
echo "ID: " . $user->id_user . "\n";
echo "Rôle: " . $user->primary_role . "\n";

// 3. Chercher le profil coiffeur
$barber = App\Models\Barber::where('id_user', $user->id_user)->first();

if ($barber) {
    echo "✅ Profil coiffeur TROUVÉ!";
    echo "Barber ID: " . $barber->id_barber . "\n";
    echo "Salon: " . $barber->salon->name . "\n";
} else {
    echo "❌ Profil coiffeur NON TROUVÉ!\n";
    echo "Vous n'avez pas d'enregistrement dans la table 'barbers'\n";
}

// 4. Si pas trouvé, créer le profil
if (!$barber) {
    $barber = App\Models\Barber::create([
        'id_user' => $user->id_user,
        'id_salon' => 1  // Changez SALON_ID
    ]);
    echo "✅ Profil créé! ID: " . $barber->id_barber . "\n";
}
```

---

## 📋 Résumé: Où est la recherche?

| Étape | Ligne Code | Qu'est-ce qu'on fait |
|-------|-----------|---------------------|
| **1** | `$user = Auth::user()` | Récupérer l'utilisateur authentifié |
| **2** | Vérification rôle | S'assurer que c'est un coiffeur |
| **3** | `Barber::where('id_user', $user->id_user)->first()` | 🔍 **RECHERCHE LE COIFFEUR ICI** |
| **4** | `if (!$barber)` | Vérifier si le coiffeur existe |
| **5** | `$barber->services()` | Récupérer les services du coiffeur |
| **6** | `return response()->json()` | Retourner la réponse |

---

## ✅ Solution rapide

Si vous avez le message d'erreur, **votre profil coiffeur n'existe pas en base**.

### Créer le profil coiffeur:

```bash
php artisan tinker
```

```php
App\Models\Barber::create([
    'id_user' => 5,      // Changez avec VOTRE user ID
    'id_salon' => 2      // Changez avec VOTRE salon ID
]);
```

Puis retry:
```bash
curl -X GET http://localhost:8000/api/barbers/me/services \
  -H "Authorization: Bearer {YOUR_TOKEN}"
```

Ça devrait marcher! ✅
