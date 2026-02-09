# Services de Notification - Guide Implémentation

## 📋 Vue d'ensemble

Le système de notifications supporte l'envoi de notifications par plusieurs canaux:
- **Email** - Messages email aux adresses utilisateur
- **SMS** - Messages texte SMS
- **Push** - Notifications push (FCM pour Android, APNs pour iOS)
- **In-App** - Notifications in-app dans l'application

## 🔌 Intégration avec les Réservations

### 1. Envoyer une notification lors de la création d'une réservation

```php
// Dans ReservationController.php - createReservation()

$reservation = Reservation::create([
    'id_user' => $user->id_user,
    'id_salon' => $salonId,
    'id_service' => $serviceId,
    'start_time' => $startTime,
    'end_time' => $endTime,
    'number_of_persons' => $numberOfPersons,
    'status' => 'PENDING',
    'source' => 'mobile_app',
]);

// ✅ Envoyer une notification de confirmation
$this->notificationService->notifyReservation(
    $user->id_user,
    'new_booking',
    $reservation,
    'Votre réservation a été créée avec succès!'
);
```

### 2. Envoyer une notification lors de l'annulation

```php
// Dans ReservationController.php - cancelReservation()

$reservation->update(['status' => 'CANCELLED']);

// ✅ Envoyer une notification d'annulation
$this->notificationService->notifyReservation(
    $reservation->id_user,
    'booking_cancelled',
    $reservation,
    'Votre réservation a été annulée.'
);
```

### 3. Envoyer une notification de rappel

```php
// Dans un Job schedulé - app/Jobs/SendReservationReminders.php

$reservations = Reservation::where('status', 'CONFIRMED')
    ->where('start_time', '<=', now()->addHours(24))
    ->where('start_time', '>', now())
    ->get();

foreach ($reservations as $reservation) {
    $this->notificationService->notifyReservationReminder(
        $reservation->id_user,
        $reservation
    );
}
```

## 📱 Endpoints API Notifications

### Récupérer les notifications
```bash
GET /api/v1/client/notifications?page=1&per_page=15&unread_only=false&type=new_booking

Réponse:
{
    "success": true,
    "message": "Notifications récupérées avec succès.",
    "data": [
        {
            "id_notification": 1,
            "id_user": 5,
            "type": "new_booking",
            "title": "Nouvelle réservation",
            "message": "Votre réservation a été confirmée",
            "read_at": null,
            "created_at": "2024-01-15 10:30:00"
        }
    ],
    "pagination": {
        "current_page": 1,
        "per_page": 15,
        "total": 25,
        "last_page": 2
    }
}
```

### Compter les notifications non lues
```bash
GET /api/v1/client/notifications/unread-count

Réponse:
{
    "success": true,
    "data": {
        "unread_count": 5
    }
}
```

### Marquer une notification comme lue
```bash
PUT /api/v1/client/notifications/{notificationId}/read

Réponse:
{
    "success": true,
    "message": "Notification marquée comme lue"
}
```

### Marquer toutes les notifications comme lues
```bash
PUT /api/v1/client/notifications/mark-all-read

Réponse:
{
    "success": true,
    "message": "12 notification(s) marquée(s) comme lue(s)"
}
```

### Supprimer une notification
```bash
DELETE /api/v1/client/notifications/{notificationId}

Réponse:
{
    "success": true,
    "message": "Notification supprimée"
}
```

### Supprimer toutes les notifications
```bash
DELETE /api/v1/client/notifications

Réponse:
{
    "success": true,
    "message": "8 notification(s) supprimée(s)"
}
```

## ⚙️ Gestion des Préférences

### Récupérer les préférences
```bash
GET /api/v1/client/notification-preferences

Réponse:
{
    "success": true,
    "data": {
        "id_notification_preferences": 1,
        "id_user": 5,
        "email_enabled": true,
        "email_new_booking": true,
        "email_booking_cancelled": true,
        "email_booking_rescheduled": true,
        "email_reminder_before": true,
        "email_client_message": true,
        "email_promotions": false,
        "sms_enabled": false,
        "push_enabled": true,
        "in_app_enabled": true,
        "quiet_hours_enabled": true,
        "quiet_hours_start_time": "22:00:00",
        "quiet_hours_end_time": "08:00:00",
        "reminder_time_hours": 24
    }
}
```

### Mettre à jour les préférences
```bash
PATCH /api/v1/client/notification-preferences

Body:
{
    "email_enabled": true,
    "email_new_booking": true,
    "email_promotions": false,
    "push_enabled": true,
    "quiet_hours_enabled": true,
    "quiet_hours_start_time": "22:00:00",
    "quiet_hours_end_time": "08:00:00",
    "reminder_time_hours": 24
}

Réponse:
{
    "success": true,
    "message": "Préférences mises à jour avec succès",
    "data": { ... }
}
```

## 🔔 Types de Notifications Supportés

1. **new_booking** - Nouvelle réservation créée
2. **booking_confirmed** - Réservation confirmée
3. **booking_cancelled** - Réservation annulée
4. **booking_rescheduled** - Réservation reprogrammée
5. **reminder_before** - Rappel avant la réservation
6. **client_message** - Message du client
7. **promotions** - Promotions et offres spéciales
8. **system** - Notifications système

## 📧 Intégration Email

Pour envoyer les emails, vous devez configurer:

```bash
# .env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io (ou votre serveur SMTP)
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@barbero.com"
MAIL_FROM_NAME="Barbero"
```

La classe mailable à utiliser:
```php
use App\Mail\NotificationMail;

Mail::to($user->email)->send(
    new NotificationMail($notification)
);
```

## 📲 Intégration SMS

Pour envoyer les SMS (exemple avec Twilio):

```bash
# .env
TWILIO_ACCOUNT_SID=your_account_sid
TWILIO_AUTH_TOKEN=your_auth_token
TWILIO_FROM_NUMBER=+1234567890
```

```php
use Twilio\Rest\Client as TwilioClient;

$twilio = new TwilioClient(
    env('TWILIO_ACCOUNT_SID'),
    env('TWILIO_AUTH_TOKEN')
);

$twilio->messages->create(
    $user->phone_number,
    ['from' => env('TWILIO_FROM_NUMBER'), 'body' => $message]
);
```

## 🔔 Intégration Push Notifications (FCM)

```bash
# .env
FIREBASE_PROJECT_ID=your_project_id
FIREBASE_CREDENTIALS=/path/to/firebase-credentials.json
```

```php
use Kreait\Firebase\Factory;

$firebase = (new Factory)
    ->withServiceAccount(env('FIREBASE_CREDENTIALS'))
    ->create();

$messaging = $firebase->getMessaging();

$notification = \Kreait\Firebase\Messaging\Notification::create()
    ->withTitle($title)
    ->withBody($body);

$message = \Kreait\Firebase\Messaging\CloudMessage::new()
    ->withNotification($notification)
    ->withData(['reservation_id' => $reservation->id]);

$messaging->send($message);
```

## 🕒 Quiet Hours (Heures Silencieuses)

Les quiet hours empêchent l'envoi de notifications pendant les heures spécifiées:

```php
// Dans NotificationService.php
if ($preference->quiet_hours_enabled) {
    $currentTime = now()->format('H:i:s');
    $startTime = $preference->quiet_hours_start_time;
    $endTime = $preference->quiet_hours_end_time;
    
    // Si start < end (ex: 22:00 - 08:00)
    if ($startTime < $endTime) {
        if ($currentTime >= $startTime && $currentTime < $endTime) {
            return; // Ne pas envoyer
        }
    }
    // Si start > end (ex: 22:00 - 08:00 le lendemain)
    else {
        if ($currentTime >= $startTime || $currentTime < $endTime) {
            return; // Ne pas envoyer
        }
    }
}
```

## 📊 Structure de la Base de Données

### Table `notifications`
```sql
CREATE TABLE notifications (
    id_notification BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_user BIGINT NOT NULL,
    type ENUM('new_booking', 'booking_confirmed', 'booking_cancelled', ...),
    title VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    data JSON NULL,
    read_at TIMESTAMP NULL,
    sent_at TIMESTAMP NULL,
    delivered_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id)
);
```

### Table `notification_preferences`
```sql
CREATE TABLE notification_preferences (
    id_notification_preferences BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_user BIGINT NOT NULL UNIQUE,
    email_enabled BOOLEAN DEFAULT true,
    email_new_booking BOOLEAN DEFAULT true,
    email_booking_cancelled BOOLEAN DEFAULT true,
    email_booking_rescheduled BOOLEAN DEFAULT true,
    email_reminder_before BOOLEAN DEFAULT true,
    email_client_message BOOLEAN DEFAULT true,
    email_promotions BOOLEAN DEFAULT false,
    sms_enabled BOOLEAN DEFAULT false,
    sms_new_booking BOOLEAN DEFAULT true,
    sms_booking_cancelled BOOLEAN DEFAULT true,
    sms_booking_rescheduled BOOLEAN DEFAULT true,
    sms_reminder_before BOOLEAN DEFAULT true,
    sms_client_message BOOLEAN DEFAULT true,
    sms_promotions BOOLEAN DEFAULT false,
    push_enabled BOOLEAN DEFAULT true,
    push_new_booking BOOLEAN DEFAULT true,
    push_booking_cancelled BOOLEAN DEFAULT true,
    push_booking_rescheduled BOOLEAN DEFAULT true,
    push_reminder_before BOOLEAN DEFAULT true,
    push_client_message BOOLEAN DEFAULT true,
    push_promotions BOOLEAN DEFAULT false,
    in_app_enabled BOOLEAN DEFAULT true,
    in_app_sound_enabled BOOLEAN DEFAULT true,
    in_app_vibration_enabled BOOLEAN DEFAULT true,
    quiet_hours_enabled BOOLEAN DEFAULT false,
    quiet_hours_start_time TIME DEFAULT '22:00:00',
    quiet_hours_end_time TIME DEFAULT '08:00:00',
    reminder_time_hours INT DEFAULT 24,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id)
);
```

## 🎯 Cas d'utilisation Complets

### 1. Créer une réservation et envoyer une notification
```php
// Dans ReservationController.php
public function createReservation(Request $request)
{
    $reservation = Reservation::create([
        'id_user' => $user->id_user,
        'id_salon' => $salonId,
        'start_time' => $startTime,
        'status' => 'PENDING',
    ]);

    // Envoyer notification
    $this->notificationService->notifyReservation(
        $user->id_user,
        'new_booking',
        $reservation,
        'Votre réservation a été créée avec succès!'
    );

    return response()->json(['success' => true, 'data' => $reservation]);
}
```

### 2. Créer un Job pour envoyer les rappels
```php
// app/Jobs/SendReservationReminders.php
namespace App\Jobs;

use App\Models\Reservation;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendReservationReminders implements ShouldQueue
{
    use Queueable;

    public function handle()
    {
        $notificationService = app(NotificationService::class);
        
        $reservations = Reservation::where('status', 'CONFIRMED')
            ->whereBetween('start_time', [
                now(),
                now()->addHours(24)->addMinutes(30)
            ])
            ->get();

        foreach ($reservations as $reservation) {
            $notificationService->notifyReservationReminder(
                $reservation->id_user,
                $reservation
            );
        }
    }
}
```

### 3. Programmer le Job dans le scheduler
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Envoyer les rappels toutes les heures
    $schedule->job(new SendReservationReminders::class)
        ->hourly()
        ->withoutOverlapping();
}
```

## ✅ Checklist Implémentation

- [ ] Configurer le fichier `.env` avec les paramètres d'email/SMS/push
- [ ] Tester la création de notifications dans `createReservation()`
- [ ] Tester la création de notifications dans `cancelReservation()`
- [ ] Implémenter le Job pour les rappels
- [ ] Ajouter le Job au scheduler
- [ ] Tester les préférences de notification
- [ ] Tester les quiet hours
- [ ] Documenter les tokens FCM pour les clients mobiles
- [ ] Tester tous les endpoints API
- [ ] Mettre en place les alertes pour les erreurs d'envoi

## 🐛 Debugging

Pour activer les logs détaillés:

```php
// Dans NotificationService.php
\Log::info('Notification envoyée', [
    'id_user' => $userId,
    'type' => $type,
    'channels' => $enabledChannels,
    'preferences' => $preferences,
]);
```

Consultez les logs:
```bash
tail -f storage/logs/laravel.log
```

## 📞 Support

Pour toute question ou problème, vérifiez:
1. Les logs Laravel (`storage/logs/laravel.log`)
2. Les paramètres d'authentification SMTP/SMS/FCM
3. Les préférences utilisateur dans la base de données
4. Les quiet hours configurées
