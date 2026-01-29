# 🚶 Walk-In Guest (Client Invité) - Spécification Complète

## 📋 Vue d'ensemble

Permet aux salons de créer des réservations **walk-in** pour les clients qui se présentent physiquement sans compte Coifly, avec **profil invité temporaire**, sans friction.

---

## 🔄 Processus Complet

```
CLIENT ARRIVE EN SALON
          ↓
  SALON SÉLECTIONNE: barbier + services (tableau de bord)
          ↓
  SYSTÈME CRÉE: profil invité temporaire (id_user=NULL, is_guest=true)
          ↓
  SYSTÈME ENREGISTRE: réservation avec is_walk_in=true, source='walk_in'
          ↓
  CRÉNEAU: bloqué immédiatement
          ↓
  SERVICE EFFECTUÉ: paiement, revenus, stats mises à jour
          ↓
  (OPTIONNEL) CLIENT CRÉE COMPTE
          ↓
  FUSION INTELLIGENTE: historique fusionné, fidélité conservée
```

---

## 🔐 Contrôle d'Accès

**Seuls autorisés à créer un walk-in:**
- ✅ Le coiffeur concerné (barbier lui-même)
- ✅ Le salon owner (propriétaire du salon)

**Restrictions:**
- ❌ Les clients ne peuvent pas créer un walk-in
- ❌ Les barbiers d'autres salons ne peuvent pas créer
- ❌ Les rôles non-authentifiés ne peuvent pas créer

---

## 📊 Modèle de Données

### 1. Modification Table `clients`

**Avant (actuellement):**
```sql
`id_user` bigint unsigned NOT NULL -- Contrainte UNIQUE
```

**Après (requis):**
```sql
`id_user` bigint unsigned NULL DEFAULT NULL
`is_guest` tinyint(1) NOT NULL DEFAULT 0
`guest_phone` varchar(20) DEFAULT NULL  -- Pour les walk-ins
`guest_created_at` timestamp NULL
```

**Migration SQL:**
```sql
ALTER TABLE clients 
  MODIFY COLUMN id_user bigint unsigned NULL DEFAULT NULL,
  DROP UNIQUE KEY `id_user_UNIQUE`,
  ADD COLUMN is_guest tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN guest_phone varchar(20) DEFAULT NULL,
  ADD COLUMN guest_created_at timestamp NULL,
  ADD INDEX idx_is_guest (is_guest),
  ADD INDEX idx_guest_phone (guest_phone);
```

---

## 📱 APIs Requises

### API 1️⃣ - Créer un Walk-In Guest

**Endpoint:** `POST /api/reservations/walk-in`

**Authentication:** Required (auth:sanctum)

**Autorisation:** Salon Owner ou Barber du salon

**Corps de Requête:**
```json
{
  "id_salon": 5,
  "id_barber": 12,
  "services": [10, 11],
  "guest_name": "Ahmed Hassan",
  "guest_phone": "+212612345678",
  "reservation_date": "2026-01-29",
  "start_time": "14:00:00",
  "end_time": "15:30:00",
  "status_notes": "Client walk-in insistant"
}
```

| Champ | Type | Requis | Description |
|-------|------|--------|-------------|
| `id_salon` | int | ✓ | ID du salon |
| `id_barber` | int | ✓ | ID du barbier |
| `services` | array | ✓ | IDs de services |
| `guest_name` | string | ✓ | Nom du client (min:2, max:255) |
| `guest_phone` | string | ✓ | Téléphone (format e164) |
| `reservation_date` | date | ✓ | Date (Y-m-d) |
| `start_time` | time | ✓ | Heure début (H:i:s) |
| `end_time` | time | ✓ | Heure fin (H:i:s) |
| `status_notes` | string | - | Notes (max:500) |

**Réponse Succès (201 Created):**
```json
{
  "success": true,
  "message": "Réservation walk-in créée avec succès",
  "data": {
    "guest_profile": {
      "id_clients": 105,
      "id_user": null,
      "is_guest": true,
      "name": "Ahmed Hassan",
      "phone": "+212612345678",
      "guest_created_at": "2026-01-29T14:00:00Z"
    },
    "reservation": {
      "id_reservation": 250,
      "id_client": 105,
      "id_salon": 5,
      "reservation_date": "2026-01-29",
      "start_time": "14:00:00",
      "end_time": "15:30:00",
      "total_price": 65.00,
      "status": "CONFIRMED",
      "is_walk_in": true,
      "source": "walk_in",
      "services": [
        {"id_service": 10, "name": "Coupe Classique", "price": 45.00},
        {"id_service": 11, "name": "Barbe", "price": 20.00}
      ]
    }
  }
}
```

**Erreurs possibles:**

| Code | Raison | HTTP |
|------|--------|------|
| `UNAUTHORIZED` | Pas salon owner ni barbier du salon | 403 |
| `SALON_NOT_FOUND` | Salon inexistant | 404 |
| `BARBER_NOT_FOUND` | Barbier inexistant | 404 |
| `BARBER_NOT_IN_SALON` | Barbier n'appartient pas au salon | 422 |
| `TIME_SLOT_CONFLICT` | Créneau déjà occupé | 422 |
| `VALIDATION_ERROR` | Données invalides | 422 |

**Exemple cURL:**
```bash
curl -X POST http://localhost:8000/api/reservations/walk-in \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "id_salon": 5,
    "id_barber": 12,
    "services": [10, 11],
    "guest_name": "Ahmed Hassan",
    "guest_phone": "+212612345678",
    "reservation_date": "2026-01-29",
    "start_time": "14:00:00",
    "end_time": "15:30:00"
  }'
```

---

### API 2️⃣ - Fusionner Compte Guest avec User

**Endpoint:** `POST /api/auth/merge-guest-account`

**Authentication:** Required (auth:sanctum)

**Description:** Un client qui crée un compte peut fusionner son historique walk-in

**Corps de Requête:**
```json
{
  "guest_phone": "+212612345678"
}
```

**Réponse Succès (200):**
```json
{
  "success": true,
  "message": "Historique fusionné avec succès",
  "data": {
    "user": {
      "id_user": 1,
      "name": "Ahmed Hassan",
      "email": "ahmed@example.com",
      "primary_role": "client",
      "active_roles": "[\"client\"]"
    },
    "merged_data": {
      "reservations_count": 3,
      "total_spent": 195.50,
      "visits": 3,
      "guest_profile_id": 105
    }
  }
}
```

---

## 🔄 Flux de Fusion de Compte

```
CLIENT CRÉE COMPTE (Registration)
       ↓
  SYSTÈME VÉRIFIE: guest_phone = phone_number du nouvel utilisateur?
       ↓
   MATCH TROUVÉ: fusionner les données
       ↓
   ACTIONS:
   1. Lier le profil client guest à id_user
   2. Mettre is_guest = false
   3. Copier fidélité/points
   4. Préserver réservations + historique
   5. Logger l'action (ActivityLog)
       ↓
   FIN: Client a accès à son historique complet
```

---

## 📋 Modifications de Code Requises

### 1. Model `Client`

```php
class Client extends Model
{
    protected $fillable = [
        'id_user',
        'hair_type',
        'beard_type',
        'preferences',
        'date_of_birth',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'total_spent',
        'is_vip',
        'number_of_visits',
        'last_visit_date',
        'referral_code',
        'referrals_count',
        'is_guest',         // ✅ NOUVEAU
        'guest_phone',      // ✅ NOUVEAU
        'guest_created_at'  // ✅ NOUVEAU
    ];

    protected $casts = [
        // ... existing
        'is_guest' => 'bool',
    ];

    // Scope pour les guests seulement
    public function scopeGuests($query)
    {
        return $query->where('is_guest', true);
    }

    // Scope pour les clients enregistrés
    public function scopeRegistered($query)
    {
        return $query->where('is_guest', false);
    }
}
```

### 2. Request `CreateWalkInReservationRequest`

```php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateWalkInReservationRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Vérifié dans le controller
    }

    public function rules()
    {
        return [
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'id_barber' => 'required|integer|exists:barbers,id_barber',
            'services' => 'required|array|min:1',
            'services.*' => 'integer|exists:services,id_service',
            'guest_name' => 'required|string|min:2|max:255',
            'guest_phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/',
            'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'status_notes' => 'nullable|string|max:500'
        ];
    }
}
```

### 3. Controller `ReservationController`

**Ajouter la méthode:**

```php
/**
 * Create walk-in reservation (guest)
 * POST /api/reservations/walk-in
 */
public function createWalkIn(CreateWalkInReservationRequest $request): JsonResponse
{
    try {
        DB::beginTransaction();
        
        $user = Auth::user();
        $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();
        $barber = Barber::where('id_user', $user->id_user)->first();
        
        // Vérifier autorisation: salon owner OU barbier concerné
        if ($request->id_barber == $barber?->id_barber) {
            // Barbier crée pour lui-même - OK
        } elseif ($salonOwner) {
            // Salon owner crée - vérifier que le barbier est dans son salon
            $barberInSalon = $salonOwner->salons()
                ->where('id_salon', $request->id_salon)
                ->first()
                ?->barbers()
                ->where('id_barber', $request->id_barber)
                ->exists();
            
            if (!$barberInSalon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'appartient pas à ce salon',
                    'error_code' => 'BARBER_NOT_IN_SALON'
                ], 422);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'êtes pas autorisé à créer un walk-in',
                'error_code' => 'UNAUTHORIZED'
            ], 403);
        }

        // Créer le profil guest
        $guestClient = Client::create([
            'id_user' => null,  // ✅ Pas de user
            'is_guest' => true,
            'guest_phone' => $request->guest_phone,
            'guest_created_at' => now(),
            'referral_code' => $this->generateReferralCode(),
        ]);

        // Créer la réservation
        $totalPrice = Service::whereIn('id_service', $request->services)->sum('price');

        $reservation = Reservation::create([
            'id_client' => $guestClient->id_clients,
            'id_salon' => $request->id_salon,
            'reservation_date' => $request->reservation_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => $totalPrice,
            'status' => 'CONFIRMED',  // Walk-ins sont confirmés immédiatement
            'is_walk_in' => true,
            'source' => 'walk_in',
            'status_notes' => $request->status_notes ?? null,
        ]);

        // Attacher les services
        $reservation->services()->attach($request->services, [
            'id_barber' => $request->id_barber,
            'duration_minutes' => 30  // Default
        ]);

        // Logger l'action
        ActivityLog::create([
            'log_name' => 'reservation',
            'action' => 'walk_in_created',
            'description' => "Réservation walk-in créée: {$request->guest_name}",
            'causer_type' => 'App\Models\User',
            'causer_id' => $user->id_user,
            'subject_type' => 'App\Models\Reservation',
            'subject_id' => $reservation->id_reservation,
            'properties' => json_encode(['guest_phone' => $request->guest_phone]),
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Réservation walk-in créée avec succès',
            'data' => [
                'guest_profile' => [
                    'id_clients' => $guestClient->id_clients,
                    'id_user' => $guestClient->id_user,
                    'is_guest' => $guestClient->is_guest,
                    'name' => $request->guest_name,
                    'phone' => $guestClient->guest_phone,
                    'guest_created_at' => $guestClient->guest_created_at
                ],
                'reservation' => $this->formatReservation($reservation)
            ]
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        
        SystemLog::create([
            'action_type' => 'walk_in_creation_error',
            'table_name' => 'reservations',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'error_message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la création du walk-in',
            'error_code' => 'WALK_IN_ERROR',
            'error' => $e->getMessage(),
        ], 500);
    }
}

/**
 * Merge guest account with registered user
 * POST /api/auth/merge-guest-account
 */
public function mergeGuestAccount(Request $request): JsonResponse
{
    try {
        DB::beginTransaction();
        
        $user = Auth::user();
        
        $request->validate([
            'guest_phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/'
        ]);

        // Chercher le profil guest
        $guestClient = Client::where('guest_phone', $request->guest_phone)
            ->where('is_guest', true)
            ->firstOrFail();

        // Vérifier que le numéro correspond à l'utilisateur
        if ($user->phone_number !== $request->guest_phone) {
            return response()->json([
                'success' => false,
                'message' => 'Le numéro de téléphone ne correspond pas',
                'error_code' => 'PHONE_MISMATCH'
            ], 422);
        }

        // Fusionner les données
        $reservations = Reservation::where('id_client', $guestClient->id_clients)->get();
        $totalSpent = $reservations->sum('total_price');
        $visitCount = $reservations->count();

        // Mettre à jour le profil guest
        $guestClient->update([
            'id_user' => $user->id_user,
            'is_guest' => false,
            'guest_created_at' => null,
            'total_spent' => $totalSpent,
            'number_of_visits' => $visitCount,
            'last_visit_date' => $reservations->max('reservation_date')
        ]);

        // Logger l'action
        ActivityLog::create([
            'log_name' => 'auth',
            'action' => 'guest_account_merged',
            'description' => "Compte invité fusionné avec compte utilisateur",
            'causer_type' => 'App\Models\User',
            'causer_id' => $user->id_user,
            'properties' => json_encode(['guest_client_id' => $guestClient->id_clients]),
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Historique fusionné avec succès',
            'data' => [
                'user' => [
                    'id_user' => $user->id_user,
                    'name' => $user->name,
                    'email' => $user->email,
                    'primary_role' => $user->primary_role,
                    'active_roles' => json_decode($user->active_roles)
                ],
                'merged_data' => [
                    'reservations_count' => $visitCount,
                    'total_spent' => $totalSpent,
                    'visits' => $visitCount,
                    'guest_profile_id' => $guestClient->id_clients
                ]
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la fusion du compte',
            'error_code' => 'MERGE_ERROR',
            'error' => $e->getMessage(),
        ], 500);
    }
}
```

### 4. Routes

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    // ... existing routes
    
    Route::post('/reservations/walk-in', [ReservationController::class, 'createWalkIn'])
        ->name('reservation.walk-in')
        ->middleware('throttle:walk-in-creation');
    
    Route::post('/auth/merge-guest-account', [AuthController::class, 'mergeGuestAccount'])
        ->name('auth.merge-guest-account')
        ->middleware('throttle:merge-guest');
});
```

---

## ✅ Checklist d'Implémentation

- [ ] Migration: Modifier table `clients` (id_user nullable, ajouter is_guest, guest_phone, guest_created_at)
- [ ] Model Client: Ajouter fillable, casts, scopes
- [ ] Request: Créer `CreateWalkInReservationRequest`
- [ ] Controller: Implémenter `createWalkIn()` et `mergeGuestAccount()`
- [ ] Routes: Ajouter endpoints walk-in et merge
- [ ] Tests: Walk-in creation, authorization, merge
- [ ] Documentation: API documentation
- [ ] Seeder: Ajouter données de test walk-in

---

## 🧪 Exemples de Cas d'Usage

### Cas 1: Barbier crée walk-in dans son salon
```
User: Barbier de salon 5
Token: valid sanctum token
POST /api/reservations/walk-in
├─ id_salon: 5
├─ id_barber: 12 (lui-même)
├─ guest_name: "Ahmed Hassan"
└─ guest_phone: "+212612345678"
→ ✅ CRÉÉ
```

### Cas 2: Salon owner crée walk-in
```
User: Propriétaire de salon 5
Token: valid sanctum token
POST /api/reservations/walk-in
├─ id_salon: 5
├─ id_barber: 12 (son barbier)
├─ guest_name: "Fatima Ahmed"
└─ guest_phone: "+212698765432"
→ ✅ CRÉÉ
```

### Cas 3: Client merge son historique
```
User: Ahmed Hassan (nouvellement enregistré)
Phone: +212612345678 (existant en guest_phone)
POST /api/auth/merge-guest-account
└─ guest_phone: "+212612345678"
→ ✅ FUSIONNÉ - historique accessible
```

---

## 📊 Avantages du Modèle

✅ **Zéro friction:** Pas de création de compte en salon  
✅ **Traçabilité:** Historique complet conservé  
✅ **Intégration:** Réservation, paiement, stats existants  
✅ **Flexibilité:** Conversion client future  
✅ **Sécurité:** Contrôle d'accès strict  
✅ **Pas de dette technique:** Fusion intelligente, pas de données perdues

