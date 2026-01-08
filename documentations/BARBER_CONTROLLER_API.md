# BarberController - Documentation API Complète

## Vue d'ensemble

Le **BarberController** gère toutes les opérations CRUD pour les coiffeurs dans le système Barbero. Il permet la création, la modification, la suppression et la récupération des profils de coiffeurs avec leurs services associés.

## Authentification Requise

Toutes les endpoints du BarberController nécessitent une authentification par token Bearer Sanctum:

```bash
Authorization: Bearer {token}
```

## Points de Terminaison (Endpoints)

### 1. Lister tous les coiffeurs
**GET** `/api/barbers`

#### Paramètres de Requête
| Paramètre | Type | Description |
|-----------|------|-------------|
| `per_page` | integer | Nombre de résultats par page (défaut: 15) |
| `page` | integer | Numéro de page (défaut: 1) |
| `salon_id` | integer | Filtrer par salon |
| `status` | string | Filtrer par statut (ACTIVE, INACTIVE, ON_LEAVE) |
| `search` | string | Rechercher par nom, email ou téléphone |

#### Exemple de Requête
```bash
curl -X GET "http://localhost:8000/api/barbers?salon_id=1&status=ACTIVE&per_page=10" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Coiffeurs récupérés avec succès",
  "data": {
    "barbers": [
      {
        "id_barber": 1,
        "id_user": 5,
        "id_salon": 1,
        "years_of_experience": 5,
        "biography": "Spécialiste en coupes modernes",
        "status": "ACTIVE",
        "user": {
          "id_user": 5,
          "name": "Jean Dupont",
          "email": "jean@example.com",
          "phone_number": "0612345678"
        },
        "salon": {
          "id_salon": 1,
          "name": "Salon Elite"
        },
        "services": [
          {
            "id_service": 1,
            "name": "Coupe Classique",
            "price": 15.00
          },
          {
            "id_service": 2,
            "name": "Coupe Dégradé",
            "price": 20.00
          }
        ],
        "created_at": "2026-01-07T10:30:00.000000Z",
        "updated_at": "2026-01-07T10:30:00.000000Z"
      }
    ],
    "pagination": {
      "total": 25,
      "per_page": 10,
      "current_page": 1,
      "last_page": 3,
      "from": 1,
      "to": 10
    }
  }
}
```

#### Erreurs Possibles
- `500 Internal Server Error` - Erreur lors de la récupération

---

### 2. Obtenir les détails d'un coiffeur
**GET** `/api/barbers/{id}`

#### Paramètres d'URL
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | ID du coiffeur |

#### Exemple de Requête
```bash
curl -X GET "http://localhost:8000/api/barbers/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Coiffeur récupéré avec succès",
  "data": {
    "barber": {
      "id_barber": 1,
      "id_user": 5,
      "id_salon": 1,
      "years_of_experience": 5,
      "biography": "Spécialiste en coupes modernes",
      "status": "ACTIVE",
      "user": {
        "id_user": 5,
        "name": "Jean Dupont",
        "email": "jean@example.com",
        "phone_number": "0612345678"
      },
      "salon": {
        "id_salon": 1,
        "name": "Salon Elite"
      },
      "services": [
        {
          "id_service": 1,
          "name": "Coupe Classique",
          "price": 15.00
        }
      ],
      "created_at": "2026-01-07T10:30:00.000000Z",
      "updated_at": "2026-01-07T10:30:00.000000Z"
    }
  }
}
```

#### Erreurs Possibles
- `404 Not Found` - Le coiffeur n'existe pas
- `500 Internal Server Error` - Erreur serveur

---

### 3. Créer un nouveau coiffeur
**POST** `/api/barbers`

#### Paramètres du Corps (Body)
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `id_user` | integer | Oui | ID de l'utilisateur (doit être unique) |
| `id_salon` | integer | Oui | ID du salon |
| `years_of_experience` | integer | Non | Années d'expérience (0-100) |
| `biography` | string | Non | Biographie (max 1000 caractères) |
| `services` | array | Non | Tableau des ID services |

#### Exemple de Requête
```bash
curl -X POST "http://localhost:8000/api/barbers" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "id_user": 5,
    "id_salon": 1,
    "years_of_experience": 5,
    "biography": "Spécialiste en coupes modernes",
    "services": [1, 2, 3]
  }'
```

#### Validation des Données
```
- id_user: requis, entier, existe dans users.id_user, unique dans barbers
- id_salon: requis, entier, existe dans salons.id_salon
- years_of_experience: nullable, entier, min:0, max:100
- biography: nullable, string, max:1000
- services: nullable, array
- services.*: integer, existe dans services.id_service
```

#### Réponse Succès (201)
```json
{
  "success": true,
  "message": "Coiffeur créé avec succès",
  "data": {
    "barber": {
      "id_barber": 1,
      "id_user": 5,
      "id_salon": 1,
      "years_of_experience": 5,
      "biography": "Spécialiste en coupes modernes",
      "status": "ACTIVE",
      "user": {
        "id_user": 5,
        "name": "Jean Dupont",
        "email": "jean@example.com",
        "phone_number": "0612345678"
      },
      "salon": {
        "id_salon": 1,
        "name": "Salon Elite"
      },
      "services": [
        {
          "id_service": 1,
          "name": "Coupe Classique",
          "price": 15.00
        }
      ],
      "created_at": "2026-01-07T10:30:00.000000Z",
      "updated_at": "2026-01-07T10:30:00.000000Z"
    }
  }
}
```

#### Erreurs Possibles
- `403 Forbidden` - Vous n'êtes pas autorisé à créer des coiffeurs
- `404 Not Found` - L'utilisateur ou le salon n'existe pas
- `422 Unprocessable Entity` - Erreur de validation
- `500 Internal Server Error` - Erreur serveur

---

### 4. Modifier un coiffeur
**PUT** `/api/barbers/{id}`

#### Paramètres d'URL
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | ID du coiffeur |

#### Paramètres du Corps (Body)
| Paramètre | Type | Requis | Description |
|-----------|------|--------|-------------|
| `years_of_experience` | integer | Non | Années d'expérience (0-100) |
| `biography` | string | Non | Biographie (max 1000 caractères) |
| `status` | string | Non | Statut (ACTIVE, INACTIVE, ON_LEAVE) |
| `services` | array | Non | Tableau des ID services |

#### Exemple de Requête
```bash
curl -X PUT "http://localhost:8000/api/barbers/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "years_of_experience": 6,
    "biography": "Expert en coiffure classique et moderne",
    "status": "ACTIVE",
    "services": [1, 2, 4]
  }'
```

#### Validation des Données
```
- years_of_experience: nullable, entier, min:0, max:100
- biography: nullable, string, max:1000
- status: sometimes, in:ACTIVE,INACTIVE,ON_LEAVE
- services: nullable, array
- services.*: integer, existe dans services.id_service
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Coiffeur modifié avec succès",
  "data": {
    "barber": {
      "id_barber": 1,
      "id_user": 5,
      "id_salon": 1,
      "years_of_experience": 6,
      "biography": "Expert en coiffure classique et moderne",
      "status": "ACTIVE",
      "user": {
        "id_user": 5,
        "name": "Jean Dupont",
        "email": "jean@example.com",
        "phone_number": "0612345678"
      },
      "salon": {
        "id_salon": 1,
        "name": "Salon Elite"
      },
      "services": [
        {
          "id_service": 1,
          "name": "Coupe Classique",
          "price": 15.00
        }
      ],
      "created_at": "2026-01-07T10:30:00.000000Z",
      "updated_at": "2026-01-07T11:45:00.000000Z"
    }
  }
}
```

#### Erreurs Possibles
- `403 Forbidden` - Vous n'êtes pas autorisé
- `404 Not Found` - Le coiffeur n'existe pas
- `422 Unprocessable Entity` - Erreur de validation
- `500 Internal Server Error` - Erreur serveur

---

### 5. Supprimer un coiffeur
**DELETE** `/api/barbers/{id}`

#### Paramètres d'URL
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | ID du coiffeur |

#### Exemple de Requête
```bash
curl -X DELETE "http://localhost:8000/api/barbers/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Coiffeur supprimé avec succès"
}
```

#### Erreurs Possibles
- `403 Forbidden` - Vous n'êtes pas autorisé
- `404 Not Found` - Le coiffeur n'existe pas
- `500 Internal Server Error` - Erreur serveur

---

### 6. Obtenir les coiffeurs par service
**GET** `/api/barbers/service/{id_service}`

#### Paramètres d'URL
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id_service` | integer | ID du service |

#### Exemple de Requête
```bash
curl -X GET "http://localhost:8000/api/barbers/service/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Coiffeurs récupérés avec succès",
  "data": {
    "service": {
      "id_service": 1,
      "name": "Coupe Classique"
    },
    "barbers": [
      {
        "id_barber": 1,
        "id_user": 5,
        "id_salon": 1,
        "years_of_experience": 5,
        "biography": "Spécialiste en coupes modernes",
        "status": "ACTIVE",
        "user": {
          "id_user": 5,
          "name": "Jean Dupont",
          "email": "jean@example.com",
          "phone_number": "0612345678"
        },
        "salon": {
          "id_salon": 1,
          "name": "Salon Elite"
        },
        "services": [
          {
            "id_service": 1,
            "name": "Coupe Classique",
            "price": 15.00
          }
        ],
        "created_at": "2026-01-07T10:30:00.000000Z",
        "updated_at": "2026-01-07T10:30:00.000000Z"
      }
    ],
    "count": 1
  }
}
```

#### Erreurs Possibles
- `404 Not Found` - Le service n'existe pas
- `500 Internal Server Error` - Erreur serveur

---

### 7. Obtenir les services d'un coiffeur
**GET** `/api/barbers/{id}/services`

#### Paramètres d'URL
| Paramètre | Type | Description |
|-----------|------|-------------|
| `id` | integer | ID du coiffeur |

#### Exemple de Requête
```bash
curl -X GET "http://localhost:8000/api/barbers/1/services" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json"
```

#### Réponse Succès (200)
```json
{
  "success": true,
  "message": "Services récupérés avec succès",
  "data": {
    "barber": {
      "id_barber": 1,
      "name": "Jean Dupont"
    },
    "services": [
      {
        "id_service": 1,
        "name": "Coupe Classique",
        "description": "Coupe classique pour hommes",
        "price": 15.00,
        "duration": 30,
        "category": {
          "id_category": 1,
          "name": "Coupes"
        }
      },
      {
        "id_service": 2,
        "name": "Coupe Dégradé",
        "description": "Coupe avec dégradé progressif",
        "price": 20.00,
        "duration": 40,
        "category": {
          "id_category": 1,
          "name": "Coupes"
        }
      }
    ],
    "count": 2
  }
}
```

#### Erreurs Possibles
- `404 Not Found` - Le coiffeur n'existe pas
- `500 Internal Server Error` - Erreur serveur

---

## Modèles de Données

### Barber (Coiffeur)
```json
{
  "id_barber": 1,
  "id_user": 5,
  "id_salon": 1,
  "years_of_experience": 5,
  "biography": "Spécialiste en coupes modernes",
  "status": "ACTIVE",
  "created_at": "2026-01-07T10:30:00.000000Z",
  "updated_at": "2026-01-07T10:30:00.000000Z"
}
```

### Statuts Disponibles
- `ACTIVE` - Coiffeur actif et disponible
- `INACTIVE` - Coiffeur inactif
- `ON_LEAVE` - Coiffeur en congé

## Contrôle d'Accès (Authorization)

### Pour Créer/Modifier/Supprimer des Coiffeurs
- **Admin**: Accès complet
- **Salon Owner**: Peut gérer les coiffeurs de son propre salon uniquement
- **Barber**: Accès refusé
- **Client**: Accès refusé

### Pour Consulter les Coiffeurs
- Tous les utilisateurs authentifiés peuvent consulter

## Codes d'Erreur

| Code | Signification |
|------|---------------|
| `BARBER_NOT_FOUND` | Le coiffeur demandé n'existe pas |
| `SERVICE_NOT_FOUND` | Le service demandé n'existe pas |
| `USER_NOT_FOUND` | L'utilisateur demandé n'existe pas |
| `SALON_NOT_FOUND` | Le salon demandé n'existe pas |
| `UNAUTHORIZED` | Vous n'êtes pas autorisé à effectuer cette action |
| `LIST_BARBERS_ERROR` | Erreur lors de la récupération de la liste |
| `SHOW_BARBER_ERROR` | Erreur lors de la récupération des détails |
| `CREATE_BARBER_ERROR` | Erreur lors de la création |
| `UPDATE_BARBER_ERROR` | Erreur lors de la mise à jour |
| `DELETE_BARBER_ERROR` | Erreur lors de la suppression |
| `GET_BARBERS_BY_SERVICE_ERROR` | Erreur lors du filtrage par service |
| `GET_BARBER_SERVICES_ERROR` | Erreur lors de la récupération des services |

## Logging et Audit

Toutes les opérations sont enregistrées dans la table `activity_logs`:
- Création de coiffeur
- Modification de coiffeur
- Suppression de coiffeur

Les erreurs sont enregistrées dans `system_logs`.

## Rate Limiting

Toutes les routes du BarberController sont limitées à `60 requêtes par minute` par utilisateur.

## Exemples Complets

### Exemple 1: Créer un coiffeur avec services
```bash
curl -X POST "http://localhost:8000/api/barbers" \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..." \
  -H "Content-Type: application/json" \
  -d '{
    "id_user": 8,
    "id_salon": 2,
    "years_of_experience": 3,
    "biography": "Jeune coiffeur talentueux spécialisé dans les coupes modernes",
    "services": [1, 2, 3, 4]
  }'
```

### Exemple 2: Lister les coiffeurs actifs d'un salon
```bash
curl -X GET "http://localhost:8000/api/barbers?salon_id=1&status=ACTIVE&per_page=20" \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

### Exemple 3: Chercher les coiffeurs par nom
```bash
curl -X GET "http://localhost:8000/api/barbers?search=Jean" \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

### Exemple 4: Obtenir les coiffeurs qui offrent un service spécifique
```bash
curl -X GET "http://localhost:8000/api/barbers/service/5" \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..."
```

### Exemple 5: Mettre à jour le statut et les services d'un coiffeur
```bash
curl -X PUT "http://localhost:8000/api/barbers/1" \
  -H "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc..." \
  -H "Content-Type: application/json" \
  -d '{
    "status": "ON_LEAVE",
    "services": [1, 2]
  }'
```

## Notes Importantes

1. **Unicité de l'Utilisateur**: Chaque utilisateur ne peut être associé qu'à un coiffeur
2. **Services Multiples**: Un coiffeur peut offrir plusieurs services
3. **Salon Obligatoire**: Chaque coiffeur doit être associé à un salon
4. **Statut par Défaut**: Les nouveaux coiffeurs sont créés avec le statut "ACTIVE"
5. **Suppression Cascade**: Suppression des associations de services lors de la suppression du coiffeur
6. **Audit Trail**: Toutes les modifications sont enregistrées pour l'audit

---

**Dernière mise à jour**: 7 janvier 2026
**Version API**: 2.1
