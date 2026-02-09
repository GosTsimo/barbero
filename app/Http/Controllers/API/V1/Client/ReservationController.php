<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ListReservationsRequest;
use App\Http\Requests\API\V1\CreateReservationRequest;
use App\Http\Requests\API\V1\UpdateReservationRequest;
use App\Http\Requests\API\V1\CancelReservationRequest;
use App\Http\Requests\API\V1\RescheduleRequest;
use App\Http\Requests\API\V1\CheckAvailabilityRequest;
use App\Http\Requests\API\V1\GetSlotsRequest;
use App\Http\Requests\API\V1\GetAvailableBarbersRequest;
use App\Http\Requests\API\V1\ValidatePromoRequest;
use App\Http\Requests\API\V1\CreateWalkInRequest;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Client;
use App\Models\Barber;
use App\Models\AuditLog;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ReservationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Get all reservations for the authenticated user.
     *
     * @param ListReservationsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservations(ListReservationsRequest $request)
    {
        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'data' => []
                ], 404);
            }
            
            $perPage = $request->input('per_page', 10);
            $status = $request->input('status');
            $sortBy = $request->input('sort_by', 'newest');
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');
            $salonId = $request->input('salon_id');

            $query = Reservation::where('id_client', $client->id_clients)
                ->with(['salon', 'barber', 'services', 'client']);

            // Filter by status
            if ($status) {
                $query->where('status', $status);
            }

            // Filter by date range
            if ($fromDate) {
                $query->whereDate('reservation_date', '>=', $fromDate);
            }
            if ($toDate) {
                $query->whereDate('reservation_date', '<=', $toDate);
            }

            // Filter by salon
            if ($salonId) {
                $query->where('id_salon', $salonId);
            }

            // Apply sorting
            switch ($sortBy) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_asc':
                    $query->orderBy('reservation_date', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('reservation_date', 'desc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            $reservations = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Réservations récupérées avec succès',
                'data' => $this->formatReservations($reservations->items()),
                'pagination' => [
                    'total' => $reservations->total(),
                    'per_page' => $reservations->perPage(),
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific reservation by ID.
     *
     * @param int $reservationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservationDetails($reservationId)
    {
        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            $reservation = Reservation::where('id_client', $client->id_clients)
                ->where('id_reservation', $reservationId)
                ->with(['salon', 'barber', 'services', 'client', 'reviews'])
                ->first();

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Réservation récupérée avec succès',
                'data' => $this->formatReservation($reservation),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la réservation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new reservation.
     *
     * @param CreateReservationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createReservation(CreateReservationRequest $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            $salonId = $request->input('id_salon');
            $barberId = $request->input('id_barber');
            $services = $request->input('services');
            $reservationDate = $request->input('reservation_date');
            $startTime = $request->input('start_time');
            $notes = $request->input('notes');
            $reminderEnabled = $request->input('reminder_enabled', true);

            // Verify barber works at salon
            $barber = DB::table('barbers')
                ->where('id_barber', $barberId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$barber) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'appartient pas à ce salon',
                ], 422);
            }

            // Check availability - verify no overlapping reservations for this barber on this date/time
            $reservationStart = Carbon::createFromFormat('Y-m-d H:i', "$reservationDate $startTime");
            
            // Calculate total duration (ensure it's an integer)
            $totalDuration = (int)Service::whereIn('id_service', $services)
                ->sum('duration');

            $reservationEnd = $reservationStart->copy()->addMinutes($totalDuration);

            // Check for overlapping reservations with this barber
            $existingReservation = Reservation::where('id_salon', $salonId)
                ->whereDate('reservation_date', $reservationDate)
                ->where('status', '!=', 'CANCELLED')
                ->where('status', '!=', 'NO_SHOW')
                ->whereHas('services', function ($query) use ($barberId) {
                    $query->where('reservation_service_items.id_barber', $barberId);
                })
                ->with(['services' => function ($query) use ($barberId) {
                    $query->wherePivot('id_barber', $barberId);
                }])
                ->get()
                ->filter(function ($reservation) use ($reservationStart, $reservationEnd) {
                    $existingStart = Carbon::parse($reservation->start_time);
                    $existingEnd = Carbon::parse($reservation->end_time);
                    // Check if times overlap
                    return $existingStart < $reservationEnd && $existingEnd > $reservationStart;
                })
                ->first();

            if ($existingReservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cette plage horaire n\'est pas disponible',
                ], 422);
            }

            // Create reservation
            $reservation = Reservation::create([
                'id_client' => $client->id_clients,
                'id_salon' => $salonId,
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => $reservationEnd->format('H:i'),
                'total_price' => 0, // Will be calculated when attaching services
                'status' => 'PENDING',
                'source' => 'mobile_app',
            ]);

            // Attach services with barber info and pricing
            $serviceData = [];
            $totalPrice = 0;
            
            foreach ($services as $serviceId) {
                $service = Service::find($serviceId);
                if ($service) {
                    $serviceData[$serviceId] = [
                        'id_barber' => $barberId,
                        'price_at_booking' => $service->price,
                        'discounted_price' => $service->price,
                        'duration_at_booking' => $service->duration,
                        'status' => 'PENDING'
                    ];
                    $totalPrice += $service->price;
                }
            }
            
            // Update reservation total price
            $reservation->update(['total_price' => $totalPrice]);
            
            // Attach services
            $reservation->services()->sync($serviceData);

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'table_name' => 'reservations',
                'record_id' => $reservation->id_reservation,
                'action' => 'create',
                'old_values' => null,
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // ✅ Envoyer une notification de nouvelle réservation
            $this->notificationService->notifyReservation(
                $userId,
                'new_booking',
                $reservation,
                'Votre réservation a été créée avec succès!'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation créée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'services'])),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la réservation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a reservation.
     *
     * @param int $reservationId
     * @param UpdateReservationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateReservation($reservationId, UpdateReservationRequest $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            $reservation = Reservation::where('id_client', $client->id_clients)
                ->where('id_reservation', $reservationId)
                ->first();

            if (!$reservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                ], 404);
            }

            if ($reservation->status !== 'pending' && $reservation->status !== 'confirmed') {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas modifier une réservation avec ce statut',
                ], 422);
            }

            $oldValues = $reservation->toArray();

            // Update notes
            if ($request->has('notes')) {
                $reservation->notes = $request->input('notes');
            }

            // Update reminder
            if ($request->has('reminder_enabled')) {
                $reservation->reminder_enabled = $request->input('reminder_enabled');
            }

            // Update status notes
            if ($request->has('status_notes')) {
                $reservation->status_notes = $request->input('status_notes');
            }

            $reservation->updated_at = now();
            $reservation->save();

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'table_name' => 'reservations',
                'record_id' => $reservationId,
                'action' => 'update',
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation mise à jour avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services'])),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la réservation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel a reservation.
     *
     * @param int $reservationId
     * @param CancelReservationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelReservation($reservationId, CancelReservationRequest $request)
    {
        DB::beginTransaction();

        try {
            $debugLogs = [];
            $userId = auth('sanctum')->id();
            $debugLogs[] = 'userId: ' . $userId;
            
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $debugLogs[] = 'Client found: id_clients=' . $client->id_clients;

            $reservation = Reservation::where('id_client', $client->id_clients)
                ->where('id_reservation', $reservationId)
                ->first();

            if (!$reservation) {
                DB::rollBack();
                $debugLogs[] = 'Reservation not found';
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }

            $debugLogs[] = 'Reservation found: ' . $reservationId;
            $debugLogs[] = 'Current status: ' . $reservation->status;

            if (in_array($reservation->status, ['CANCELLED', 'COMPLETED', 'NO_SHOW'])) {
                DB::rollBack();
                $debugLogs[] = 'Cannot cancel: status is ' . $reservation->status;
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être annulée',
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 422);
            }

            // Check if cancellation is within allowed time
            try {
                $reservationDate = $reservation->reservation_date instanceof \Carbon\Carbon 
                    ? $reservation->reservation_date->format('Y-m-d')
                    : $reservation->reservation_date;
                $reservationTime = $reservation->start_time;
                
                $debugLogs[] = 'Parsing date: ' . $reservationDate . ' ' . $reservationTime;
                
                $reservationDateTime = Carbon::createFromFormat(
                    'Y-m-d H:i:s',
                    $reservationDate . ' ' . $reservationTime
                );
                
                $debugLogs[] = 'Reservation DateTime: ' . $reservationDateTime->format('Y-m-d H:i:s');
                
                $hoursUntilReservation = $reservationDateTime->diffInHours(now());
                $debugLogs[] = 'Hours until reservation: ' . $hoursUntilReservation;

                // Note: Pas de vérification de délai minimum d'annulation
                // Les clients peuvent annuler à tout moment
            } catch (\Exception $e) {
                DB::rollBack();
                $debugLogs[] = 'Error parsing date: ' . $e->getMessage();
                return response()->json([
                    'success' => false,
                    'message' => 'Erreur lors de la vérification de la réservation',
                    'error' => $e->getMessage(),
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 500);
            }

            $oldValues = $reservation->toArray();
            $reason = $request->input('reason');
            
            $debugLogs[] = 'Updating reservation: status=CANCELLED, reason=' . $reason;

            $reservation->status = 'CANCELLED';
            $reservation->cancellation_reason = $reason;
            $reservation->updated_at = now();
            $reservation->save();

            $debugLogs[] = 'Reservation saved';

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'table_name' => 'reservations',
                'record_id' => $reservationId,
                'action' => 'delete',
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            $debugLogs[] = 'Audit logged';

            // ✅ Envoyer une notification d'annulation
            $this->notificationService->notifyReservation(
                $userId,
                'booking_cancelled',
                $reservation,
                'Votre réservation a été annulée.'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services'])),
                'debug' => config('app.debug') ? $debugLogs : null
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation de la réservation',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
                'debug' => config('app.debug') ? ($debugLogs ?? []) : null
            ], 500);
        }
    }

    /**
     * Reschedule a reservation.
     *
     * @param int $reservationId
     * @param RescheduleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function rescheduleReservation($reservationId, RescheduleRequest $request)
    {
        DB::beginTransaction();

        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            $reservation = Reservation::where('id_client', $client->id_clients)
                ->where('id_reservation', $reservationId)
                ->first();

            if (!$reservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                ], 404);
            }

            if (!in_array($reservation->status, ['pending', 'confirmed'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être reportée',
                ], 422);
            }

            $newDate = $request->input('new_reservation_date');
            $newTime = $request->input('new_start_time');
            $barberId = $request->input('id_barber', $reservation->id_barber);
            $reason = $request->input('reason');

            // Check if new barber belongs to same salon if changed
            if ($barberId !== $reservation->id_barber) {
                $barber = DB::table('barbers')
                    ->where('id_barber', $barberId)
                    ->where('id_salon', $reservation->id_salon)
                    ->first();

                if (!$barber) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Le nouveau barbier n\'appartient pas à ce salon',
                    ], 422);
                }
            }

            // Check availability for new time
            $existingReservation = Reservation::where('id_barber', $barberId)
                ->where('reservation_date', $newDate)
                ->where('start_time', $newTime)
                ->where('id_reservation', '!=', $reservationId)
                ->where('status', '!=', 'cancelled')
                ->first();

            if ($existingReservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cette plage horaire n\'est pas disponible',
                ], 422);
            }

            $oldValues = $reservation->toArray();

            // Calculate new end time
            $totalDuration = $reservation->services()->sum('duration_minutes');
            $newEndTime = Carbon::createFromFormat('H:i', $newTime)
                ->addMinutes($totalDuration)
                ->format('H:i');

            $reservation->reservation_date = $newDate;
            $reservation->start_time = $newTime;
            $reservation->end_time = $newEndTime;
            $reservation->id_barber = $barberId;
            $reservation->rescheduled_reason = $reason;
            $reservation->updated_at = now();
            $reservation->save();

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'table_name' => 'reservations',
                'record_id' => $reservationId,
                'action' => 'update',
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            // ✅ Envoyer une notification de reprogrammation
            $this->notificationService->notifyReservation(
                $userId,
                'booking_rescheduled',
                $reservation,
                'Votre réservation a été reportée.'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation reportée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services'])),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du report de la réservation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format a single reservation for response.
     *
     * @param Reservation $reservation
     * @return array
     */
    private function formatReservation($reservation)
    {
        try {
            // Get barber from the first service's pivot data
            $barber = null;
            if ($reservation->services && $reservation->services->count() > 0) {
                $firstService = $reservation->services->first();
                $barberId = $firstService->pivot->id_barber ?? null;
                if ($barberId) {
                    $barber = Barber::find($barberId);
                }
            }
            
            return [
                'id' => $reservation->id_reservation ?? null,
                'salon' => [
                    'id' => $reservation->salon?->id_salon ?? null,
                    'name' => $reservation->salon?->name ?? null,
                    'address' => $reservation->salon?->address ?? null,
                    'phone' => $reservation->salon?->phone_number ?? null,
                ],
                'barber' => [
                    'id' => $barber?->id_barber ?? null,
                    'name' => $barber?->name ?? null,
                    'rating' => $barber?->rating ?? null,
                ],
                'services' => $reservation->services ? $reservation->services->map(function ($service) {
                    return [
                        'id' => $service->id_service ?? null,
                        'name' => $service->name ?? null,
                        'duration' => $service->duration ?? null,
                        'price' => $service->price ?? null,
                    ];
                })->toArray() : [],
                'date' => $reservation->reservation_date ?? null,
                'time' => $reservation->start_time ?? null,
                'end_time' => $reservation->end_time ?? null,
                'status' => $reservation->status ?? null,
                'total_price' => (float)($reservation->total_price ?? 0),
            ];
        } catch (\Exception $e) {
            Log::error('Error formatting reservation: ' . $e->getMessage(), [
                'reservation_id' => $reservation->id_reservation ?? null,
                'error' => $e->getTraceAsString(),
            ]);
            return [];
        }
    }

    /**
     * Format multiple reservations for response.
     *
     * @param array $reservations
     * @return array
     */
    private function formatReservations($reservations)
    {
        return array_map(function ($reservation) {
            return $this->formatReservation($reservation);
        }, $reservations);
    }

    /**
     * Get client IP address.
     *
     * @return string
     */
    private function getClientIp()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        }
        return $ip;
    }

    /**
     * Vérifier la disponibilité pour une réservation
     *
     * @param CheckAvailabilityRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkAvailability(CheckAvailabilityRequest $request)
    {
        try {
            $salonId = $request->input('id_salon');
            $barberId = $request->input('id_barber');
            $reservationDate = $request->input('reservation_date');
            $startTime = $request->input('start_time');
            $durationMinutes = $request->input('duration_minutes');

            // Vérifier que le barbier appartient au salon
            $barber = DB::table('barbers')
                ->where('id_barber', $barberId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'appartient pas à ce salon',
                ], 422);
            }

            // Calculer l'heure de fin
            $endTime = Carbon::createFromFormat('H:i', $startTime)
                ->addMinutes($durationMinutes)
                ->format('H:i');

            // Vérifier s'il existe une réservation qui chevauche
            $conflictingReservation = Reservation::where('id_barber', $barberId)
                ->where('reservation_date', $reservationDate)
                ->where('status', '!=', 'cancelled')
                ->whereRaw("? < end_time AND start_time < ?", [$startTime, $endTime])
                ->first();

            if ($conflictingReservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette plage horaire n\'est pas disponible',
                    'available' => false,
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'La plage horaire est disponible',
                'available' => true,
                'data' => [
                    'date' => $reservationDate,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'duration_minutes' => $durationMinutes,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la vérification de disponibilité',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtenir les créneaux disponibles pour une réservation
     *
     * @param GetSlotsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableSlots(GetSlotsRequest $request)
    {
        $debugLogs = [];
        
        try {
            $salonId = (int)$request->input('id_salon');
            $barberId = (int)$request->input('id_barber');
            $reservationDate = $request->input('reservation_date');
            $durationMinutes = (int)$request->input('duration_minutes');
            $page = (int)$request->input('page', 1);
            $perPage = (int)$request->input('per_page', 20);

            $logEntry = '🔄 getAvailableSlots: Starting slot search with parameters: id_salon='.$salonId.', id_barber='.$barberId.', reservation_date='.$reservationDate.', duration_minutes='.$durationMinutes;
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Vérifier que le barbier appartient au salon
            $barber = DB::table('barbers')
                ->where('id_barber', $barberId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$barber) {
                $logEntry = '❌ getAvailableSlots: Barber not found or not in salon (id_barber='.$barberId.', id_salon='.$salonId.')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'appartient pas à ce salon',
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 422);
            }

            $logEntry = '✅ getAvailableSlots: Barber found (id_barber='.$barber->id_barber.', id_salon='.$barber->id_salon.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Déterminer le jour de la semaine (0=dimanche, 1=lundi, etc.)
            try {
                $date = Carbon::createFromFormat('Y-m-d', $reservationDate, 'UTC');
                $dayOfWeek = $date->dayOfWeek;
                $dayName = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$dayOfWeek];
                $logEntry = '📅 getAvailableSlots: Date parsed - reservation_date='.$reservationDate.', day_of_week='.$dayOfWeek.' ('.$dayName.')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
            } catch (\Exception $dateException) {
                $logEntry = '❌ getAvailableSlots: Invalid date format ('.$reservationDate.') - '.$dateException->getMessage();
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Format de date invalide. Utilisez YYYY-MM-DD',
                    'error' => $dateException->getMessage(),
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 422);
            }

            // Récupérer les disponibilités du barbier pour ce jour de la semaine
            $availabilities = DB::table('barber_availabilities')
                ->where('id_barber', $barberId)
                ->where('day_of_week', $dayOfWeek)
                ->orderBy('start_time', 'asc')
                ->get();

            $logEntry = '🔍 getAvailableSlots: Found '.$availabilities->count().' availability window(s) for day '.$dayOfWeek;
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            if ($availabilities->isNotEmpty()) {
                foreach ($availabilities as $avail) {
                    $debugLogs[] = '  - Window: '.$avail->start_time.' to '.$avail->end_time;
                }
            }

            if ($availabilities->isEmpty()) {
                $logEntry = '⚠️ getAvailableSlots: No availabilities found for this day (id_barber='.$barberId.', day_of_week='.$dayOfWeek.')';
                Log::warning($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun créneau disponible pour cette date',
                    'data' => [],
                    'pagination' => [
                        'total' => 0,
                        'per_page' => $perPage,
                        'current_page' => $page,
                        'last_page' => 0,
                    ],
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 200);
            }

            // Générer les créneaux libres
            $availableSlots = [];
            foreach ($availabilities as $availability) {
                try {
                    $currentTime = Carbon::createFromFormat('H:i:s', $availability->start_time);
                    $endTime = Carbon::createFromFormat('H:i:s', $availability->end_time);
                } catch (\Exception $timeException) {
                    // Fallback si le format est H:i
                    $currentTime = Carbon::createFromFormat('H:i', $availability->start_time);
                    $endTime = Carbon::createFromFormat('H:i', $availability->end_time);
                }

                $logEntry = '📊 getAvailableSlots: Processing window '.$availability->start_time.' to '.$availability->end_time.' (duration needed: '.$durationMinutes.' min)';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;

                $slotsInWindow = 0;
                while ($currentTime->copy()->addMinutes($durationMinutes)->lessThanOrEqualTo($endTime)) {
                    $slotStart = $currentTime->copy();
                    $slotEnd = $currentTime->copy()->addMinutes($durationMinutes);

                    // Vérifier s'il n'y a pas de réservation conflictuelle (via reservation_service_items)
                    $conflict = DB::table('reservations as r')
                        ->join('reservation_service_items as rsi', 'r.id_reservation', '=', 'rsi.id_reservation')
                        ->where('rsi.id_barber', $barberId)
                        ->where('r.reservation_date', $reservationDate)
                        ->where('r.status', '!=', 'CANCELLED')
                        ->whereRaw("? < r.end_time AND r.start_time < ?", [$slotStart->format('H:i'), $slotEnd->format('H:i')])
                        ->exists();

                    if ($conflict) {
                        $debugLogs[] = '    ⚠️ Slot '.$slotStart->format('H:i').'-'.$slotEnd->format('H:i').': CONFLICT';
                    } else {
                        $debugLogs[] = '    ✅ Slot '.$slotStart->format('H:i').'-'.$slotEnd->format('H:i').': AVAILABLE';
                        $availableSlots[] = [
                            'start_time' => $slotStart->format('H:i'),
                            'end_time' => $slotEnd->format('H:i'),
                            'duration_minutes' => $durationMinutes,
                        ];
                        $slotsInWindow++;
                    }

                    $currentTime->addMinutes($durationMinutes); // Ajouter la durée pour éviter les chevauchements
                }

                $logEntry = '📈 Window processed: '.$slotsInWindow.' available slot(s) generated';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
            }

            $logEntry = '📊 getAvailableSlots: Total '.count($availableSlots).' slots available across all windows';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Paginer les résultats
            $paginatedSlots = array_slice($availableSlots, ($page - 1) * $perPage, $perPage);
            $totalSlots = count($availableSlots);

            $logEntry = '✅ getAvailableSlots: Response ready - Total '.$totalSlots.' slots (page '.$page.' of '.ceil($totalSlots / $perPage).')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json([
                'success' => true,
                'message' => 'Créneaux disponibles récupérés avec succès',
                'data' => $paginatedSlots,
                'pagination' => [
                    'total' => $totalSlots,
                    'per_page' => $perPage,
                    'current_page' => $page,
                    'last_page' => ceil($totalSlots / $perPage),
                ],
                'debug' => config('app.debug') ? $debugLogs : null
            ], 200);

        } catch (\Exception $e) {
            $logEntry = '❌ getAvailableSlots: Exception - '.$e->getMessage().' (File: '.$e->getFile().', Line: '.$e->getLine().')';
            Log::error($logEntry);
            $debugLogs[] = $logEntry;
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux',
                'error' => $e->getMessage(),
                'debug' => config('app.debug') ? $debugLogs : null
            ], 500);
        }
    }

    /**
     * Obtenir les barbiers disponibles pour un service
     *
     * @param GetAvailableBarbersRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableBarbers(GetAvailableBarbersRequest $request)
    {
        try {
            $salonId = $request->input('id_salon');
            $serviceId = $request->input('id_service');
            $reservationDate = $request->input('reservation_date');
            $startTime = $request->input('start_time');
            $sortBy = $request->input('sort_by', 'rating');

            // Récupérer le service pour obtenir sa durée
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                ], 404);
            }

            // Récupérer les barbiers du salon qui offrent ce service
            $query = DB::table('barbers')
                ->join('barber_services', 'barbers.id_barber', '=', 'barber_services.id_barber')
                ->where('barbers.id_salon', $salonId)
                ->where('barber_services.id_service', $serviceId)
                ->where('barbers.status', 'active')
                ->select('barbers.*');

            // Appliquer le tri
            switch ($sortBy) {
                case 'experience':
                    $query->orderBy('years_of_experience', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('barbers.created_at', 'desc');
                    break;
                case 'availability':
                    // Trier par disponibilité (nombre de réservations)
                    $query->selectRaw('barbers.*, COUNT(reservations.id_reservation) as reservation_count')
                        ->leftJoin('reservations', function ($join) use ($reservationDate, $startTime, $service) {
                            $endTime = Carbon::createFromFormat('H:i', $startTime)
                                ->addMinutes($service->duration_minutes)
                                ->format('H:i');
                            
                            $join->on('reservations.id_barber', '=', 'barbers.id_barber')
                                ->where('reservations.reservation_date', $reservationDate)
                                ->where('reservations.status', '!=', 'cancelled')
                                ->whereRaw("? < reservations.end_time AND reservations.start_time < ?", [$startTime, $endTime]);
                        })
                        ->groupBy('barbers.id_barber')
                        ->orderBy('reservation_count', 'asc');
                    break;
                case 'rating':
                default:
                    $query->orderBy('average_rating', 'desc');
            }

            $barbers = $query->get();

            if ($barbers->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun barbier disponible pour ce service',
                    'data' => [],
                ], 200);
            }

            return response()->json([
                'success' => true,
                'message' => 'Barbiers disponibles récupérés avec succès',
                'data' => $barbers->map(function ($barber) {
                    $barberUser = DB::table('users')->where('id', $barber->id_user)->first();
                    
                    return [
                        'id' => $barber->id_barber,
                        'name' => $barberUser ? $barberUser->name : 'N/A',
                        'biography' => $barber->biography,
                        'specialization' => $barber->specialization,
                        'years_of_experience' => $barber->years_of_experience,
                        'average_rating' => $barber->average_rating,
                        'number_of_reviews' => $barber->number_of_reviews,
                        'reservation_count' => $barber->reservation_count ?? 0,
                    ];
                })->toArray(),
                'count' => $barbers->count(),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des barbiers',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Valider un code promotionnel
     *
     * @param ValidatePromoRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function validatePromoCode(ValidatePromoRequest $request)
    {
        try {
            $userId = auth('sanctum')->id();
            $promoCode = $request->input('promo_code');
            $salonId = $request->input('id_salon');
            $totalAmount = $request->input('total_amount');

            // Récupérer le code promo
            $promo = DB::table('promotion_codes')
                ->where('code', strtoupper($promoCode))
                ->first();

            if (!$promo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code promotionnel invalide',
                    'valid' => false,
                ], 200);
            }

            // Vérifier si le code est actif
            if (!$promo->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce code promotionnel n\'est pas actif',
                    'valid' => false,
                ], 200);
            }

            // Vérifier les dates d'expiration
            if ($promo->starts_at && Carbon::parse($promo->starts_at)->isFuture()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce code promotionnel n\'est pas encore valide',
                    'valid' => false,
                ], 200);
            }

            if ($promo->expires_at && Carbon::parse($promo->expires_at)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce code promotionnel a expiré',
                    'valid' => false,
                ], 200);
            }

            // Vérifier le nombre d'utilisations
            if ($promo->max_uses) {
                $usageCount = DB::table('promotion_usage')
                    ->where('promotion_code_id', $promo->id)
                    ->count();

                if ($usageCount >= $promo->max_uses) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce code promotionnel a atteint sa limite d\'utilisation',
                        'valid' => false,
                    ], 200);
                }
            }

            // Vérifier si l'utilisateur a déjà utilisé ce code
            if ($promo->max_uses_per_user) {
                $userUsageCount = DB::table('promotion_usage')
                    ->where('promotion_code_id', $promo->id)
                    ->where('id_user', $userId)
                    ->count();

                if ($userUsageCount >= $promo->max_uses_per_user) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous avez déjà utilisé ce code promotionnel',
                        'valid' => false,
                    ], 200);
                }
            }

            // Vérifier si le code s'applique au salon spécifié
            if ($salonId) {
                $applicableSalon = DB::table('promotion_salon')
                    ->where('promotion_code_id', $promo->id)
                    ->where('id_salon', $salonId)
                    ->first();

                if ($promo->applicable_to === 'specific_salons' && !$applicableSalon) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce code n\'est pas applicable à ce salon',
                        'valid' => false,
                    ], 200);
                }
            }

            // Vérifier le montant minimum si fourni
            if ($totalAmount && $promo->min_amount && $totalAmount < $promo->min_amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le montant minimum requis est ' . $promo->min_amount,
                    'valid' => false,
                    'min_amount' => $promo->min_amount,
                ], 200);
            }

            // Calculer la réduction
            $discount = 0;
            if ($promo->discount_type === 'percentage') {
                $discount = $totalAmount ? ($totalAmount * $promo->discount_value / 100) : 0;
            } else {
                $discount = $promo->discount_value;
            }

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'table_name' => 'promotion_codes',
                'record_id' => $promo->id,
                'action' => 'create',
                'old_values' => null,
                'new_values' => json_encode(['code' => $promoCode, 'discount' => $discount]),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Code promotionnel valide',
                'valid' => true,
                'data' => [
                    'code' => $promoCode,
                    'discount_type' => $promo->discount_type,
                    'discount_value' => $promo->discount_value,
                    'discount_amount' => round($discount, 2),
                    'description' => $promo->description,
                    'applicable_to' => $promo->applicable_to,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la validation du code',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtenir l'historique complet des réservations
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservationHistory()
    {
        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'data' => []
                ], 404);
            }
            
            $page = request()->input('page', 1);
            $perPage = request()->input('per_page', 15);
            $sortBy = request()->input('sort_by', 'newest');

            $query = Reservation::where('id_client', $client->id_clients)
                ->whereIn('status', ['CANCELLED', 'REJECTED', 'RESCHEDULED'])
                ->with(['salon', 'barber', 'services', 'client']);

            // Appliquer le tri
            switch ($sortBy) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_asc':
                    $query->orderBy('reservation_date', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('reservation_date', 'desc');
                    break;
                case 'newest':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }

            $reservations = $query->paginate($perPage);

            // Compter les réservations annulées/rejetées par statut
            $allReservations = Reservation::where('id_client', $client->id_clients)
                ->whereIn('status', ['CANCELLED', 'REJECTED', 'RESCHEDULED'])
                ->get();
            $statusCounts = [
                'cancelled' => $allReservations->where('status', 'CANCELLED')->count(),
                'rejected' => $allReservations->where('status', 'REJECTED')->count(),
                'rescheduled' => $allReservations->where('status', 'RESCHEDULED')->count(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Historique des réservations récupéré avec succès',
                'data' => $this->formatReservations($reservations->items()),
                'statistics' => [
                    'total_reservations' => $allReservations->count(),
                    'status_breakdown' => $statusCounts,
                    'total_spent' => $allReservations->sum('total_price'),
                ],
                'pagination' => [
                    'total' => $reservations->total(),
                    'per_page' => $reservations->perPage(),
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtenir les réservations à venir
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUpcomingReservations()
    {
        try {
            $debugLogs = [];
            
            $userId = auth('sanctum')->id();
            $debugLogs[] = 'userId: ' . $userId;
            
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                $debugLogs[] = 'Client not found for userId: ' . $userId;
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'data' => [],
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 404);
            }
            
            $debugLogs[] = 'Client found: id_clients=' . $client->id_clients;
            
            $page = request()->input('page', 1);
            $perPage = request()->input('per_page', 15);
            $daysAhead = request()->input('days_ahead', 90);

            // Vérifier et valider daysAhead
            if (!is_numeric($daysAhead) || $daysAhead < 1 || $daysAhead > 365) {
                $daysAhead = 90;
            }

            $endDate = now()->addDays($daysAhead);
            
            $debugLogs[] = 'Today: ' . now()->format('Y-m-d');
            $debugLogs[] = 'EndDate: ' . $endDate->format('Y-m-d');

            $reservations = Reservation::where('id_client', $client->id_clients)
                ->where('reservation_date', '>=', now()->format('Y-m-d'))
                ->where('reservation_date', '<=', $endDate->format('Y-m-d'))
                ->whereIn('status', ['PENDING', 'CONFIRMED'])
                ->with(['salon', 'barber', 'services', 'client'])
                ->orderBy('reservation_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->paginate($perPage);

            $debugLogs[] = 'Query total: ' . $reservations->total();
            $debugLogs[] = 'Query count: ' . $reservations->count();
            $debugLogs[] = 'Items count: ' . count($reservations->items());

            if ($reservations->isEmpty()) {
                $debugLogs[] = 'No reservations found';
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune réservation à venir',
                    'data' => [],
                    'pagination' => [
                        'total' => 0,
                        'per_page' => $perPage,
                        'current_page' => $page,
                        'last_page' => 0,
                    ],
                    'debug' => config('app.debug') ? $debugLogs : null
                ], 200);
            }

            // Calculer le nombre de jours avant chaque réservation
            $formatted = array_map(function ($reservation) use (&$debugLogs) {
                try {
                    $debugLogs[] = 'Processing reservation ID: ' . $reservation->id_reservation;
                    $debugLogs[] = '  - Date: ' . $reservation->reservation_date;
                    $debugLogs[] = '  - Time: ' . $reservation->start_time;
                    $debugLogs[] = '  - Services count: ' . ($reservation->services ? $reservation->services->count() : 0);
                    
                    $formatted = $this->formatReservation($reservation);
                    
                    if (empty($formatted)) {
                        $debugLogs[] = '  - ERROR: formatReservation returned empty';
                        return null;
                    }
                    
                    $debugLogs[] = '  - formatReservation OK: ' . json_encode($formatted);
                    
                    // Parse the reservation datetime - handle both string and Carbon instances
                    $reservationDate = $reservation->reservation_date instanceof \Carbon\Carbon 
                        ? $reservation->reservation_date->format('Y-m-d')
                        : $reservation->reservation_date;
                    $reservationTime = $reservation->start_time;
                    
                    $debugLogs[] = '  - Parsing date: ' . $reservationDate . ' ' . $reservationTime;
                    
                    $reservationDateTime = Carbon::createFromFormat(
                        'Y-m-d H:i:s',
                        $reservationDate . ' ' . $reservationTime
                    );
                    $formatted['days_until'] = now()->diffInDays($reservationDateTime, false);
                    $formatted['hours_until'] = now()->diffInHours($reservationDateTime, false);
                    
                    return $formatted;
                } catch (\Exception $e) {
                    $debugLogs[] = '  - EXCEPTION: ' . $e->getMessage();
                    return null;
                }
            }, $reservations->items());
            
            $debugLogs[] = 'After array_map: ' . count($formatted) . ' items';
            
            // Filter out null entries
            $formatted = array_filter($formatted, function ($item) {
                return $item !== null;
            });
            
            $debugLogs[] = 'After array_filter: ' . count($formatted) . ' items';

            return response()->json([
                'success' => true,
                'message' => 'Réservations à venir récupérées avec succès',
                'data' => array_values($formatted),
                'pagination' => [
                    'total' => $reservations->total(),
                    'per_page' => $reservations->perPage(),
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                ],
                'debug' => config('app.debug') ? $debugLogs : null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations à venir',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Obtenir les réservations passées
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPastReservations()
    {
        try {
            $userId = auth('sanctum')->id();
            $client = Client::where('id_user', $userId)->first();
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'data' => []
                ], 404);
            }
            
            $page = request()->input('page', 1);
            $perPage = request()->input('per_page', 15);
            $sortBy = request()->input('sort_by', 'newest');

            $query = Reservation::where('id_client', $client->id_clients)
                ->where(function ($q) {
                    $q->where('reservation_date', '<', now()->format('Y-m-d'))
                        ->orWhere(function ($q2) {
                            $q2->where('reservation_date', '=', now()->format('Y-m-d'))
                                ->where('start_time', '<', now()->format('H:i'));
                        });
                })
                ->whereIn('status', ['CANCELLED', 'REJECTED', 'RESCHEDULED'])
                ->with(['salon', 'barber', 'services', 'client', 'review']);

            // Appliquer le tri
            switch ($sortBy) {
                case 'oldest':
                    $query->orderBy('reservation_date', 'asc');
                    break;
                case 'rating':
                    $query->leftJoin('reviews', 'reservations.id_reservation', '=', 'reviews.id_reservation')
                        ->select('reservations.*', 'reviews.rating')
                        ->orderByRaw('reviews.rating DESC NULLS LAST');
                    break;
                case 'newest':
                default:
                    $query->orderBy('reservation_date', 'desc');
                    break;
            }

            $reservations = $query->paginate($perPage);

            if ($reservations->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune réservation passée',
                    'data' => [],
                    'pagination' => [
                        'total' => 0,
                        'per_page' => $perPage,
                        'current_page' => $page,
                        'last_page' => 0,
                    ],
                ], 200);
            }

            // Ajouter les informations d'avis
            $formatted = array_map(function ($reservation) {
                try {
                    $formatted = $this->formatReservation($reservation);
                    $review = DB::table('reviews')
                        ->where('id_reservation', $reservation->id_reservation)
                        ->first();

                    $formatted['review'] = $review ? [
                        'id' => $review->id_review,
                        'rating' => $review->rating,
                        'comment' => $review->comment,
                        'created_at' => $review->created_at,
                    ] : null;

                    // Ajouter les jours écoulés depuis la réservation
                    $reservationDate = $reservation->reservation_date instanceof \Carbon\Carbon 
                        ? $reservation->reservation_date->format('Y-m-d')
                        : $reservation->reservation_date;
                    $reservationTime = $reservation->start_time;
                    
                    $reservationDateTime = Carbon::createFromFormat(
                        'Y-m-d H:i:s',
                        $reservationDate . ' ' . $reservationTime
                    );
                    $formatted['days_since'] = $reservationDateTime->diffInDays(now());

                    return $formatted;
                } catch (\Exception $e) {
                    Log::error('Error formatting past reservation: ' . $e->getMessage());
                    return null;
                }
            }, $reservations->items());
            
            // Filter out null entries
            $formatted = array_filter($formatted, function ($item) {
                return $item !== null;
            });

            // Statistiques pour les réservations passées
            $allPastReservations = Reservation::where('id_client', $client->id_clients)
                ->where(function ($q) {
                    $q->where('reservation_date', '<', now()->format('Y-m-d'))
                        ->orWhere(function ($q2) {
                            $q2->where('reservation_date', '=', now()->format('Y-m-d'))
                                ->where('start_time', '<', now()->format('H:i'));
                        });
                })
                ->whereIn('status', ['CANCELLED', 'REJECTED', 'RESCHEDULED'])
                ->get();

            $reviewedCount = DB::table('reviews')
                ->whereIn('id_reservation', $allPastReservations->pluck('id_reservation'))
                ->count();

            return response()->json([
                'success' => true,
                'message' => 'Réservations passées récupérées avec succès',
                'data' => $formatted,
                'statistics' => [
                    'total_past_reservations' => $allPastReservations->count(),
                    'cancelled' => $allPastReservations->where('status', 'CANCELLED')->count(),
                    'rejected' => $allPastReservations->where('status', 'REJECTED')->count(),
                    'rescheduled' => $allPastReservations->where('status', 'RESCHEDULED')->count(),
                    'reviewed_count' => $reviewedCount,
                    'average_rating' => DB::table('reviews')
                        ->whereIn('id_reservation', $allPastReservations->pluck('id_reservation'))
                        ->avg('rating'),
                ],
                'pagination' => [
                    'total' => $reservations->total(),
                    'per_page' => $reservations->perPage(),
                    'current_page' => $reservations->currentPage(),
                    'last_page' => $reservations->lastPage(),
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations passées',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Créer une réservation walk-in (client sans rendez-vous préalable)
     *
     * @param CreateWalkInRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createWalkIn(CreateWalkInRequest $request)
    {
        DB::beginTransaction();

        try {
            $salonId = $request->input('id_salon');
            $barberId = $request->input('id_barber');
            $services = $request->input('services');
            $clientName = $request->input('client_name');
            $clientPhone = $request->input('client_phone');
            $clientEmail = $request->input('client_email');
            $notes = $request->input('notes');
            $totalPrice = $request->input('total_price');

            // Vérifier que le barbier appartient au salon
            $barber = DB::table('barbers')
                ->where('id_barber', $barberId)
                ->where('id_salon', $salonId)
                ->first();

            if (!$barber) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'appartient pas à ce salon',
                ], 422);
            }

            // Créer ou récupérer le client walk-in
            $client = Client::firstOrCreate(
                [
                    'phone' => $clientPhone,
                ],
                [
                    'name' => $clientName,
                    'email' => $clientEmail,
                    'is_guest' => true, // Marqué comme client walk-in/invité
                    'phone' => $clientPhone,
                ]
            );

            // Calculer la durée totale et le prix si nécessaire
            $totalDuration = Service::whereIn('id_service', $services)
                ->sum('duration_minutes');

            if (!$totalPrice) {
                $totalPrice = Service::whereIn('id_service', $services)
                    ->sum('price');
            }

            // Créer la réservation walk-in avec date/heure actuelles
            $reservation = Reservation::create([
                'id_client' => $client->id_clients,
                'id_salon' => $salonId,
                'id_barber' => $barberId,
                'reservation_date' => now()->format('Y-m-d'),
                'start_time' => now()->format('H:i'),
                'end_time' => now()->addMinutes($totalDuration)->format('H:i'),
                'total_price' => $totalPrice,
                'status' => 'confirmed', // Les walk-ins sont confirmés immédiatement
                'notes' => $notes,
                'is_walk_in' => true, // Marqué comme walk-in
                'source' => 'walk-in', // Source de la réservation
                'reminder_enabled' => false, // Pas de rappel pour les walk-ins
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Attacher les services
            $reservation->services()->sync($services);

            // Enregistrer l'utilisation des services (pour les statistiques)
            foreach ($services as $serviceId) {
                DB::table('reservation_service_items')->insert([
                    'id_reservation' => $reservation->id_reservation,
                    'id_service' => $serviceId,
                    'id_barber' => $barberId,
                    'price_at_booking' => Service::find($serviceId)->price,
                    'duration_at_booking' => Service::find($serviceId)->duration_minutes,
                    'status' => 'confirmed',
                    'start_time' => now()->format('H:i'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Log audit
            AuditLog::create([
                'id_user' => auth('sanctum')->id() ?? null, // Pour un utilisateur ou null si invité
                'table_name' => 'reservations',
                'record_id' => $reservation->id_reservation,
                'action' => 'create',
                'old_values' => null,
                'new_values' => json_encode([
                    'reservation' => $reservation->toArray(),
                    'client_name' => $clientName,
                    'is_walk_in' => true,
                ]),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
                'created_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation walk-in créée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services', 'client'])),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la réservation walk-in',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
