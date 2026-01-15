# 📊 Barber Dashboard Test Data Seeder

Ce seeder ajoute des données de test complètes pour le barbier "simoo" et affiche le dashboard correctement avec des données réalistes.

## 🚀 Utilisation

### Exécuter le seeder
```bash
php artisan db:seed
# ou spécifiquement:
php artisan db:seed --class=BarberDashboardTestDataSeeder
```

### Réinitialiser la base de données avec les seeders
```bash
php artisan migrate:fresh --seed
```

## 📋 Données créées

Le seeder crée automatiquement:

### 1. **Utilisateur Barbier**
- **Nom:** simoo
- **Email:** simoo@test.com
- **Mot de passe:** password
- **Rôle:** barber (+ client)

### 2. **Salon**
- **Nom:** Barbero Premium Paris
- **Lieu:** 123 Rue de la Paix, Paris 75000
- **Horaires:** Lundi-Samedi 9h-19h (Dimanche fermé)

### 3. **Services**
- Coupe Premium: 45€ (30 min)
- Taille de Barbe: 25€ (20 min)
- Coupe + Barbe: 65€ (45 min)

### 4. **Clients de Test**
- Kylian Mbappé
- Omar Sy
- Zinedine Zidane
- Antoine Griezmann
- N'Golo Kanté

### 5. **Réservations**
- **Aujourd'hui (3 rendez-vous):**
  - 14:30 - Kylian Mbappé - Coupe + Barbe (confirmé, payé)
  - 15:15 - Omar Sy - Taille de Barbe (en attente)
  - 16:00 - Zinedine Zidane - Coupe (confirmé, payé)

- **Réservations en attente:**
  - 16/01 10:00 - Antoine Griezmann - Coupe Premium
  - 17/01 14:30 - N'Golo Kanté - Coupe + Barbe

- **Réservations complétées (7 derniers jours):**
  - Lundi: 90€
  - Dimanche: 110€
  - Samedi: 135€
  - Vendredi: 75€

### 6. **Avis/Reviews**
- 4 avis positifs (5 étoiles) avec commentaires

## 📊 Résultat du Dashboard

Après l'exécution du seeder, le dashboard affichera:

```json
{
  "success": true,
  "data": {
    "profile": {
      "id": 4,
      "name": "simoo",
      "rating": 5.0,
      "review_count": 4,
      "followers_count": 1,
      "total_bookings_count": 7,
      "specialties": ["Coupe Premium", "Taille de Barbe", "Coupe + Barbe"]
    },
    "daily_stats": {
      "date": "2026-01-15",
      "reservations_count": 3,
      "walk_ins_count": 0,
      "revenue": 135.00,
      "completion_rate": 33,
      "booking_rate": 42,
      "no_show_rate": 0,
      "daily_objective_amount": 2000
    },
    "appointments_today": [
      {
        "id": 1,
        "time": "14:30",
        "duration": "45m",
        "client_name": "Kylian Mbappé",
        "service_name": "Coupe + Barbe",
        "status": "confirmed",
        "is_paid": true
      },
      ...
    ],
    "pending_reservations": [
      {
        "client_name": "Antoine Griezmann",
        "service_name": "Coupe Premium",
        "requested_date": "2026-01-16",
        "requested_time": "10:00"
      },
      ...
    ],
    "notifications": [...],
    "revenue_chart": [...]
  }
}
```

## 🔧 Personnalisation

Pour modifier les données de test, éditez le fichier:
```
database/seeders/BarberDashboardTestDataSeeder.php
```

Vous pouvez changer:
- Les noms des clients
- Les horaires du salon
- Les prix des services
- Les heures des rendez-vous
- etc.

## 🧹 Nettoyer les données de test

Si vous voulez supprimer uniquement les données de test du seeder, vous pouvez exécuter:
```bash
php artisan migrate:fresh --seed
```

Cela réinitialise la base de données et applique tous les seeders.

## ✅ Vérification

Après l'exécution, vérifiez que les données sont bien créées:
```bash
# Vérifier les réservations
SELECT * FROM reservations WHERE id_client IN (SELECT id_clients FROM clients);

# Vérifier les services du barbier
SELECT * FROM barber_services WHERE id_barber = 4;

# Vérifier les avis
SELECT * FROM reviews WHERE id_barber = 4;
```

## 🎯 Prochaines étapes

1. Connectez-vous avec: `simoo@test.com / password`
2. Appelez l'endpoint: `GET /api/barber/dashboard`
3. Vous verrez des données complètes et réalistes sur votre dashboard!
