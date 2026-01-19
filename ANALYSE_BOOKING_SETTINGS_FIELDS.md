# 📊 Analyse des champs manquants pour les paramètres de réservation

## 🎯 Champs recherchés vs Champs existants

```json
{
    "minBookingDelay": "24h",
    "maxBookingsPerDay": 15,
    "cancellationDelay": "48h",
    "walkInEnabled": false,
    "reminderSettings": {
        "sms": true,
        "email": true,
        "push": true,
        "timeBeforeAppointment": 24
    }
}
```

---

## ✅ Champs qui existent

| Champ | Trouvé dans | Détails |
|-------|-------------|---------|
| `maxBookingsPerDay` | `Barber` | `max_daily_appointments` (INT) |
| `cancellationDelay` | `Salon` | `cancellation_window_hours` (INT en heures) |
| `reminderSettings.sms` | `UserPreference` | `sms_reminders` (BOOLEAN) |
| `reminderSettings.email` | `UserPreference` | `email_updates` (BOOLEAN) |

---

## ❌ Champs qui manquent

### 1. **minBookingDelay** ❌
- **Où le mettre:** `Barber` model ou `Salon` model
- **Type:** Integer (heures) ou String (format duration)
- **Description:** Délai minimum avant de pouvoir réserver
- **Exemple:** 24 heures = pas de réservation le jour même

### 2. **walkInEnabled** ❌
- **Où le mettre:** `Barber` model ou `Salon` model
- **Type:** Boolean
- **Description:** Autorise-t-il les walk-ins (clients sans rendez-vous)?

### 3. **reminderSettings.push** ❌
- **Où le mettre:** `UserPreference` model
- **Type:** Boolean
- **Description:** Notifications push avant les rendez-vous

### 4. **reminderSettings.timeBeforeAppointment** ❌
- **Où le mettre:** `UserPreference` model ou nouveau model `ReminderPreference`
- **Type:** Integer (heures)
- **Description:** À combien de temps avant de rappeler?
- **Actuellement:** Pas de champ pour contrôler QUAND rappeler (seulement si)

---

## 🔧 Recommandations

### Option 1: Ajouter des champs au Barber model
```php
// Dans la migration barbers table:
$table->integer('min_booking_delay_hours')->default(24); // Défaut 24h
$table->boolean('walk_in_enabled')->default(false);
```

### Option 2: Ajouter des champs au Salon model
```php
// Dans la migration salons table:
$table->integer('min_booking_delay_hours')->default(24);
$table->boolean('walk_in_enabled')->default(false);
```

### Option 3: Créer un nouveau model `BarberSettings`
```php
// Table: barber_settings
$table->id('id_barber_setting');
$table->unsignedBigInteger('id_barber');
$table->integer('min_booking_delay_hours')->default(24);
$table->integer('max_bookings_per_day')->default(10);
$table->integer('cancellation_delay_hours')->default(48);
$table->boolean('walk_in_enabled')->default(false);
```

### Option 4: Améliorer UserPreference
```php
// Ajouter à user_preferences table:
$table->boolean('push_notifications')->default(true);
$table->integer('reminder_time_hours')->default(24); // Rappeler 24h avant
```

---

## 📋 Champs existants similaires

### Barber model
```php
'max_daily_appointments' // ✓ maxBookingsPerDay
```

### Salon model
```php
'cancellation_window_hours' // ✓ cancellationDelay (en heures)
```

### UserPreference model
```php
'sms_reminders'        // ✓ reminderSettings.sms
'email_updates'        // ✓ reminderSettings.email
// Manquent:
// - 'push_notifications'
// - 'reminder_time_hours'
```

---

## 🚀 Plan d'action recommandé

### 1. **Court terme:** Ajouter à UserPreference
```php
// Ajouter à user_preferences:
- push_notifications (boolean)
- reminder_time_hours (integer, défaut 24)
```

### 2. **Moyen terme:** Ajouter à Barber ou Salon
```php
// Ajouter à barbers ou salons:
- min_booking_delay_hours (integer, défaut 24)
- walk_in_enabled (boolean, défaut false)
```

### 3. **Long terme (Optionnel):** Créer BarberSettings model
- Pour avoir plus de flexibilité
- Permet de changer les settings sans modifier barber/salon
- Meilleure séparation des responsabilités

---

## 📊 Résumé

| Fonctionnalité | Status | Modèle | Champ |
|---|---|---|---|
| Min Booking Delay | ❌ MANQUE | Barber/Salon | `min_booking_delay_hours` |
| Max Bookings Per Day | ✅ EXISTE | Barber | `max_daily_appointments` |
| Cancellation Delay | ✅ EXISTE | Salon | `cancellation_window_hours` |
| Walk-In Enabled | ❌ MANQUE | Barber/Salon | `walk_in_enabled` |
| SMS Reminders | ✅ EXISTE | UserPreference | `sms_reminders` |
| Email Reminders | ✅ EXISTE | UserPreference | `email_updates` |
| Push Notifications | ❌ MANQUE | UserPreference | `push_notifications` |
| Reminder Time | ❌ MANQUE | UserPreference | `reminder_time_hours` |

---

## 💡 Suggestion finale

**Je recommande d'ajouter ces 4 champs manquants:**

1. **Barber model:**
   - `min_booking_delay_hours` (int, default 24)
   - `walk_in_enabled` (boolean, default false)

2. **UserPreference model:**
   - `push_notifications` (boolean, default true)
   - `reminder_time_hours` (int, default 24)

C'est la solution la plus simple et la moins intrusive! ✅
