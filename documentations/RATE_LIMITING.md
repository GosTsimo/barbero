# Rate Limiting - Documentation Complète

## 📊 Aperçu du Système de Rate Limiting

Le système de rate limiting de Barbero protège les endpoints contre les abus et les attaques par force brute. Chaque endpoint a des limites spécifiques adaptées à son cas d'usage.

---

## 🔒 Limiters Configurés

### 1. **Login Rate Limiting**
**Endpoint:** `POST /api/auth/login`  
**Limite:** 5 tentatives par 15 minutes  
**Identifiant:** Email ou adresse IP  

**Cas d'usage:** Prévention des attaques par force brute sur les identifiants.

```bash
# Après 5 tentatives échouées en 15 minutes:
{
  "success": false,
  "message": "Trop de tentatives de connexion. Veuillez réessayer après 15 minutes.",
  "error_code": "RATE_LIMIT_EXCEEDED",
  "retry_after": 900  // secondes
}
```

**Headers de réponse:**
```
HTTP/1.1 429 Too Many Requests
Retry-After: 900
X-RateLimit-Limit: 5
X-RateLimit-Remaining: 0
X-RateLimit-Reset: 1704110400
```

---

### 2. **Registration Rate Limiting**
**Endpoint:** `POST /api/auth/register`  
**Limite:** 3 comptes par 30 minutes  
**Identifiant:** Adresse IP  

**Cas d'usage:** Prévention de la création massive de comptes spammeurs.

```bash
# Après 3 enregistrements en 30 minutes:
{
  "success": false,
  "message": "Trop d'enregistrements depuis cette adresse IP. Veuillez réessayer plus tard.",
  "error_code": "REGISTRATION_RATE_LIMITED",
  "retry_after": 1800  // 30 minutes
}
```

---

### 3. **Password Reset Request Rate Limiting**
**Endpoints:** 
- `POST /api/auth/password/reset`
- `POST /api/auth/password/confirm-reset`

**Limite:** 3 demandes par 30 minutes  
**Identifiant:** Email ou adresse IP  

**Cas d'usage:** Prévention des abus du système de récupération de mot de passe.

```bash
# Après 3 demandes en 30 minutes:
{
  "success": false,
  "message": "Trop de demandes de réinitialisation. Veuillez réessayer après 30 minutes.",
  "error_code": "PASSWORD_RESET_RATE_LIMITED",
  "retry_after": 1800
}
```

---

### 4. **Password Reset Code Verification Rate Limiting**
**Endpoint:** `POST /api/auth/password/verify-code`  
**Limite:** 5 tentatives par 15 minutes  
**Identifiant:** Email ou adresse IP  

**Cas d'usage:** Prévention des attaques par force brute sur les codes OTP.

```bash
# Après 5 tentatives en 15 minutes:
{
  "success": false,
  "message": "Trop de tentatives de vérification. Veuillez réessayer après 15 minutes.",
  "error_code": "PASSWORD_RESET_VERIFY_RATE_LIMITED",
  "retry_after": 900
}
```

---

### 5. **Add Role Rate Limiting**
**Endpoints:**
- `POST /api/auth/add-barber-role`
- `POST /api/auth/add-salon-owner-role`

**Limite:** 5 tentatives par heure  
**Identifiant:** Utilisateur connecté ou adresse IP  
**Authentification:** Requise (Sanctum)

**Cas d'usage:** Prévention de la manipulation fréquente des rôles.

```bash
# Après 5 tentatives en 1 heure:
{
  "success": false,
  "message": "Limite de requêtes dépassée. Veuillez réessayer plus tard.",
  "error_code": "ROLE_ADDITION_RATE_LIMITED",
  "retry_after": 3600
}
```

---

### 6. **Protected Endpoints Rate Limiting** (Global)
**Endpoints:** Tous les endpoints protégés (auth:sanctum)  
**Limite:** 100 requêtes par minute  
**Identifiant:** ID utilisateur ou adresse IP  

**Cas d'usage:** Limitation globale pour éviter les surcharges de serveur.

```bash
{
  "success": false,
  "message": "Trop de requêtes. Veuillez ralentir.",
  "error_code": "GLOBAL_RATE_LIMIT_EXCEEDED",
  "retry_after": 60
}
```

---

## 📋 Tableau Résumé

| Endpoint | Limite | Fenêtre | Identifiant | Code d'Erreur |
|----------|--------|---------|-------------|---------------|
| Login | 5 | 15 min | Email/IP | RATE_LIMIT_EXCEEDED |
| Register | 3 | 30 min | IP | REGISTRATION_RATE_LIMITED |
| Password Reset | 3 | 30 min | Email/IP | PASSWORD_RESET_RATE_LIMITED |
| Verify Code | 5 | 15 min | Email/IP | PASSWORD_RESET_VERIFY_RATE_LIMITED |
| Add Role | 5 | 60 min | User/IP | ROLE_ADDITION_RATE_LIMITED |
| Protected | 100 | 1 min | User/IP | GLOBAL_RATE_LIMIT_EXCEEDED |

---

## 🔧 Configuration

### Fichiers Clés

**1. `app/Providers/RateLimiterServiceProvider.php`**
- Définit tous les limiters personnalisés
- Configure les messages d'erreur
- Gère les stratégies d'identification

**2. `app/Http/Middleware/RateLimitMiddleware.php`**
- Middleware personnalisé pour le rate limiting
- Génère les headers de réponse
- Calcule le délai d'attente

**3. `bootstrap/providers.php`**
- Enregistre le RateLimiterServiceProvider

**4. `bootstrap/app.php`**
- Enregistre l'alias du middleware

**5. `routes/api.php`**
- Applique le rate limiting aux routes

---

## 🧪 Tester le Rate Limiting

### Avec Postman

```bash
# 1. Première tentative (200 OK)
POST /api/auth/login
{
  "email": "test@example.com",
  "password": "password123"
}
# Response: 200 OK

# 2. Tentatifs répétés rapides
# Après 5 tentatives en 15 minutes:
POST /api/auth/login
# Response: 429 Too Many Requests
```

### Avec cURL

```bash
# Test login rate limiting (5 tentatives par 15 min)
for i in {1..6}; do
  echo "Tentative $i:"
  curl -X POST http://localhost:8000/api/auth/login \
    -H "Content-Type: application/json" \
    -d '{"email":"test@example.com","password":"invalid"}'
  sleep 1
done
```

### Avec Artisan

```bash
# Voir le status du cache (où sont stockées les limites)
php artisan tinker

# Vérifier les clés de rate limit
$keys = Cache::getStore()->connection()->keys('*throttle*');
dd($keys);

# Vider le cache de rate limiting
Cache::forget('throttle:login');
Cache::forget('throttle:register');
Cache::forget('throttle:password-reset-request');
Cache::forget('throttle:password-reset-verify');
Cache::forget('throttle:add-role');
Cache::forget('throttle:protected');

# Vérifier les tentatives restantes
$attempts = Cache::get('throttle:login:' . md5('email@test.com'));
dd($attempts);
```

---

## 🔑 Stratégies d'Identification

### Par Email (Endpoints Publics)
```php
// Pour login et password reset
->by($request->email ?: $request->ip())
```
- Préfère l'email si disponible
- Revient à l'IP si pas d'email

### Par Utilisateur (Endpoints Protégés)
```php
// Pour les endpoints auth:sanctum
->by($request->user()?->id ?: $request->ip())
```
- Utilise l'ID de l'utilisateur authentifié
- Revient à l'IP sinon

### Par IP (Enregistrement)
```php
// Pour register uniquement
->by($request->ip())
```
- Limite basée sur l'adresse IP du client

---

## 📊 Monitoring et Logs

### Via Artisan Tinker

```bash
php artisan tinker

# Voir toutes les clés throttle
$keys = Cache::getStore()->connection()->keys('*throttle*');
foreach($keys as $key) {
    echo $key . " => " . Cache::get($key) . "\n";
}

# Vérifier une limite spécifique
Cache::get('throttle:login:' . md5('user@example.com'));

# Réinitialiser une limite
Cache::forget('throttle:login:' . md5('user@example.com'));
```

### Via Logs

Les tentatives de rate limiting sont enregistrées dans les logs Laravel:

```bash
# Voir les logs d'erreur
tail -f storage/logs/laravel.log | grep "rate\|throttle\|429"
```

### Via Metrics

Pour un monitoring en production, intégrez avec:
- **New Relic:** Track HTTP 429 responses
- **DataDog:** Monitor throttle events
- **Sentry:** Log rate limit errors

---

## 🛡️ Cas d'Utilisation Spécifiques

### Attaque par Force Brute sur Login

**Attaque:** 10 tentatives rapides avec différents emails

**Prévention:**
- Limite: 5 tentatives par 15 minutes par email
- Impact: Après 5 tentatives, l'utilisateur doit attendre 15 minutes
- Log: Enregistrement des tentatives échouées

```bash
# Simulation d'attaque
for i in {1..10}; do
  curl -X POST http://localhost:8000/api/auth/login \
    -H "Content-Type: application/json" \
    -d "{\"email\":\"attacker$i@evil.com\",\"password\":\"guess\"}" &
done
wait

# Résultat: À la 6e tentative: 429 Too Many Requests
```

### Spam de Création de Comptes

**Attaque:** 50 enregistrements rapides depuis une même IP

**Prévention:**
- Limite: 3 comptes par 30 minutes par IP
- Impact: IP bloquée après 3 tentatives
- Log: IP suspecte peut être ajoutée à la liste noire

```bash
# 3 enregistrements par IP max
POST /api/auth/register   # OK
POST /api/auth/register   # OK
POST /api/auth/register   # OK
POST /api/auth/register   # 429 Too Many Requests (30 min)
```

### Fuzzing de Codes OTP

**Attaque:** 100 tentatives de codes OTP

**Prévention:**
- Limite: 5 tentatives par 15 minutes par email
- Impact: Après 5 tentatives, attendre 15 minutes
- Log: Tentatives enregistrées dans system_logs

```bash
# Enregistrement dans system_logs:
password_reset_code_verification_failed × 5
password_reset_max_attempts_reached × 1
```

---

## ⚙️ Configuration Personnalisée

### Modifier une Limite

**Fichier:** `app/Providers/RateLimiterServiceProvider.php`

```php
// Changer limite de login à 10 tentatives par 30 minutes
RateLimiter::for('login', function (Request $request) {
    return Limit::perMinutes(30, 10)  // ← Modifié
        ->by($request->email ?: $request->ip());
});
```

### Ajouter un Nouveau Limiter

```php
// Ajouter un limiter pour un nouvel endpoint
RateLimiter::for('custom-endpoint', function (Request $request) {
    return Limit::perMinutes(60, 20)
        ->by($request->user()?->id ?: $request->ip())
        ->response(function (Request $request, array $headers) {
            return response()->json([
                'success' => false,
                'message' => 'Limite personnalisée dépassée',
                'error_code' => 'CUSTOM_RATE_LIMITED',
                'retry_after' => $headers['Retry-After'] ?? 60,
            ], 429, $headers);
        });
});
```

### Appliquer à une Route

```php
Route::post('/custom', [CustomController::class, 'action'])
    ->middleware('throttle:custom-endpoint');
```

---

## 🚨 Gestion des Erreurs

### Response Format (429 Too Many Requests)

```json
{
  "success": false,
  "message": "Trop de requêtes. Veuillez ralentir.",
  "error_code": "RATE_LIMIT_EXCEEDED",
  "retry_after": 60
}
```

### Headers HTTP

```
HTTP/1.1 429 Too Many Requests
Retry-After: 60
X-RateLimit-Limit: 100
X-RateLimit-Remaining: 0
X-RateLimit-Reset: 1704110400
```

### Client Implementation (Frontend)

```javascript
// Gestion du rate limiting côté client
fetch('/api/auth/login', {
  method: 'POST',
  body: JSON.stringify(credentials)
})
.then(response => {
  if (response.status === 429) {
    const retryAfter = response.headers.get('Retry-After');
    const data = response.json();
    showError(`${data.message} (${retryAfter}s)`);
    return null;
  }
  return response.json();
})
.catch(error => console.error(error));
```

---

## 📈 Statistiques de Limite

### Clés de Cache

Format: `throttle:{limiter}:{identifier}`

Exemples:
- `throttle:login:user@example.com`
- `throttle:register:192.168.1.1`
- `throttle:password-reset-request:user@example.com`
- `throttle:add-role:12` (user ID)
- `throttle:protected:12` (user ID)

### Valeurs de Cache

Valeur = nombre d'tentatives utilisées dans la fenêtre actuelle

```
throttle:login:user@example.com => 5  // Max atteint
throttle:register:192.168.1.1 => 3    // Max atteint
throttle:protected:12 => 45            // 55 requêtes restantes
```

---

## 🔐 Bonnes Pratiques

✅ **À FAIRE:**
- Toujours appliquer le rate limiting aux endpoints sensibles
- Utiliser des identifiants uniques (email, user ID)
- Enregistrer les violations dans les logs
- Informer l'utilisateur du délai d'attente
- Tester avec outils (ab, wrk, JMeter)

❌ **À ÉVITER:**
- Limites trop restrictives (frustration utilisateur)
- Limites trop permissives (inefficace)
- Ne pas gérer les erreurs 429
- Ignorer les patterns d'abus
- Hardcoder les limites dans les controllers

---

## 📞 Support et Débogage

### Vérifier la Configuration

```bash
php artisan tinker
>>> Cache::getStore()->connection()->keys('*throttle*')
>>> Cache::get('throttle:login:' . md5('email@test.com'))
```

### Réinitialiser les Limites

```bash
php artisan cache:clear
# ou pour un type spécifique:
php artisan tinker
>>> Cache::forget('throttle:login');
>>> Cache::flush();  // Tout réinitialiser
```

### Vérifier les Logs

```bash
tail -f storage/logs/laravel.log
grep "429\|throttle" storage/logs/laravel.log
```

---

## 📚 Références

- [Laravel Rate Limiting](https://laravel.com/docs/11.x/routing#rate-limiting)
- [Sanctum Documentation](https://laravel.com/docs/11.x/sanctum)
- [Cache Driver](https://laravel.com/docs/11.x/cache)
- [OWASP: Brute Force Attack](https://owasp.org/www-community/attacks/Brute_force_attack)

---

**Dernière mise à jour:** 1er janvier 2026  
**Version:** 2.0.0  
**Status:** ✅ Production Ready
