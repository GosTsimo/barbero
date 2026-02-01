<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ListReservationsRequest;
use App\Http\Requests\API\V1\CreateReservationRequest;
use App\Http\Requests\API\V1\UpdateReservationRequest;
use App\Http\Requests\API\V1\CancelReservationRequest;
use App\Http\Requests\API\V1\RescheduleRequest;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationController extends Controller
{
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
            $perPage = $request->input('per_page', 10);
            $status = $request->input('status');
            $sortBy = $request->input('sort_by', 'newest');
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');
            $salonId = $request->input('salon_id');

            $query = Reservation::where('id_user', $userId)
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

            $reservation = Reservation::where('id_user', $userId)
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

            // Check availability
            $existingReservation = Reservation::where('id_barber', $barberId)
                ->where('reservation_date', $reservationDate)
                ->where('start_time', $startTime)
                ->where('status', '!=', 'cancelled')
                ->first();

            if ($existingReservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cette plage horaire n\'est pas disponible',
                ], 422);
            }

            // Calculate total duration
            $totalDuration = Service::whereIn('id_service', $services)
                ->sum('duration_minutes');

            // Create reservation
            $reservation = Reservation::create([
                'id_user' => $userId,
                'id_salon' => $salonId,
                'id_barber' => $barberId,
                'reservation_date' => $reservationDate,
                'start_time' => $startTime,
                'end_time' => Carbon::createFromFormat('H:i', $startTime)
                    ->addMinutes($totalDuration)
                    ->format('H:i'),
                'status' => 'pending',
                'notes' => $notes,
                'reminder_enabled' => $reminderEnabled,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Attach services
            $reservation->services()->sync($services);

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'action' => 'create_reservation',
                'model_type' => 'Reservation',
                'model_id' => $reservation->id_reservation,
                'old_values' => null,
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation créée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services'])),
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

            $reservation = Reservation::where('id_user', $userId)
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
                'action' => 'update_reservation',
                'model_type' => 'Reservation',
                'model_id' => $reservationId,
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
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
            $userId = auth('sanctum')->id();

            $reservation = Reservation::where('id_user', $userId)
                ->where('id_reservation', $reservationId)
                ->first();

            if (!$reservation) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                ], 404);
            }

            if (in_array($reservation->status, ['cancelled', 'completed', 'no_show'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être annulée',
                ], 422);
            }

            // Check if cancellation is within allowed time
            $reservationDateTime = Carbon::createFromFormat(
                'Y-m-d H:i',
                $reservation->reservation_date . ' ' . $reservation->start_time
            );

            if ($reservationDateTime->diffInHours(now()) < 2) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Les annulations doivent être effectuées au moins 2 heures avant la réservation',
                ], 422);
            }

            $oldValues = $reservation->toArray();
            $reason = $request->input('reason');
            $reasonCodeId = $request->input('reason_code_id');

            $reservation->status = 'cancelled';
            $reservation->cancellation_reason = $reason;
            $reservation->reason_code_id = $reasonCodeId;
            $reservation->cancelled_at = now();
            $reservation->updated_at = now();
            $reservation->save();

            // Log audit
            AuditLog::create([
                'id_user' => $userId,
                'action' => 'cancel_reservation',
                'model_type' => 'Reservation',
                'model_id' => $reservationId,
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès',
                'data' => $this->formatReservation($reservation->load(['salon', 'barber', 'services'])),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation de la réservation',
                'error' => $e->getMessage(),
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

            $reservation = Reservation::where('id_user', $userId)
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
                'action' => 'reschedule_reservation',
                'model_type' => 'Reservation',
                'model_id' => $reservationId,
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($reservation->toArray()),
                'ip_address' => $this->getClientIp(),
                'user_agent' => request()->userAgent(),
            ]);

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
        return [
            'id' => $reservation->id_reservation,
            'salon' => [
                'id' => $reservation->salon->id_salon ?? null,
                'name' => $reservation->salon->name ?? null,
                'address' => $reservation->salon->address ?? null,
                'phone' => $reservation->salon->phone_number ?? null,
            ],
            'barber' => [
                'id' => $reservation->barber->id_barber ?? null,
                'name' => $reservation->barber->name ?? null,
                'rating' => $reservation->barber->rating ?? null,
            ],
            'services' => $reservation->services->map(function ($service) {
                return [
                    'id' => $service->id_service,
                    'name' => $service->name,
                    'duration' => $service->duration_minutes,
                    'price' => $service->price,
                ];
            })->toArray(),
            'date' => $reservation->reservation_date,
            'time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'status' => $reservation->status,
            'notes' => $reservation->notes,
            'reminder_enabled' => $reservation->reminder_enabled,
            'created_at' => $reservation->created_at?->toIso8601String(),
            'updated_at' => $reservation->updated_at?->toIso8601String(),
            'cancelled_at' => $reservation->cancelled_at?->toIso8601String(),
        ];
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
}
