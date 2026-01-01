# SalonController - Guide d'Intégration Détaillé

## Table des matières
1. [Installation](#installation)
2. [Configuration](#configuration)
3. [Intégration Frontend](#intégration-frontend)
4. [Intégration avec d'autres Contrôleurs](#intégration-avec-dautres-contrôleurs)
5. [Gestion d'Erreurs](#gestion-derreurs)
6. [Tests](#tests)
7. [Déploiement](#déploiement)

---

## Installation

### 1. Vérifier les dépendances Laravel

```bash
cd Barbero-Backend/barbero

# Vérifier que Laravel 11 est installé
php artisan --version

# Vérifier que Sanctum est installé
composer list | grep sanctum
```

### 2. Créer les fichiers

Les fichiers suivants ont été créés automatiquement :

```bash
✅ app/Http/Controllers/SalonController.php
✅ app/Http/Requests/CreateSalonRequest.php
✅ app/Http/Requests/UpdateSalonRequest.php
✅ routes/api.php (modifié)
```

### 3. Vérifier la syntaxe PHP

```bash
# Vérifier la syntaxe du contrôleur
php -l app/Http/Controllers/SalonController.php

# Vérifier les requêtes
php -l app/Http/Requests/CreateSalonRequest.php
php -l app/Http/Requests/UpdateSalonRequest.php
```

### 4. Enregistrer les routes

Les routes sont déjà enregistrées dans `routes/api.php` :

```bash
# Lister toutes les routes salon
php artisan route:list | grep salons
```

Résultat attendu :
```
GET|HEAD    /api/salons ................................... salons.index
POST        /api/salons ................................... salons.store
GET|HEAD    /api/salons/owner/my-salons .................. salons.my-salons
GET|HEAD    /api/salons/{id} ............................. salons.show
PUT|PATCH   /api/salons/{id} ............................. salons.update
DELETE      /api/salons/{id} ............................. salons.destroy
GET|HEAD    /api/salons/{id}/stats ....................... salons.stats
POST        /api/salons/{id}/activate ................... salons.activate
```

---

## Configuration

### 1. Variables d'Environnement

Aucune variable spécifique requise pour le SalonController, mais assurez-vous que ces variables existent dans `.env` :

```env
APP_NAME=Barbero
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barbero
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:8000
```

### 2. Configuration Sanctum

Vérifier que Sanctum est configuré dans `config/sanctum.php` :

```php
'expiration' => 525600, // 1 an
'middleware' => [
    'verify_csrf_token' => \App\Http\Middleware\VerifyCsrfToken::class,
    'encrypt_cookies' => \App\Http\Middleware\EncryptCookies::class,
],
```

### 3. Middleware Rate Limiting

Vérifier dans `routes/web.php` ou `routes/api.php` :

```php
'throttle:protected' => '100,1' // 100 requêtes par minute
```

---

## Intégration Frontend

### Installation avec Axios (Vue.js/React)

```javascript
// service/salonService.js
import axios from 'axios';

const API_URL = 'http://localhost:8000/api';

const salonService = {
  // Lister les salons
  getAllSalons(filters = {}) {
    return axios.get(`${API_URL}/salons`, {
      params: filters,
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  },

  // Obtenir un salon spécifique
  getSalonById(id) {
    return axios.get(`${API_URL}/salons/${id}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  },

  // Créer un salon
  createSalon(data) {
    return axios.post(`${API_URL}/salons`, data, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    });
  },

  // Mettre à jour un salon
  updateSalon(id, data) {
    return axios.put(`${API_URL}/salons/${id}`, data, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json'
      }
    });
  },

  // Désactiver un salon
  deactivateSalon(id) {
    return axios.delete(`${API_URL}/salons/${id}`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  },

  // Activer un salon
  activateSalon(id) {
    return axios.post(`${API_URL}/salons/${id}/activate`, {}, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  },

  // Obtenir mes salons
  getMyS alons() {
    return axios.get(`${API_URL}/salons/owner/my-salons`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  },

  // Obtenir les stats d'un salon
  getSalonStats(id) {
    return axios.get(`${API_URL}/salons/${id}/stats`, {
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`
      }
    });
  }
};

export default salonService;
```

### Utilisation dans un composant Vue 3

```vue
<template>
  <div class="salons-container">
    <!-- Liste des salons -->
    <div v-if="salons.length > 0" class="salons-grid">
      <div v-for="salon in salons" :key="salon.id_salon" class="salon-card">
        <img :src="salon.logo_url" :alt="salon.name" />
        <h3>{{ salon.name }}</h3>
        <p>{{ salon.city }}</p>
        <p>⭐ {{ salon.rating }} ({{ salon.total_reviews }} avis)</p>
        <button @click="viewSalonDetails(salon.id_salon)">Voir détails</button>
      </div>
    </div>

    <!-- Formulaire de création -->
    <div v-if="showCreateForm" class="create-form">
      <form @submit.prevent="createSalon">
        <input v-model="form.name" placeholder="Nom du salon" required />
        <input v-model="form.city" placeholder="Ville" required />
        <input v-model="form.phone" type="tel" placeholder="Téléphone" required />
        <input v-model="form.email" type="email" placeholder="Email" required />
        <button type="submit">Créer salon</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import salonService from '@/services/salonService';

const salons = ref([]);
const showCreateForm = ref(false);
const form = ref({
  name: '',
  city: '',
  phone: '',
  email: '',
  currency: 'EUR',
  cancellation_window_hours: 24
});

onMounted(() => {
  fetchSalons();
});

const fetchSalons = async () => {
  try {
    const response = await salonService.getAllSalons({
      per_page: 15,
      page: 1
    });
    salons.value = response.data.data.salons;
  } catch (error) {
    console.error('Erreur lors de la récupération des salons', error);
  }
};

const createSalon = async () => {
  try {
    await salonService.createSalon(form.value);
    showCreateForm.value = false;
    fetchSalons();
  } catch (error) {
    console.error('Erreur lors de la création du salon', error);
  }
};

const viewSalonDetails = (id) => {
  // Naviguer vers les détails du salon
  router.push(`/salons/${id}`);
};
</script>

<style scoped>
.salons-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}

.salon-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 15px;
  text-align: center;
}

.salon-card img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  border-radius: 4px;
}
</style>
```

---

## Intégration avec d'autres Contrôleurs

### 1. ServiceController

Les services sont liés aux salons. Exemple de lien :

```php
// app/Http/Controllers/ServiceController.php
public function create($salonId, CreateServiceRequest $request)
{
    $salon = Salon::find($salonId);
    
    if (!$salon) {
        return response()->json([
            'success' => false,
            'message' => 'Salon non trouvé'
        ], 404);
    }

    $service = Service::create([
        'id_salon' => $salonId,
        'name' => $request->name,
        'price' => $request->price,
        // ...
    ]);

    return response()->json([
        'success' => true,
        'data' => $service
    ], 201);
}
```

Route associée :
```php
Route::post('/salons/{id}/services', [ServiceController::class, 'create']);
```

### 2. BarberController

Les barbiers travaillent dans un salon :

```php
// app/Http/Controllers/BarberController.php
public function assignToSalon($barberId, AssignBarberRequest $request)
{
    $barber = Barber::find($barberId);
    $salon = Salon::find($request->salon_id);

    if (!$salon || !$barber) {
        return response()->json([
            'success' => false,
            'message' => 'Salon ou barbier non trouvé'
        ], 404);
    }

    $barber->update(['id_salon' => $salon->id_salon]);

    return response()->json([
        'success' => true,
        'data' => $barber
    ]);
}
```

### 3. ReservationController

Les réservations sont faites dans un salon :

```php
// app/Http/Controllers/ReservationController.php
public function create(CreateReservationRequest $request)
{
    $salon = Salon::find($request->salon_id);
    
    if (!$salon || !$salon->is_active) {
        return response()->json([
            'success' => false,
            'message' => 'Salon non disponible'
        ], 404);
    }

    $reservation = Reservation::create($request->validated());

    return response()->json([
        'success' => true,
        'data' => $reservation
    ], 201);
}
```

---

## Gestion d'Erreurs

### Erreurs Courants et Solutions

#### 1. "SALON_NOT_FOUND" (404)

```json
{
  "success": false,
  "message": "Salon non trouvé",
  "error_code": "SALON_NOT_FOUND"
}
```

**Cause:** Le salon avec cet ID n'existe pas  
**Vérification:**
```bash
# Vérifier que le salon existe
php artisan tinker
>>> Salon::find(1);
```

#### 2. "NOT_SALON_OWNER" (403)

```json
{
  "success": false,
  "message": "Vous devez être propriétaire de salon pour créer un salon",
  "error_code": "NOT_SALON_OWNER"
}
```

**Cause:** L'utilisateur n'a pas le rôle SALON_OWNER  
**Solution:** Ajouter le rôle via `/auth/add-salon-owner-role`

#### 3. "UNAUTHORIZED" (403)

```json
{
  "success": false,
  "message": "Vous n'êtes pas autorisé à modifier ce salon",
  "error_code": "UNAUTHORIZED"
}
```

**Cause:** L'utilisateur n'est pas le propriétaire du salon  
**Solution:** Vérifier que `user.id_user` = `salonOwner.id_user`

#### 4. Erreurs de Validation (422)

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Le nom du salon est obligatoire"],
    "email": ["L'email doit être une adresse email valide"]
  }
}
```

**Cause:** Les données envoyées ne respectent pas la validation  
**Solution:** Consulter les règles de validation et envoyer les données valides

### Gestion Côté Frontend

```javascript
// Service API avec gestion d'erreurs
const salonService = {
  async createSalon(data) {
    try {
      const response = await axios.post('/api/salons', data);
      return response.data;
    } catch (error) {
      if (error.response?.status === 422) {
        // Erreurs de validation
        throw {
          type: 'validation',
          errors: error.response.data.errors
        };
      } else if (error.response?.status === 403) {
        // Non autorisé
        throw {
          type: 'authorization',
          message: error.response.data.message
        };
      } else {
        throw {
          type: 'unknown',
          message: error.message
        };
      }
    }
  }
};

// Utilisation
try {
  const result = await salonService.createSalon(salonData);
  console.log('Salon créé:', result);
} catch (error) {
  if (error.type === 'validation') {
    // Afficher les erreurs de validation
    Object.entries(error.errors).forEach(([field, messages]) => {
      console.error(`${field}: ${messages[0]}`);
    });
  } else if (error.type === 'authorization') {
    // Afficher l'erreur d'autorisation
    console.error('Non autorisé:', error.message);
  }
}
```

---

## Tests

### Tests Unit (PHPUnit)

```php
// tests/Unit/SalonControllerTest.php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Salon;
use App\Models\User;
use App\Models\SalonOwner;

class SalonControllerTest extends TestCase
{
    protected $user;
    protected $salonOwner;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer un utilisateur propriétaire
        $this->user = User::factory()->create();
        $this->salonOwner = SalonOwner::factory()->create(['id_user' => $this->user->id_user]);
    }

    public function test_can_list_salons()
    {
        $response = $this->actingAs($this->user)
            ->getJson('/api/salons');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'salons' => [
                        '*' => ['id_salon', 'name', 'city']
                    ],
                    'pagination'
                ]
            ]);
    }

    public function test_can_create_salon()
    {
        $salonData = [
            'name' => 'Test Salon',
            'address' => '123 Street',
            'city' => 'Paris',
            'phone' => '+33123456789',
            'email' => 'test@salon.fr',
            'currency' => 'EUR',
            'cancellation_window_hours' => 24
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/salons', $salonData);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.salon.name', 'Test Salon');

        $this->assertDatabaseHas('salons', [
            'name' => 'Test Salon',
            'city' => 'Paris'
        ]);
    }

    public function test_can_update_salon()
    {
        $salon = Salon::factory()->create(['id_owner' => $this->salonOwner->id_owner]);

        $updateData = ['name' => 'Updated Salon Name'];

        $response = $this->actingAs($this->user)
            ->putJson("/api/salons/{$salon->id_salon}", $updateData);

        $response->assertStatus(200);
        $this->assertEquals('Updated Salon Name', $salon->fresh()->name);
    }

    public function test_cannot_update_others_salon()
    {
        $otherOwner = SalonOwner::factory()->create();
        $salon = Salon::factory()->create(['id_owner' => $otherOwner->id_owner]);

        $response = $this->actingAs($this->user)
            ->putJson("/api/salons/{$salon->id_salon}", ['name' => 'Hacked']);

        $response->assertStatus(403)
            ->assertJsonPath('error_code', 'UNAUTHORIZED');
    }

    public function test_validation_fails_with_invalid_data()
    {
        $response = $this->actingAs($this->user)
            ->postJson('/api/salons', [
                'name' => '', // Manquant
                'email' => 'invalid-email' // Format invalide
            ]);

        $response->assertStatus(422);
    }
}
```

### Exécuter les tests

```bash
# Tous les tests
php artisan test

# Tests spécifiques
php artisan test tests/Unit/SalonControllerTest.php

# Avec rapport de couverture
php artisan test --coverage
```

### Tests Postman Automatisés

Dans la collection Postman, créer des tests pour chaque endpoint :

```javascript
// Test pour vérifier que la réponse est correcte
pm.test("Réponse réussie", function () {
    pm.response.to.have.status(200);
    pm.expect(pm.response.json().success).to.equal(true);
});

// Test pour vérifier la structure JSON
pm.test("Structure JSON correcte", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('data');
    pm.expect(jsonData.data).to.have.property('salons');
});

// Sauvegarder l'ID pour les tests suivants
pm.test("Sauvegarder ID de salon", function () {
    var jsonData = pm.response.json();
    pm.environment.set("salon_id", jsonData.data.salon.id_salon);
});
```

---

## Déploiement

### 1. Déploiement en Staging

```bash
# 1. Cloner le repository
git clone repo-url
cd Barbero

# 2. Installer les dépendances
composer install

# 3. Copier l'environment
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate

# 5. Executer les migrations (si nécessaire)
php artisan migrate

# 6. Démarrer le serveur
php artisan serve

# 7. Tester les endpoints
curl -X GET http://localhost:8000/api/salons
```

### 2. Déploiement en Production

```bash
# 1. Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Configurer les permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/

# 3. Activer HTTPS avec SSL
# Configurer nginx/apache avec certificat SSL

# 4. Ajouter les variables d'environnement production
# APP_ENV=production
# APP_DEBUG=false

# 5. Configurer le log de production
# APP_LOG=errorlog

# 6. Mettre en place le monitoring
# - Logs centralisés
# - Monitoring de performance
# - Alertes d'erreur
```

### 3. CI/CD Pipeline (GitHub Actions)

```yaml
# .github/workflows/deploy.yml
name: Deploy SalonController

on:
  push:
    branches: [main]

jobs:
  test:
    runs-on: ubuntu-latest
    
    steps:
      - uses: actions/checkout@v2
      
      - name: Setup PHP
        uses: shivammathur/setup-php@v2
        with:
          php-version: 8.2
      
      - name: Install dependencies
        run: composer install
      
      - name: Run tests
        run: php artisan test
      
      - name: Check syntax
        run: |
          php -l app/Http/Controllers/SalonController.php
          php -l app/Http/Requests/CreateSalonRequest.php
          php -l app/Http/Requests/UpdateSalonRequest.php
```

---

**Fin du Guide d'Intégration**

Pour toute question ou problème, consultez la documentation complète ou contactez l'équipe de développement.
