# Guide Complet - Système de Notifications Barbero

## 🎯 Aperçu du Système

Le système de notifications de Barbero est un système multi-canaux qui envoie des notifications aux utilisateurs lorsque:
- 📅 Une nouvelle réservation est créée
- ❌ Une réservation est annulée
- 🔄 Une réservation est reprogrammée
- 📬 Un rappel est envoyé avant la réservation

## 🏗️ Architecture

```
┌─────────────────────────────────────────┐
│  API Client (Frontend)                   │
└──────────────┬──────────────────────────┘
               │
      ┌────────▼────────┐
      │ ReservationAPI  │
      │ (Create/Cancel/ │
      │   Reschedule)   │
      └────────┬────────┘
               │
      ┌────────▼─────────────────┐
      │ NotificationService      │
      │ (Gère l'envoi)           │
      └────────┬─────────────────┘
               │
    ┌──────────┼──────────┬──────────┬──────────┐
    │          │          │          │          │
    ▼          ▼          ▼          ▼          ▼
  Email     SMS      Push (FCM)  In-App   Database
```

## 📱 API Endpoints

### 1. Créer une réservation
```
POST /api/v1/client/reservations

Request:
{
    "id_salon": 1,
    "id_barber": 5,
    "services": [1, 2],
    "reservation_date": "2024-02-15",
    "start_time": "14:30",
    "notes": "Coupe avec dégradé"
}

Response:
{
    "success": true,
    "message": "Réservation créée avec succès",
    "data": {
        "id_reservation": 123,
        "status": "PENDING",
        "start_time": "14:30:00",
        ...
    }
}

✅ Notification automatique: "new_booking" envoyée au client
```

### 2. Annuler une réservation
```
DELETE /api/v1/client/reservations/{reservationId}

Request:
{
    "reason": "Je ne peux pas venir"
}

Response:
{
    "success": true,
    "message": "Réservation annulée avec succès",
    "data": { ... }
}

✅ Notification automatique: "booking_cancelled" envoyée au client
```

### 3. Reprogrammer une réservation
```
PUT /api/v1/client/reservations/{reservationId}/reschedule

Request:
{
    "new_reservation_date": "2024-02-16",
    "new_start_time": "15:00",
    "reason": "Conflit d'horaire"
}

Response:
{
    "success": true,
    "message": "Réservation reportée avec succès",
    "data": { ... }
}

✅ Notification automatique: "booking_rescheduled" envoyée au client
```

### 4. Récupérer les notifications
```
GET /api/v1/client/notifications?page=1&per_page=15&unread_only=false&type=new_booking

Response:
{
    "success": true,
    "data": [
        {
            "id_notification": 1,
            "type": "new_booking",
            "title": "Nouvelle réservation",
            "message": "Votre réservation a été créée avec succès!",
            "read_at": null,
            "created_at": "2024-02-15 10:30:00"
        },
        {
            "id_notification": 2,
            "type": "reminder_before",
            "title": "Rappel de réservation",
            "message": "Votre réservation est demain à 14:30",
            "read_at": null,
            "created_at": "2024-02-14 14:30:00"
        }
    ],
    "pagination": { ... }
}
```

### 5. Marquer une notification comme lue
```
PUT /api/v1/client/notifications/{notificationId}/read

Response:
{
    "success": true,
    "message": "Notification marquée comme lue"
}
```

### 6. Marquer toutes les notifications comme lues
```
PUT /api/v1/client/notifications/mark-all-read

Response:
{
    "success": true,
    "message": "5 notification(s) marquée(s) comme lue(s)"
}
```

### 7. Supprimer une notification
```
DELETE /api/v1/client/notifications/{notificationId}

Response:
{
    "success": true,
    "message": "Notification supprimée"
}
```

### 8. Obtenir le nombre de notifications non lues
```
GET /api/v1/client/notifications/unread-count

Response:
{
    "success": true,
    "data": {
        "unread_count": 3
    }
}
```

## ⚙️ Gestion des Préférences

### Récupérer les préférences actuelles
```
GET /api/v1/client/notification-preferences

Response:
{
    "success": true,
    "data": {
        "email_enabled": true,
        "email_new_booking": true,
        "email_booking_cancelled": true,
        "email_booking_rescheduled": true,
        "email_reminder_before": true,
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
```
PATCH /api/v1/client/notification-preferences

Request:
{
    "email_enabled": true,
    "email_new_booking": true,
    "email_promotions": false,
    "push_enabled": true,
    "quiet_hours_enabled": true,
    "quiet_hours_start_time": "22:00:00",
    "quiet_hours_end_time": "08:00:00"
}

Response:
{
    "success": true,
    "message": "Préférences mises à jour avec succès",
    "data": { ... }
}
```

## 🔔 Types de Notifications

| Type | Description | Quand envoyé | Canaux |
|------|-------------|-------------|--------|
| **new_booking** | Nouvelle réservation | Immédiatement après création | Email, SMS, Push, In-App |
| **booking_cancelled** | Réservation annulée | Immédiatement après annulation | Email, SMS, Push, In-App |
| **booking_rescheduled** | Réservation reprogrammée | Immédiatement après modification | Email, SMS, Push, In-App |
| **reminder_before** | Rappel avant réservation | 24h avant (configurable) | Email, SMS, Push, In-App |
| **client_message** | Message du salon | À la discrétion du salon | Email, SMS, Push, In-App |
| **promotions** | Offres spéciales | Campagne marketing | Email (par défaut) |

## 📡 Canaux de Notification

### 1. Email 📧
- Notifications détaillées avec formatage HTML
- Liens vers l'application
- Contenu personnalisé par type

### 2. SMS 📱
- Messages courts et concis
- Limité à 160 caractères
- Informations essentielles seulement

### 3. Push Notifications 🔔
- Notifications instantanées (FCM/APNs)
- Affichées même l'app fermée
- Son et vibration configurables

### 4. In-App Notifications 📢
- Affichées dans l'application
- Centre de notifications centralisé
- Historique complet

## 🕒 Heures Silencieuses

Les utilisateurs peuvent configurer des heures silencieuses pour ne pas recevoir de notifications:

```
quiet_hours_enabled: true
quiet_hours_start_time: "22:00:00"  // 22h (10 PM)
quiet_hours_end_time: "08:00:00"    // 8h (8 AM)
```

Les notifications restent créées en base de données mais ne sont pas envoyées pendant ces heures.

## 🎯 Rappels de Réservation

### Configuration
- Par défaut: 24 heures avant la réservation
- Configurable par l'utilisateur: `reminder_time_hours`
- Envoyé automatiquement via le Job scheduler

### Activation du Job
Dans `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    // Vérifier et envoyer les rappels toutes les heures
    $schedule->job(new SendReservationReminders::class)
        ->hourly()
        ->withoutOverlapping();
}
```

Pour tester le Job:
```bash
php artisan schedule:work  // En développement
```

## 💻 Exemples Frontend

### React avec Fetch API

#### 1. Créer une réservation et afficher la confirmation
```javascript
const createReservation = async (reservationData) => {
  try {
    const response = await fetch('/api/v1/client/reservations', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify(reservationData)
    });

    const data = await response.json();
    
    if (data.success) {
      // Afficher une confirmation
      showNotification('Réservation créée avec succès!', 'success');
      
      // Rediriger vers la confirmation
      navigate(`/reservations/${data.data.id_reservation}`);
    } else {
      showNotification(data.message, 'error');
    }
  } catch (error) {
    console.error('Erreur:', error);
    showNotification('Erreur lors de la création', 'error');
  }
};
```

#### 2. Récupérer et afficher les notifications
```javascript
const [notifications, setNotifications] = useState([]);
const [unreadCount, setUnreadCount] = useState(0);

useEffect(() => {
  fetchNotifications();
  fetchUnreadCount();
  
  // Vérifier les nouvelles notifications toutes les 30 secondes
  const interval = setInterval(() => {
    fetchUnreadCount();
  }, 30000);

  return () => clearInterval(interval);
}, []);

const fetchNotifications = async () => {
  try {
    const response = await fetch(
      '/api/v1/client/notifications?page=1&per_page=20',
      {
        headers: { 'Authorization': `Bearer ${token}` }
      }
    );
    const data = await response.json();
    setNotifications(data.data);
  } catch (error) {
    console.error('Erreur:', error);
  }
};

const fetchUnreadCount = async () => {
  try {
    const response = await fetch(
      '/api/v1/client/notifications/unread-count',
      {
        headers: { 'Authorization': `Bearer ${token}` }
      }
    );
    const data = await response.json();
    setUnreadCount(data.data.unread_count);
  } catch (error) {
    console.error('Erreur:', error);
  }
};
```

#### 3. Marquer une notification comme lue
```javascript
const markAsRead = async (notificationId) => {
  try {
    await fetch(`/api/v1/client/notifications/${notificationId}/read`, {
      method: 'PUT',
      headers: { 'Authorization': `Bearer ${token}` }
    });
    
    // Mettre à jour l'état
    setNotifications(notifications.map(n => 
      n.id_notification === notificationId 
        ? { ...n, read_at: new Date() }
        : n
    ));
  } catch (error) {
    console.error('Erreur:', error);
  }
};
```

#### 4. Afficher le centre de notifications
```javascript
<div className="notification-center">
  <div className="header">
    <h2>Notifications ({unreadCount})</h2>
    {unreadCount > 0 && (
      <button onClick={() => markAllAsRead()}>
        Marquer tout comme lue
      </button>
    )}
  </div>
  
  <div className="list">
    {notifications.map(notification => (
      <div 
        key={notification.id_notification}
        className={`notification-item ${!notification.read_at ? 'unread' : ''}`}
        onClick={() => markAsRead(notification.id_notification)}
      >
        <h3>{notification.title}</h3>
        <p>{notification.message}</p>
        <small>{new Date(notification.created_at).toLocaleDateString('fr-FR')}</small>
        <button 
          onClick={(e) => {
            e.stopPropagation();
            deleteNotification(notification.id_notification);
          }}
        >
          ✕
        </button>
      </div>
    ))}
  </div>
</div>
```

## 🧪 Tests Manuels

### Test 1: Créer une réservation et vérifier la notification
```bash
# 1. Créer une réservation
curl -X POST http://localhost:8000/api/v1/client/reservations \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "id_salon": 1,
    "id_barber": 5,
    "services": [1],
    "reservation_date": "2024-02-20",
    "start_time": "14:30"
  }'

# 2. Vérifier que la notification est créée
curl http://localhost:8000/api/v1/client/notifications \
  -H "Authorization: Bearer YOUR_TOKEN"

# 3. Vérifier les logs
tail -f storage/logs/laravel.log
```

### Test 2: Tester les préférences
```bash
# 1. Récupérer les préférences actuelles
curl http://localhost:8000/api/v1/client/notification-preferences \
  -H "Authorization: Bearer YOUR_TOKEN"

# 2. Désactiver les emails
curl -X PATCH http://localhost:8000/api/v1/client/notification-preferences \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"email_enabled": false}'

# 3. Créer une réservation
# L'email ne doit pas être envoyé, mais la notification doit être créée
```

### Test 3: Tester les quiet hours
```bash
# 1. Activer les quiet hours
curl -X PATCH http://localhost:8000/api/v1/client/notification-preferences \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "quiet_hours_enabled": true,
    "quiet_hours_start_time": "09:00:00",
    "quiet_hours_end_time": "17:00:00"
  }'

# 2. Créer une réservation (en dehors des quiet hours)
# Les notifications doivent être envoyées

# 3. Créer une réservation (dans les quiet hours, ex: 10:00)
# Les notifications doivent être stockées mais pas envoyées
```

## 📊 Structure Base de Données

### Table `notifications`
Stocke toutes les notifications créées.

**Colonnes principales:**
- `id_notification` - Clé primaire
- `id_user` - Utilisateur destinataire
- `type` - Type de notification (enum)
- `title` - Titre
- `message` - Contenu
- `data` - Données JSON supplémentaires
- `read_at` - Timestamp de lecture
- `sent_at` - Timestamp d'envoi
- `delivered_at` - Timestamp de livraison

### Table `notification_preferences`
Stocke les préférences de chaque utilisateur.

**Colonnes principales:**
- `id_user` - Clé étrangère vers users
- `email_enabled`, `sms_enabled`, `push_enabled`, `in_app_enabled` - Activation par canal
- `email_new_booking`, `email_booking_cancelled`, etc. - Activation par type
- `quiet_hours_enabled` - Activation des heures silencieuses
- `quiet_hours_start_time`, `quiet_hours_end_time` - Plage horaire
- `reminder_time_hours` - Délai avant rappel (en heures)

## 🐛 Debugging

### Vérifier les logs
```bash
tail -f storage/logs/laravel.log | grep -i notification
```

### Tester le NotificationService directement
```php
// Dans php artisan tinker
$user = App\Models\User::find(1);
$notification = \App\Models\Notification::create([
    'id_user' => $user->id_user,
    'type' => 'test',
    'title' => 'Test',
    'message' => 'Test message'
]);

$service = app(App\Services\NotificationService::class);
$service->sendNotification($user->id_user, $notification, true);
```

## 🚀 Déploiement

### Configurations requises
```bash
# .env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=xxxxx
MAIL_PASSWORD=xxxxx

TWILIO_ACCOUNT_SID=xxxxx
TWILIO_AUTH_TOKEN=xxxxx
TWILIO_FROM_NUMBER=+1234567890

FIREBASE_PROJECT_ID=xxxxx
FIREBASE_CREDENTIALS=/path/to/firebase-key.json
```

### Scheduler
Sur production, assurer que le scheduler est actif:
```bash
# systemd service
[Unit]
Description=Laravel scheduler
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/barbero
Command=/usr/bin/php /var/www/barbero/artisan schedule:work
Restart=always

[Install]
WantedBy=multi-user.target
```

## 📞 Endpoints Résumé

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/v1/client/reservations` | Créer réservation → Notification new_booking |
| DELETE | `/api/v1/client/reservations/{id}` | Annuler réservation → Notification booking_cancelled |
| PUT | `/api/v1/client/reservations/{id}/reschedule` | Reprogrammer → Notification booking_rescheduled |
| GET | `/api/v1/client/notifications` | Lister les notifications |
| GET | `/api/v1/client/notifications/unread-count` | Compter les non-lues |
| PUT | `/api/v1/client/notifications/{id}/read` | Marquer comme lue |
| PUT | `/api/v1/client/notifications/mark-all-read` | Marquer tout comme lue |
| DELETE | `/api/v1/client/notifications/{id}` | Supprimer |
| GET | `/api/v1/client/notification-preferences` | Récupérer préférences |
| PATCH | `/api/v1/client/notification-preferences` | Mettre à jour préférences |

## ✅ Checklist Implémentation

- [x] NotificationService créé et configuré
- [x] Notifications envoyées sur create/cancel/reschedule
- [x] API endpoints pour notifications
- [x] API endpoints pour préférences
- [x] Job de rappel créé (SendReservationReminders)
- [x] Support quiet hours
- [x] Support multi-canaux (structure)
- [ ] Email integration (Mailtrap/SendGrid)
- [ ] SMS integration (Twilio)
- [ ] Push notifications (Firebase Cloud Messaging)
- [ ] Tests unitaires
- [ ] Tests d'intégration
- [ ] Documentation frontend complète
