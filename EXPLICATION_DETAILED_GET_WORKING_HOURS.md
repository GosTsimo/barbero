# 🔍 EXPLICATION DÉTAILLÉE - Endpoint GET /api/barber/me/working-hours

## 📊 Flux complet de la méthode

```
REQUEST (Client)
    ↓
GET /api/barber/me/working-hours
    ↓
[Header: Authorization: Bearer TOKEN]
    ↓
BarberController::getWorkingHours()
    ↓
Retour JSON avec horaires
```

---

## 🔧 Code étape par étape

### **Étape 1: Récupérer l'utilisateur connecté**

```php
$user = Auth::user();
```

**Qu'est-ce que ça fait?**
- Récupère l'utilisateur actuellement connecté via Sanctum
- `$user` contient: `id_user`, `name`, `email`, `role`, etc.

**Exemple:**
```
$user->id_user = 1
$user->name = "Jean Dupont"
$user->email = "jean@example.com"
```

---

### **Étape 2: Chercher le Barber de cet utilisateur**

```php
$barber = Barber::with('availabilities', 'user')
    ->where('id_user', $user->id)
    ->first();
```

**Qu'est-ce que ça fait?**
- Cherche dans la table `barbers` un enregistrement où `id_user = user_id`
- Charge les relations:
  - `availabilities` → Les horaires de travail du coiffeur
  - `user` → Les informations utilisateur

**Analogie:**
```
Table: barbers
┌──────────┬─────────┬───────────┐
│id_barber │ id_user │ id_salon  │
├──────────┼─────────┼───────────┤
│    1     │    1    │     1     │  ← Trouve ce barber
│    2     │    2    │     1     │
│    3     │    3    │     2     │
└──────────┴─────────┴───────────┘
```

**Les relations chargées:**
```
Barber {
  id_barber: 1,
  id_user: 1,
  availabilities: [
    { id_barber: 1, day_of_week: 1, start_time: "09:00", end_time: "18:00" },
    { id_barber: 1, day_of_week: 2, start_time: "09:00", end_time: "18:00" },
    ...
  ],
  user: {
    id_user: 1,
    name: "Jean Dupont",
    email: "jean@example.com"
  }
}
```

---

### **Étape 3: Vérifier si le barber existe**

```php
if (!$barber) {
    return response()->json([
        'success' => false,
        'message' => 'Barber not found',
        'error_code' => 'BARBER_NOT_FOUND',
    ], 404);
}
```

**Qu'est-ce que ça fait?**
- Si aucun barber n'est trouvé, retourne une erreur 404
- C'est le problème que vous aviez: **"Barber not found"**

**Pourquoi ça arrive?**
```
L'utilisateur n'a PAS de barber dans la base de données

Users table:          Barbers table:
┌────────────────┐   ┌──────────────────┐
│ id_user │ name │   │id_barber│id_user │
├────────────────┤   ├──────────────────┤
│   1     │ Jean │   │   1     │   1    │
│   2     │ Paul │   │   2     │   1    │
│   3     │ Marie│   │   3     │   2    │
└────────────────┘   └──────────────────┘
           ↓
      L'utilisateur 3 n'a pas de barber!
           ↓
        "Barber not found"
```

---

### **Étape 4: Créer le mapping des jours de la semaine**

```php
$daysOfWeek = [
    0 => 'Sunday',
    1 => 'Monday',
    2 => 'Tuesday',
    3 => 'Wednesday',
    4 => 'Thursday',
    5 => 'Friday',
    6 => 'Saturday',
];
```

**Qu'est-ce que ça fait?**
- Crée un tableau qui mappe les numéros de jour (0-6) avec leurs noms en anglais

**Exemple:**
```
0 → Sunday (Dimanche)
1 → Monday (Lundi)
2 → Tuesday (Mardi)
... etc
```

---

### **Étape 5: Boucler sur chaque jour et chercher les horaires**

```php
$workingHours = collect($daysOfWeek)->map(function ($dayName, $dayIndex) use ($barber) {
    $availability = $barber->availabilities->where('day_of_week', $dayIndex)->first();
    
    if ($availability) {
        // Jour actif avec horaires
        return [
            'day' => $dayName,
            'day_of_week' => $dayIndex,
            'start_time' => $availability->start_time->format('H:i'),
            'end_time' => $availability->end_time->format('H:i'),
            'is_active' => true,
        ];
    } else {
        // Jour fermé (pas d'horaires)
        return [
            'day' => $dayName,
            'day_of_week' => $dayIndex,
            'start_time' => null,
            'end_time' => null,
            'is_active' => false,
        ];
    }
})->values();
```

**Qu'est-ce que ça fait?**

1. `collect($daysOfWeek)->map()` - Pour chaque jour de la semaine
2. Cherche une disponibilité (`availability`) pour ce jour
3. Si elle existe:
   - Récupère les heures de début et fin
   - Les formate en HH:mm (ex: "09:00")
   - Marque le jour comme actif (`is_active: true`)
4. Si elle n'existe pas:
   - Met `start_time` et `end_time` à `null`
   - Marque le jour comme inactif (`is_active: false`)

**Exemple visuel:**

```
Jour 0 (Sunday):
  - availabilities ne contient pas day_of_week: 0
  - → Retour: { day: "Sunday", is_active: false, start_time: null, end_time: null }

Jour 1 (Monday):
  - availabilities contient { day_of_week: 1, start_time: "09:00", end_time: "18:00" }
  - → Retour: { day: "Monday", is_active: true, start_time: "09:00", end_time: "18:00" }

Jour 6 (Saturday):
  - availabilities contient { day_of_week: 6, start_time: "10:00", end_time: "18:00" }
  - → Retour: { day: "Saturday", is_active: true, start_time: "10:00", end_time: "18:00" }
```

---

### **Étape 6: Retourner la réponse JSON**

```php
return response()->json([
    'success' => true,
    'message' => 'Working hours retrieved successfully',
    'data' => [
        'barber_id' => $barber->id_barber,
        'barber_name' => $user->name,
        'working_hours' => $workingHours,
    ],
]);
```

**Réponse complète:**

```json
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
      {
        "day": "Monday",
        "day_of_week": 1,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Tuesday",
        "day_of_week": 2,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Wednesday",
        "day_of_week": 3,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Thursday",
        "day_of_week": 4,
        "start_time": "09:00",
        "end_time": "18:00",
        "is_active": true
      },
      {
        "day": "Friday",
        "day_of_week": 5,
        "start_time": "09:00",
        "end_time": "20:00",
        "is_active": true
      },
      {
        "day": "Saturday",
        "day_of_week": 6,
        "start_time": "10:00",
        "end_time": "18:00",
        "is_active": true
      }
    ]
  }
}
```

---

## 🗄️ Schéma base de données

### Table: `users`
```sql
┌─────────┬─────────────────┐
│ id_user │ name            │
├─────────┼─────────────────┤
│    1    │ Jean Dupont     │
│    2    │ Paul Martin     │
│    3    │ Marie Bernard   │
└─────────┴─────────────────┘
```

### Table: `barbers`
```sql
┌──────────┬─────────┬──────────────┐
│ id_barber│ id_user │ id_salon     │
├──────────┼─────────┼──────────────┤
│    1     │    1    │     1        │
│    2     │    2    │     1        │
│    3     │    1    │     2        │
└──────────┴─────────┴──────────────┘
```

### Table: `barber_availabilities`
```sql
┌────────────────────────┬─────────────┬─────────────┬───────────────┐
│ id_barber_availability │ id_barber   │ day_of_week │ start_time    │
├────────────────────────┼─────────────┼─────────────┼───────────────┤
│         1              │      1      │      1      │    09:00:00   │
│         2              │      1      │      2      │    09:00:00   │
│         3              │      1      │      5      │    09:00:00   │
│         4              │      1      │      6      │    10:00:00   │
│         5              │      2      │      1      │    08:00:00   │
│         6              │      2      │      2      │    08:00:00   │
└────────────────────────┴─────────────┴─────────────┴───────────────┘
```

---

## 📋 Flux d'exécution complet

```
1️⃣ CLIENT REQUEST
   GET /api/barber/me/working-hours
   Header: Authorization: Bearer eyJhbG...

2️⃣ LARAVEL ROUTING
   routes/api.php → Route trouvée
   
3️⃣ MIDDLEWARE SANCTUM
   Valide le token Bearer
   ✓ Authentification réussie
   
4️⃣ CONTROLLER - getWorkingHours()
   
   4a) $user = Auth::user();
       → Récupère: User { id_user: 1, name: "Jean Dupont" }
   
   4b) $barber = Barber::with('availabilities', 'user')
                ->where('id_user', 1)
                ->first();
       → Cherche dans barbers where id_user = 1
       → Retourne: Barber { id_barber: 1, availabilities: [...] }
   
   4c) if (!$barber) { /* Error */ }
       → Le barber existe ✓
   
   4d) $daysOfWeek = [0 => 'Sunday', 1 => 'Monday', ...]
       → Crée le mapping jours
   
   4e) collect($daysOfWeek)->map(function($dayName, $dayIndex) {
       Pour chaque jour:
         - Cherche availability pour ce jour
         - Si existe: retourne horaires
         - Sinon: retourne null et is_active: false
       })
       → Résultat: Array avec 7 éléments
   
   4f) return response()->json([...])
       → Crée la réponse JSON

5️⃣ JSON RESPONSE
   {
     "success": true,
     "data": {
       "barber_id": 1,
       "working_hours": [...]
     }
   }

6️⃣ CLIENT RECEIVE
   Le client reçoit la réponse JSON complète
```

---

## 🎯 Points clés à comprendre

### 1. **Authentification obligatoire**
```
❌ Sans Bearer token → Error 401 Unauthorized
✓ Avec Bearer token valide → Accès autorisé
```

### 2. **Relation avec le Barber**
```
User (id_user: 1)
    ↓ hasOne relation
Barber (id_barber: 1, id_user: 1)
    ↓ hasMany relation
BarberAvailability (day_of_week: 1, 2, 3, ...)
```

### 3. **Mapping des jours**
```
0 = Sunday (Dimanche)
1 = Monday (Lundi)
2 = Tuesday (Mardi)
... etc jusqu'à 6 = Saturday
```

### 4. **La boucle utilise `.map()`**
```
.map() = Pour CHAQUE jour, retour un objet
collect() = Collection Laravel pour faciliter les opérations
.first() = Récupère le PREMIER résultat
.where() = Filtre par condition
```

---

## 🧪 Exemple d'exécution réelle

### Request
```bash
GET /api/barber/me/working-hours
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
```

### Variables en mémoire

**Étape 1:**
```php
$user = User { id_user: 1, name: "Jean Dupont" }
```

**Étape 2:**
```php
$barber = Barber {
  id_barber: 1,
  id_user: 1,
  id_salon: 1,
  availabilities: [
    BarberAvailability { day_of_week: 1, start_time: "09:00", end_time: "18:00" },
    BarberAvailability { day_of_week: 2, start_time: "09:00", end_time: "18:00" },
    BarberAvailability { day_of_week: 5, start_time: "09:00", end_time: "20:00" },
    BarberAvailability { day_of_week: 6, start_time: "10:00", end_time: "18:00" },
  ]
}
```

**Étape 5 - Itération boucle:**
```php
// Itération 1: dayName='Sunday', dayIndex=0
$availability = null (pas trouvé)
→ Retour: { day: "Sunday", day_of_week: 0, start_time: null, end_time: null, is_active: false }

// Itération 2: dayName='Monday', dayIndex=1
$availability = BarberAvailability { day_of_week: 1, start_time: "09:00", end_time: "18:00" }
→ Retour: { day: "Monday", day_of_week: 1, start_time: "09:00", end_time: "18:00", is_active: true }

... etc pour les autres jours
```

### Response
```json
{
  "success": true,
  "message": "Working hours retrieved successfully",
  "data": {
    "barber_id": 1,
    "barber_name": "Jean Dupont",
    "working_hours": [
      { "day": "Sunday", "day_of_week": 0, "start_time": null, "end_time": null, "is_active": false },
      { "day": "Monday", "day_of_week": 1, "start_time": "09:00", "end_time": "18:00", "is_active": true },
      ...
    ]
  }
}
```

---

## ⚠️ Erreurs possibles

| Erreur | Cause | Solution |
|--------|-------|----------|
| 401 Unauthorized | Pas de token ou token invalide | Envoyer Bearer token valide |
| 404 Barber not found | Utilisateur n'a pas de barber | `php artisan barber:fix-not-found` |
| 500 Server Error | Exception non gérée | Vérifier les logs |

---

## 💡 Résumé simple

**La méthode fait:**
1. Vérifie que l'utilisateur est authentifié
2. Cherche son barber dans la DB
3. Pour chaque jour de la semaine:
   - Si le barber travaille ce jour: retourne les horaires
   - Sinon: retourne null et is_active: false
4. Retourne tout en JSON
