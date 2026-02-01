<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\UserDevice;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Types de notifications valides
     */
    const TYPE_RESERVATION = 'reservation';
    const TYPE_SALON = 'salon';
    const TYPE_SYSTEM = 'system';
    const TYPE_PROMOTION = 'promotion';

    /**
     * Créer une notification
     *
     * @param int $userId
     * @param string $type
     * @param string $title
     * @param string $message
     * @param array $data
     * @return Notification|null
     */
    public function createNotification(
        $userId,
        $type,
        $title,
        $message,
        $data = null
    ) {
        try {
            $notification = Notification::create([
                'id_user' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'data' => $data ? json_encode($data) : null,
                'read_at' => null,
            ]);

            // Envoyer les push notifications si l'utilisateur a des tokens
            $this->sendPushNotification($userId, $title, $message);

            return $notification;
        } catch (\Exception $e) {
            Log::error('Erreur lors de la création d\'une notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Notification de réservation
     *
     * @param int $userId
     * @param string $status
     * @param string $barberName
     * @param string $salonName
     * @param string $reservationDate
     * @return Notification|null
     */
    public function notifyReservation(
        $userId,
        $status,
        $barberName,
        $salonName,
        $reservationDate
    ) {
        $titles = [
            'pending' => 'Réservation en attente',
            'confirmed' => 'Réservation confirmée',
            'cancelled' => 'Réservation annulée',
            'completed' => 'Réservation terminée',
            'rescheduled' => 'Réservation reprogrammée',
        ];

        $messages = [
            'pending' => "Votre réservation chez $salonName avec $barberName est en attente de confirmation.",
            'confirmed' => "Votre réservation chez $salonName avec $barberName est confirmée pour le $reservationDate.",
            'cancelled' => "Votre réservation chez $salonName a été annulée.",
            'completed' => "Votre réservation chez $salonName avec $barberName est terminée. N'oubliez pas de laisser un avis!",
            'rescheduled' => "Votre réservation chez $salonName a été reprogrammée pour le $reservationDate.",
        ];

        $title = $titles[$status] ?? 'Mise à jour de réservation';
        $message = $messages[$status] ?? 'Votre réservation a été mise à jour.';

        return $this->createNotification(
            $userId,
            self::TYPE_RESERVATION,
            $title,
            $message,
            [
                'status' => $status,
                'barber_name' => $barberName,
                'salon_name' => $salonName,
                'reservation_date' => $reservationDate,
            ]
        );
    }

    /**
     * Notification de salon
     *
     * @param int $userId
     * @param string $action
     * @param string $salonName
     * @param string $message
     * @return Notification|null
     */
    public function notifySalon(
        $userId,
        $action,
        $salonName,
        $message
    ) {
        $titles = [
            'new_review' => 'Nouvel avis reçu',
            'new_follower' => 'Nouveau suivi',
            'promotion' => 'Nouvelle promotion',
            'update' => 'Mise à jour du salon',
        ];

        $title = $titles[$action] ?? 'Notification du salon';

        return $this->createNotification(
            $userId,
            self::TYPE_SALON,
            $title,
            $message,
            [
                'action' => $action,
                'salon_name' => $salonName,
            ]
        );
    }

    /**
     * Notification système
     *
     * @param int $userId
     * @param string $title
     * @param string $message
     * @param array $data
     * @return Notification|null
     */
    public function notifySystem(
        $userId,
        $title,
        $message,
        $data = null
    ) {
        return $this->createNotification(
            $userId,
            self::TYPE_SYSTEM,
            $title,
            $message,
            $data
        );
    }

    /**
     * Notification de promotion
     *
     * @param int $userId
     * @param string $promotionName
     * @param string $discount
     * @param string $expiryDate
     * @return Notification|null
     */
    public function notifyPromotion(
        $userId,
        $promotionName,
        $discount,
        $expiryDate
    ) {
        $title = "🎉 Promotion: $promotionName";
        $message = "Obtenez $discount de réduction! Valide jusqu'au $expiryDate.";

        return $this->createNotification(
            $userId,
            self::TYPE_PROMOTION,
            $title,
            $message,
            [
                'promotion_name' => $promotionName,
                'discount' => $discount,
                'expiry_date' => $expiryDate,
            ]
        );
    }

    /**
     * Envoyer une notification push à l'utilisateur
     *
     * @param int $userId
     * @param string $title
     * @param string $message
     * @return bool
     */
    public function sendPushNotification($userId, $title, $message)
    {
        try {
            // Récupérer tous les appareils actifs de l'utilisateur
            $devices = UserDevice::where('id_user', $userId)
                ->where('is_active', true)
                ->whereNotNull('push_token')
                ->get();

            if ($devices->isEmpty()) {
                return false;
            }

            foreach ($devices as $device) {
                $this->sendToDevice($device, $title, $message);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'envoi de push notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envoyer une notification push à un appareil spécifique
     * Vous pouvez intégrer Firebase, OneSignal, ou un autre service ici
     *
     * @param UserDevice $device
     * @param string $title
     * @param string $message
     * @return bool
     */
    private function sendToDevice($device, $title, $message)
    {
        try {
            // Exemple d'intégration Firebase Cloud Messaging
            // Vous devez installer: composer require kreait/firebase-php

            // Pour l'instant, on log simplement
            Log::info("Push Notification to {$device->device_type}: {$title} - {$message}");

            // TODO: Implémenter l'intégration FCM/APNs
            /*
            $message = CloudMessage::new()
                ->withNotification(Notification::create($title, $message))
                ->withData(['user_id' => $device->id_user]);
            
            $messaging->send($device->push_token, $message);
            */

            return true;
        } catch (\Exception $e) {
            Log::error("Erreur envoi push pour device {$device->id_device}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Créer une notification pour plusieurs utilisateurs
     *
     * @param array $userIds
     * @param string $type
     * @param string $title
     * @param string $message
     * @param array $data
     * @return int
     */
    public function createBulkNotification(
        $userIds,
        $type,
        $title,
        $message,
        $data = null
    ) {
        $count = 0;

        foreach ($userIds as $userId) {
            if ($this->createNotification($userId, $type, $title, $message, $data)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Envoyer une notification de rappel (X heures avant une réservation)
     *
     * @param int $userId
     * @param string $salonName
     * @param string $barberName
     * @param string $reservationTime
     * @return Notification|null
     */
    public function notifyReservationReminder(
        $userId,
        $salonName,
        $barberName,
        $reservationTime
    ) {
        $title = 'Rappel: Votre réservation approche';
        $message = "Vous avez une réservation chez $salonName avec $barberName à $reservationTime.";

        return $this->createNotification(
            $userId,
            self::TYPE_RESERVATION,
            $title,
            $message,
            [
                'type' => 'reminder',
                'salon_name' => $salonName,
                'barber_name' => $barberName,
                'reservation_time' => $reservationTime,
            ]
        );
    }

    /**
     * Supprimer les notifications lues plus anciennes que X jours
     *
     * @param int $days
     * @return int
     */
    public function deleteOldNotifications($days = 30)
    {
        return Notification::where('read_at', '<', now()->subDays($days))->delete();
    }
}
