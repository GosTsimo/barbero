# 📱 Guide Complet : Implémentation des Notifications - Barberia API

## 🎯 Vue d'ensemble

Les notifications dans ce projet sont implémentées de manière flexible avec deux systèmes :
1. **Notifications Utilisateurs** - Stockées dans la table `notifications` (avec modèle Eloquent)
2. **Notifications Salon** - Gérées via `SalonNotificationController` avec table `notification_preferences`
3. **Préférences Utilisateurs** - Gestion des paramètres de notifications dans les préférences utilisateur

---

## 🗂️ Structure de Base de Données

### Table `notifications`
```sql
CREATE TABLE notifications (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,                    -- Utilisateur destinataire
    template_id BIGINT NULLABLE,                -- Référence au template
    type VARCHAR(50),                           -- Type: appointment, review, payment, system, promotion
    title VARCHAR(255),                         -- Titre de la notification
    message LONGTEXT,                           -- Corps du message
    data JSON NULLABLE,                         -- Données additionnelles (JSON)
    action_url VARCHAR(500) NULLABLE,           -- URL d'action
    image_url VARCHAR(500) NULLABLE,            -- Image associée
    priority VARCHAR(20),                       -- Priority: low, medium, high
    notification_channel VARCHAR(50),           -- Canal: email, sms, push, in-app
    is_read BOOLEAN DEFAULT false,              -- Statut de lecture
    scheduled_at TIMESTAMP NULLABLE,            -- Date d'envoi planifiée
    sent_at TIMESTAMP NULLABLE,                 -- Date d'envoi réelle
    delivered_at TIMESTAMP NULLABLE,            -- Date de livraison
    read_at TIMESTAMP NULLABLE,                 -- Date de lecture
    expires_at TIMESTAMP NULLABLE,              -- Date d'expiration
    retry_count INT DEFAULT 0,                  -- Nombre de tentatives
    error_message TEXT NULLABLE,                -- Message d'erreur
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (template_id) REFERENCES notification_templates(id),
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
);

-- Pour Salon Owner
CREATE TABLE notification_preferences (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    salon_id BIGINT NOT NULL,
    appointment_notifications BOOLEAN DEFAULT true,
    review_notifications BOOLEAN DEFAULT true,
    payment_notifications BOOLEAN DEFAULT true,
    system_notifications BOOLEAN DEFAULT true,
    email_notifications BOOLEAN DEFAULT true,
    push_notifications BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (salon_id) REFERENCES salons(id),
    UNIQUE KEY unique_salon (salon_id)
);

-- Templates de notifications
CREATE TABLE notification_templates (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(100) UNIQUE,                   -- Ex: appointment_created, booking_confirmed
    title_template VARCHAR(255),                -- Template du titre avec variables
    message_template LONGTEXT,                  -- Template du message avec variables
    default_channels JSON,                      -- Canaux par défaut
    is_active BOOLEAN DEFAULT true,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Champs JSON utilisateur
La table `users` contient :
```php
// Colonne: notification_preferences (JSON)
{
    "push_enabled": true,
    "email_enabled": true,
    "sms_enabled": false,
    "notifications_enabled": true
}
```

---

## 📝 Modèles (Models)

### 1. Modèle `Notification`

**Fichier**: [app/Models/Notification.php](app/Models/Notification.php)

```php
<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $casts = [
        'user_id' => 'int',
        'template_id' => 'int',
        'is_read' => 'bool',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
        'expires_at' => 'datetime',
        'retry_count' => 'int'
    ];

    protected $fillable = [
        'user_id',
        'template_id',
        'type',
        'title',
        'message',
        'data',
        'action_url',
        'image_url',
        'priority',
        'notification_channel',
        'is_read',
        'scheduled_at',
        'sent_at',
        'delivered_at',
        'read_at',
        'expires_at',
        'retry_count',
        'error_message'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function notification_template()
    {
        return $this->belongsTo(NotificationTemplate::class, 'template_id');
    }
}
```

### 2. Modèle `NotificationTemplate`

**Fichier**: [app/Models/NotificationTemplate.php](app/Models/NotificationTemplate.php)

```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    protected $table = 'notification_templates';
    
    protected $fillable = [
        'code',
        'title_template',
        'message_template',
        'default_channels',
        'is_active'
    ];

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'template_id');
    }
}
```

---

## 🎮 Contrôleurs

### 1. SalonNotificationController

**Fichier**: [app/Http/Controllers/API/SalonNotificationController.php](app/Http/Controllers/API/SalonNotificationController.php)

#### Principales méthodes:

```php
/**
 * Obtenir toutes les notifications du salon
 * GET /api/v1/salon-owner/notifications
 */
public function getNotifications(Request $request)
{
    // Query sur notifications avec filters (is_read, type)
    // Pagination: per_page (défaut 20)
    // Retour: liste avec structure paginée
}

/**
 * Marquer une notification comme lue
 * POST /api/v1/salon-owner/notifications/{id}/read
 */
public function markAsRead($notificationId)
{
    // UPDATE notifications SET is_read=true, read_at=NOW()
    // Retour: success message
}

/**
 * Marquer TOUTES les notifications comme lues
 * POST /api/v1/salon-owner/notifications/read-all
 */
public function markAllAsRead()
{
    // UPDATE notifications SET is_read=true, read_at=NOW() WHERE salon_id=?
    // Retour: success message
}

/**
 * Supprimer une notification
 * DELETE /api/v1/salon-owner/notifications/{id}
 */
public function deleteNotification($notificationId)
{
    // DELETE FROM notifications WHERE id=? AND salon_id=?
    // Retour: success message
}

/**
 * Obtenir les compteurs de notifications
 * GET /api/v1/salon-owner/notifications/counts
 */
public function getNotificationCounts()
{
    // Retourne: total, unread, by type
}

/**
 * Créer une notification manuelle
 * POST /api/v1/salon-owner/notifications
 * Paramètres: type, title, message, data (optionnel)
 */
public function createNotification(Request $request)
{
    // Validation: type (appointment|review|payment|system|promotion)
    // INSERT INTO notifications
    // Retour: notification créée
}

/**
 * Obtenir l'activité récente
 * GET /api/v1/salon-owner/notifications/recent
 * Paramètre: limit (défaut 10)
 */
public function getRecentActivity(Request $request)
{
    // Filtre sur types: appointment, review, payment
    // Tri: created_at DESC
    // Retour: array d'activités
}

/**
 * Obtenir les préférences de notifications
 * GET /api/v1/salon-owner/notifications/preferences
 */
public function getNotificationPreferences()
{
    // Si non existantes, crée avec valeurs par défaut (tout à true)
    // Retour: objet de préférences
}

/**
 * Mettre à jour les préférences de notifications
 * PUT /api/v1/salon-owner/notifications/preferences
 * Paramètres: appointment_notifications, review_notifications, etc.
 */
public function updateNotificationPreferences(Request $request)
{
    // Validation: champs optionnels, type boolean
    // UPDATE notification_preferences
    // Retour: préférences mises à jour
}
```

### 2. HomeBarberController - Notifications Barbier

**Fichier**: [app/Http/Controllers/API/HomeBarberController.php](app/Http/Controllers/API/HomeBarberController.php)

```php
/**
 * Marquer une notification comme lue
 * PATCH /api/barber/notifications/{notificationId}/read
 */
public function markNotificationRead(Request $request, $notificationId): JsonResponse
{
    $user = Auth::user();
    $notification = Notification::where('id', $notificationId)
        ->where('user_id', $user->id)
        ->first();

    if (!$notification) {
        return response()->json([
            'success' => false,
            'message' => 'Notification not found'
        ], 404);
    }

    $notification->update(['read_at' => Carbon::now()]);

    return response()->json([
        'success' => true,
        'message' => 'Notification marked as read'
    ]);
}
```

---

## 🛣️ Routes API

### Pour Salon Owner

**Fichier**: [routes/api.php](routes/api.php) - Lignes 311-322

```php
Route::prefix('notifications')->group(function () {
    Route::get('/', [SalonNotificationController::class, 'getNotifications']);
    Route::post('/{id}/read', [SalonNotificationController::class, 'markAsRead']);
    Route::post('/read-all', [SalonNotificationController::class, 'markAllAsRead']);
    Route::delete('/{id}', [SalonNotificationController::class, 'deleteNotification']);
    Route::get('/counts', [SalonNotificationController::class, 'getNotificationCounts']);
    Route::post('/', [SalonNotificationController::class, 'createNotification']);
    Route::get('/recent', [SalonNotificationController::class, 'getRecentActivity']);
    Route::get('/preferences', [SalonNotificationController::class, 'getNotificationPreferences']);
    Route::put('/preferences', [SalonNotificationController::class, 'updateNotificationPreferences']);
});
```

### Pour Barbier

```php
Route::patch('/notifications/{notificationId}/read', [HomeBarberController::class, 'markNotificationRead']);
```

---

## 💾 Créer des Notifications Programmiquement

### Exemple 1 : Lors d'une nouvelle réservation (BookingController)

**Fichier**: [app/Http/Controllers/API/booking/BookingController.php](app/Http/Controllers/API/booking/BookingController.php) - Ligne 997

```php
Notification::create([
    'user_id' => $booking->salon->user_id,      // ID du propriétaire de salon
    'type' => 'new_booking',
    'title' => 'Nouvelle réservation',
    'message' => "Nouvelle réservation reçue pour le {$booking->appointment_date} à {$booking->appointment_time}",
    'data' => json_encode([
        'appointment_id' => $booking->id,
        'client_name' => $booking->client->first_name . ' ' . $booking->client->last_name,
        'service_name' => $booking->service->name,
        'appointment_date' => $booking->appointment_date,
        'appointment_time' => $booking->appointment_time,
    ]),
    'priority' => 'medium'
]);
```

### Exemple 2 : Dans une commande Artisan

**Fichier**: [app/Console/Commands/CreateBarberAccount.php](app/Console/Commands/CreateBarberAccount.php) - Ligne 213

```php
Notification::create([
    'user_id' => $user->id,
    'type' => 'system',
    'title' => 'Compte barbier créé',
    'message' => 'Votre compte barbier a été créé avec succès',
    'data' => json_encode(['account_type' => 'barber'])
]);
```

---

## 🔧 Pattern d'Implémentation Recommandé

Pour implémenter des notifications dans votre projet "simuké", suivez ce pattern:

### Étape 1: Créer la Table de Base de Données

```php
// database/migrations/XXXX_XX_XX_create_notifications_table.php
public function up()
{
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('template_id')->nullable()->constrained('notification_templates');
        $table->string('type');                  // appointment, review, system, etc.
        $table->string('title');
        $table->longText('message');
        $table->json('data')->nullable();        // Données additionnelles
        $table->string('action_url')->nullable();
        $table->string('image_url')->nullable();
        $table->string('priority')->default('medium');
        $table->string('notification_channel')->default('in-app');
        $table->boolean('is_read')->default(false);
        $table->timestamp('scheduled_at')->nullable();
        $table->timestamp('sent_at')->nullable();
        $table->timestamp('delivered_at')->nullable();
        $table->timestamp('read_at')->nullable();
        $table->timestamp('expires_at')->nullable();
        $table->integer('retry_count')->default(0);
        $table->text('error_message')->nullable();
        $table->timestamps();
        
        $table->index(['user_id', 'is_read']);
        $table->index(['type', 'created_at']);
    });
}
```

### Étape 2: Créer le Modèle Eloquent

```php
// app/Models/Notification.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id', 'template_id', 'type', 'title', 'message',
        'data', 'action_url', 'image_url', 'priority',
        'notification_channel', 'is_read', 'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'scheduled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### Étape 3: Créer le Contrôleur

```php
// app/Http/Controllers/NotificationController.php
namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::where('user_id', Auth::id());
        
        if ($request->has('is_read')) {
            $query->where('is_read', $request->is_read === 'true');
        }
        
        return response()->json([
            'success' => true,
            'data' => $query->orderBy('created_at', 'desc')->paginate(20)
        ]);
    }

    public function markAsRead(Notification $notification)
    {
        $this->authorize('view', $notification);
        
        $notification->update([
            'is_read' => true,
            'read_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    public function destroy(Notification $notification)
    {
        $this->authorize('delete', $notification);
        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted'
        ]);
    }
}
```

### Étape 4: Ajouter les Routes

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::patch('/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/{notification}', [NotificationController::class, 'destroy']);
    });
});
```

### Étape 5: Utiliser dans le Code

```php
// Créer une notification
Notification::create([
    'user_id' => $user->id,
    'type' => 'appointment_booked',
    'title' => 'Rendez-vous confirmé',
    'message' => 'Votre rendez-vous a été confirmé',
    'data' => json_encode(['appointment_id' => $appointment->id]),
    'priority' => 'high'
]);

// Ou avec Eloquent
$user->notifications()->create([
    'type' => 'system',
    'title' => 'Bienvenue',
    'message' => 'Bienvenue sur notre plateforme',
]);
```

---

## 📊 Types de Notifications Supportées

```php
[
    'appointment',     // Concernant les rendez-vous
    'review',         // Concernant les avis
    'payment',        // Concernant les paiements
    'system',         // Notifications système
    'promotion',      // Offres promotionnelles
    'booking',        // Confirmations de réservation
    'cancellation'    // Annulations
]
```

---

## 🔐 Considérations de Sécurité

1. **Autorisation**: Vérifier que l'utilisateur ne peut voir que ses notifications
2. **Validation**: Valider tous les types et les données JSON
3. **Rate Limiting**: Limiter la création de notifications
4. **Audit**: Logger les créations pour traçabilité

---

## 🚀 Optimisations

1. **Indexes DB**: Sur `user_id`, `is_read`, `type`, `created_at`
2. **Soft Delete**: Considérer d'utiliser `softDeletes()` au lieu de DELETE physique
3. **Archivage**: Archiver les notifications anciennes
4. **Cache**: Cacher les compteurs non-lus
5. **Async**: Envoyer via jobs/queues pour les notifications externes

---

## 📚 Documentation Complète

Voir aussi:
- [SALON_OWNER_API.md](SALON_OWNER_API.md) - Routes salon owner
- [HOMEBARBER_API_DOCUMENTATION.md](HOMEBARBER_API_DOCUMENTATION.md) - API barbier
- [HOMEBARBER_README.md](HOMEBARBER_README.md) - Détails système
