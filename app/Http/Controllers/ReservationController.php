<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Salon;
use App\Models\Client;
use App\Models\Service;
use App\Models\Barber;
use App\Models\SalonAvailability;
use App\Models\SalonClosure;
use App\Models\SalonOwner;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Requests\CreateWalkInReservationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    /**
     * List all user's reservations
     * GET /api/reservations
     */
    public function index(): JsonResponse
    {
        try {
            $user = Auth::user();
            $query = Reservation::query();

            // Get client ID from authenticated user
            $client = Client::where('id_user', $user->id_user)->first();

            if ($client) {
                $query->where('id_client', $client->id_clients);
            } else {
                // If user is not a client, return empty
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune réservation trouvée',
                    'data' => [
                        'reservations' => [],
                        'pagination' => [
                            'total' => 0,
                            'per_page' => 15,
                            'current_page' => 1,
                            'last_page' => 1,
                        ],
                    ],
                ]);
            }

            // Apply filters
            if (request('status')) {
                $query->where('status', strtoupper(request('status')));
            }

            if (request('salon_id')) {
                $query->where('id_salon', request('salon_id'));
            }

            if (request('date_from')) {
                $query->whereDate('reservation_date', '>=', request('date_from'));
            }

            if (request('date_to')) {
                $query->whereDate('reservation_date', '<=', request('date_to'));
            }

            // Load relationships and paginate
            $reservations = $query
                ->with('client', 'salon', 'services')
                ->orderBy('reservation_date', 'desc')
                ->paginate(request('per_page', 15));

            return response()->json([
                'success' => true,
                'message' => 'Réservations récupérées avec succès',
                'data' => [
                    'reservations' => $reservations->items(),
                    'pagination' => [
                        'total' => $reservations->total(),
                        'per_page' => $reservations->perPage(),
                        'current_page' => $reservations->currentPage(),
                        'last_page' => $reservations->lastPage(),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_list_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations',
                'error_code' => 'LIST_RESERVATIONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get reservation details
     * GET /api/reservations/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $reservation = Reservation::with('client', 'salon', 'services', 'reason_code')->find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization check
            $user = Auth::user();
            $client = Client::where('id_user', $user->id_user)->first();

            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à accéder à cette réservation',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            return response()->json([
                'success' => true,
                'message' => 'Réservation récupérée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_show_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la réservation',
                'error_code' => 'SHOW_RESERVATION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new reservation
     * POST /api/reservations
     */
    public function store(CreateReservationRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Get client ID
            $client = Client::where('id_user', $user->id_user)->first();
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé',
                    'error_code' => 'CLIENT_NOT_FOUND',
                ], 404);
            }

            // Verify salon exists
            $salon = Salon::find($request->id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Check salon availability for the date
            $availability = SalonAvailability::where('id_salon', $request->id_salon)
                ->where('day_of_week', Carbon::parse($request->reservation_date)->dayOfWeek)
                ->first();

            if (!$availability || $availability->is_closed) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le salon est fermé à cette date',
                    'error_code' => 'SALON_CLOSED',
                ], 422);
            }

            // Check salon closures
            $closure = SalonClosure::where('id_salon', $request->id_salon)
                ->where('closure_date', $request->reservation_date)
                ->first();

            if ($closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le salon est fermé à cette date',
                    'error_code' => 'SALON_CLOSED',
                ], 422);
            }

            // Check for conflicts with existing reservations
            $conflict = Reservation::where('id_salon', $request->id_salon)
                ->where('reservation_date', $request->reservation_date)
                ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                        ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                        });
                })
                ->first();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau horaire est déjà réservé',
                    'error_code' => 'CONFLICT_RESERVATION',
                ], 422);
            }

            // Verify services exist and belong to salon
            $services = Service::whereIn('id_service', $request->services)
                ->where('id_salon', $request->id_salon)
                ->get();

            if ($services->count() !== count($request->services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Un ou plusieurs services ne sont pas disponibles',
                    'error_code' => 'SERVICE_NOT_AVAILABLE',
                ], 422);
            }

            // If barber is specified, validate it
            $barber = null;
            if ($request->id_barber) {
                $barber = Barber::where('id_barber', $request->id_barber)
                    ->where('id_salon', $request->id_salon)
                    ->first();

                if (!$barber) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le coiffeur n\'existe pas ou ne travaille pas dans ce salon',
                        'error_code' => 'BARBER_NOT_FOUND',
                    ], 422);
                }

                // Verify barber has all requested services
                $barberServices = $barber->services()->pluck('id_service')->toArray();
                foreach ($request->services as $serviceId) {
                    if (!in_array($serviceId, $barberServices)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Le coiffeur n\'offre pas tous les services demandés',
                            'error_code' => 'BARBER_SERVICE_UNAVAILABLE',
                        ], 422);
                    }
                }
            }

            // Calculate total price
            $totalPrice = $services->sum('price');

            // Create reservation
            $reservation = Reservation::create([
                'id_client' => $client->id_clients,
                'id_salon' => $request->id_salon,
                'reservation_date' => $request->reservation_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'total_price' => $totalPrice,
                'status' => 'PENDING',
                'is_walk_in' => $request->is_walk_in ?? false,
                'source' => $request->source ?? 'mobile_app',
                'status_notes' => $request->status_notes ?? null,
            ]);

            // Attach services with proper data
            $orderIndex = 0;
            foreach ($request->services as $serviceId) {
                $service = $services->find($serviceId);
                if ($service) {
                    $reservation->services()->attach($serviceId, [
                        'id_barber' => $barber ? $barber->id_barber : null,
                        'price_at_booking' => $service->price,
                        'duration_at_booking' => $service->duration,
                        'order_index' => $orderIndex++,
                        'status' => 'pending',
                    ]);
                }
            }

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'create',
                'description' => 'Réservation créée pour le salon: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation créée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation->load('services')),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_create_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la réservation',
                'error_code' => 'CREATE_RESERVATION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update reservation
     * PUT /api/reservations/{id}
     */
    public function update($id, UpdateReservationRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization check
            $client = Client::where('id_user', $user->id_user)->first();
            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier cette réservation',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if reservation can be updated
            if (!in_array($reservation->status, ['PENDING', 'CONFIRMED'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être modifiée',
                    'error_code' => 'RESERVATION_NOT_UPDATABLE',
                ], 422);
            }

            // If date or time changed, recheck availability
            if ($request->has('reservation_date') || $request->has('start_time') || $request->has('end_time')) {
                $newDate = $request->reservation_date ?? $reservation->reservation_date->format('Y-m-d');
                $newStart = $request->start_time ?? $reservation->start_time->format('H:i:s');
                $newEnd = $request->end_time ?? $reservation->end_time->format('H:i:s');

                // Check for conflicts
                $conflict = Reservation::where('id_salon', $reservation->id_salon)
                    ->where('reservation_date', $newDate)
                    ->where('id_reservation', '!=', $id)
                    ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                    ->where(function ($query) use ($newStart, $newEnd) {
                        $query->whereBetween('start_time', [$newStart, $newEnd])
                            ->orWhereBetween('end_time', [$newStart, $newEnd])
                            ->orWhere(function ($q) use ($newStart, $newEnd) {
                                $q->where('start_time', '<=', $newStart)
                                    ->where('end_time', '>=', $newEnd);
                            });
                    })
                    ->first();

                if ($conflict) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce créneau horaire est déjà réservé',
                        'error_code' => 'CONFLICT_RESERVATION',
                    ], 422);
                }
            }

            // Update reservation
            $reservation->update($request->only([
                'reservation_date',
                'start_time',
                'end_time',
                'status_notes',
            ]));

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'update',
                'description' => 'Réservation modifiée',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation modifiée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation->load('services')),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_update_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification de la réservation',
                'error_code' => 'UPDATE_RESERVATION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update reservation status
     * PATCH /api/reservations/{id}/status
     */
    public function updateStatus($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            $newStatus = strtoupper(request('status'));
            $statusNotes = request('status_notes');

            // Validate status transition
            if (!$this->isValidStatusTransition($reservation->status, $newStatus)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transition de statut invalide',
                    'error_code' => 'INVALID_STATUS_TRANSITION',
                ], 422);
            }

            // Update status
            $reservation->update([
                'status' => $newStatus,
                'status_notes' => $statusNotes ?? $reservation->status_notes,
            ]);

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'update_status',
                'description' => 'Statut changé de ' . $reservation->getOriginal('status') . ' à ' . $newStatus,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Statut de la réservation mis à jour',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_status_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut',
                'error_code' => 'UPDATE_STATUS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Confirm pending reservation
     * POST /api/reservations/{id}/confirm
     */
    public function confirm($id): JsonResponse
    {
        try {
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            if ($reservation->status !== 'PENDING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les réservations en attente peuvent être confirmées',
                    'error_code' => 'INVALID_STATUS_TRANSITION',
                ], 422);
            }

            $user = Auth::user();

            $reservation->update(['status' => 'CONFIRMED']);

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'confirm',
                'description' => 'Réservation confirmée',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation confirmée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la confirmation',
                'error_code' => 'CONFIRM_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reschedule reservation
     * POST /api/reservations/{id}/reschedule
     */
    public function reschedule($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            if (!in_array($reservation->status, ['PENDING', 'CONFIRMED'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être reprogrammée',
                    'error_code' => 'RESERVATION_NOT_UPDATABLE',
                ], 422);
            }

            $newDate = request('reservation_date');
            $newStart = request('start_time');
            $newEnd = request('end_time');
            $reason = request('reason');

            // Check for conflicts
            $conflict = Reservation::where('id_salon', $reservation->id_salon)
                ->where('reservation_date', $newDate)
                ->where('id_reservation', '!=', $id)
                ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                ->where(function ($query) use ($newStart, $newEnd) {
                    $query->whereBetween('start_time', [$newStart, $newEnd])
                        ->orWhereBetween('end_time', [$newStart, $newEnd]);
                })
                ->first();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau horaire est déjà réservé',
                    'error_code' => 'CONFLICT_RESERVATION',
                ], 422);
            }

            // Update reservation
            $reservation->update([
                'reservation_date' => $newDate,
                'start_time' => $newStart,
                'end_time' => $newEnd,
                'status' => 'RESCHEDULED',
                'status_notes' => $reason ?? $reservation->status_notes,
            ]);

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'reschedule',
                'description' => 'Réservation reprogrammée - Raison: ' . ($reason ?? 'N/A'),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation reprogrammée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_reschedule_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la reprogrammation',
                'error_code' => 'RESCHEDULE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cancel reservation
     * POST /api/reservations/{id}/cancel
     */
    public function cancel($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization check
            $client = Client::where('id_user', $user->id_user)->first();
            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à annuler cette réservation',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            if (!in_array($reservation->status, ['PENDING', 'CONFIRMED', 'RESCHEDULED'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation ne peut pas être annulée',
                    'error_code' => 'RESERVATION_NOT_CANCELABLE',
                ], 422);
            }

            $reason = request('reason');
            $refundNotes = request('refund_notes');

            $reservation->update([
                'status' => 'CANCELLED',
                'status_notes' => $reason ?? $reservation->status_notes,
            ]);

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'cancel',
                'description' => 'Réservation annulée - Raison: ' . ($reason ?? 'N/A'),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès',
                'data' => [
                    'reservation' => $this->formatReservationData($reservation),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_cancel_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation',
                'error_code' => 'CANCEL_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete/Remove reservation
     * DELETE /api/reservations/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization check - only admins or the owner
            $client = Client::where('id_user', $user->id_user)->first();
            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à supprimer cette réservation',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $reservationId = $reservation->id_reservation;

            // Detach services
            $reservation->services()->detach();

            // Delete reservation
            $reservation->delete();

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'delete',
                'description' => 'Réservation supprimée définitivement',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'reservation_delete_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la réservation',
                'error_code' => 'DELETE_RESERVATION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available time slots for a salon
     * GET /api/salons/{id_salon}/availability-slots
     */
    public function getAvailableSlots($id_salon): JsonResponse
    {
        try {
            $date = request('date');
            $duration = request('duration', 30); // Default 30 minutes

            if (!$date) {
                return response()->json([
                    'success' => false,
                    'message' => 'La date est requise',
                    'error_code' => 'DATE_REQUIRED',
                ], 422);
            }

            // Verify salon exists
            $salon = Salon::find($id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Get salon availability for the day
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;
            $availability = SalonAvailability::where('id_salon', $id_salon)
                ->where('day_of_week', $dayOfWeek)
                ->first();

            if (!$availability || $availability->is_closed) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun créneau disponible',
                    'data' => [
                        'date' => $date,
                        'salon_hours' => null,
                        'available_slots' => [],
                        'total_available' => 0,
                    ],
                ]);
            }

            // Check for salon closures
            $closure = SalonClosure::where('id_salon', $id_salon)
                ->where('closure_date', $date)
                ->first();

            if ($closure) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun créneau disponible',
                    'data' => [
                        'date' => $date,
                        'salon_hours' => null,
                        'available_slots' => [],
                        'total_available' => 0,
                    ],
                ]);
            }

            // Generate available slots
            $slots = [];
            $current = Carbon::createFromFormat('H:i:s', $availability->opening_time->format('H:i:s'));
            $end = Carbon::createFromFormat('H:i:s', $availability->closing_time->format('H:i:s'));

            while ($current->addMinutes($duration)->lte($end)) {
                $slotStart = $current->copy()->subMinutes($duration)->format('H:i:s');
                $slotEnd = $current->copy()->format('H:i:s');

                // Check for conflicts
                $conflict = Reservation::where('id_salon', $id_salon)
                    ->where('reservation_date', $date)
                    ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                    ->where(function ($query) use ($slotStart, $slotEnd) {
                        $query->whereBetween('start_time', [$slotStart, $slotEnd])
                            ->orWhereBetween('end_time', [$slotStart, $slotEnd])
                            ->orWhere(function ($q) use ($slotStart, $slotEnd) {
                                $q->where('start_time', '<=', $slotStart)
                                    ->where('end_time', '>=', $slotEnd);
                            });
                    })
                    ->exists();

                $slots[] = [
                    'start_time' => $slotStart,
                    'end_time' => $slotEnd,
                    'available' => !$conflict,
                ];
            }

            $totalAvailable = collect($slots)->where('available', true)->count();

            return response()->json([
                'success' => true,
                'message' => 'Créneaux disponibles récupérés',
                'data' => [
                    'date' => $date,
                    'salon_hours' => [
                        'opening_time' => $availability->opening_time->format('H:i:s'),
                        'closing_time' => $availability->closing_time->format('H:i:s'),
                    ],
                    'available_slots' => $slots,
                    'total_available' => $totalAvailable,
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'availability_slots_error',
                'table_name' => 'reservations',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux',
                'error_code' => 'GET_SLOTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available slots for a specific barber for a specific service
     * GET /api/salons/{id_salon}/services/{id_service}/barbers/{id_barber}/available-slots
     */
    public function getBarberServiceAvailableSlots($id_salon, $id_service, $id_barber): JsonResponse
    {
        try {
            $date = request('date');
            $duration = request('duration', 30); // Default 30 minutes

            if (!$date) {
                return response()->json([
                    'success' => false,
                    'message' => 'La date est requise',
                    'error_code' => 'DATE_REQUIRED',
                ], 422);
            }

            // Verify salon exists
            $salon = Salon::find($id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Verify service exists and belongs to salon
            $service = Service::where('id_service', $id_service)
                ->where('id_salon', $id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé dans ce salon',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            // Verify barber exists and belongs to salon
            $barber = Barber::where('id_barber', $id_barber)
                ->where('id_salon', $id_salon)
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé dans ce salon',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Verify barber offers this service
            $offers = $barber->services()->where('services.id_service', $id_service)->exists();
            if (!$offers) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce coiffeur n\'offre pas ce service',
                    'error_code' => 'SERVICE_NOT_OFFERED',
                ], 404);
            }

            // Get salon availability for the day
            $dayOfWeek = Carbon::parse($date)->dayOfWeek;
            $availability = SalonAvailability::where('id_salon', $id_salon)
                ->where('day_of_week', $dayOfWeek)
                ->first();

            if (!$availability || $availability->is_closed) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun créneau disponible',
                    'data' => [
                        'date' => $date,
                        'barber' => [
                            'id_barber' => $barber->id_barber,
                            'name' => $barber->user->name,
                        ],
                        'service' => [
                            'id_service' => $service->id_service,
                            'name' => $service->name,
                            'duration' => $service->duration,
                        ],
                        'salon_hours' => null,
                        'available_slots' => [],
                        'total_available' => 0,
                    ],
                ]);
            }

            // Check for salon closures
            $closure = SalonClosure::where('id_salon', $id_salon)
                ->where('closure_date', $date)
                ->first();

            if ($closure) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucun créneau disponible',
                    'data' => [
                        'date' => $date,
                        'barber' => [
                            'id_barber' => $barber->id_barber,
                            'name' => $barber->user->name,
                        ],
                        'service' => [
                            'id_service' => $service->id_service,
                            'name' => $service->name,
                            'duration' => $service->duration,
                        ],
                        'salon_hours' => null,
                        'available_slots' => [],
                        'total_available' => 0,
                    ],
                ]);
            }

            // Use service duration if not specified
            $slotDuration = $service->duration ?? $duration;

            // Get barber's blocked times for this date
            $blockedTimes = \App\Models\BlockedTime::where('id_barber', $id_barber)
                ->where('block_date', $date)
                ->get();

            // Generate available slots
            $slots = [];
            $current = Carbon::createFromFormat('H:i:s', $availability->opening_time->format('H:i:s'));
            $end = Carbon::createFromFormat('H:i:s', $availability->closing_time->format('H:i:s'));

            while ($current->addMinutes($slotDuration)->lte($end)) {
                $slotStart = $current->copy()->subMinutes($slotDuration)->format('H:i:s');
                $slotEnd = $current->copy()->format('H:i:s');

                // Check for barber's blocked times
                $isBlocked = $blockedTimes->some(function ($block) use ($slotStart, $slotEnd) {
                    $blockStart = $block->start_time->format('H:i:s');
                    $blockEnd = $block->end_time->format('H:i:s');
                    
                    // Check if slot overlaps with blocked time
                    return !($slotEnd <= $blockStart || $slotStart >= $blockEnd);
                });

                if ($isBlocked) {
                    continue; // Skip this slot if barber is blocked
                }

                // Check for conflicts with this specific barber's reservations
                $conflict = Reservation::where('id_salon', $id_salon)
                    ->where('reservation_date', $date)
                    ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                    ->whereHas('services', function ($query) use ($id_barber) {
                        $query->where('id_barber', $id_barber);
                    })
                    ->where(function ($query) use ($slotStart, $slotEnd) {
                        $query->whereBetween('start_time', [$slotStart, $slotEnd])
                            ->orWhereBetween('end_time', [$slotStart, $slotEnd])
                            ->orWhere(function ($q) use ($slotStart, $slotEnd) {
                                $q->where('start_time', '<=', $slotStart)
                                    ->where('end_time', '>=', $slotEnd);
                            });
                    })
                    ->exists();

                if (!$conflict) {
                    $slots[] = [
                        'start_time' => $slotStart,
                        'end_time' => $slotEnd,
                        'duration_minutes' => $slotDuration,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Créneaux disponibles récupérés avec succès',
                'data' => [
                    'date' => $date,
                    'barber' => [
                        'id_barber' => $barber->id_barber,
                        'name' => $barber->user->name,
                        'years_of_experience' => $barber->years_of_experience,
                    ],
                    'service' => [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                        'duration' => $service->duration,
                        'price' => $service->price,
                    ],
                    'salon' => [
                        'id_salon' => $salon->id_salon,
                        'name' => $salon->name,
                    ],
                    'salon_hours' => [
                        'opening_time' => $availability->opening_time->format('H:i:s'),
                        'closing_time' => $availability->closing_time->format('H:i:s'),
                    ],
                    'barber_blocked_times' => $blockedTimes->map(function ($block) {
                        return [
                            'start_time' => $block->start_time->format('H:i:s'),
                            'end_time' => $block->end_time->format('H:i:s'),
                            'reason' => $block->reason,
                            'description' => $block->description,
                        ];
                    })->values()->toArray(),
                    'available_slots' => $slots,
                    'total_available' => count($slots),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_barber_service_slots_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux',
                'error_code' => 'GET_BARBER_SLOTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format reservation data for response
     */
    private function formatReservationData($reservation): array
    {
        // Get first staff_id from services pivot
        $staffId = $reservation->services()
            ->first()
            ?->pivot
            ?->id_barber;

        return [
            'id_reservation' => $reservation->id_reservation,
            'id_client' => $reservation->id_client,
            'id_salon' => $reservation->id_salon,
            'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
            'start_time' => $reservation->start_time->format('H:i:s'),
            'end_time' => $reservation->end_time->format('H:i:s'),
            'total_price' => $reservation->total_price,
            'status' => $reservation->status,
            'status_notes' => $reservation->status_notes,
            'is_walk_in' => $reservation->is_walk_in,
            'source' => $reservation->source,
            'staff_id' => $staffId,
            'client' => $reservation->client ? [
                'id_clients' => $reservation->client->id_clients,
                'name' => $reservation->client->user->name ?? null,
                'phone_number' => $reservation->client->user->phone_number ?? null,
            ] : null,
            'salon' => $reservation->salon ? [
                'id_salon' => $reservation->salon->id_salon,
                'name' => $reservation->salon->name,
                'phone' => $reservation->salon->phone,
            ] : null,
            'services' => $reservation->services ? $reservation->services->map(function ($service) {
                return [
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'price' => $service->price,
                ];
            }) : [],
            'created_at' => $reservation->created_at,
            'updated_at' => $reservation->updated_at,
        ];
    }

    /**
     * Validate status transition
     */
    private function isValidStatusTransition($currentStatus, $newStatus): bool
    {
        $validTransitions = [
            'PENDING' => ['CONFIRMED', 'CANCELLED', 'REJECTED'],
            'CONFIRMED' => ['COMPLETED', 'CANCELLED', 'NO_SHOW', 'RESCHEDULED'],
            'RESCHEDULED' => ['CONFIRMED', 'CANCELLED'],
        ];

        return isset($validTransitions[$currentStatus]) && 
               in_array($newStatus, $validTransitions[$currentStatus]);
    }

    /**
     * Get available barbers for a service in a salon
     * GET /api/salons/{id_salon}/services/{id_service}/available-barbers
     */
    public function getAvailableBarbers(Request $request): JsonResponse
    {
        try {
            $id_salon = $request->route('id_salon');
            $id_service = $request->route('id_service');

            // Validate salon and service exist
            $salon = Salon::find($id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            $service = Service::where('id_service', $id_service)
                ->where('id_salon', $id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé dans ce salon',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            // Get barbers who offer this service in this salon
            $barbers = Barber::where('id_salon', $id_salon)
                ->whereHas('services', function ($query) use ($id_service) {
                    $query->where('services.id_service', $id_service);
                })
                ->with('user')
                ->get()
                ->map(function ($barber) {
                    return [
                        'id_barber' => $barber->id_barber,
                        'name' => $barber->user->name ?? null,
                        'phone_number' => $barber->user->phone_number ?? null,
                        'years_of_experience' => $barber->years_of_experience,
                        'biography' => $barber->biography,
                        'status' => $barber->status,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Coiffeurs disponibles récupérés avec succès',
                'data' => [
                    'service' => [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                    ],
                    'salon' => [
                        'id_salon' => $salon->id_salon,
                        'name' => $salon->name,
                    ],
                    'barbers' => $barbers,
                    'count' => $barbers->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_available_barbers_error',
                'table_name' => 'barbers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des coiffeurs disponibles',
                'error_code' => 'GET_AVAILABLE_BARBERS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign barber to a reservation
     * POST /api/reservations/{id}/assign-barber
     */
    public function assignBarber(Request $request, $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization: Only owner or client can assign barber
            $client = Client::where('id_user', $user->id_user)->first();
            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Validate request
            $validated = $request->validate([
                'id_barber' => 'required|integer|exists:barbers,id_barber',
            ], [
                'id_barber.required' => 'L\'ID du coiffeur est obligatoire',
                'id_barber.exists' => 'Le coiffeur n\'existe pas',
            ]);

            $barber = Barber::where('id_barber', $validated['id_barber'])
                ->where('id_salon', $reservation->id_salon)
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le coiffeur ne travaille pas dans ce salon',
                    'error_code' => 'BARBER_NOT_IN_SALON',
                ], 422);
            }

            // Verify barber has all reservation services
            $serviceIds = $reservation->services()->pluck('id_service')->toArray();
            $barberServices = $barber->services()->pluck('id_service')->toArray();

            foreach ($serviceIds as $serviceId) {
                if (!in_array($serviceId, $barberServices)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le coiffeur n\'offre pas tous les services',
                        'error_code' => 'BARBER_SERVICE_MISMATCH',
                    ], 422);
                }
            }

            // Update reservation_services with barber ID
            foreach ($serviceIds as $serviceId) {
                $reservation->services()
                    ->updateExistingPivot($serviceId, ['id_barber' => $barber->id_barber]);
            }

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'assign_barber',
                'description' => 'Coiffeur assigné à la réservation: ' . $barber->user->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur assigné avec succès',
                'data' => [
                    'id_reservation' => $reservation->id_reservation,
                    'barber' => [
                        'id_barber' => $barber->id_barber,
                        'name' => $barber->user->name,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'assign_barber_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation du coiffeur',
                'error_code' => 'ASSIGN_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Change assigned barber for a reservation
     * PUT /api/reservations/{id}/change-barber
     */
    public function changeBarber(Request $request, $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $reservation = Reservation::find($id);

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'error_code' => 'RESERVATION_NOT_FOUND',
                ], 404);
            }

            // Authorization: Only owner or client can change barber
            $client = Client::where('id_user', $user->id_user)->first();
            if ($client && $client->id_clients !== $reservation->id_client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if reservation has a barber assigned
            $hasBarber = $reservation->services()
                ->whereNotNull('id_barber')
                ->first();

            if (!$hasBarber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun coiffeur n\'est actuellement assigné',
                    'error_code' => 'NO_BARBER_ASSIGNED',
                ], 422);
            }

            // Validate request
            $validated = $request->validate([
                'id_barber' => 'required|integer|exists:barbers,id_barber',
            ], [
                'id_barber.required' => 'L\'ID du nouveau coiffeur est obligatoire',
                'id_barber.exists' => 'Le coiffeur n\'existe pas',
            ]);

            $newBarber = Barber::where('id_barber', $validated['id_barber'])
                ->where('id_salon', $reservation->id_salon)
                ->first();

            if (!$newBarber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le coiffeur ne travaille pas dans ce salon',
                    'error_code' => 'BARBER_NOT_IN_SALON',
                ], 422);
            }

            // Verify new barber has all reservation services
            $serviceIds = $reservation->services()->pluck('id_service')->toArray();
            $barberServices = $newBarber->services()->pluck('id_service')->toArray();

            foreach ($serviceIds as $serviceId) {
                if (!in_array($serviceId, $barberServices)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le nouveau coiffeur n\'offre pas tous les services',
                        'error_code' => 'BARBER_SERVICE_MISMATCH',
                    ], 422);
                }
            }

            // Get old barber for logging
            $oldBarberId = $reservation->services()->first()->pivot->id_barber;
            $oldBarber = Barber::find($oldBarberId);

            // Update reservation_services with new barber ID
            foreach ($serviceIds as $serviceId) {
                $reservation->services()
                    ->updateExistingPivot($serviceId, ['id_barber' => $newBarber->id_barber]);
            }

            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'change_barber',
                'description' => 'Coiffeur changé de ' . ($oldBarber->user->name ?? 'N/A') . ' à ' . $newBarber->user->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur changé avec succès',
                'data' => [
                    'id_reservation' => $reservation->id_reservation,
                    'old_barber' => [
                        'id_barber' => $oldBarber->id_barber,
                        'name' => $oldBarber->user->name,
                    ],
                    'new_barber' => [
                        'id_barber' => $newBarber->id_barber,
                        'name' => $newBarber->user->name,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'change_barber_error',
                'table_name' => 'reservations',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement du coiffeur',
                'error_code' => 'CHANGE_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salon bookings for salon owner
     * GET /api/salons/{id}/bookings
     */
    public function getSalonBookings($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            // Verify salon ownership
            if (!in_array($id, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Get all reservations for salon (excluding CANCELLED)
            $reservations = Reservation::where('id_salon', $id)
                ->whereNotIn('status', ['CANCELLED'])
                ->with(['client.user', 'services'])
                ->orderBy('reservation_date', 'desc')
                ->get();

            $bookings = $reservations->map(function ($reservation) {
                $barber = $reservation->services()
                    ->first()
                    ?->pivot
                    ?->id_barber;

                return [
                    'id_reservation' => $reservation->id_reservation,
                    'client_name' => $reservation->client?->user?->name ?? 'Unknown',
                    'status' => $reservation->status,
                    'staff_id' => $barber,
                    'service_id' => $reservation->services->first()?->id_service,
                    'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
                    'start_time' => $reservation->start_time->format('H:i:s'),
                    'end_time' => $reservation->end_time->format('H:i:s'),
                    'total_price' => $reservation->total_price,
                    'is_walk_in' => $reservation->is_walk_in,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Réservations du salon récupérées',
                'data' => [
                    'total' => $bookings->count(),
                    'bookings' => $bookings->values(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_bookings_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations',
                'error_code' => 'GET_BOOKINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salon walk-ins for salon owner
     * GET /api/salons/{id}/walk-ins
     */
    public function getSalonWalkIns($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            // Verify salon ownership
            if (!in_array($id, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Get walk-ins for salon
            $walkIns = Reservation::where('id_salon', $id)
                ->where('is_walk_in', true)
                ->whereNotIn('status', ['CANCELLED'])
                ->with(['client.user', 'services'])
                ->orderBy('reservation_date', 'desc')
                ->get();

            $formatted = $walkIns->map(function ($reservation) {
                $barber = $reservation->services()
                    ->first()
                    ?->pivot
                    ?->id_barber;

                return [
                    'id_reservation' => $reservation->id_reservation,
                    'client_name' => $reservation->client?->user?->name ?? 'Walk-in',
                    'service_id' => $reservation->services->first()?->id_service,
                    'staff_id' => $barber,
                    'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
                    'start_time' => $reservation->start_time->format('H:i:s'),
                    'status' => $reservation->status,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Walk-ins du salon récupérés',
                'data' => [
                    'total' => $formatted->count(),
                    'walk_ins' => $formatted->values(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_walkins_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des walk-ins',
                'error_code' => 'GET_WALKINS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salon cancellations for salon owner
     * GET /api/salons/{id}/cancellations
     */
    public function getSalonCancellations($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            // Verify salon ownership
            if (!in_array($id, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Get cancellations for salon
            $cancellations = Reservation::where('id_salon', $id)
                ->where('status', 'CANCELLED')
                ->with(['client.user', 'reason_code'])
                ->orderBy('updated_at', 'desc')
                ->get();

            $formatted = $cancellations->map(function ($reservation) {
                return [
                    'id_reservation' => $reservation->id_reservation,
                    'client_name' => $reservation->client?->user?->name ?? 'Unknown',
                    'reason' => $reservation->reason_code?->name ?? $reservation->status_notes ?? 'No reason provided',
                    'cancelled_at' => $reservation->updated_at->format('Y-m-d H:i:s'),
                    'original_date' => $reservation->reservation_date->format('Y-m-d'),
                    'total_price' => $reservation->total_price,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Annulations du salon récupérées',
                'data' => [
                    'total' => $formatted->count(),
                    'cancellations' => $formatted->values(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_cancellations_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des annulations',
                'error_code' => 'GET_CANCELLATIONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create walk-in reservation (guest client)
     * POST /api/reservations/walk-in
     * 
     * Authorized: Salon Owner or Barber of the salon
     */
    public function createWalkIn(\App\Http\Requests\CreateWalkInReservationRequest $request): JsonResponse
    {
        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $user = Auth::user();
            
            // Check authorization: Must be salon owner or the barber
            $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();
            $barber = Barber::where('id_user', $user->id_user)->first();

            $isBarber = ($barber && $barber->id_barber == $request->id_barber);
            $isSalonOwner = false;

            if ($salonOwner) {
                // Verify salon owner owns this salon
                $ownsSalon = $salonOwner->salons()->where('id_salon', $request->id_salon)->exists();
                if ($ownsSalon) {
                    // Verify barber belongs to this salon
                    $isSalonOwner = Barber::where('id_barber', $request->id_barber)
                        ->where('id_salon', $request->id_salon)
                        ->exists();
                }
            }

            if (!($isBarber || $isSalonOwner)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à créer un walk-in',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Verify salon exists
            $salon = Salon::find($request->id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Verify barber exists and belongs to salon
            $barberToReserve = Barber::where('id_barber', $request->id_barber)
                ->where('id_salon', $request->id_salon)
                ->first();

            if (!$barberToReserve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le barbier n\'existe pas ou ne travaille pas dans ce salon',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Check salon availability for the date
            $availability = SalonAvailability::where('id_salon', $request->id_salon)
                ->where('day_of_week', Carbon::parse($request->reservation_date)->dayOfWeek)
                ->first();

            if (!$availability || $availability->is_closed) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le salon est fermé à cette date',
                    'error_code' => 'SALON_CLOSED',
                ], 422);
            }

            // Check salon closures
            $closure = SalonClosure::where('id_salon', $request->id_salon)
                ->where('closure_date', $request->reservation_date)
                ->first();

            if ($closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le salon est fermé à cette date',
                    'error_code' => 'SALON_CLOSED',
                ], 422);
            }

            // Check for time slot conflicts
            $conflict = Reservation::where('id_salon', $request->id_salon)
                ->where('reservation_date', $request->reservation_date)
                ->whereNotIn('status', ['CANCELLED', 'REJECTED'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                        ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                        });
                })
                ->first();

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce créneau horaire est déjà réservé',
                    'error_code' => 'TIME_SLOT_CONFLICT',
                ], 422);
            }

            // Verify services exist and belong to salon
            $services = Service::whereIn('id_service', $request->services)
                ->where('id_salon', $request->id_salon)
                ->get();

            if ($services->count() !== count($request->services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Un ou plusieurs services ne sont pas disponibles',
                    'error_code' => 'SERVICE_NOT_AVAILABLE',
                ], 422);
            }

            // Verify barber has all requested services
            $barberServices = $barberToReserve->services()->select('services.id_service')->pluck('services.id_service')->toArray();
            foreach ($request->services as $serviceId) {
                if (!in_array($serviceId, $barberServices)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Le barbier n\'offre pas tous les services demandés',
                        'error_code' => 'BARBER_SERVICE_UNAVAILABLE',
                    ], 422);
                }
            }

            // Create guest client profile
            $guestClient = Client::create([
                'id_user' => null,  // No user account
                'is_guest' => true,
                'name' => $request->guest_name,  // Store guest name
                'guest_phone' => $request->guest_phone,
                'guest_created_at' => now(),
                'referral_code' => $this->generateReferralCode(),
            ]);

            // Calculate total price
            $totalPrice = $services->sum('price');

            // Create reservation with walk-in status
            $reservation = Reservation::create([
                'id_client' => $guestClient->id_clients,
                'id_salon' => $request->id_salon,
                'reservation_date' => $request->reservation_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'total_price' => $totalPrice,
                'status' => 'CONFIRMED',  // Walk-ins are confirmed immediately
                'is_walk_in' => true,
                'source' => 'walk_in',
                'status_notes' => $request->status_notes ?? null,
            ]);

            // Attach services
            $orderIndex = 0;
            foreach ($request->services as $serviceId) {
                $service = $services->find($serviceId);
                if ($service) {
                    $reservation->services()->attach($serviceId, [
                        'id_barber' => $request->id_barber,
                        'price_at_booking' => $service->price,
                        'duration_at_booking' => $service->duration,
                        'order_index' => $orderIndex++,
                        'status' => 'pending',
                    ]);
                }
            }

            // Log the action
            ActivityLog::create([
                'log_name' => 'reservation',
                'action' => 'walk_in_created',
                'description' => "Réservation walk-in créée pour {$request->guest_name}",
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Reservation',
                'subject_id' => $reservation->id_reservation,
                'properties' => json_encode([
                    'guest_name' => $request->guest_name,
                    'guest_phone' => $request->guest_phone,
                    'guest_client_id' => $guestClient->id_clients,
                ]),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Réservation walk-in créée avec succès',
                'data' => [
                    'guest_profile' => [
                        'id_clients' => $guestClient->id_clients,
                        'id_user' => $guestClient->id_user,
                        'is_guest' => $guestClient->is_guest,
                        'name' => $request->guest_name,
                        'phone' => $guestClient->guest_phone,
                        'guest_created_at' => $guestClient->guest_created_at,
                    ],
                    'reservation' => $this->formatReservationData($reservation->load('services')),
                ],
            ], 201);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'walk_in_creation_error',
                'table_name' => 'reservations',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du walk-in',
                'error_code' => 'WALK_IN_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate unique referral code for guest
     */
    private function generateReferralCode(): string
    {
        $code = strtoupper(\Illuminate\Support\Str::random(8));
        while (Client::where('referral_code', $code)->exists()) {
            $code = strtoupper(\Illuminate\Support\Str::random(8));
        }
        return $code;
    }
}
