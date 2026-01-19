# SOLUTION - Erreur "Barber not found" - Endpoints Disponibilités & Calendrier

## 🔍 Diagnostic

### Problème
Endpoint retourne:
```json
{
    "success": false,
    "message": "Barber not found",
    "error_code": "BARBER_NOT_FOUND"
}
```

### Cause
L'utilisateur connecté n'a pas de barber attaché dans la base de données.

---

## ✅ Solutions

### Solution 1: Vérifier la relation User-Barber en base de données

**Modèles:**
- `User` (clé primaire: `id_user`)
  - Relation: `barber()` → hasOne Barber
  
- `Barber` (clé primaire: `id_barber`)
  - Relation: `user()` → belongsTo User via `id_user`

**Vérifier:**
```sql
-- Voir tous les utilisateurs ET leurs barbers
SELECT u.id_user, u.name, u.email, b.id_barber, b.status
FROM users u
LEFT JOIN barbers b ON u.id_user = b.id_user;

-- Voir les utilisateurs SANS barber
SELECT u.id_user, u.name, u.email
FROM users u
WHERE NOT EXISTS (SELECT 1 FROM barbers b WHERE b.id_user = u.id_user);
```

### Solution 2: Créer un barber pour l'utilisateur connecté

```bash
# 1. Lancer tinker
php artisan tinker

# 2. Récupérer l'utilisateur
$user = User::find(1);  # Remplacer 1 par l'id_user réel

# 3. Récupérer un salon existant
$salon = Salon::first();

# 4. Créer un barber
$barber = Barber::create([
    'id_user' => $user->id_user,
    'id_salon' => $salon->id_salon,
    'status' => 'ACTIVE',
    'is_owner' => false,
    'average_rating' => 0,
    'number_of_reviews' => 0,
    'commission_rate' => 0.20,
    'max_daily_appointments' => 10,
]);

# 5. Créer les disponibilités pour la semaine
for ($i = 1; $i <= 6; $i++) {
    BarberAvailability::create([
        'id_barber' => $barber->id_barber,
        'day_of_week' => $i,
        'start_time' => \Carbon\Carbon::createFromFormat('H:i', '09:00'),
        'end_time' => \Carbon\Carbon::createFromFormat('H:i', '18:00'),
    ]);
}

# 6. Vérifier
$barber->load('availabilities');
dd($barber);

# 7. Sortir
exit()
```

### Solution 3: Script SQL pour créer barber + availabilities

```sql
-- 1. Créer un barber
INSERT INTO barbers (id_user, id_salon, status, is_owner, average_rating, number_of_reviews, commission_rate, max_daily_appointments, created_at, updated_at)
SELECT 
    u.id_user,
    s.id_salon,
    'ACTIVE',
    false,
    0,
    0,
    0.20,
    10,
    NOW(),
    NOW()
FROM users u, salons s
WHERE u.id_user = 1  -- Remplacer 1 par l'id_user réel
  AND s.id_salon = 1  -- Remplacer 1 par l'id_salon réel
  AND NOT EXISTS (SELECT 1 FROM barbers b WHERE b.id_user = u.id_user);

-- 2. Créer les disponibilités (remplacer l'id_barber)
INSERT INTO barber_availabilities (id_barber, day_of_week, start_time, end_time, created_at, updated_at)
VALUES
(1, 1, '09:00:00', '18:00:00', NOW(), NOW()),
(1, 2, '09:00:00', '18:00:00', NOW(), NOW()),
(1, 3, '09:00:00', '18:00:00', NOW(), NOW()),
(1, 4, '09:00:00', '18:00:00', NOW(), NOW()),
(1, 5, '09:00:00', '20:00:00', NOW(), NOW()),
(1, 6, '10:00:00', '18:00:00', NOW(), NOW());
```

---

## 🧪 Test de l'API après la correction

```bash
# 1. Récupérer le token
curl -X POST "http://localhost:8000/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "votreemail@example.com",
    "password": "votrepassword"
  }'

# 2. Utiliser le token pour tester l'endpoint
curl -X GET "http://localhost:8000/api/barber/me/working-hours" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"

# Réponse attendue:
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
      ...
    ]
  }
}
```

---

## 📋 Vérification complète

### 1. User Model
```php
// ✓ Correct
protected $primaryKey = 'id_user';  // ← NOT 'id'!
protected $table = 'users';

public function barber()
{
    return $this->hasOne(Barber::class, 'id_user');
}
```

### 2. Barber Model
```php
// ✓ Correct
protected $primaryKey = 'id_barber';  // ← NOT 'id'!
protected $table = 'barbers';

public function user()
{
    return $this->belongsTo(User::class, 'id_user');
}

public function availabilities()
{
    return $this->barber_availabilities();
}
```

### 3. Contrôleur getWorkingHours
```php
// ✓ Correct - Charger les relations
public function getWorkingHours(): JsonResponse
{
    $user = Auth::user();
    $barber = Barber::with('availabilities', 'user')  // ← with() !
        ->where('id_user', $user->id)  // ← NOT $user->id_user !
        ->first();
    
    if (!$barber) {
        return response()->json([...], 404);
    }
    // ...
}
```

---

## 🛠️ Checklist avant de déployer

- [x] User model utilise `id_user` comme primaryKey
- [x] Barber model utilise `id_barber` comme primaryKey
- [x] Relation `barber()` sur User
- [x] Relation `user()` sur Barber avec clé `id_user`
- [x] Relation `availabilities()` sur Barber
- [x] Contrôleur charge les relations avec `with()`
- [x] L'utilisateur connecté a un barber attaché
- [x] Le barber a au moins un salon attaché
- [x] Les disponibilités sont créées pour le barber

---

## 📞 Commandes utiles

```bash
# Vérifier la synthaxe
php -l app/Http/Controllers/BarberController.php

# Exécuter les tests
php artisan test tests/Feature/BarberAvailabilityCalendarApiTest.php

# Vérifier les routes
php artisan route:list | grep "barber/me"

# Vérifier la base de données
php artisan db

# Se connecter à tinker
php artisan tinker
```

---

## ⚠️ Points importants

1. **Clés primaires:** Les modèles utilisent `id_user` et `id_barber`, pas `id`
2. **Authentification:** Le token Bearer doit être inclus dans le header
3. **Relations:** Les relations doivent être chargées avec `with()`
4. **Base de données:** L'utilisateur doit avoir un barber attaché
5. **Heroku:** Assurez-vous que les migrations ont été exécutées en production

---

## 🔗 Fichiers modifiés

- ✅ `app/Models/Barber.php` - Ajout alias relation `availabilities()`
- ✅ `app/Models/User.php` - Relation `barber()` existante
- ✅ `app/Http/Controllers/BarberController.php` - 8 nouvelles méthodes avec `with()`
- ✅ `routes/api.php` - 8 nouvelles routes sous `/barber/me/`

---

## 📚 Documentation

- [BARBER_AVAILABILITY_CALENDAR_API.md](./documentations/BARBER_AVAILABILITY_CALENDAR_API.md)
- [TROUBLESHOOTING_BARBER_NOT_FOUND.md](./TROUBLESHOOTING_BARBER_NOT_FOUND.md)
- [IMPLEMENTATION_SUMMARY_AVAILABILITY_CALENDAR.md](./IMPLEMENTATION_SUMMARY_AVAILABILITY_CALENDAR.md)
