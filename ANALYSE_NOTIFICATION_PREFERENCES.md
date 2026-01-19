# 🔔 Analyse des paramètres de notifications

## 🎯 Structure recherchée

```json
{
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
        "categories": { ... }
    },
    "pushNotifications": {
        "enabled": true,
        "categories": { ... }
    },
    "inAppNotifications": {
        "enabled": true,
        "soundEnabled": true,
        "vibrationEnabled": true
    },
    "quietHours": {
        "enabled": false,
        "startTime": "22:00",
        "endTime": "08:00"
    }
}
```

---

## ✅ Ce qui existe dans UserPreference

| Champ | Trouvé | Type | Valeur |
|-------|--------|------|--------|
| `emailNotifications.enabled` | ✅ | BOOLEAN | `email_updates` |
| `smsNotifications.enabled` | ✅ | BOOLEAN | `sms_reminders` |
| `notifications` (global) | ✅ | BOOLEAN | `notifications` |
| `promotional_offers` | ✅ | BOOLEAN | Pour les promos |

---

## ❌ Ce qui MANQUE COMPLÈTEMENT

### 1. **emailNotifications.categories** ❌
- `newBooking`
- `bookingCancelled`
- `bookingRescheduled`
- `reminderBefore`
- `clientMessage`
- `promotions`

### 2. **smsNotifications.categories** ❌
- Même structure que email

### 3. **pushNotifications** ❌
- `enabled`
- `categories` avec 6 sous-champs

### 4. **inAppNotifications** ❌
- `enabled`
- `soundEnabled`
- `vibrationEnabled`

### 5. **quietHours** ❌
- `enabled`
- `startTime`
- `endTime`

---

## 📊 Comparaison complète

| Fonctionnalité | Status | Modèle | Champ DB |
|---|---|---|---|
| Email enabled | ✅ | UserPreference | `email_updates` |
| SMS enabled | ✅ | UserPreference | `sms_reminders` |
| Push enabled | ❌ MANQUE | - | - |
| Email categories | ❌ MANQUE | - | - |
| SMS categories | ❌ MANQUE | - | - |
| Push categories | ❌ MANQUE | - | - |
| In-App notifications | ❌ MANQUE | - | - |
| Sound enabled | ❌ MANQUE | - | - |
| Vibration enabled | ❌ MANQUE | - | - |
| Quiet hours | ❌ MANQUE | - | - |

---

## 🚀 Solution recommandée

**Créer un nouveau model: `NotificationPreference`**

### Table: `notification_preferences`

```sql
CREATE TABLE notification_preferences (
    id_notification_preference BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_user BIGINT UNSIGNED NOT NULL,
    
    -- Email
    email_enabled BOOLEAN DEFAULT true,
    email_new_booking BOOLEAN DEFAULT true,
    email_booking_cancelled BOOLEAN DEFAULT true,
    email_booking_rescheduled BOOLEAN DEFAULT true,
    email_reminder_before BOOLEAN DEFAULT true,
    email_client_message BOOLEAN DEFAULT true,
    email_promotions BOOLEAN DEFAULT false,
    
    -- SMS
    sms_enabled BOOLEAN DEFAULT true,
    sms_new_booking BOOLEAN DEFAULT true,
    sms_booking_cancelled BOOLEAN DEFAULT true,
    sms_booking_rescheduled BOOLEAN DEFAULT true,
    sms_reminder_before BOOLEAN DEFAULT true,
    sms_client_message BOOLEAN DEFAULT false,
    sms_promotions BOOLEAN DEFAULT false,
    
    -- Push
    push_enabled BOOLEAN DEFAULT true,
    push_new_booking BOOLEAN DEFAULT true,
    push_booking_cancelled BOOLEAN DEFAULT true,
    push_booking_rescheduled BOOLEAN DEFAULT true,
    push_reminder_before BOOLEAN DEFAULT true,
    push_client_message BOOLEAN DEFAULT true,
    push_promotions BOOLEAN DEFAULT true,
    
    -- In-App
    in_app_enabled BOOLEAN DEFAULT true,
    in_app_sound_enabled BOOLEAN DEFAULT true,
    in_app_vibration_enabled BOOLEAN DEFAULT true,
    
    -- Quiet Hours
    quiet_hours_enabled BOOLEAN DEFAULT false,
    quiet_hours_start_time TIME NULL,
    quiet_hours_end_time TIME NULL,
    
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);
```

### Model: `NotificationPreference`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    protected $table = 'notification_preferences';
    protected $primaryKey = 'id_notification_preference';

    protected $casts = [
        'email_enabled' => 'bool',
        'email_new_booking' => 'bool',
        'email_booking_cancelled' => 'bool',
        'email_booking_rescheduled' => 'bool',
        'email_reminder_before' => 'bool',
        'email_client_message' => 'bool',
        'email_promotions' => 'bool',
        
        'sms_enabled' => 'bool',
        'sms_new_booking' => 'bool',
        'sms_booking_cancelled' => 'bool',
        'sms_booking_rescheduled' => 'bool',
        'sms_reminder_before' => 'bool',
        'sms_client_message' => 'bool',
        'sms_promotions' => 'bool',
        
        'push_enabled' => 'bool',
        'push_new_booking' => 'bool',
        'push_booking_cancelled' => 'bool',
        'push_booking_rescheduled' => 'bool',
        'push_reminder_before' => 'bool',
        'push_client_message' => 'bool',
        'push_promotions' => 'bool',
        
        'in_app_enabled' => 'bool',
        'in_app_sound_enabled' => 'bool',
        'in_app_vibration_enabled' => 'bool',
        
        'quiet_hours_enabled' => 'bool',
    ];

    protected $fillable = [
        'id_user',
        'email_enabled', 'email_new_booking', 'email_booking_cancelled',
        'email_booking_rescheduled', 'email_reminder_before', 'email_client_message',
        'email_promotions',
        'sms_enabled', 'sms_new_booking', 'sms_booking_cancelled',
        'sms_booking_rescheduled', 'sms_reminder_before', 'sms_client_message',
        'sms_promotions',
        'push_enabled', 'push_new_booking', 'push_booking_cancelled',
        'push_booking_rescheduled', 'push_reminder_before', 'push_client_message',
        'push_promotions',
        'in_app_enabled', 'in_app_sound_enabled', 'in_app_vibration_enabled',
        'quiet_hours_enabled', 'quiet_hours_start_time', 'quiet_hours_end_time',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    // Helper methods
    public function toArray()
    {
        return [
            'emailNotifications' => [
                'enabled' => $this->email_enabled,
                'categories' => [
                    'newBooking' => $this->email_new_booking,
                    'bookingCancelled' => $this->email_booking_cancelled,
                    'bookingRescheduled' => $this->email_booking_rescheduled,
                    'reminderBefore' => $this->email_reminder_before,
                    'clientMessage' => $this->email_client_message,
                    'promotions' => $this->email_promotions,
                ]
            ],
            'smsNotifications' => [
                'enabled' => $this->sms_enabled,
                'categories' => [
                    'newBooking' => $this->sms_new_booking,
                    'bookingCancelled' => $this->sms_booking_cancelled,
                    'bookingRescheduled' => $this->sms_booking_rescheduled,
                    'reminderBefore' => $this->sms_reminder_before,
                    'clientMessage' => $this->sms_client_message,
                    'promotions' => $this->sms_promotions,
                ]
            ],
            'pushNotifications' => [
                'enabled' => $this->push_enabled,
                'categories' => [
                    'newBooking' => $this->push_new_booking,
                    'bookingCancelled' => $this->push_booking_cancelled,
                    'bookingRescheduled' => $this->push_booking_rescheduled,
                    'reminderBefore' => $this->push_reminder_before,
                    'clientMessage' => $this->push_client_message,
                    'promotions' => $this->push_promotions,
                ]
            ],
            'inAppNotifications' => [
                'enabled' => $this->in_app_enabled,
                'soundEnabled' => $this->in_app_sound_enabled,
                'vibrationEnabled' => $this->in_app_vibration_enabled,
            ],
            'quietHours' => [
                'enabled' => $this->quiet_hours_enabled,
                'startTime' => $this->quiet_hours_start_time,
                'endTime' => $this->quiet_hours_end_time,
            ]
        ];
    }
}
```

---

## 📋 Résumé

**Actuellement:** 
- ✅ 4 paramètres basiques (email_updates, sms_reminders, notifications, promotional_offers)

**Manquant:**
- ❌ 27 champs de catégories par type de notification
- ❌ Push notifications
- ❌ In-app notifications
- ❌ Quiet hours

**Solution:** Créer une nouvelle table `notification_preferences` avec 35+ champs pour gérer tous les paramètres.

Veux-tu que je crée les migrations et le model? 🚀
