# TROUBLESHOOTING - Barber API "Barber not found" Error

## Erreur: "Barber not found"

### Cause probable
L'endpoint `/api/barber/me/working-hours` retourne une erreur 404 "Barber not found" quand:

1. ❌ L'utilisateur n'a pas de barber attaché dans la base de données
2. ❌ La colonne `id_user` du barber ne correspond pas à l'utilisateur connecté
3. ❌ La requête n'inclut pas le token d'authentification valide
4. ❌ L'authentification n'a pas chargé correctement l'utilisateur

### Solutions

#### 1. Vérifier que l'utilisateur a un barber attaché

```sql
-- Vérifier si l'utilisateur a un barber
SELECT u.id, u.email, u.name, b.id_barber 
FROM users u 
LEFT JOIN barbers b ON u.id = b.id_user 
WHERE u.email = 'votreemail@example.com';
```

Si le résultat est NULL pour `id_barber`, créez un barber:

```sql
-- Créer un barber pour un utilisateur
INSERT INTO barbers (id_user, id_salon, status, is_owner, average_rating, number_of_reviews, commission_rate, max_daily_appointments, created_at, updated_at)
VALUES (
  1,  -- Remplacer par l'id_user de l'utilisateur
  1,  -- Remplacer par l'id d'un salon existant
  'ACTIVE',
  false,
  0,
  0,
  0.20,
  10,
  NOW(),
  NOW()
);
```

#### 2. Vérifier le token d'authentification

```bash
# Générer un token pour l'utilisateur
curl -X POST "http://localhost:8000/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "votreemail@example.com",
    "password": "votrepassword"
  }'
```

La réponse doit contenir un `token`. Utilisez ce token:

```bash
# Utiliser le token
curl -X GET "http://localhost:8000/api/barber/me/working-hours" \
  -H "Authorization: Bearer VOTRE_TOKEN" \
  -H "Content-Type: application/json"
```

#### 3. Vérifier la relation User-Barber en base de données

```bash
# Dans Tinker
php artisan tinker

# Vérifier l'utilisateur connecté
$user = Auth::user();
dd($user);

# Chercher le barber
$barber = Barber::with('user')->where('id_user', $user->id)->first();
dd($barber);

# Si barber est null, créer un
if (!$barber) {
  $salon = Salon::first();
  $barber = Barber::create([
    'id_user' => $user->id,
    'id_salon' => $salon->id_salon,
    'status' => 'ACTIVE',
    'is_owner' => false,
    'average_rating' => 0,
    'number_of_reviews' => 0,
    'commission_rate' => 0.20,
    'max_daily_appointments' => 10,
  ]);
  dd($barber);
}

exit();
```

#### 4. Vérifier les logs d'erreur

```bash
# Vérifier le fichier de log
tail -f storage/logs/laravel.log

# Chercher les erreurs de type "Barber not found"
grep -i "barber" storage/logs/laravel.log | tail -20
```

#### 5. Vérifier les relations de modèle

```bash
# Dans Tinker
php artisan tinker

# Charger un utilisateur
$user = User::find(1);

# Vérifier la relation
$user->load('barber');
dd($user->barber);

# Ou chercher directement
$barber = Barber::where('id_user', $user->id)->with('availabilities', 'user')->first();
dd($barber);

exit();
```

### Scénario de test complet

#### 1. Créer un utilisateur de test

```bash
php artisan tinker

$user = User::create([
  'name' => 'Test Barber',
  'email' => 'test.barber@example.com',
  'password' => Hash::make('password123'),
  'role' => 'BARBER',
  'phone_number' => '0123456789',
  'verified' => true,
]);

dd($user);
exit();
```

#### 2. Créer un barber pour cet utilisateur

```bash
php artisan tinker

$user = User::where('email', 'test.barber@example.com')->first();
$salon = Salon::first(); // Ou créer un salon

$barber = Barber::create([
  'id_user' => $user->id,
  'id_salon' => $salon->id_salon,
  'status' => 'ACTIVE',
  'is_owner' => false,
  'average_rating' => 0,
  'number_of_reviews' => 0,
  'commission_rate' => 0.20,
  'max_daily_appointments' => 10,
]);

dd($barber);
exit();
```

#### 3. Créer des disponibilités

```bash
php artisan tinker

$barber = Barber::where('email', 'test.barber@example.com')
  ->with('user')
  ->first();

for ($i = 1; $i <= 6; $i++) {
  BarberAvailability::create([
    'id_barber' => $barber->id_barber,
    'day_of_week' => $i,
    'start_time' => \Carbon\Carbon::createFromFormat('H:i', '09:00'),
    'end_time' => \Carbon\Carbon::createFromFormat('H:i', '18:00'),
  ]);
}

dd('Availabilities created');
exit();
```

#### 4. Générer un token

```bash
php artisan tinker

$user = User::where('email', 'test.barber@example.com')->first();
$token = $user->createToken('test-token')->plainTextToken;
echo $token;
exit();
```

#### 5. Tester l'API

```bash
curl -X GET "http://localhost:8000/api/barber/me/working-hours" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

### Vérification du code

Si l'erreur persiste, vérifiez que la méthode `getWorkingHours()` charge les relations:

```php
// ✓ CORRECT
$barber = Barber::with('availabilities', 'user')->where('id_user', $user->id)->first();

// ✗ INCORRECT
$barber = Barber::where('id_user', $user->id)->first();
```

### Points clés

- ✅ `id_user` dans la table `barbers` doit correspondre à `id` de l'utilisateur connecté
- ✅ Le token d'authentification doit être valide et inclus dans le header `Authorization: Bearer`
- ✅ Les relations doivent être chargées avec `with()`
- ✅ Un barber sans disponibilités retournera un tableau vide, mais pas une erreur
- ✅ L'utilisateur doit avoir le rôle `BARBER` (recommandé mais pas obligatoire)

### Script de diagnostic

```php
// Ajouter ceci dans la méthode getWorkingHours pour déboguer
$user = Auth::user();
\Log::debug('Auth user:', ['id' => $user?->id, 'email' => $user?->email]);

$barber = Barber::with('availabilities', 'user')->where('id_user', $user->id)->first();
\Log::debug('Barber found:', ['id' => $barber?->id_barber, 'user_id' => $barber?->id_user]);

if (!$barber) {
    // Chercher tous les barbers de cet utilisateur
    $allBarbers = Barber::where('id_user', $user->id)->get();
    \Log::debug('All barbers for user:', ['count' => $allBarbers->count(), 'barbers' => $allBarbers->toArray()]);
}
```

Consultez les logs dans `storage/logs/laravel.log` pour plus de détails.
