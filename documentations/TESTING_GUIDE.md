# 🧪 Structure de Test - Barbero Backend

## 📁 Organisation

```
tests/
├── Feature/          # Tests d'intégration (API, workflows complets)
├── Unit/             # Tests unitaires (classes isolées)
└── TestCase.php      # Classe de base pour tous les tests
```

---

## 🚀 Lancer les Tests

### Tous les tests
```bash
php artisan test
# ou
./vendor/bin/phpunit
```

### Tests spécifiques
```bash
# Tous les tests Feature
php artisan test tests/Feature

# Tous les tests Unit
php artisan test tests/Unit

# Un fichier spécifique
php artisan test tests/Feature/Auth/RegisterTest.php

# Un test spécifique
php artisan test --filter=RegisterTest::test_user_can_register
```

### Avec Coverage
```bash
php artisan test --coverage
php artisan test --coverage --min=80
```

---

## ✍️ Écrire un Test Feature

### Exemple: Test du Login

```bash
# Créer le test
php artisan make:test Feature/Auth/LoginTest
```

**Fichier: `tests/Feature/Auth/LoginTest.php`**
```php
<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['token', 'user']);
    }

    /** @test */
    public function user_cannot_login_with_invalid_password()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrong',
        ]);

        $response->assertStatus(401);
    }
}
```

---

## ✍️ Écrire un Test Unit

### Exemple: Test du Service

```bash
# Créer le test
php artisan make:test Unit/Services/PasswordResetServiceTest --unit
```

**Fichier: `tests/Unit/Services/PasswordResetServiceTest.php`**
```php
<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\PasswordResetService;
use Tests\TestCase;

class PasswordResetServiceTest extends TestCase
{
    private PasswordResetService $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->service = app(PasswordResetService::class);
    }

    /** @test */
    public function service_generates_token()
    {
        $user = User::factory()->create();
        
        $result = $this->service->sendPasswordResetLink(
            $user->email,
            '127.0.0.1',
            'Mozilla/5.0'
        );

        $this->assertArrayHasKey('message', $result);
        $this->assertArrayHasKey('expires_in', $result);
    }

    /** @test */
    public function service_validates_token()
    {
        $user = User::factory()->create();
        
        $reset = $this->service->sendPasswordResetLink($user->email);
        
        // Récupérer le code OTP depuis la base de données
        $token = \App\Models\PasswordResetToken::latest()->first();
        
        $result = $this->service->verifyResetCode($user->email, $token->otp_code);
        
        $this->assertTrue($result['verified']);
    }
}
```

---

## 📝 Commandes de Création

```bash
# Créer un test Feature
php artisan make:test Feature/YourTestName

# Créer un test Unit
php artisan make:test Unit/YourTestName --unit

# Créer un Model avec Factory et Seeder
php artisan make:model User -mfs

# Créer une Factory
php artisan make:factory UserFactory

# Créer un Seeder
php artisan make:seeder UserSeeder
```

---

## 🏗️ Structure Recommandée

```
tests/
├── Feature/
│   ├── Auth/
│   │   ├── RegisterTest.php
│   │   ├── LoginTest.php
│   │   └── PasswordResetTest.php
│   ├── Barber/
│   │   ├── CreateBarberTest.php
│   │   └── UpdateBarberTest.php
│   └── Appointment/
│       ├── BookAppointmentTest.php
│       └── CancelAppointmentTest.php
│
├── Unit/
│   ├── Models/
│   │   ├── UserTest.php
│   │   └── BarberTest.php
│   └── Services/
│       ├── PasswordResetServiceTest.php
│       └── AuthServiceTest.php
│
└── TestCase.php
```

---

## 🧪 Tests à Écrire (TODO)

### Auth Tests
- [ ] `tests/Feature/Auth/RegisterTest.php` - Inscription utilisateur
- [ ] `tests/Feature/Auth/LoginTest.php` - Connexion
- [ ] `tests/Feature/Auth/PasswordResetTest.php` - Réinitialisation password
- [ ] `tests/Feature/Auth/AddBarberRoleTest.php` - Ajouter rôle barber
- [ ] `tests/Feature/Auth/AddSalonOwnerRoleTest.php` - Ajouter rôle salon owner

### Password Reset Tests
- [ ] `tests/Feature/PasswordReset/RequestResetTest.php` - Demander reset
- [ ] `tests/Feature/PasswordReset/VerifyCodeTest.php` - Vérifier code
- [ ] `tests/Feature/PasswordReset/ConfirmResetTest.php` - Confirmer reset
- [ ] `tests/Unit/Services/PasswordResetServiceTest.php` - Service logic

### Security Tests
- [ ] Tests de rate limiting
- [ ] Tests d'authentification
- [ ] Tests d'autorisation

---

## 💡 Tips

### 1. Utiliser les Factories
```php
// Au lieu de créer manuellement
$user = User::create([...]);

// Utiliser une Factory
$user = User::factory()->create();
$users = User::factory()->count(10)->create();
$user = User::factory()->make(); // Sans sauvegarder
```

### 2. Assertions Courantes
```php
$response->assertStatus(200);
$response->assertJson(['key' => 'value']);
$response->assertJsonStructure(['token', 'user']);
$response->assertSeeInDatabase('users', ['email' => 'test@example.com']);
$response->assertDatabaseHas('users', ['email' => 'test@example.com']);
$response->assertDatabaseMissing('users', ['email' => 'old@example.com']);
```

### 3. Authentification dans les Tests
```php
// Créer et se connecter comme utilisateur
$user = User::factory()->create();
$this->actingAs($user);

// Faire une requête authentifiée
$response = $this->postJson('/api/auth/logout');
```

### 4. Testing Email
```php
// Dans phpunit.xml: <env name="MAIL_MAILER" value="log"/>

Mail::fake();
$this->post('/api/auth/password/reset', ['email' => 'test@example.com']);
Mail::assertSent(PasswordReset::class);
```

---

## 🔄 CI/CD Integration

### GitHub Actions Example
```yaml
name: Tests

on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      - uses: php-actions/composer@v6
      - run: php artisan test
      - run: php artisan test --coverage
```

---

## 📊 Checklist de Test

Avant de déployer:
- [ ] Tous les tests passent: `php artisan test`
- [ ] Coverage >= 80%: `php artisan test --coverage`
- [ ] Pas d'avertissements: `php artisan test -v`
- [ ] Tests Feature validant les endpoints API
- [ ] Tests Unit validant la logique métier
- [ ] Tests de sécurité (rate limiting, auth, etc.)

---

## 🚀 Première Fois

```bash
# 1. Vérifier la structure
cd tests
ls -la

# 2. Créer un test simple
php artisan make:test Feature/ExampleTest

# 3. Lancer les tests
php artisan test

# 4. Voir le coverage
php artisan test --coverage
```

---

**Status:** ✅ **Ready for Testing**  
**Dernière mise à jour:** 1er janvier 2026
