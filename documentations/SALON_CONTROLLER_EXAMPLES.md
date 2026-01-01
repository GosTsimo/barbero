# SalonController - Exemple Complet d'Utilisation

## 📖 Table des Matières

1. [Installation et Configuration](#installation-et-configuration)
2. [Exemples curl](#exemples-curl)
3. [Exemples JavaScript/Axios](#exemples-javascriptaxios)
4. [Exemples Vue.js](#exemples-vuejs)
5. [Exemples React](#exemples-react)
6. [Gestion des Erreurs](#gestion-des-erreurs)
7. [Tests avec Postman](#tests-avec-postman)

---

## Installation et Configuration

### Pré-requis
- PHP 8.2+
- Laravel 11
- Composer
- Node.js et npm (pour le frontend)

### Installation Backend

```bash
# 1. Aller dans le dossier du projet
cd Barbero-Backend/barbero

# 2. Vérifier l'installation
php artisan route:list | grep salons

# 3. Démarrer le serveur
php artisan serve

# 4. Vérifier les logs
tail -f storage/logs/laravel.log
```

### Obtenir un Token JWT

```bash
# 1. Créer un compte
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# 2. Se connecter
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'

# 3. Ajouter le rôle SALON_OWNER
curl -X POST http://localhost:8000/api/auth/add-salon-owner-role \
  -H "Authorization: Bearer YOUR_TOKEN"

# 4. Copier le token pour l'utiliser dans les requêtes
```

---

## Exemples curl

### 1️⃣ Lister les salons

```bash
# Tous les salons
curl -X GET http://localhost:8000/api/salons \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"

# Avec pagination
curl -X GET "http://localhost:8000/api/salons?per_page=10&page=1" \
  -H "Authorization: Bearer YOUR_TOKEN"

# Avec filtrage par ville
curl -X GET "http://localhost:8000/api/salons?city=Paris&status=active" \
  -H "Authorization: Bearer YOUR_TOKEN"

# Avec recherche
curl -X GET "http://localhost:8000/api/salons?search=Barbero" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 2️⃣ Créer un salon

```bash
curl -X POST http://localhost:8000/api/salons \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Barbero Premium Paris",
    "description": "Salon haut de gamme au centre de Paris",
    "logo_url": "https://example.com/logo.png",
    "address": "123 Avenue des Champs",
    "city": "Paris",
    "postal_code": "75008",
    "latitude": 48.8699,
    "longitude": 2.3077,
    "phone": "+33123456789",
    "email": "contact@barbero.fr",
    "website": "https://barbero.fr",
    "currency": "EUR",
    "cancellation_window_hours": 24,
    "price_range": "premium"
  }'
```

### 3️⃣ Obtenir un salon spécifique

```bash
curl -X GET http://localhost:8000/api/salons/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 4️⃣ Mettre à jour un salon

```bash
# Mise à jour complète
curl -X PUT http://localhost:8000/api/salons/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Barbero Premium Paris - Updated",
    "cancellation_window_hours": 48
  }'

# Mise à jour d'un seul champ
curl -X PUT http://localhost:8000/api/salons/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "description": "Nouvelle description"
  }'
```

### 5️⃣ Désactiver un salon

```bash
curl -X DELETE http://localhost:8000/api/salons/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 6️⃣ Activer un salon

```bash
curl -X POST http://localhost:8000/api/salons/1/activate \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 7️⃣ Récupérer mes salons

```bash
curl -X GET http://localhost:8000/api/salons/owner/my-salons \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 8️⃣ Obtenir les stats d'un salon

```bash
curl -X GET http://localhost:8000/api/salons/1/stats \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Exemples JavaScript/Axios

### Configuration de Base

```javascript
import axios from 'axios';

// Créer une instance Axios
const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
});

// Ajouter le token dans chaque requête
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

// Gestion des erreurs
api.interceptors.response.use(
  response => response,
  error => {
    if (error.response?.status === 401) {
      // Rediriger vers la connexion
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default api;
```

### Service Salon

```javascript
import api from './axiosConfig';

const salonService = {
  // Lister les salons
  async getAllSalons(filters = {}) {
    try {
      const response = await api.get('/salons', { params: filters });
      return response.data;
    } catch (error) {
      console.error('Erreur lors de la récupération des salons:', error);
      throw error;
    }
  },

  // Obtenir un salon spécifique
  async getSalonById(id) {
    try {
      const response = await api.get(`/salons/${id}`);
      return response.data;
    } catch (error) {
      console.error(`Erreur lors de la récupération du salon ${id}:`, error);
      throw error;
    }
  },

  // Créer un salon
  async createSalon(data) {
    try {
      const response = await api.post('/salons', data);
      return response.data;
    } catch (error) {
      console.error('Erreur lors de la création du salon:', error);
      throw error;
    }
  },

  // Mettre à jour un salon
  async updateSalon(id, data) {
    try {
      const response = await api.put(`/salons/${id}`, data);
      return response.data;
    } catch (error) {
      console.error(`Erreur lors de la mise à jour du salon ${id}:`, error);
      throw error;
    }
  },

  // Désactiver un salon
  async deactivateSalon(id) {
    try {
      const response = await api.delete(`/salons/${id}`);
      return response.data;
    } catch (error) {
      console.error(`Erreur lors de la désactivation du salon ${id}:`, error);
      throw error;
    }
  },

  // Activer un salon
  async activateSalon(id) {
    try {
      const response = await api.post(`/salons/${id}/activate`);
      return response.data;
    } catch (error) {
      console.error(`Erreur lors de l'activation du salon ${id}:`, error);
      throw error;
    }
  },

  // Obtenir mes salons
  async getMyS alons() {
    try {
      const response = await api.get('/salons/owner/my-salons');
      return response.data;
    } catch (error) {
      console.error('Erreur lors de la récupération de vos salons:', error);
      throw error;
    }
  },

  // Obtenir les stats d'un salon
  async getSalonStats(id) {
    try {
      const response = await api.get(`/salons/${id}/stats`);
      return response.data;
    } catch (error) {
      console.error(`Erreur lors de la récupération des stats du salon ${id}:`, error);
      throw error;
    }
  }
};

export default salonService;
```

---

## Exemples Vue.js

### Composant de Listing

```vue
<template>
  <div class="salons-container">
    <!-- Barre de recherche et filtres -->
    <div class="filters">
      <input 
        v-model="filters.search" 
        placeholder="Rechercher un salon..."
        @input="fetchSalons"
      />
      <input 
        v-model="filters.city" 
        placeholder="Filtrer par ville..."
        @input="fetchSalons"
      />
      <select v-model="filters.status" @change="fetchSalons">
        <option value="active">Actif</option>
        <option value="inactive">Inactif</option>
      </select>
    </div>

    <!-- Liste des salons -->
    <div v-if="loading" class="loading">Chargement...</div>
    
    <div v-else-if="salons.length > 0" class="salons-grid">
      <div v-for="salon in salons" :key="salon.id_salon" class="salon-card">
        <img v-if="salon.logo_url" :src="salon.logo_url" :alt="salon.name" />
        <div class="salon-info">
          <h3>{{ salon.name }}</h3>
          <p>{{ salon.city }}</p>
          <p>⭐ {{ salon.rating }} ({{ salon.total_reviews }} avis)</p>
          <p>💰 {{ salon.price_range }}</p>
          <div class="buttons">
            <button @click="viewDetails(salon.id_salon)" class="btn-primary">
              Voir détails
            </button>
            <button 
              v-if="isOwner(salon)" 
              @click="editSalon(salon)" 
              class="btn-secondary"
            >
              Modifier
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="no-results">
      Aucun salon trouvé
    </div>

    <!-- Pagination -->
    <div v-if="pagination.last_page > 1" class="pagination">
      <button 
        v-for="page in pagination.last_page" 
        :key="page"
        @click="fetchSalons(page)"
        :class="{ active: page === pagination.current_page }"
      >
        {{ page }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import salonService from '@/services/salonService';

const router = useRouter();

const salons = ref([]);
const loading = ref(false);
const filters = ref({
  search: '',
  city: '',
  status: 'active',
  per_page: 15,
  page: 1
});
const pagination = ref({});

const currentUserId = ref(null);
const ownedSalonIds = ref([]);

onMounted(async () => {
  // Obtenir l'utilisateur courant
  const user = JSON.parse(localStorage.getItem('user') || '{}');
  currentUserId.value = user.id_user;
  
  // Récupérer les salons de l'utilisateur
  try {
    const response = await salonService.getMyS alons();
    ownedSalonIds.value = response.data.salons.map(s => s.id_salon);
  } catch (error) {
    // L'utilisateur n'est peut-être pas propriétaire
    console.log('Utilisateur non propriétaire');
  }
  
  fetchSalons();
});

const fetchSalons = async (page = 1) => {
  loading.value = true;
  try {
    const result = await salonService.getAllSalons({
      ...filters.value,
      page
    });
    salons.value = result.data.salons;
    pagination.value = result.data.pagination;
  } catch (error) {
    console.error('Erreur:', error);
    salons.value = [];
  } finally {
    loading.value = false;
  }
};

const viewDetails = (salonId) => {
  router.push(`/salons/${salonId}`);
};

const isOwner = (salon) => {
  return ownedSalonIds.value.includes(salon.id_salon);
};

const editSalon = (salon) => {
  router.push(`/salons/${salon.id_salon}/edit`);
};
</script>

<style scoped>
.salons-container {
  padding: 20px;
}

.filters {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.filters input,
.filters select {
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  flex: 1;
}

.salons-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
}

.salon-card {
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  transition: transform 0.2s;
}

.salon-card:hover {
  transform: translateY(-5px);
}

.salon-card img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.salon-info {
  padding: 15px;
}

.salon-info h3 {
  margin: 0 0 10px 0;
}

.salon-info p {
  margin: 5px 0;
  color: #666;
}

.buttons {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.btn-primary,
.btn-secondary {
  flex: 1;
  padding: 8px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 14px;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 5px;
  margin-top: 20px;
}

.pagination button {
  padding: 8px 12px;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
  border-radius: 4px;
}

.pagination button.active {
  background: #007bff;
  color: white;
  border-color: #007bff;
}
</style>
```

### Composant de Création

```vue
<template>
  <div class="create-salon-container">
    <h2>Créer un salon</h2>
    
    <form @submit.prevent="createSalon" class="salon-form">
      <!-- Nom -->
      <div class="form-group">
        <label>Nom du salon *</label>
        <input 
          v-model="form.name" 
          type="text"
          required
          placeholder="Nom du salon"
        />
        <span v-if="errors.name" class="error">{{ errors.name[0] }}</span>
      </div>

      <!-- Description -->
      <div class="form-group">
        <label>Description</label>
        <textarea 
          v-model="form.description"
          placeholder="Description du salon"
          rows="4"
        ></textarea>
      </div>

      <!-- Adresse -->
      <div class="form-group">
        <label>Adresse *</label>
        <input 
          v-model="form.address" 
          type="text"
          required
          placeholder="Adresse complète"
        />
      </div>

      <!-- Ville -->
      <div class="form-group">
        <label>Ville *</label>
        <input 
          v-model="form.city" 
          type="text"
          required
          placeholder="Ville"
        />
      </div>

      <!-- Téléphone -->
      <div class="form-group">
        <label>Téléphone *</label>
        <input 
          v-model="form.phone" 
          type="tel"
          required
          placeholder="+33123456789"
        />
      </div>

      <!-- Email -->
      <div class="form-group">
        <label>Email *</label>
        <input 
          v-model="form.email" 
          type="email"
          required
          placeholder="contact@salon.fr"
        />
      </div>

      <!-- Devise -->
      <div class="form-group">
        <label>Devise *</label>
        <select v-model="form.currency" required>
          <option value="">Sélectionner une devise</option>
          <option value="EUR">EUR (€)</option>
          <option value="USD">USD ($)</option>
          <option value="GBP">GBP (£)</option>
        </select>
      </div>

      <!-- Fenêtre d'annulation -->
      <div class="form-group">
        <label>Fenêtre d'annulation (heures) *</label>
        <input 
          v-model.number="form.cancellation_window_hours" 
          type="number"
          required
          min="0"
          max="720"
          placeholder="24"
        />
      </div>

      <!-- Gamme de prix -->
      <div class="form-group">
        <label>Gamme de prix</label>
        <select v-model="form.price_range">
          <option value="">Sélectionner</option>
          <option value="budget">Budget</option>
          <option value="standard">Standard</option>
          <option value="premium">Premium</option>
          <option value="luxury">Luxury</option>
        </select>
      </div>

      <!-- Boutons -->
      <div class="buttons">
        <button type="submit" class="btn-primary" :disabled="loading">
          {{ loading ? 'Création...' : 'Créer salon' }}
        </button>
        <button type="button" class="btn-secondary" @click="goBack">
          Annuler
        </button>
      </div>
    </form>

    <!-- Messages de succès/erreur -->
    <div v-if="successMessage" class="alert alert-success">
      {{ successMessage }}
    </div>
    <div v-if="generalError" class="alert alert-error">
      {{ generalError }}
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import salonService from '@/services/salonService';

const router = useRouter();

const form = ref({
  name: '',
  description: '',
  address: '',
  city: '',
  phone: '',
  email: '',
  currency: 'EUR',
  cancellation_window_hours: 24,
  price_range: 'standard'
});

const loading = ref(false);
const errors = ref({});
const successMessage = ref('');
const generalError = ref('');

const createSalon = async () => {
  loading.value = true;
  errors.value = {};
  successMessage.value = '';
  generalError.value = '';

  try {
    const result = await salonService.createSalon(form.value);
    successMessage.value = 'Salon créé avec succès!';
    
    // Rediriger après 2 secondes
    setTimeout(() => {
      router.push(`/salons/${result.data.salon.id_salon}`);
    }, 2000);
  } catch (error) {
    if (error.response?.status === 422) {
      // Erreurs de validation
      errors.value = error.response.data.errors;
    } else if (error.response?.status === 403) {
      generalError.value = 'Vous devez être propriétaire de salon pour créer un salon';
    } else {
      generalError.value = 'Une erreur est survenue lors de la création du salon';
    }
  } finally {
    loading.value = false;
  }
};

const goBack = () => {
  router.back();
};
</script>

<style scoped>
.create-salon-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
}

.salon-form {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.form-group textarea {
  resize: vertical;
}

.error {
  color: #dc3545;
  font-size: 12px;
  margin-top: 3px;
  display: block;
}

.buttons {
  display: flex;
  gap: 10px;
  margin-top: 20px;
}

.btn-primary,
.btn-secondary {
  flex: 1;
  padding: 10px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-primary:disabled {
  background: #6c757d;
  cursor: not-allowed;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.alert {
  margin-top: 20px;
  padding: 12px;
  border-radius: 4px;
  font-weight: 500;
}

.alert-success {
  background: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
}

.alert-error {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}
</style>
```

---

## Exemples React

### Hook personnalisé useSalons

```javascript
import { useState, useEffect } from 'react';
import salonService from '../services/salonService';

export const useSalons = () => {
  const [salons, setSalons] = useState([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  const fetchSalons = async (filters = {}) => {
    setLoading(true);
    setError(null);
    try {
      const result = await salonService.getAllSalons(filters);
      setSalons(result.data.salons);
      return result.data.pagination;
    } catch (err) {
      setError(err.message);
      setSalons([]);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchSalons();
  }, []);

  return { salons, loading, error, fetchSalons };
};
```

### Composant Salon List

```javascript
import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useSalons } from '../hooks/useSalons';

export const SalonList = () => {
  const navigate = useNavigate();
  const { salons, loading, fetchSalons } = useSalons();
  const [filters, setFilters] = useState({
    city: '',
    status: 'active',
    search: ''
  });

  const handleFilterChange = (e) => {
    const { name, value } = e.target;
    setFilters(prev => ({ ...prev, [name]: value }));
    fetchSalons({ ...filters, [name]: value });
  };

  if (loading) return <div>Chargement...</div>;

  return (
    <div className="salons-container">
      <h1>Salons</h1>
      
      <div className="filters">
        <input
          type="text"
          name="search"
          placeholder="Rechercher..."
          value={filters.search}
          onChange={handleFilterChange}
        />
        <input
          type="text"
          name="city"
          placeholder="Ville..."
          value={filters.city}
          onChange={handleFilterChange}
        />
        <select name="status" value={filters.status} onChange={handleFilterChange}>
          <option value="active">Actif</option>
          <option value="inactive">Inactif</option>
        </select>
      </div>

      <div className="salons-grid">
        {salons.map(salon => (
          <div key={salon.id_salon} className="salon-card">
            {salon.logo_url && <img src={salon.logo_url} alt={salon.name} />}
            <h3>{salon.name}</h3>
            <p>{salon.city}</p>
            <p>⭐ {salon.rating} ({salon.total_reviews} avis)</p>
            <button onClick={() => navigate(`/salons/${salon.id_salon}`)}>
              Voir détails
            </button>
          </div>
        ))}
      </div>
    </div>
  );
};
```

---

## Gestion des Erreurs

### Types d'Erreurs Courants

```javascript
// Erreur de validation (422)
try {
  await salonService.createSalon(data);
} catch (error) {
  if (error.response?.status === 422) {
    const errors = error.response.data.errors;
    // errors.name = ["Le nom est obligatoire"]
    // errors.email = ["Email invalide"]
  }
}

// Erreur d'autorisation (403)
try {
  await salonService.updateSalon(id, data);
} catch (error) {
  if (error.response?.status === 403) {
    // L'utilisateur n'est pas propriétaire du salon
  }
}

// Salon non trouvé (404)
try {
  await salonService.getSalonById(999);
} catch (error) {
  if (error.response?.status === 404) {
    // Le salon n'existe pas
  }
}

// Token expiré (401)
try {
  await salonService.getAllSalons();
} catch (error) {
  if (error.response?.status === 401) {
    // Rediriger vers la connexion
    window.location.href = '/login';
  }
}
```

---

## Tests avec Postman

### Importer la Collection

1. Ouvrir Postman
2. Cliquer sur "Import"
3. Sélectionner `SALON_CONTROLLER_POSTMAN.json`
4. Cliquer sur "Import"

### Configurer les Variables

1. Aller dans "Environment" (en haut à droite)
2. Cliquer sur "Create New"
3. Ajouter les variables:
   - `base_url` = `http://localhost:8000`
   - `token` = Votre token JWT

### Exécuter les Tests

1. Sélectionner la requête
2. Cliquer sur "Send"
3. Voir la réponse dans l'onglet "Response"

### Scripts de Test

Ajouter des tests aux requêtes:

```javascript
// Vérifier le statut
pm.test("Statut 200", function () {
    pm.response.to.have.status(200);
});

// Vérifier la structure
pm.test("Structure correcte", function () {
    pm.response.to.have.jsonbody("success");
    pm.response.to.have.jsonbody("data");
});

// Sauvegarder des données
pm.test("Sauvegarder salon_id", function () {
    var jsonData = pm.response.json();
    pm.environment.set("salon_id", jsonData.data.salon.id_salon);
});
```

---

**Fin des Exemples**

Pour plus de détails, consultez la documentation complète dans [SALON_CONTROLLER_API.md](SALON_CONTROLLER_API.md)
