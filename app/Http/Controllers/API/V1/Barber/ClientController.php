<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListClientsRequest;
use App\Http\Requests\SearchClientsRequest;
use App\Http\Requests\AddNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Requests\UpdatePreferencesRequest;
use App\Models\Barber;
use App\Models\Client;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use DB;

class ClientController extends Controller
{
    /**
     * Client Management
     */

    /**
     * Get list of clients who have booked with this barber
     * 
     * @param ListClientsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClients(ListClientsRequest $request)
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

            // Get unique clients who have reservations with this barber
            $query = Client::whereHas('reservations', function ($q) use ($barber) {
                $q->where('id_barber', $barber->id_barber);
            })
            ->withCount([
                'reservations' => function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber)
                      ->where('status', 'completed');
                }
            ])
            ->withSum([
                'reservations' => function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber)
                      ->where('status', 'completed');
                }
            ], 'total_price');

            // Filter by visit status if provided
            if ($request->filled('visit_status')) {
                $visitStatus = $request->input('visit_status');
                $query->where(function ($q) use ($visitStatus, $barber) {
                    if ($visitStatus === 'regular') {
                        $q->whereHas('reservations', function ($subQ) use ($barber) {
                            $subQ->where('id_barber', $barber->id_barber)
                                 ->where('status', 'completed')
                                 ->where('reservation_date', '>=', now()->subMonths(3));
                        }, '>=', 3);
                    } elseif ($visitStatus === 'occasional') {
                        $q->whereHas('reservations', function ($subQ) use ($barber) {
                            $subQ->where('id_barber', $barber->id_barber)
                                 ->where('status', 'completed');
                        }, '=', 1)
                        ->orWhereHas('reservations', function ($subQ) use ($barber) {
                            $subQ->where('id_barber', $barber->id_barber)
                                 ->where('status', 'completed')
                                 ->where('reservation_date', '<', now()->subMonths(3));
                        });
                    } elseif ($visitStatus === 'inactive') {
                        $q->whereHas('reservations', function ($subQ) use ($barber) {
                            $subQ->where('id_barber', $barber->id_barber)
                                 ->where('status', 'completed')
                                 ->where('reservation_date', '<', now()->subMonths(6));
                        });
                    }
                });
            }

            // Sort by specified column
            $sortBy = $request->input('sort_by', 'created_at');
            $order = $request->input('order', 'desc');
            
            if ($sortBy === 'number_of_visits') {
                $query->orderBy('reservations_count', $order);
            } elseif ($sortBy === 'average_spent') {
                $query->orderBy('reservations_sum_total_price', $order);
            } else {
                $query->orderBy($sortBy, $order);
            }

            // Paginate results
            $perPage = $request->input('per_page', 15);
            $clients = $query->paginate($perPage);

            // Format response data
            $formattedClients = $clients->map(function ($client) {
                return [
                    'id_client' => $client->id_client,
                    'name' => $client->name,
                    'phone' => $client->phone,
                    'email' => $client->email,
                    'is_verified' => (bool) $client->is_verified,
                    'number_of_visits' => $client->reservations_count ?? 0,
                    'total_spent' => $client->reservations_sum_total_price ?? 0,
                    'average_per_visit' => $client->reservations_count > 0 
                        ? round(($client->reservations_sum_total_price ?? 0) / $client->reservations_count, 2)
                        : 0,
                    'created_at' => $client->created_at,
                    'updated_at' => $client->updated_at,
                ];
            });

            Log::info('Clients list retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'total' => $clients->total(),
                'filters' => [
                    'visit_status' => $request->input('visit_status'),
                    'sort_by' => $sortBy
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Clients récupérés avec succès',
                'data' => [
                    'clients' => $formattedClients,
                    'pagination' => [
                        'total' => $clients->total(),
                        'per_page' => $clients->perPage(),
                        'current_page' => $clients->currentPage(),
                        'last_page' => $clients->lastPage(),
                        'from' => $clients->firstItem(),
                        'to' => $clients->lastItem(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClients: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des clients',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get detailed information about a specific client
     * 
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientDetails($clientId)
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

            // Get client - verify they have at least one reservation with this barber
            $client = Client::where('id_client', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get client statistics
            $clientReservations = Reservation::where('id_client', $clientId)
                ->where('id_barber', $barber->id_barber)
                ->get();

            $completedReservations = $clientReservations->where('status', 'completed');
            $cancelledCount = $clientReservations->where('status', 'cancelled')->count();
            $noShowCount = $clientReservations->where('status', 'no-show')->count();

            // Calculate visit patterns
            $lastVisit = $clientReservations->where('status', 'completed')
                ->sortByDesc('reservation_date')
                ->first();
            
            $upcomingReservations = $clientReservations->whereIn('status', ['pending', 'confirmed'])
                ->where('reservation_date', '>=', now()->format('Y-m-d'))
                ->count();

            $responseData = [
                'id_client' => $client->id_client,
                'name' => $client->name,
                'phone' => $client->phone,
                'email' => $client->email,
                'is_verified' => (bool) $client->is_verified,
                'statistics' => [
                    'total_visits' => $completedReservations->count(),
                    'total_spent' => $completedReservations->sum('total_price'),
                    'average_per_visit' => $completedReservations->count() > 0 
                        ? round($completedReservations->sum('total_price') / $completedReservations->count(), 2)
                        : 0,
                    'cancelled_count' => $cancelledCount,
                    'no_show_count' => $noShowCount,
                    'upcoming_reservations' => $upcomingReservations,
                    'last_visit' => $lastVisit ? $lastVisit->reservation_date->format('Y-m-d') : null,
                    'days_since_last_visit' => $lastVisit ? $lastVisit->reservation_date->diffInDays(now()) : null,
                ],
                'created_at' => $client->created_at,
                'updated_at' => $client->updated_at,
            ];

            Log::info('Client details retrieved', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'id_user' => $user->id_user
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Détails du client récupérés avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientDetails: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails du client',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get complete history of a client (all reservations and interactions)
     * 
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientHistory($clientId)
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

            // Get client
            $client = Client::where('id_client', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get complete reservation history
            $reservations = Reservation::where('id_client', $clientId)
                ->where('id_barber', $barber->id_barber)
                ->with(['services', 'review'])
                ->orderBy('reservation_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();

            // Format reservations with full details
            $formattedHistory = $reservations->map(function ($reservation) {
                return [
                    'id_reservation' => $reservation->id_reservation,
                    'date' => $reservation->reservation_date->format('Y-m-d'),
                    'time' => $reservation->start_time,
                    'status' => $reservation->status,
                    'total_price' => $reservation->total_price,
                    'is_walk_in' => (bool) $reservation->is_walk_in,
                    'services' => $reservation->services->map(function ($service) {
                        return [
                            'name' => $service->name,
                            'price' => $service->pivot->price_at_booking ?? $service->pivot->discounted_price,
                        ];
                    }),
                    'notes' => $reservation->notes,
                    'review' => $reservation->review ? [
                        'rating' => $reservation->review->rating,
                        'comment' => $reservation->review->comment,
                        'created_at' => $reservation->review->created_at,
                    ] : null,
                    'cancellation_reason' => $reservation->cancellation_reason,
                    'created_at' => $reservation->created_at,
                ];
            });

            // Group by year/month for better organization
            $groupedHistory = [];
            foreach ($formattedHistory as $item) {
                $key = \Carbon\Carbon::parse($item['date'])->format('Y-m');
                if (!isset($groupedHistory[$key])) {
                    $groupedHistory[$key] = [
                        'period' => $key,
                        'reservations' => [],
                        'count' => 0
                    ];
                }
                $groupedHistory[$key]['reservations'][] = $item;
                $groupedHistory[$key]['count']++;
            }

            Log::info('Client history retrieved', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'total_reservations' => $reservations->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Historique du client récupéré avec succès',
                'data' => [
                    'client_id' => $clientId,
                    'client_name' => $client->name,
                    'total_reservations' => $reservations->count(),
                    'grouped_history' => array_values($groupedHistory),
                    'all_reservations' => $formattedHistory
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientHistory: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'historique du client',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get all reservations for a specific client with this barber
     * 
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientReservations($clientId)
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

            // Get client
            $client = Client::where('id_client', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get reservations grouped by status
            $reservations = Reservation::where('id_client', $clientId)
                ->where('id_barber', $barber->id_barber)
                ->with(['services'])
                ->get();

            $upcomingReservations = $reservations->filter(function ($r) {
                return in_array($r->status, ['pending', 'confirmed']) 
                    && $r->reservation_date >= now()->format('Y-m-d');
            })->sortBy('reservation_date')->values();

            $pastReservations = $reservations->filter(function ($r) {
                return $r->reservation_date < now()->format('Y-m-d') 
                    || ($r->reservation_date == now()->format('Y-m-d') && in_array($r->status, ['completed', 'cancelled', 'no-show']));
            })->sortByDesc('reservation_date')->values();

            // Format responses
            $formatReservation = function ($reservation) {
                return [
                    'id_reservation' => $reservation->id_reservation,
                    'date' => $reservation->reservation_date->format('Y-m-d'),
                    'time' => $reservation->start_time,
                    'end_time' => $reservation->end_time,
                    'status' => $reservation->status,
                    'total_price' => $reservation->total_price,
                    'services_count' => $reservation->services->count(),
                    'services' => $reservation->services->map(function ($s) {
                        return [
                            'name' => $s->name,
                            'price' => $s->pivot->price_at_booking ?? $s->pivot->discounted_price,
                        ];
                    }),
                ];
            };

            $upcomingFormatted = $upcomingReservations->map($formatReservation);
            $pastFormatted = $pastReservations->map($formatReservation);

            Log::info('Client reservations retrieved', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'upcoming_count' => $upcomingFormatted->count(),
                'past_count' => $pastFormatted->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Réservations du client récupérées avec succès',
                'data' => [
                    'client_id' => $clientId,
                    'client_name' => $client->name,
                    'upcoming' => [
                        'count' => $upcomingFormatted->count(),
                        'reservations' => $upcomingFormatted
                    ],
                    'past' => [
                        'count' => $pastFormatted->count(),
                        'reservations' => $pastFormatted
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientReservations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des réservations du client',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Search for clients by name, phone, or email
     * 
     * @param SearchClientsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchClients(SearchClientsRequest $request)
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

            $query = $request->input('query');
            $searchBy = $request->input('search_by', 'name');
            $perPage = $request->input('per_page', 20);

            // Build search query
            $clients = Client::whereHas('reservations', function ($q) use ($barber) {
                $q->where('id_barber', $barber->id_barber);
            })
            ->where(function ($q) use ($query, $searchBy) {
                if ($searchBy === 'name' || $searchBy === null) {
                    $q->where('name', 'like', '%' . $query . '%');
                } elseif ($searchBy === 'phone') {
                    $q->where('phone', 'like', '%' . $query . '%');
                } elseif ($searchBy === 'email') {
                    $q->where('email', 'like', '%' . $query . '%');
                }
            })
            ->withCount([
                'reservations' => function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber)
                      ->where('status', 'completed');
                }
            ])
            ->withSum([
                'reservations' => function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber)
                      ->where('status', 'completed');
                }
            ], 'total_price')
            ->limit($perPage)
            ->get();

            // Format results
            $formattedResults = $clients->map(function ($client) {
                return [
                    'id_client' => $client->id_client,
                    'name' => $client->name,
                    'phone' => $client->phone,
                    'email' => $client->email,
                    'is_verified' => (bool) $client->is_verified,
                    'number_of_visits' => $client->reservations_count ?? 0,
                    'total_spent' => $client->reservations_sum_total_price ?? 0,
                    'created_at' => $client->created_at,
                ];
            });

            Log::info('Clients search performed', [
                'id_barber' => $barber->id_barber,
                'query' => $query,
                'search_by' => $searchBy,
                'results_count' => $formattedResults->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Recherche effectuée avec succès',
                'data' => [
                    'query' => $query,
                    'search_by' => $searchBy,
                    'results_count' => $formattedResults->count(),
                    'results' => $formattedResults
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in searchClients: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la recherche de clients',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Notes Management
     */

    /**
     * Get all notes for a specific client
     * 
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientNotes($clientId)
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

            // Get client - verify they have at least one reservation with this barber
            $client = Client::where('id_clients', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get client notes
            $notes = DB::table('barber_client_notes')
                ->where('id_barber', $barber->id_barber)
                ->where('id_client', $clientId)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($note) {
                    return [
                        'id_note' => $note->id_note,
                        'note_content' => $note->note_content,
                        'note_type' => $note->note_type,
                        'is_private' => (bool) $note->is_private,
                        'created_at' => $note->created_at,
                        'updated_at' => $note->updated_at,
                    ];
                });

            Log::info('Client notes retrieved', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'notes_count' => $notes->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notes du client récupérées avec succès',
                'data' => [
                    'client_id' => $clientId,
                    'notes' => $notes
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientNotes: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des notes',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add a new note for a client
     * 
     * @param int $clientId
     * @param AddNoteRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addClientNote($clientId, AddNoteRequest $request)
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

            // Verify client exists and has reservation with this barber
            $client = Client::where('id_clients', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Create the note
            $noteId = DB::table('barber_client_notes')->insertGetId([
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'note_content' => $request->input('note_content'),
                'note_type' => $request->input('note_type', 'general'),
                'is_private' => $request->boolean('is_private', false),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Log::info('Client note added', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'id_note' => $noteId,
                'note_type' => $request->input('note_type', 'general')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Note ajoutée avec succès',
                'data' => [
                    'id_note' => $noteId,
                    'note_content' => $request->input('note_content'),
                    'note_type' => $request->input('note_type', 'general'),
                    'is_private' => $request->boolean('is_private', false),
                    'created_at' => now()
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error in addClientNote: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de la note',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update a client note
     * 
     * @param int $clientId
     * @param int $noteId
     * @param UpdateNoteRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateClientNote($clientId, $noteId, UpdateNoteRequest $request)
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

            // Verify client exists
            $client = Client::where('id_clients', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Verify note exists and belongs to this barber
            $note = DB::table('barber_client_notes')
                ->where('id_note', $noteId)
                ->where('id_barber', $barber->id_barber)
                ->where('id_client', $clientId)
                ->first();

            if (!$note) {
                return response()->json([
                    'success' => false,
                    'message' => 'Note non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Update the note
            DB::table('barber_client_notes')
                ->where('id_note', $noteId)
                ->update([
                    'note_content' => $request->input('note_content'),
                    'note_type' => $request->input('note_type', $note->note_type),
                    'is_private' => $request->boolean('is_private', $note->is_private),
                    'updated_at' => now()
                ]);

            Log::info('Client note updated', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'id_note' => $noteId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Note mise à jour avec succès',
                'data' => [
                    'id_note' => $noteId,
                    'note_content' => $request->input('note_content'),
                    'note_type' => $request->input('note_type', $note->note_type),
                    'is_private' => $request->boolean('is_private', $note->is_private),
                    'updated_at' => now()
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateClientNote: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la note',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Delete a client note
     * 
     * @param int $clientId
     * @param int $noteId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteClientNote($clientId, $noteId)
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

            // Verify note exists and belongs to this barber
            $note = DB::table('barber_client_notes')
                ->where('id_note', $noteId)
                ->where('id_barber', $barber->id_barber)
                ->where('id_client', $clientId)
                ->first();

            if (!$note) {
                return response()->json([
                    'success' => false,
                    'message' => 'Note non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Delete the note
            DB::table('barber_client_notes')
                ->where('id_note', $noteId)
                ->delete();

            Log::info('Client note deleted', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'id_note' => $noteId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Note supprimée avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in deleteClientNote: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la note',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Preferences Management
     */

    /**
     * Get client preferences with this barber
     * 
     * @param int $clientId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClientPreferences($clientId)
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

            // Verify client exists
            $client = Client::where('id_clients', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get preferences
            $preferences = DB::table('barber_client_preferences')
                ->where('id_barber', $barber->id_barber)
                ->where('id_client', $clientId)
                ->first();

            if (!$preferences) {
                // Return empty preferences structure if not found
                $preferences = (object) [
                    'id_preference' => null,
                    'hair_style' => null,
                    'clipper_size' => null,
                    'fade_style' => null,
                    'line_up' => false,
                    'beard_trim' => false,
                    'special_instructions' => null,
                    'allergies' => null,
                    'language' => 'FR',
                    'custom_preferences' => null
                ];
            }

            Log::info('Client preferences retrieved', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Préférences du client récupérées avec succès',
                'data' => [
                    'id_preference' => $preferences->id_preference,
                    'hair_style' => $preferences->hair_style,
                    'clipper_size' => $preferences->clipper_size,
                    'fade_style' => $preferences->fade_style,
                    'line_up' => (bool) $preferences->line_up,
                    'beard_trim' => (bool) $preferences->beard_trim,
                    'special_instructions' => $preferences->special_instructions,
                    'allergies' => $preferences->allergies,
                    'language' => $preferences->language,
                    'custom_preferences' => $preferences->custom_preferences ? json_decode($preferences->custom_preferences, true) : null
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClientPreferences: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des préférences',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update client preferences
     * 
     * @param int $clientId
     * @param UpdatePreferencesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateClientPreferences($clientId, UpdatePreferencesRequest $request)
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

            // Verify client exists
            $client = Client::where('id_clients', $clientId)
                ->whereHas('reservations', function ($q) use ($barber) {
                    $q->where('id_barber', $barber->id_barber);
                })
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Prepare data
            $updateData = [
                'hair_style' => $request->input('hair_style'),
                'clipper_size' => $request->input('clipper_size'),
                'fade_style' => $request->input('fade_style'),
                'line_up' => $request->boolean('line_up'),
                'beard_trim' => $request->boolean('beard_trim'),
                'special_instructions' => $request->input('special_instructions'),
                'allergies' => $request->input('allergies'),
                'language' => $request->input('language', 'FR'),
                'custom_preferences' => $request->filled('custom_preferences') ? json_encode($request->input('custom_preferences')) : null,
                'updated_at' => now()
            ];

            // Check if preferences exist
            $existingPrefs = DB::table('barber_client_preferences')
                ->where('id_barber', $barber->id_barber)
                ->where('id_client', $clientId)
                ->first();

            if ($existingPrefs) {
                // Update existing preferences
                DB::table('barber_client_preferences')
                    ->where('id_preference', $existingPrefs->id_preference)
                    ->update($updateData);
                $preferenceId = $existingPrefs->id_preference;
            } else {
                // Create new preferences
                $preferenceId = DB::table('barber_client_preferences')->insertGetId([
                    'id_barber' => $barber->id_barber,
                    'id_client' => $clientId,
                    ...$updateData,
                    'created_at' => now()
                ]);
            }

            Log::info('Client preferences updated', [
                'id_barber' => $barber->id_barber,
                'id_client' => $clientId,
                'id_preference' => $preferenceId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Préférences mises à jour avec succès',
                'data' => [
                    'id_preference' => $preferenceId,
                    'hair_style' => $request->input('hair_style'),
                    'clipper_size' => $request->input('clipper_size'),
                    'fade_style' => $request->input('fade_style'),
                    'line_up' => $request->boolean('line_up'),
                    'beard_trim' => $request->boolean('beard_trim'),
                    'special_instructions' => $request->input('special_instructions'),
                    'allergies' => $request->input('allergies'),
                    'language' => $request->input('language', 'FR'),
                    'custom_preferences' => $request->filled('custom_preferences') ? $request->input('custom_preferences') : null
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateClientPreferences: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des préférences',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
