<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListReservationsRequest;
use App\Http\Requests\DeclineRequest;
use App\Http\Requests\AddNotesRequest;
use App\Http\Requests\CreateWalkInRequest;
use App\Http\Requests\ListWalkInsRequest;
use App\Models\Barber;
use App\Models\Reservation;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use DB;

class ReservationController extends Controller
{
    /**
     * Reservation Management
     */

    /**
     * Get list of reservations for the barber with filtering and pagination
     * 
     * @param ListReservationsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservations(ListReservationsRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Build query for reservations - filter by salon (barber works at a salon)
            $query = Reservation::where('id_salon', $barber->id_salon)
                ->with(['client', 'services', 'review']);

            // Filter by status if provided
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            // Filter by date range if provided
            if ($request->filled('start_date')) {
                $query->whereDate('reservation_date', '>=', $request->input('start_date'));
            }

            if ($request->filled('end_date')) {
                $query->whereDate('reservation_date', '<=', $request->input('end_date'));
            }

            // Filter by client if provided
            if ($request->filled('client_id')) {
                $query->where('id_client', $request->input('client_id'));
            }

            // Sort by specified column
            $sortBy = $request->input('sort_by', 'reservation_date');
            $order = $request->input('order', 'desc');
            $query->orderBy($sortBy, $order);

            // Paginate results
            $perPage = $request->input('per_page', 15);
            $reservations = $query->paginate($perPage);

            // Format response data
            $formattedReservations = $reservations->map(function ($reservation) {
                return $this->formatReservationResponse($reservation);
            });

            Log::info('Reservations list retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total' => $reservations->total(),
                'filters' => [
                    'status' => $request->input('status'),
                    'start_date' => $request->input('start_date'),
                    'end_date' => $request->input('end_date'),
                    'client_id' => $request->input('client_id')
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservations récupérées avec succès',
                'data' => [
                    'reservations' => $formattedReservations,
                    'pagination' => [
                        'total' => $reservations->total(),
                        'per_page' => $reservations->perPage(),
                        'current_page' => $reservations->currentPage(),
                        'last_page' => $reservations->lastPage(),
                        'from' => $reservations->firstItem(),
                        'to' => $reservations->lastItem(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getReservations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get detailed information about a specific reservation
     * 
     * @param int $reservationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getReservationDetails($reservationId)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get reservation with all relationships - filter by salon
            $reservation = Reservation::where('id_reservation', $reservationId)
                ->where('id_salon', $barber->id_salon)
                ->with(['client', 'services', 'review', 'reason_code', 'salon'])
                ->first();

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Format response
            $formattedData = $this->formatReservationDetailsResponse($reservation);

            Log::info('Reservation details retrieved', [
                'id_barber' => $barber->id_barber,
                'id_reservation' => $reservationId,
                'id_user' => $user->id_user
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Détails de la réservation récupérés avec succès',
                'data' => $formattedData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getReservationDetails: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails de la réservation',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get today's reservations for the barber
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTodayReservations()
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get today's reservations
            $today = now()->format('Y-m-d');
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->whereDate('reservation_date', $today)
                ->with(['client', 'services'])
                ->orderBy('start_time', 'asc')
                ->get();

            // Format response data
            $formattedReservations = $reservations->map(function ($reservation) {
                return $this->formatReservationResponse($reservation);
            });

            // Calculate statistics
            $stats = [
                'total_today' => $reservations->count(),
                'confirmed_count' => $reservations->where('status', 'confirmed')->count(),
                'pending_count' => $reservations->where('status', 'pending')->count(),
                'completed_count' => $reservations->where('status', 'completed')->count(),
                'cancelled_count' => $reservations->where('status', 'cancelled')->count(),
                'total_revenue' => $reservations->sum('total_price')
            ];

            Log::info('Today reservations retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total_count' => $stats['total_today']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservations d\'aujourd\'hui récupérées avec succès',
                'data' => [
                    'reservations' => $formattedReservations,
                    'statistics' => $stats,
                    'date' => $today
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getTodayReservations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations d\'aujourd\'hui',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get upcoming reservations for the barber
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUpcomingReservations()
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get upcoming reservations (from tomorrow onwards)
            $tomorrow = now()->addDay()->startOfDay()->format('Y-m-d H:i:s');
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->where('reservation_date', '>=', $tomorrow)
                ->whereIn('status', ['pending', 'confirmed'])
                ->with(['client', 'services'])
                ->orderBy('reservation_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->limit(50)
                ->get();

            // Format response data
            $formattedReservations = $reservations->map(function ($reservation) {
                return $this->formatReservationResponse($reservation);
            });

            // Group by date
            $groupedByDate = $reservations->groupBy(function ($reservation) {
                return $reservation->reservation_date->format('Y-m-d');
            });

            $groupedData = [];
            foreach ($groupedByDate as $date => $items) {
                $groupedData[] = [
                    'date' => $date,
                    'day_name' => now()->parse($date)->format('l'),
                    'count' => $items->count(),
                    'reservations' => $items->map(function ($res) {
                        return $this->formatReservationResponse($res);
                    })
                ];
            }

            Log::info('Upcoming reservations retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total_count' => $reservations->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservations à venir récupérées avec succès',
                'data' => [
                    'reservations' => $formattedReservations,
                    'grouped_by_date' => $groupedData,
                    'total_count' => $reservations->count()
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getUpcomingReservations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations à venir',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get past reservations for the barber
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPastReservations()
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get past reservations (before today)
            $today = now()->startOfDay()->format('Y-m-d');
            $reservations = Reservation::where('id_barber', $barber->id_barber)
                ->where('reservation_date', '<', $today)
                ->with(['client', 'services', 'review'])
                ->orderBy('reservation_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->limit(50)
                ->get();

            // Format response data
            $formattedReservations = $reservations->map(function ($reservation) {
                return $this->formatReservationResponse($reservation);
            });

            // Calculate statistics
            $stats = [
                'total_past' => $reservations->count(),
                'completed_count' => $reservations->where('status', 'completed')->count(),
                'cancelled_count' => $reservations->where('status', 'cancelled')->count(),
                'no_show_count' => $reservations->where('status', 'no-show')->count(),
                'total_revenue' => $reservations->where('status', 'completed')->sum('total_price'),
                'average_rating' => $reservations->whereNotNull(function ($query) {
                    return $query->whereHas('review');
                })->count() > 0 ? $reservations->whereHas('review')->avg('review.rating') : null
            ];

            Log::info('Past reservations retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total_count' => $stats['total_past']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservations passées récupérées avec succès',
                'data' => [
                    'reservations' => $formattedReservations,
                    'statistics' => $stats,
                    'limit' => 50
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getPastReservations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations passées',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Helper method to format reservation response
     * 
     * @param Reservation $reservation
     * @return array
     */
    private function formatReservationResponse($reservation)
    {
        return [
            'id_reservation' => $reservation->id_reservation,
            'client' => [
                'id_client' => $reservation->client->id_client ?? null,
                'name' => $reservation->client->name ?? 'Guest',
                'phone' => $reservation->client->phone ?? null,
                'email' => $reservation->client->email ?? null,
            ],
            'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'total_price' => $reservation->total_price,
            'status' => $reservation->status,
            'is_walk_in' => (bool) $reservation->is_walk_in,
            'notes' => $reservation->notes,
            'services_count' => $reservation->services->count(),
            'services' => $reservation->services->map(function ($service) {
                return [
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'price' => $service->pivot->price_at_booking ?? $service->pivot->discounted_price,
                    'duration' => $service->pivot->duration_at_booking,
                ];
            }),
            'has_review' => (bool) $reservation->review,
            'review_rating' => $reservation->review->rating ?? null,
            'created_at' => $reservation->created_at,
            'updated_at' => $reservation->updated_at,
        ];
    }

    /**
     * Helper method to format detailed reservation response
     * 
     * @param Reservation $reservation
     * @return array
     */
    private function formatReservationDetailsResponse($reservation)
    {
        return [
            'id_reservation' => $reservation->id_reservation,
            'client' => [
                'id_client' => $reservation->client->id_client ?? null,
                'name' => $reservation->client->name ?? 'Guest',
                'phone' => $reservation->client->phone ?? null,
                'email' => $reservation->client->email ?? null,
                'is_walk_in' => (bool) $reservation->is_walk_in,
            ],
            'salon' => [
                'id_salon' => $reservation->salon->id_salon ?? null,
                'name' => $reservation->salon->name ?? null,
            ],
            'reservation_date' => $reservation->reservation_date->format('Y-m-d'),
            'start_time' => $reservation->start_time,
            'end_time' => $reservation->end_time,
            'total_price' => $reservation->total_price,
            'status' => $reservation->status,
            'status_notes' => $reservation->status_notes,
            'notes' => $reservation->notes,
            'cancellation_reason' => $reservation->cancellation_reason,
            'rescheduled_reason' => $reservation->rescheduled_reason,
            'reminder_enabled' => (bool) $reservation->reminder_enabled,
            'is_walk_in' => (bool) $reservation->is_walk_in,
            'source' => $reservation->source,
            'services' => $reservation->services->map(function ($service) {
                return [
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'price_at_booking' => $service->pivot->price_at_booking ?? $service->pivot->discounted_price,
                    'duration' => $service->pivot->duration_at_booking,
                    'status' => $service->pivot->status,
                ];
            }),
            'review' => $reservation->review ? [
                'id_review' => $reservation->review->id_review,
                'rating' => $reservation->review->rating,
                'comment' => $reservation->review->comment,
                'created_at' => $reservation->review->created_at,
            ] : null,
            'reason_code' => $reservation->reason_code ? [
                'id_reason' => $reservation->reason_code->id_reason,
                'code' => $reservation->reason_code->code,
                'label' => $reservation->reason_code->label,
            ] : null,
            'cancelled_at' => $reservation->cancelled_at,
            'created_at' => $reservation->created_at,
            'updated_at' => $reservation->updated_at,
        ];
    }

    /**
     * Reservation Actions
     */

    /**
     * Accept a pending reservation
     * 
     * @param int $reservationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function acceptReservation($reservationId)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get reservation
            $reservation = Reservation::where('id_reservation', $reservationId)
                ->where('id_barber', $barber->id_barber)
                ->with(['client', 'services'])
                ->first();

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if reservation can be accepted
            if ($reservation->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les réservations en attente peuvent être acceptées',
                    'data' => null,
                    'timestamp' => now()
                ], 409);
            }

            // Update reservation status
            $oldStatus = $reservation->status;
            $reservation->update([
                'status' => 'confirmed',
                'status_notes' => 'Réservation confirmée par le barbier'
            ]);

            $responseData = $this->formatReservationResponse($reservation);

            Log::info('Reservation accepted by barber', [
                'id_barber' => $barber->id_barber,
                'id_reservation' => $reservationId,
                'old_status' => $oldStatus,
                'new_status' => 'confirmed'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation acceptée avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in acceptReservation: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'acceptation de la réservation',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Decline a reservation with reason
     * 
     * @param int $reservationId
     * @param DeclineRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function declineReservation($reservationId, DeclineRequest $request)
    {
        $debugLogs = [];
        
        try {
            $logEntry = '🔄 declineReservation: Starting decline with payload: ' . json_encode($request->all());
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                $logEntry = '❌ declineReservation: User not authenticated';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 401);
            }

            $logEntry = '✅ declineReservation: User authenticated (id_user='.$user->id_user.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                $logEntry = '❌ declineReservation: Barber profile not found for user (id_user='.$user->id_user.')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 404);
            }

            $logEntry = '✅ declineReservation: Barber found (id_barber='.$barber->id_barber.', id_salon='.$barber->id_salon.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Get reservation by ID and salon (reservations are linked to salons, not barbers)
            $logEntry = '🔍 declineReservation: Searching for reservation (id_reservation='.$reservationId.', id_salon='.$barber->id_salon.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $reservation = Reservation::where('id_reservation', $reservationId)
                ->where('id_salon', $barber->id_salon)
                ->with(['client', 'services'])
                ->first();

            if (!$reservation) {
                $logEntry = '❌ declineReservation: Reservation not found (id_reservation='.$reservationId.', id_salon='.$barber->id_salon.')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 404);
            }

            $logEntry = '✅ declineReservation: Reservation found (id_reservation='.$reservationId.', status='.$reservation->status.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Check if reservation can be declined
            if (!in_array($reservation->status, ['PENDING', 'CONFIRMED'])) {
                $logEntry = '❌ declineReservation: Invalid status for decline (current_status='.$reservation->status.', allowed=[PENDING,CONFIRMED])';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les réservations en attente ou confirmées peuvent être annulées',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 409);
            }

            $logEntry = '✅ declineReservation: Status validation passed';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Update reservation status
            $logEntry = '📝 declineReservation: Updating reservation status (old_status='.$reservation->status.', new_status=CANCELLED)';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $oldStatus = $reservation->status;
            $cancellationReason = $request->input('cancellation_reason', 'No reason provided');
            $reasonCodeId = $request->input('reason_code_id');
            
            $reservation->update([
                'status' => 'CANCELLED',
                'cancellation_reason' => $cancellationReason,
                'id_reason' => $reasonCodeId,
                'status_notes' => 'Annulée par le barbier: ' . $cancellationReason
            ]);

            $logEntry = '✅ declineReservation: Reservation updated successfully (id_reservation='.$reservationId.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            $responseData = $this->formatReservationResponse($reservation);

            $logEntry = '✅ declineReservation: Response data formatted successfully';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            Log::info('Reservation declined by barber', [
                'id_barber' => $barber->id_barber,
                'id_reservation' => $reservationId,
                'old_status' => $oldStatus,
                'cancellation_reason' => $cancellationReason
            ]);

            $logEntry = '🎉 declineReservation: Reservation declined successfully (id_reservation='.$reservationId.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json([
                'success' => true,
                'message' => 'Réservation annulée avec succès',
                'data' => $responseData,
                'debug' => config('app.debug') ? $debugLogs : null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            $logEntry = '❌ declineReservation: Exception - '.$e->getMessage().' (File: '.$e->getFile().', Line: '.$e->getLine().')';
            Log::error($logEntry);
            $debugLogs[] = $logEntry;
            
            $logEntry = '❌ declineReservation: Stack trace: '.$e->getTraceAsString();
            Log::error($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'annulation de la réservation',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? $debugLogs : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Mark a reservation as completed
     * 
     * @param int $reservationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsCompleted($reservationId)
    {
        $debugLogs = [];
        
        try {
            $logEntry = '🔄 markAsCompleted: Starting (id_reservation='.$reservationId.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $user = auth('sanctum')->user();
            if (!$user) {
                $logEntry = '❌ markAsCompleted: User not authenticated';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json(['success' => false, 'message' => 'Non authentifié', 'data' => null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 401);
            }

            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                $logEntry = '❌ markAsCompleted: Barber not found';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json(['success' => false, 'message' => 'Profil barbier non trouvé', 'data' => null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 404);
            }

            $reservation = Reservation::where('id_reservation', $reservationId)->where('id_barber', $barber->id_barber)->with(['client', 'services'])->first();
            if (!$reservation) {
                $logEntry = '❌ markAsCompleted: Reservation not found';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json(['success' => false, 'message' => 'Réservation non trouvée', 'data' => null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 404);
            }

            if ($reservation->status === 'completed') {
                $logEntry = '❌ markAsCompleted: Already completed';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json(['success' => false, 'message' => 'Cette réservation est déjà marquée comme complétée', 'data' => null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 409);
            }

            if (!in_array($reservation->status, ['confirmed', 'pending'])) {
                $logEntry = '❌ markAsCompleted: Invalid status (current='.$reservation->status.')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json(['success' => false, 'message' => 'Seules les réservations confirmées ou en attente peuvent être marquées comme complétées', 'data' => null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 409);
            }

            $reservation->update(['status' => 'completed', 'status_notes' => 'Réservation complétée']);
            $logEntry = '✅ markAsCompleted: Status updated to completed';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            return response()->json(['success' => true, 'message' => 'Réservation marquée comme complétée', 'data' => $this->formatReservationResponse($reservation), 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 200);

        } catch (\Exception $e) {
            $logEntry = '❌ markAsCompleted: Exception - '.$e->getMessage().' at '.$e->getFile().':'.$e->getLine();
            Log::error($logEntry);
            $debugLogs[] = $logEntry;
            return response()->json(['success' => false, 'message' => 'Erreur lors du marquage de la réservation comme complétée', 'error' => config('app.debug') ? $e->getMessage() : null, 'debug' => config('app.debug') ? $debugLogs : null, 'timestamp' => now()], 500);
        }
    }

    /**
     * Mark a reservation as no-show
     * 
     * @param int $reservationId
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsNoShow($reservationId)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get reservation
            $reservation = Reservation::where('id_reservation', $reservationId)
                ->where('id_barber', $barber->id_barber)
                ->with(['client', 'services'])
                ->first();

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if reservation can be marked as no-show
            if ($reservation->status === 'no-show') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cette réservation est déjà marquée comme no-show',
                    'data' => null,
                    'timestamp' => now()
                ], 409);
            }

            if (!in_array($reservation->status, ['confirmed', 'pending'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Seules les réservations confirmées ou en attente peuvent être marquées comme no-show',
                    'data' => null,
                    'timestamp' => now()
                ], 409);
            }

            // Update reservation status
            $oldStatus = $reservation->status;
            $reservation->update([
                'status' => 'no-show',
                'status_notes' => 'Client absent (no-show)'
            ]);

            $responseData = $this->formatReservationResponse($reservation);

            Log::info('Reservation marked as no-show', [
                'id_barber' => $barber->id_barber,
                'id_reservation' => $reservationId,
                'old_status' => $oldStatus,
                'no_show_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservation marquée comme no-show',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in markAsNoShow: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du marquage de la réservation comme no-show',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add notes to a reservation
     * 
     * @param int $reservationId
     * @param AddNotesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addNotes($reservationId, AddNotesRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get reservation
            $reservation = Reservation::where('id_reservation', $reservationId)
                ->where('id_barber', $barber->id_barber)
                ->with(['client', 'services'])
                ->first();

            if (!$reservation) {
                return response()->json([
                    'success' => false,
                    'message' => 'Réservation non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Store old notes for logging
            $oldNotes = $reservation->notes;

            // Update reservation notes
            $reservation->update([
                'notes' => $request->input('notes')
            ]);

            $responseData = $this->formatReservationResponse($reservation);

            Log::info('Notes added to reservation', [
                'id_barber' => $barber->id_barber,
                'id_reservation' => $reservationId,
                'notes_length' => strlen($request->input('notes')),
                'old_notes_exists' => !is_null($oldNotes)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notes ajoutées à la réservation avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in addNotes: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de notes à la réservation',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Walk-in
     */

    /**
     * Create a walk-in reservation
     * 
     * @param CreateWalkInRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createWalkIn(CreateWalkInRequest $request)
    {
        $debugLogs = [];
        
        try {
            $logEntry = '🔄 createWalkIn: Starting walk-in creation with payload: ' . json_encode($request->all());
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                $logEntry = '❌ createWalkIn: User not authenticated';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 401);
            }

            $logEntry = '✅ createWalkIn: User authenticated (id_user='.$user->id_user.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                $logEntry = '❌ createWalkIn: Barber profile not found for user (id_user='.$user->id_user.')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 404);
            }

            $logEntry = '✅ createWalkIn: Barber found (id_barber='.$barber->id_barber.', id_salon='.$barber->id_salon.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Get or create client
            $client = null;
            if ($request->filled('client_id')) {
                $logEntry = '🔍 createWalkIn: Searching for existing client (id_client='.$request->input('client_id').')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
                
                $client = Client::where('id_client', $request->input('client_id'))->first();
                
                if ($client) {
                    $logEntry = '✅ createWalkIn: Existing client found (id_client='.$client->id_client.')';
                    Log::info($logEntry);
                    $debugLogs[] = $logEntry;
                }
            } else {
                $logEntry = '👤 createWalkIn: Creating new guest client (phone='.$request->input('client_phone').')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
                
                // Create guest client for walk-in
                $client = Client::create([
                    'guest_phone' => $request->input('client_phone'),
                    'is_guest' => true,
                    'guest_created_at' => now()
                ]);
                
                $clientId = $client->id_clients ?? null;
                
                if (!$clientId) {
                    $logEntry = '❌ createWalkIn: New client created but has no ID (client object: '.json_encode($client->toArray()).')';
                    Log::error($logEntry);
                    $debugLogs[] = $logEntry;
                    return response()->json([
                        'success' => false,
                        'message' => 'Impossible de créer le client',
                        'data' => null,
                        'debug' => config('app.debug') ? $debugLogs : null,
                        'timestamp' => now()
                    ], 400);
                }
                
                $logEntry = '✅ createWalkIn: New guest client created (id_clients='.$clientId.')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
            }

            if (!$client) {
                $logEntry = '❌ createWalkIn: Failed to get or create client';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de récupérer ou créer le client',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 400);
            }

            // Get selected services
            $serviceIds = $request->input('service_ids');
            $logEntry = '🔍 createWalkIn: Loading services (service_ids='.json_encode($serviceIds).', id_salon='.$barber->id_salon.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            $services = Service::whereIn('id_service', $serviceIds)
                ->where('id_salon', $barber->id_salon)
                ->get();
            
            $logEntry = '✅ createWalkIn: Services loaded (count='.$services->count().')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            if ($services->isEmpty()) {
                $logEntry = '❌ createWalkIn: No valid services found for salon (requested: '.json_encode($serviceIds).', found: 0)';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun des services sélectionnés n\'existe pour ce salon',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 400);
            }

            // Calculate total duration and price
            $totalDuration = $services->sum('duration');
            $totalPrice = $services->sum('price');

            $logEntry = '💰 createWalkIn: Calculated totals (duration='.$totalDuration.' min, price='.$totalPrice.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Get reservation date, start and end times from request
            $reservationDate = $request->input('reservation_date');
            $startTime = $request->input('start_time');
            $endTime = $request->input('end_time');

            $logEntry = '📅 createWalkIn: Reservation details (date='.$reservationDate.', time='.$startTime.'-'.$endTime.')';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;

            // Use database transaction for consistency
            $logEntry = '🔄 createWalkIn: Starting database transaction';
            Log::info($logEntry);
            $debugLogs[] = $logEntry;
            
            DB::beginTransaction();

            try {
                // Create reservation
                $logEntry = '📝 createWalkIn: Creating reservation record...';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
                
                $reservation = Reservation::create([
                    'id_client' => $client->id_clients,
                    'id_salon' => $barber->id_salon,
                    'reservation_date' => $reservationDate,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'total_price' => $totalPrice,
                    'status' => 'CONFIRMED',
                    'is_walk_in' => true,
                    'source' => 'walk_in'
                ]);

                $logEntry = '✅ createWalkIn: Reservation created (id_reservation='.$reservation->id_reservation.')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;

                // Attach services with pivot data
                $logEntry = '🔗 createWalkIn: Attaching services...';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
                
                foreach ($services as $service) {
                    $reservation->services()->attach($service->id_service, [
                        'id_barber' => $barber->id_barber,
                        'price_at_booking' => $service->price,
                        'discounted_price' => $service->price,
                        'duration_at_booking' => $service->duration,
                        'status' => 'pending'
                    ]);
                    $logEntry = '  ✅ Service attached (id_service='.$service->id_service.')';
                    Log::info($logEntry);
                    $debugLogs[] = $logEntry;
                }

                $logEntry = '💾 createWalkIn: Committing transaction...';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;
                
                DB::commit();

                $logEntry = '✅ createWalkIn: Transaction committed successfully';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;

                // Reload with relationships
                $reservation->load(['client', 'services']);
                $responseData = $this->formatReservationResponse($reservation);

                $logEntry = '🎉 createWalkIn: Walk-in created successfully (id_reservation='.$reservation->id_reservation.', total_price='.$totalPrice.')';
                Log::info($logEntry);
                $debugLogs[] = $logEntry;

                return response()->json([
                    'success' => true,
                    'message' => 'Réservation walk-in créée avec succès',
                    'data' => $responseData,
                    'debug' => config('app.debug') ? $debugLogs : null,
                    'timestamp' => now()
                ], 201);

            } catch (\Exception $e) {
                $logEntry = '❌ createWalkIn: Database operation failed - '.$e->getMessage().' (File: '.$e->getFile().', Line: '.$e->getLine().')';
                Log::error($logEntry);
                $debugLogs[] = $logEntry;
                
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            $logEntry = '❌ createWalkIn: Exception - '.$e->getMessage().' (File: '.$e->getFile().', Line: '.$e->getLine().', Trace: '.($e->getTraceAsString()).')';
            Log::error($logEntry);
            $debugLogs[] = $logEntry;
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la réservation walk-in',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? $debugLogs : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get list of walk-in reservations for the barber
     * 
     * @param ListWalkInsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWalkIns(ListWalkInsRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Build query for walk-in reservations
            $query = Reservation::where('id_barber', $barber->id_barber)
                ->where('is_walk_in', true)
                ->with(['client', 'services']);

            // Filter by status if provided
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }

            // Filter by date range if provided
            if ($request->filled('start_date')) {
                $query->whereDate('reservation_date', '>=', $request->input('start_date'));
            }

            if ($request->filled('end_date')) {
                $query->whereDate('reservation_date', '<=', $request->input('end_date'));
            }

            // Sort by specified column
            $sortBy = $request->input('sort_by', 'reservation_date');
            $order = $request->input('order', 'desc');
            $query->orderBy($sortBy, $order);

            // Paginate results
            $perPage = $request->input('per_page', 15);
            $walkIns = $query->paginate($perPage);

            // Format response data
            $formattedWalkIns = $walkIns->map(function ($walkIn) {
                return $this->formatReservationResponse($walkIn);
            });

            // Calculate statistics
            $stats = [
                'total_walk_ins' => $walkIns->total(),
                'confirmed_count' => Reservation::where('id_barber', $barber->id_barber)
                    ->where('is_walk_in', true)
                    ->where('status', 'confirmed')
                    ->count(),
                'completed_count' => Reservation::where('id_barber', $barber->id_barber)
                    ->where('is_walk_in', true)
                    ->where('status', 'completed')
                    ->count(),
                'cancelled_count' => Reservation::where('id_barber', $barber->id_barber)
                    ->where('is_walk_in', true)
                    ->where('status', 'cancelled')
                    ->count(),
                'total_walk_in_revenue' => Reservation::where('id_barber', $barber->id_barber)
                    ->where('is_walk_in', true)
                    ->where('status', 'completed')
                    ->sum('total_price')
            ];

            Log::info('Walk-ins list retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total' => $walkIns->total(),
                'filters' => [
                    'status' => $request->input('status'),
                    'start_date' => $request->input('start_date'),
                    'end_date' => $request->input('end_date')
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Walk-ins récupérés avec succès',
                'data' => [
                    'walk_ins' => $formattedWalkIns,
                    'statistics' => $stats,
                    'pagination' => [
                        'total' => $walkIns->total(),
                        'per_page' => $walkIns->perPage(),
                        'current_page' => $walkIns->currentPage(),
                        'last_page' => $walkIns->lastPage(),
                        'from' => $walkIns->firstItem(),
                        'to' => $walkIns->lastItem(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getWalkIns: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des walk-ins',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
