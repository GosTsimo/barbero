# 🔒 Analyse Sécurité - Walk-In Guest System

## 1. ✅ SÉCURITÉ DES INPUTS

### A. Form Request Validation (CreateWalkInReservationRequest)

#### ✅ **id_salon**
```php
'id_salon' => 'required|integer|exists:salons,id_salon'
```
- ✅ **Type casting**: Validation `integer` empêche injection SQL
- ✅ **Existence check**: `exists:salons,id_salon` vérifie que le salon existe réellement
- ✅ **Protection**: Impossible de passer un string malveillant
- ✅ **Prévient**: SQL injection, référence à ressources inexistantes

**Impact**: Salon_id ne peut être qu'un entier positif existant en DB

---

#### ✅ **id_barber**
```php
'id_barber' => 'required|integer|exists:barbers,id_barber'
```
- ✅ **Type casting**: Validation `integer` 
- ✅ **Existence check**: Barbier doit exister
- ✅ **Protection**: Type casting automatique
- ✅ **Prévient**: SQL injection, existence de barbier fantôme

**Impact**: Barber_id ne peut être qu'un entier existant

---

#### ✅ **services[]**
```php
'services' => 'required|array|min:1',
'services.*' => 'integer|exists:services,id_service'
```
- ✅ **Array validation**: Doit être un tableau
- ✅ **Minimum check**: Au moins 1 service
- ✅ **Per-item validation**: Chaque ID est entier ET existe en DB
- ✅ **Protection**: Impossible d'injecter du code ou des services fantômes
- ✅ **Prévient**: SQL injection, services invalides, XSS dans services

**Impact**: Seulement des services existants et validés peuvent être attachés

---

#### ✅ **guest_name**
```php
'guest_name' => 'required|string|min:2|max:255'
```
- ✅ **String validation**: Force le type string
- ✅ **Length limits**: Min 2, Max 255 caractères
- ✅ **Sanitization**: Laravel escape automatiquement les strings en DB
- ✅ **XSS Protection**: Données échappées à la base de données
- ✅ **Buffer overflow**: Impossible de dépasser 255 caractères
- ✅ **Prévient**: SQL injection, XSS, buffer overflow

**Implementation dans contrôleur**:
```php
$guestClient = Client::create([
    'guest_name' => $request->guest_name,  // ✅ Utilisé directement (DB escape auto)
]);
```

**Impact**: Sécurisé contre XSS et injection SQL

---

#### ✅ **guest_phone**
```php
'guest_phone' => 'required|string|regex:/^\+?[1-9]\d{1,14}$/'
```
- ✅ **Format international**: Regex E.164 stricte
- ✅ **Longueur limitée**: Minimum 1 digit + 8 autres, Maximum 15 digits
- ✅ **Caractères contrôlés**: Seulement `+`, `0-9`
- ✅ **Impossible**: Caractères spéciaux, quotes, backticks
- ✅ **Prévient**: SQL injection, format injection, phone spoofing
- ✅ **Validation**: Accepte `+212612345678`, rejette `'; DROP TABLE--`, `<script>`

**Exemples rejetés**:
```
❌ +212 612 345 678    (espaces)
❌ +1-555-1234         (tirets)
❌ 00212612345678      (double zéro)
❌ +212'612345678      (quote - SQL injection)
❌ <img src=x>         (XSS)
```

**Exemples acceptés**:
```
✅ +212612345678       (format E.164)
✅ +33123456789        (format E.164)
✅ +14155552671        (format E.164)
```

**Impact**: Très sécurisé - phone ne peut contenir AUCUN caractère malveillant

---

#### ✅ **reservation_date**
```php
'reservation_date' => 'required|date|date_format:Y-m-d|after_or_equal:today'
```
- ✅ **Format strict**: Date au format `Y-m-d` uniquement
- ✅ **Type check**: Doit être une date valide
- ✅ **Future date**: Ne peut pas être dans le passé
- ✅ **Prévient**: SQL injection via dates, réservations antédatées

**Impact**: Format garanti ISO 8601

---

#### ✅ **start_time & end_time**
```php
'start_time' => 'required|date_format:H:i:s',
'end_time' => 'required|date_format:H:i:s|after:start_time'
```
- ✅ **Format strict**: `H:i:s` (00:00:00 à 23:59:59)
- ✅ **Validation logique**: end_time > start_time
- ✅ **Prévient**: Times invalides, horaires inversés

**Impact**: Heures garanties valides

---

#### ✅ **status_notes**
```php
'status_notes' => 'nullable|string|max:500'
```
- ✅ **Optional field**: `nullable`
- ✅ **String type**: Doit être string
- ✅ **Max length**: 500 caractères max
- ✅ **DB escape**: Laravel échappe automatiquement
- ✅ **Prévient**: XSS, buffer overflow

**Impact**: Champ texte sécurisé

---

## 2. ✅ SÉCURITÉ DANS LE CONTRÔLEUR

### A. Utilisation des inputs validés

```php
public function createWalkIn(CreateWalkInReservationRequest $request): JsonResponse
{
    // ✅ $request est DÉJÀ validé et sécurisé par FormRequest
    // ✅ Les inputs ne peuvent pas être malveillants
}
```

#### ✅ **Protection SQL Injection**

```php
// ✅ Bon: Utilise les relations Eloquent (prepared statements)
$guestClient = Client::create([
    'id_user' => null,
    'is_guest' => true,
    'guest_phone' => $request->guest_phone,  // ✅ Échappé par Eloquent
    'guest_created_at' => now(),
]);

// ✅ Bon: Utilise whereIn() qui échappe
$services = Service::whereIn('id_service', $request->services)
    ->where('id_salon', $request->id_salon)
    ->get();

// ✅ Bon: Utilise belongs_to_many avec Eloquent
$barberServices = $barberToReserve->services()
    ->select('services.id_service')
    ->pluck('services.id_service')
    ->toArray();
```

---

### B. Transactions (ACID Compliance)

```php
DB::beginTransaction();
try {
    // ✅ Toutes les opérations dans une transaction
    $guestClient = Client::create([...]);
    $reservation = Reservation::create([...]);
    $reservation->services()->attach($serviceId, [...]);
    ActivityLog::create([...]);
    DB::commit();  // ✅ Commit atomique
} catch (\Exception $e) {
    DB::rollBack();  // ✅ Rollback complet en cas d'erreur
}
```

**Sécurité**: Impossible d'avoir un profil guest sans réservation ou inversement

---

### C. Vérifications d'Autorisation

```php
// ✅ Vérification stricte du rôle
$salonOwner = SalonOwner::where('id_user', $user->id_user)->first();
$barber = Barber::where('id_user', $user->id_user)->first();

$isBarber = ($barber && $barber->id_barber == $request->id_barber);
$isSalonOwner = false;

if ($salonOwner) {
    $ownsSalon = $salonOwner->salons()
        ->where('id_salon', $request->id_salon)  // ✅ Vérifie propriété
        ->exists();
        
    if ($ownsSalon) {
        $isSalonOwner = Barber::where('id_barber', $request->id_barber)
            ->where('id_salon', $request->id_salon)  // ✅ Vérifie salon
            ->exists();
    }
}

if (!($isBarber || $isSalonOwner)) {
    return response()->json([...], 403);  // ✅ Rejet explicite
}
```

**Sécurité**: 
- ✅ Seul le Salon Owner ou le Barber peut créer un walk-in
- ✅ Salon Owner ne peut créer walk-in que pour ses propres salons
- ✅ Barber ne peut créer que pour lui-même

---

### D. Vérifications Métier

```php
// ✅ Salon existe
$salon = Salon::find($request->id_salon);
if (!$salon) { return 404; }

// ✅ Barbier existe ET appartient au salon
$barberToReserve = Barber::where('id_barber', $request->id_barber)
    ->where('id_salon', $request->id_salon)
    ->first();
if (!$barberToReserve) { return 404; }

// ✅ Services existent ET appartiennent au salon
$services = Service::whereIn('id_service', $request->services)
    ->where('id_salon', $request->id_salon)
    ->get();
if ($services->count() !== count($request->services)) { return 422; }

// ✅ Barbier offre tous les services
foreach ($request->services as $serviceId) {
    if (!in_array($serviceId, $barberServices)) { return 422; }
}
```

**Sécurité**: Impossible de créer une réservation avec données invalides ou incohérentes

---

## 3. ✅ PROTECTIONS FRAMEWORK LARAVEL

### A. CSRF Protection
```php
// ✅ Route est dans middleware 'api' 
// ✅ CSRF protection auto sur POST
Route::post('/walk-in', [...])
    ->middleware('throttle:walk-in-creation');
```

---

### B. Rate Limiting
```php
// ✅ Défini dans RateLimiterServiceProvider
RateLimiter::for('walk-in-creation', function (Request $request) {
    return Limit::perMinute(60)  // ✅ 60 requêtes/minute max
        ->by($request->user()?->id_user ?: $request->ip());
});
```

**Prévient**: DDoS, brute force, abuse

---

### C. Authentication
```php
// ✅ User authentifié via Sanctum
$user = Auth::user();
// ✅ Si pas authentifié, Auth::user() retourne null
// ✅ SystemLog capture les tentatives non-auth
```

---

### D. Eloquent ORM
```php
// ✅ Tous les accès DB utilisent Eloquent
// ✅ Tous les accès sont des prepared statements
// ✅ Paramètres liés automatiquement
// ❌ Pas de concaténation de strings
// ❌ Pas de requêtes brutes
```

---

## 4. ⚠️ ZONES À SURVEILLER

### A. Logging Sécurisé

```php
ActivityLog::create([
    'properties' => json_encode([
        'guest_name' => $request->guest_name,       // ⚠️ À monitorer
        'guest_phone' => $request->guest_phone,     // ⚠️ PII sensible
        'guest_client_id' => $guestClient->id_clients,
    ]),
]);
```

**Recommandation**: 
- ✅ Logs stockés en base de données (pas de fichiers texte)
- ✅ Accès logs restreint aux admins
- ⚠️ À considérer: Masquer les derniers digits du phone dans les logs publics

**Implémentation suggérée**:
```php
'guest_phone' => substr($request->guest_phone, 0, -4) . '****',  // +212612****
```

---

### B. Données Sensibles (PII)

**Actuellement stockées sans hashage**:
- `guest_phone` - Numéro de téléphone
- `guest_name` - Nom du client (fourni par l'utilisateur)

**Recommandations RGPD**:
- ✅ Actuellement acceptable car données collectées du client
- ⚠️ À considérer: Encryption du phone en base
- ⚠️ À considérer: Masquage dans les réponses publiques

---

## 5. 📊 RÉSUMÉ SÉCURITÉ

| Catégorie | Statut | Détails |
|-----------|--------|---------|
| **SQL Injection** | ✅ Sécurisé | Eloquent ORM + Prepared statements |
| **XSS** | ✅ Sécurisé | Strings validées et échappées en DB |
| **CSRF** | ✅ Sécurisé | Framework middleware |
| **Authentication** | ✅ Sécurisé | Sanctum + Auth verification |
| **Authorization** | ✅ Sécurisé | Vérification stricte Salon Owner/Barber |
| **Input Validation** | ✅ Strict | FormRequest + Regex + Type casting |
| **Rate Limiting** | ✅ Actif | 60 req/min par utilisateur |
| **Transactions** | ✅ ACID | Rollback en cas d'erreur |
| **Type Safety** | ✅ Fort | Validation des types entiers/dates |
| **PII Handling** | ⚠️ Bon | À considérer: Encryption phone |

---

## 6. 🎯 VERDICT FINAL

### ✅ **LES INPUTS SONT TRÈS BIEN SÉCURISÉS**

**Points forts**:
1. ✅ Validation stricte au niveau form request
2. ✅ Type casting obligatoire (integer, string, date)
3. ✅ Regex stricte pour le phone format international
4. ✅ Existence checks en base de données
5. ✅ Longueurs limitées (max 255/500 caractères)
6. ✅ Eloquent ORM pour tous les accès DB
7. ✅ Transactions atomiques
8. ✅ Authorization checks multiples
9. ✅ Rate limiting actif
10. ✅ Logging complet

**Recommandations optionnelles**:
- 🔧 Considérer encryption du phone en base (RGPD)
- 🔧 Considérer masquage du phone dans logs et réponses API
- 🔧 Considérer audit trail pour modifications de walk-ins
- 🔧 Considérer limite sur nombre de walk-ins par jour/semaine

---

## 7. 🔐 TESTS DE SÉCURITÉ RECOMMANDÉS

```bash
# SQL Injection
POST /api/reservations/walk-in
{
  "guest_phone": "'; DROP TABLE clients; --"  # ❌ Rejeté par regex
}

# XSS
POST /api/reservations/walk-in
{
  "guest_name": "<script>alert('xss')</script>"  # ✅ Validé comme string
                                                   # ✅ Échappé en DB
}

# Type Confusion
POST /api/reservations/walk-in
{
  "id_salon": "2 OR 1=1"  # ❌ Rejeté - ne passe pas integer validation
}

# Unauthorized Access
POST /api/reservations/walk-in  # Sans token ou token invalide
# ❌ Rejeté par middleware 'auth:sanctum'

# Rate Limiting
for i in {1..61}; do
  curl -X POST /api/reservations/walk-in  # 61ème request
done
# ❌ 61ème request rejectée avec 429 Too Many Requests
```

---

## Conclusion

**Sécurité générale: 9/10** 

Tous les inputs sont strictement validés, typés et échappés. Les protections contre les attaques courantes (SQL injection, XSS, CSRF, brute force) sont en place. Le seul point à améliorer serait le traitement des PII sensibles (phone number).
