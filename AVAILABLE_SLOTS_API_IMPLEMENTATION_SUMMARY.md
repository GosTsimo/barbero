# API Available Slots - Résumé de Mise en Œuvre

## 📋 Vue d'Ensemble

Une nouvelle API a été créée pour récupérer les créneaux disponibles pour un barber spécifique dans un salon, pour un service spécifique et à une date donnée.

## 🔗 Endpoints Créés

### Route Principale
```
GET /api/v1/client/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date=YYYY-MM-DD
```

### Route Alternative (Legacy Alias)
```
GET /api/v1/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date=YYYY-MM-DD
```

## 📁 Fichiers Modifiés

### 1. Controller
**Fichier:** `app/Http/Controllers/API/V1/Client/SalonController.php`

**Méthode ajoutée:** `getAvailableSlots($salonId, $serviceId, $barberId, Request $request)`

**Fonctionnalités:**
- ✅ Validation des paramètres (date obligatoire, format YYYY-MM-DD, futur ou aujourd'hui)
- ✅ Vérification que le salon existe et est actif
- ✅ Vérification que le service appartient au salon
- ✅ Vérification que le barber existe, est actif et travaille au salon
- ✅ Vérification que le barber offre le service sélectionné
- ✅ Récupération des heures de travail du barber pour le jour sélectionné
- ✅ Récupération des réservations existantes (excluant CANCELLED et NO_SHOW)
- ✅ Calcul des créneaux disponibles (30 minutes par défaut)
- ✅ Vérification du chevauchement avec les réservations existantes
- ✅ Gestion complète des erreurs (404, 422, 500)
- ✅ Logs détaillés avec emoji prefixes (mode debug)
- ✅ Gestion des types Carbon vs String pour les heures de travail

### 2. Routes
**Fichier:** `routes/api.php`

**Routes ajoutées:**
1. Dans le groupe `v1/client/salons`:
   ```php
   Route::get('/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots', [SalonController::class, 'getAvailableSlots'])
       ->middleware('throttle:public')
       ->name('available-slots');
   ```

2. Dans le groupe `v1/salons` (legacy alias):
   ```php
   Route::get('/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots', [SalonController::class, 'getAvailableSlots'])
       ->middleware('throttle:public')
       ->name('available-slots');
   ```

**Position:** Placées AVANT les routes paramétrées `{salonId}` pour éviter les conflits de routing

## 📚 Documentation Créée

### 1. AVAILABLE_SLOTS_API_DOCUMENTATION.md
Documentation complète incluant:
- ✅ Description de l'endpoint
- ✅ Paramètres requis et optionnels
- ✅ Codes HTTP et réponses
- ✅ Exemples d'utilisation (cURL, JavaScript, TypeScript)
- ✅ Flux complet recommandé avec les autres APIs
- ✅ Notes importantes sur timezone, performance, debug
- ✅ Logique de calcul des créneaux avec exemples

### 2. AVAILABLE_SLOTS_POSTMAN.json
Collection Postman incluant:
- ✅ Requête de base
- ✅ Requête avec date aujourd'hui
- ✅ Requête avec date demain
- ✅ Route legacy alias
- ✅ Test avec date passée (doit échouer)
- ✅ Test sans paramètre date (doit échouer)
- ✅ Test avec salon inexistant (doit échouer)
- ✅ Test avec barber inexistant (doit échouer)

Variables Postman:
- `base_url`: URL de base de l'API
- `today`: Variable pour la date d'aujourd'hui
- `tomorrow`: Variable pour la date de demain

### 3. test_available_slots_api.sh
Script Bash de test incluant:
- ✅ 6 tests différents
- ✅ Sortie colorée et formatée
- ✅ Paramètres configurables
- ✅ Gestion de base de curl et jq

Usage:
```bash
./test_available_slots_api.sh [salon_id] [service_id] [barber_id] [date]
```

## 🧪 Logique Implémentée

### Validation
1. **Date:**
   - Requis (obligatoire)
   - Format: YYYY-MM-DD
   - Doit être égal ou après aujourd'hui

2. **Salon:**
   - Doit exister en base
   - Doit être actif (`is_active = true`)
   - Doit avoir le statut APPROVED

3. **Service:**
   - Doit exister en base
   - Doit appartenir au salon fourni

4. **Barber:**
   - Doit exister en base
   - Doit être actif (`status = 'active'`)
   - Doit travailler au salon fourni (`id_salon = salonId`)
   - Doit offrir le service sélectionné

### Calcul des Créneaux
1. Récupère les heures de travail du barber pour le jour de la semaine
2. Crée des créneaux de 30 minutes à partir de l'heure de début
3. Récupère toutes les réservations du barber pour cette date (sauf CANCELLED/NO_SHOW)
4. Pour chaque créneau, vérifie qu'il n'y a pas de chevauchement avec une réservation
5. Retourne seulement les créneaux disponibles

### Gestion des Cas Spéciaux
- **Pas d'heures de travail:** Retourne un message informatif avec 0 créneaux
- **Complètement réservé:** Retourne un message informatif avec 0 créneaux
- **Service avec durée > 30 min:** Les créneaux restent en 30 min, mais la vérification tient compte de la durée réelle

## 📊 Exemple de Réponse

### Succès (avec créneaux)
```json
{
  "success": true,
  "message": "Créneaux disponibles récupérés avec succès",
  "data": {
    "id_salon": 12,
    "id_service": 15,
    "id_barber": 6,
    "service_name": "Coupe Homme",
    "service_duration": 30,
    "barber_name": "Meddd",
    "date": "2026-02-04",
    "working_hours": {
      "start": "09:00",
      "end": "18:00"
    },
    "available_slots": [
      {"start_time": "09:00", "end_time": "09:30"},
      {"start_time": "09:30", "end_time": "10:00"},
      {"start_time": "10:00", "end_time": "10:30"},
      {"start_time": "14:00", "end_time": "14:30"}
    ],
    "total_slots": 4
  },
  "debug": null
}
```

### Succès (sans créneaux)
```json
{
  "success": true,
  "message": "Le barber ne travaille pas ce jour-là",
  "data": {
    "id_salon": 12,
    "id_service": 15,
    "id_barber": 6,
    "barber_name": "Meddd",
    "date": "2026-02-04",
    "available_slots": [],
    "total_slots": 0
  },
  "debug": null
}
```

### Erreurs
- **404:** Salon, service ou barber non trouvé
- **422:** Paramètres invalides (date mal formée, date passée)
- **500:** Erreur serveur (avec détails en mode debug)

## 🔄 Flux d'Utilisation Complet

1. **Lister les salons**
   ```
   GET /api/v1/client/salons
   ```

2. **Récupérer les services du salon**
   ```
   GET /api/v1/client/salons/{salonId}/services
   ```

3. **Récupérer les barbers disponibles pour un service**
   ```
   GET /api/v1/client/salons/{salonId}/available-barbers?service_id={serviceId}
   ```

4. **Récupérer les créneaux disponibles pour un barber** ← **NOUVELLE**
   ```
   GET /api/v1/client/salons/{salonId}/services/{serviceId}/barbers/{barberId}/available-slots?date={date}
   ```

5. **Créer une réservation**
   ```
   POST /api/v1/client/reservations
   ```

## 🛡️ Sécurité

- ✅ Route publique (pas d'authentification requise) - approprié pour afficher les créneaux au client
- ✅ Throttling appliqué (`throttle:public`)
- ✅ Validation stricte de tous les paramètres
- ✅ Vérification que le barber travaille bien au salon
- ✅ Exclusion des réservations annulées et no-show
- ✅ Gestion des exceptions avec logging détaillé

## 🐛 Debugging

En mode `APP_DEBUG=true`, la réponse inclut un array `debug` avec des logs détaillés:

```json
{
  "debug": [
    "🔄 getAvailableSlots: Starting (salonId=12, serviceId=15, barberId=6)",
    "🔍 getAvailableSlots: Validating parameters...",
    "✅ getAvailableSlots: Parameters validated (date=2026-02-04)",
    "✅ getAvailableSlots: Salon found (id_salon=12, name=Moed)",
    "✅ getAvailableSlots: Service found (id_service=15, name=Coupe Homme, duration=30min)",
    "✅ getAvailableSlots: Barber found (id_barber=6, name=Meddd)",
    "✅ getAvailableSlots: Barber offers this service",
    "🔍 getAvailableSlots: Getting working hours for tuesday",
    "✅ getAvailableSlots: Working hours found (start=09:00, end=18:00)",
    "✅ getAvailableSlots: Parsed working hours (9:0 - 18:0)",
    "🔍 getAvailableSlots: Generating time slots...",
    "✅ getAvailableSlots: Found 2 reservation(s) for this date",
    "✅ getAvailableSlots: Generated 12 available slot(s)",
    "🎉 getAvailableSlots: Completed successfully"
  ]
}
```

## ⚡ Performance

- ✅ Utilise eager loading des relations (`with`)
- ✅ Filtres SQL directement en base pour réduire les données
- ✅ Pas de cache appliqué (approprié car les créneaux changent souvent)
- ✅ Queries optimisées avec whereHas pour les filtres complexes

## 📝 Fichiers Créés/Modifiés

| Fichier | Action | Description |
|---------|--------|-------------|
| `app/Http/Controllers/API/V1/Client/SalonController.php` | Modifié | Ajout de la méthode `getAvailableSlots()` |
| `routes/api.php` | Modifié | Ajout des routes pour available-slots |
| `AVAILABLE_SLOTS_API_DOCUMENTATION.md` | Créé | Documentation complète de l'API |
| `AVAILABLE_SLOTS_POSTMAN.json` | Créé | Collection Postman pour tester |
| `test_available_slots_api.sh` | Créé | Script Bash pour tester |
| `AVAILABLE_SLOTS_API_IMPLEMENTATION_SUMMARY.md` | Créé | Ce fichier |

## ✅ Validation

Avant de déployer, vérifier:

- [ ] Code sans erreurs (check errors)
- [ ] Les routes sont enregistrées correctement (`php artisan route:list`)
- [ ] Les validations fonctionnent avec des paramètres invalides
- [ ] Les cas d'erreur retournent les bons codes HTTP
- [ ] Les logs apparaissent en mode debug
- [ ] Les créneaux sont correctement calculés
- [ ] Les réservations existantes sont bien exclues
- [ ] La timezone est correcte
- [ ] Le chevauchement des créneaux fonctionne correctement

## 🚀 Prochaines Étapes

1. Tester l'API avec les scripts/Postman
2. Vérifier que les heures de travail sont correctement configurées en base
3. Vérifier que les réservations sont correctement liées aux barbers
4. Vérifier que les services ont une durée configurée
5. Tester différentes dates (aujourd'hui, demain, date future)
6. Tester avec des données réelles du salon 12

## 📞 Support

Pour des questions ou problèmes:
- Voir la documentation: `AVAILABLE_SLOTS_API_DOCUMENTATION.md`
- Vérifier les logs en mode debug
- Consulter les exemples Postman
- Exécuter le script de test

---

**Créé le:** 2026-02-04  
**Version:** 1.0  
**Status:** ✅ Prêt pour test
