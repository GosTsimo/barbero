<?php

namespace App\Jobs;

use App\Models\Reservation;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendReservationReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Nombre de fois que le job peut être retryé avant d'échouer
     */
    public $tries = 3;

    /**
     * Le temps en secondes avant le timeout du job
     */
    public $timeout = 120;

    /**
     * Créer une nouvelle instance du job
     */
    public function __construct()
    {
        //
    }

    /**
     * Exécuter le job
     */
    public function handle(NotificationService $notificationService)
    {
        try {
            Log::info('SendReservationReminders: Démarrage du job');

            // Récupérer les réservations confirmées dans les 24-25 heures
            $reservations = Reservation::where('status', 'CONFIRMED')
                ->whereBetween('start_time', [
                    now(),
                    now()->addHours(25)
                ])
                ->get();

            Log::info("SendReservationReminders: {$reservations->count()} réservations trouvées");

            foreach ($reservations as $reservation) {
                try {
                    // Envoyer la notification de rappel
                    $notificationService->notifyReservationReminder(
                        $reservation->id_user,
                        $reservation
                    );

                    Log::info("SendReservationReminders: Rappel envoyé pour la réservation {$reservation->id_reservation}");

                } catch (\Exception $e) {
                    Log::error("SendReservationReminders: Erreur pour la réservation {$reservation->id_reservation}: {$e->getMessage()}");
                    // Continuer avec les autres réservations même si une échoue
                }
            }

            Log::info('SendReservationReminders: Fin du job');

        } catch (\Exception $e) {
            Log::error("SendReservationReminders: Erreur générale: {$e->getMessage()}");
            throw $e;
        }
    }

    /**
     * Gérer les échecs du job
     */
    public function failed(\Throwable $exception)
    {
        Log::error("SendReservationReminders: Le job a échoué après {$this->tries} tentatives");
        Log::error("Erreur: {$exception->getMessage()}");
    }
}
