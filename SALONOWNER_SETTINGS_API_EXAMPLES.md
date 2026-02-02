# 🔧 SalonOwner Settings API - Exemples d'Utilisation

## Base URL
```
https://api.barbero.local/api/v1/salon-owner/settings
```

## Authentification
Tous les endpoints requièrent un token Sanctum:
```
Authorization: Bearer {TOKEN}
Content-Type: application/json
```

---

## 1. GET - Récupérer tous les paramètres

### Requête
```bash
curl -X GET "https://api.barbero.local/api/v1/salon-owner/settings" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json"
```

### Réponse (200 OK)
```json
{
  "success": true,
  "message": "Paramètres du salon récupérés avec succès",
  "data": {
    "general": {
      "name": "Barbero Style",
      "description": "Salon de coiffure moderne et convivial",
      "phone": "+33612345678",
      "email": "contact@barbero.com",
      "website": "https://barbero.com",
      "timezone": "Africa/Casablanca",
      "currency": "EUR",
      "price_range": "moderate",
      "capacity": 15
    },
    "booking": {
      "booking_lead_time_hours": 24,
      "cancellation_window_hours": 2,
      "auto_confirm_bookings": true,
      "walk_in_enabled": false,
      "min_booking_delay_hours": 1,
      "slot_duration_minutes": 30,
      "max_bookings_per_slot": 2,
      "max_bookings_per_day": 20,
      "same_day_booking_allowed": true,
      "consecutive_bookings_allowed": true,
      "require_client_confirmation": false,
      "send_auto_reminder_before_hours": 24,
      "send_reminder_sms": true,
      "send_reminder_email": true
    },
    "notification": {
      "id_notification_preference": 5,
      "id_user": 1,
      "emailNotifications": {
        "enabled": true,
        "categories": {
          "newBooking": true,
          "bookingCancelled": true,
          "bookingRescheduled": true,
          "reminderBefore": true,
          "clientMessage": true,
          "promotions": false
        }
      },
      "smsNotifications": {
        "enabled": true,
        "categories": {
          "newBooking": true,
          "bookingCancelled": false,
          "bookingRescheduled": false,
          "reminderBefore": true,
          "clientMessage": false,
          "promotions": false
        }
      },
      "pushNotifications": {
        "enabled": true,
        "categories": {
          "newBooking": true,
          "bookingCancelled": true,
          "bookingRescheduled": true,
          "reminderBefore": true,
          "clientMessage": true,
          "promotions": true
        }
      },
      "inAppNotifications": {
        "enabled": true,
        "soundEnabled": true,
        "vibrationEnabled": true
      },
      "quietHours": {
        "enabled": false,
        "startTime": null,
        "endTime": null
      }
    },
    "payment": {
      "accepted_payment_methods": ["card", "cash"],
      "automatic_payment": false,
      "refund_allowed": true,
      "auto_generate_invoice": true
    }
  },
  "timestamp": "2026-02-01T20:30:00Z"
}
```

### Erreurs Possibles
```json
{
  "success": false,
  "message": "Non authentifié",
  "data": null,
  "timestamp": "2026-02-01T20:30:00Z"
}
```

---

## 2. PUT - Mettre à jour les paramètres généraux

### Requête
```bash
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/general" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Barbero Deluxe",
    "description": "Salon premium de coiffure et barberie",
    "phone": "+33698765432",
    "email": "premium@barbero.com",
    "website": "https://premium.barbero.com",
    "timezone": "Europe/Paris",
    "currency": "EUR",
    "price_range": "luxury",
    "capacity": 20,
    "instagram_url": "https://instagram.com/barbero_deluxe",
    "facebook_url": "https://facebook.com/barbero.deluxe"
  }'
```

### Réponse (200 OK)
```json
{
  "success": true,
  "message": "Paramètres généraux du salon mis à jour avec succès",
  "data": {
    "name": "Barbero Deluxe",
    "description": "Salon premium de coiffure et barberie",
    "phone": "+33698765432",
    "email": "premium@barbero.com",
    "website": "https://premium.barbero.com",
    "timezone": "Europe/Paris",
    "currency": "EUR",
    "price_range": "luxury",
    "capacity": 20
  },
  "timestamp": "2026-02-01T20:31:00Z"
}
```

### Validations
```json
{
  "success": false,
  "message": "Les données fournies sont invalides",
  "errors": {
    "phone": ["Le numéro de téléphone est invalide"],
    "email": ["L'email est invalide"],
    "currency": ["Le code devise doit contenir exactement 3 caractères"],
    "price_range": ["La gamme de prix doit être: budget, moderate, expensive ou luxury"]
  }
}
```

---

## 3. PUT - Mettre à jour les paramètres de réservation

### Requête
```bash
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/booking" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "booking_lead_time_hours": 48,
    "cancellation_window_hours": 4,
    "auto_confirm_bookings": false,
    "walk_in_enabled": true,
    "min_booking_delay_hours": 2,
    "slot_duration_minutes": 45,
    "max_bookings_per_slot": 3,
    "max_bookings_per_day": 25,
    "same_day_booking_allowed": false,
    "consecutive_bookings_allowed": true,
    "require_client_confirmation": true,
    "send_auto_reminder_before_hours": 48,
    "send_reminder_sms": true,
    "send_reminder_email": true
  }'
```

### Réponse (200 OK)
```json
{
  "success": true,
  "message": "Paramètres de réservation du salon mis à jour avec succès",
  "data": {
    "walk_in_enabled": true,
    "min_booking_delay_hours": 2,
    "slot_duration_minutes": 45,
    "max_bookings_per_slot": 3,
    "max_bookings_per_day": 25,
    "same_day_booking_allowed": false,
    "consecutive_bookings_allowed": true,
    "require_client_confirmation": true,
    "send_auto_reminder_before_hours": 48,
    "send_reminder_sms": true,
    "send_reminder_email": true
  },
  "timestamp": "2026-02-01T20:32:00Z"
}
```

---

## 4. PUT - Mettre à jour les paramètres de notification

### Requête Simple
```bash
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/notifications" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "emailNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": true,
        "bookingRescheduled": true,
        "reminderBefore": true,
        "clientMessage": true,
        "promotions": true
      }
    },
    "smsNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": false,
        "bookingRescheduled": false,
        "reminderBefore": true,
        "clientMessage": false,
        "promotions": false
      }
    },
    "quietHours": {
      "enabled": true,
      "startTime": "22:00",
      "endTime": "08:00"
    },
    "reminderTimeBeforeHours": 24
  }'
```

### Requête Complète (Toutes les notifications)
```bash
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/notifications" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "emailNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": true,
        "bookingRescheduled": true,
        "reminderBefore": true,
        "clientMessage": true,
        "promotions": false
      }
    },
    "smsNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": false,
        "bookingRescheduled": false,
        "reminderBefore": true,
        "clientMessage": false,
        "promotions": false
      }
    },
    "pushNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": true,
        "bookingRescheduled": true,
        "reminderBefore": true,
        "clientMessage": true,
        "promotions": true
      }
    },
    "inAppNotifications": {
      "enabled": true,
      "soundEnabled": true,
      "vibrationEnabled": true
    },
    "quietHours": {
      "enabled": true,
      "startTime": "22:00",
      "endTime": "08:00"
    },
    "reminderTimeBeforeHours": 24,
    "notificationFrequency": "immediately",
    "doNotDisturbEnabled": false
  }'
```

### Réponse (200 OK)
```json
{
  "success": true,
  "message": "Paramètres de notification du salon mis à jour avec succès",
  "data": {
    "id_notification_preference": 5,
    "id_user": 1,
    "emailNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": true,
        "bookingRescheduled": true,
        "reminderBefore": true,
        "clientMessage": true,
        "promotions": false
      }
    },
    "smsNotifications": {
      "enabled": true,
      "categories": {
        "newBooking": true,
        "bookingCancelled": false,
        "bookingRescheduled": false,
        "reminderBefore": true,
        "clientMessage": false,
        "promotions": false
      }
    },
    "quietHours": {
      "enabled": true,
      "startTime": "22:00",
      "endTime": "08:00"
    }
  },
  "timestamp": "2026-02-01T20:33:00Z"
}
```

---

## 5. PUT - Mettre à jour les paramètres de paiement

### Requête
```bash
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/payment" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "accepted_payment_methods": ["card", "cash", "mobile_money"],
    "automatic_payment": true,
    "payment_terms_days": 30,
    "require_deposit": true,
    "deposit_percentage": 25,
    "refund_allowed": true,
    "refund_deadline_hours": 48,
    "auto_generate_invoice": true,
    "invoice_prefix": "BBR",
    "invoice_notes": "Merci pour votre confiance!",
    "minimum_payment_amount": 50,
    "maximum_payment_amount": 5000,
    "daily_payment_limit": 10000,
    "payment_gateway": "stripe",
    "commission_percentage": 2.5,
    "transaction_fee_type": "percentage",
    "transaction_fee_amount": 1.5,
    "late_payment_enabled": true,
    "late_payment_fee_percentage": 5,
    "late_payment_days": 15,
    "bank_account_name": "Barbero SARL",
    "bank_name": "BNP Paribas",
    "bank_account_number": "12345678901234567890",
    "bank_routing_number": "12345"
  }'
```

### Réponse (200 OK)
```json
{
  "success": true,
  "message": "Paramètres de paiement du salon mis à jour avec succès",
  "data": {
    "accepted_payment_methods": ["card", "cash", "mobile_money"],
    "automatic_payment": true,
    "payment_terms_days": 30,
    "require_deposit": true,
    "deposit_percentage": 25,
    "refund_allowed": true,
    "refund_deadline_hours": 48,
    "auto_generate_invoice": true,
    "invoice_prefix": "BBR",
    "invoice_notes": "Merci pour votre confiance!",
    "minimum_payment_amount": 50,
    "maximum_payment_amount": 5000,
    "daily_payment_limit": 10000,
    "bank_account_name": "Barbero SARL",
    "bank_name": "BNP Paribas",
    "bank_account_number": "12345678901234567890",
    "bank_routing_number": "12345",
    "payment_gateway": "stripe",
    "commission_percentage": 2.5,
    "transaction_fee_type": "percentage",
    "transaction_fee_amount": 1.5,
    "late_payment_enabled": true,
    "late_payment_fee_percentage": 5,
    "late_payment_days": 15
  },
  "timestamp": "2026-02-01T20:34:00Z"
}
```

### Validations
```json
{
  "success": false,
  "message": "Les données fournies sont invalides",
  "errors": {
    "accepted_payment_methods": ["Vous devez accepter au moins une méthode de paiement"],
    "accepted_payment_methods.0": ["La méthode de paiement doit être: card, cash, mobile_money, bank_transfer ou check"],
    "deposit_percentage": ["Le pourcentage de dépôt doit être entre 0 et 100"],
    "commission_percentage": ["Le pourcentage de commission doit être entre 0 et 100"],
    "payment_gateway": ["La passerelle de paiement doit être: stripe, paypal, square ou custom"]
  }
}
```

---

## 🔐 Codes d'Erreur

| Code | Message | Cause |
|------|---------|-------|
| 200 | Success | Opération réussie |
| 401 | Non authentifié | Token Sanctum manquant ou invalide |
| 404 | Salon non trouvé | Le propriétaire n'a pas de salon |
| 422 | Validation échouée | Données invalides (voir field `errors`) |
| 500 | Erreur serveur | Exception non gérée |

---

## 📝 Notes Importantes

### Mise à Jour Partielle
Tous les paramètres sont optionnels. Vous pouvez mettre à jour seulement les champs nécessaires:

```bash
# ✅ Valide - Met à jour seulement le nom
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/general" \
  -d '{"name": "Nouveau Nom"}'

# ✅ Valide - Met à jour seulement les emails
curl -X PUT "https://api.barbero.local/api/v1/salon-owner/settings/notifications" \
  -d '{"emailNotifications": {"enabled": false}}'
```

### Logging des Modifications
Toutes les modifications sont enregistrées dans la table `activity_logs`:
- Action: `update_general_settings`, `update_booking_settings`, etc.
- Contexte: id_owner, id_salon, champs modifiés
- Timestamp: Date/heure exacte de modification
- NOTE: Les clés API sensibles ne sont pas loggées

### Timezone Valides
```
Africa/Casablanca, Africa/Dakar, Europe/Paris, Europe/London, 
America/New_York, Asia/Tokyo, Australia/Sydney, etc.
```

Voir: https://www.php.net/manual/en/timezones.php

---

## 🧪 Tests Postman

### Collection Import
```
1. Créer nouvelle collection "SalonOwner Settings"
2. Importer les 5 endpoints avec exemples above
3. Ajouter variable {{token}} pour le token Sanctum
4. Exécuter les tests en séquence
```

---

**Version:** 1.0  
**Dernière mise à jour:** 2026-02-01  
**Status:** ✅ Production Ready
