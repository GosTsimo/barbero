<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Models\Reservation;
use App\Models\ReservationService;
use App\Models\SalonAvailability;
use App\Models\Review;
use App\Http\Requests\CreateBarberRequest;
use App\Http\Requests\UpdateBarberRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Utils\RoleChecker;
use Carbon\Carbon;

class BarberController extends Controller
{
    /**
     * List all barbers with optional filters
     * GET /api/barbers
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $per_page = $request->get('per_page', 15);
            $page = $request->get('page', 1);
            $salon_id = $request->get('salon_id');
            $status = $request->get('status');
            $search = $request->get('search');

            $query = Barber::query();

            // Filter by salon
            if ($salon_id) {
                $query->where('id_salon', $salon_id);
            }

            // Filter by status
            if ($status) {
                $query->where('status', strtoupper($status));
            }

            // Search by name or email
            if ($search) {
                $query->with('user')->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                });
            }

            $barbers = $query
                ->with('user', 'salon', 'services')
                ->paginate($per_page, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeurs récupérés avec succès',
                'data' => [
                    'barbers' => $barbers->items(),
                    'pagination' => [
                        'total' => $barbers->total(),
                        'per_page' => $barbers->perPage(),
                        'current_page' => $barbers->currentPage(),
                        'last_page' => $barbers->lastPage(),
                        'from' => $barbers->firstItem(),
                        'to' => $barbers->lastItem(),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_list_error',
                'table_name' => 'barbers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des coiffeurs',
                'error_code' => 'LIST_BARBERS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get barber details
     * GET /api/barbers/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $barber = Barber::with('user', 'salon', 'services')->find($id);

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur récupéré avec succès',
                'data' => [
                    'barber' => $this->formatBarberData($barber),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_show_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du coiffeur',
                'error_code' => 'SHOW_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new barber
     * POST /api/barbers
     */
    public function store(CreateBarberRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Authorization: Only admin or salon owner can create barbers
            if (!RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à créer des coiffeurs',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // If salon owner, can only create in their salon
            if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                $userSalon = Salon::where('id_owner', $user->id_user)->first();
                if (!$userSalon || $userSalon->id_salon !== $request->id_salon) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement créer des coiffeurs dans votre salon',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            }

            // Verify user exists
            $barberUser = User::find($request->id_user);
            if (!$barberUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'L\'utilisateur n\'existe pas',
                    'error_code' => 'USER_NOT_FOUND',
                ], 404);
            }

            // Verify salon exists
            $salon = Salon::find($request->id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le salon n\'existe pas',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Create barber
            $barber = Barber::create([
                'id_user' => $request->id_user,
                'id_salon' => $request->id_salon,
                'years_of_experience' => $request->years_of_experience,
                'biography' => $request->biography,
                'status' => 'ACTIVE',
            ]);

            // Attach services if provided
            if ($request->services) {
                $barber->services()->attach($request->services);
            }

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'create',
                'description' => 'Coiffeur créé: ' . $barberUser->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Barber',
                'subject_id' => $barber->id_barber,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur créé avec succès',
                'data' => [
                    'barber' => $this->formatBarberData($barber->load('user', 'salon', 'services')),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_create_error',
                'table_name' => 'barbers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du coiffeur',
                'error_code' => 'CREATE_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update barber
     * PUT /api/barbers/{id}
     */
    public function update($id, UpdateBarberRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $barber = Barber::find($id);

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Authorization: Only admin or salon owner can update barbers
            if (!RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // If salon owner, can only update in their salon
            if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                $salonOwner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
                
                if (!$salonOwner) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous n\'êtes pas propriétaire de salon',
                        'error_code' => 'NOT_SALON_OWNER',
                    ], 403);
                }
                
                // Check if barber belongs to one of owner's salons
                $ownerSalonIds = $salonOwner->salons()->pluck('id_salon')->toArray();
                if (!in_array($barber->id_salon, $ownerSalonIds)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement mettre à jour les coiffeurs dans votre salon',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            }

            // Update barber
            $barber->update([
                'years_of_experience' => $request->years_of_experience ?? $barber->years_of_experience,
                'biography' => $request->biography ?? $barber->biography,
                'status' => $request->status ?? $barber->status,
            ]);

            // Update services if provided
            if ($request->services !== null) {
                $barber->services()->sync($request->services);
            }

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'update',
                'description' => 'Coiffeur modifié: ' . $barber->user->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Barber',
                'subject_id' => $barber->id_barber,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur modifié avec succès',
                'data' => [
                    'barber' => $this->formatBarberData($barber->load('user', 'salon', 'services')),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_update_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du coiffeur',
                'error_code' => 'UPDATE_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete barber
     * DELETE /api/barbers/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $barber = Barber::find($id);

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Authorization: Only admin or salon owner can delete barbers
            if (!RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // If salon owner, can only delete from their salon
            if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                $userSalon = Salon::where('id_owner', $user->id_user)->first();
                if (!$userSalon || $userSalon->id_salon !== $barber->id_salon) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement supprimer les coiffeurs de votre salon',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            }

            $barberName = $barber->user->name;

            // Detach services
            $barber->services()->detach();

            // Delete barber
            $barber->delete();

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'delete',
                'description' => 'Coiffeur supprimé: ' . $barberName,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coiffeur supprimé avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_delete_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du coiffeur',
                'error_code' => 'DELETE_BARBER_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get barbers by service
     * GET /api/barbers/service/{id_service}
     */
    public function getBarbersByService($id_service): JsonResponse
    {
        try {
            $service = Service::find($id_service);

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            $barbers = Barber::whereHas('services', function ($query) use ($id_service) {
                $query->where('id_service', $id_service);
            })
            ->where('status', 'ACTIVE')
            ->with('user', 'salon')
            ->get()
            ->map(function ($barber) {
                return $this->formatBarberData($barber);
            });

            return response()->json([
                'success' => true,
                'message' => 'Coiffeurs récupérés avec succès',
                'data' => [
                    'service' => [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                    ],
                    'barbers' => $barbers,
                    'count' => $barbers->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_barbers_by_service_error',
                'table_name' => 'barbers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des coiffeurs',
                'error_code' => 'GET_BARBERS_BY_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get services offered by a barber
     * GET /api/barbers/{id}/services
     */
    public function getBarberServices($id): JsonResponse
    {
        try {
            $barber = Barber::find($id);

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            $services = $barber->services()
                ->with('category')
                ->get()
                ->map(function ($service) {
                    return [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                        'description' => $service->description,
                        'price' => $service->price,
                        'duration' => $service->duration,
                        'category' => $service->category ? [
                            'id_category' => $service->category->id_category,
                            'name' => $service->category->name,
                        ] : null,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Services récupérés avec succès',
                'data' => [
                    'barber' => [
                        'id_barber' => $barber->id_barber,
                        'name' => $barber->user->name,
                    ],
                    'services' => $services,
                    'count' => $services->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_barber_services_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'error_code' => 'GET_BARBER_SERVICES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get barber schedule
     * GET /api/barbers/{id}/schedule
     */
    public function getSchedule($id): JsonResponse
    {
        try {
            $barber = Barber::with('availabilities')->find($id);

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Days mapping
            $daysOfWeek = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
            ];

            // Group availabilities by day of week
            $schedule = collect($daysOfWeek)->map(function ($dayName, $dayIndex) use ($barber) {
                $availability = $barber->availabilities->where('day_of_week', $dayIndex)->first();

                if ($availability) {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => $availability->start_time->format('H:i'),
                        'end_time' => $availability->end_time->format('H:i'),
                        'is_working' => true,
                        'breaks' => [], // TODO: Add breaks table if needed
                    ];
                } else {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => null,
                        'end_time' => null,
                        'is_working' => false,
                        'breaks' => [],
                    ];
                }
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Schedule retrieved successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'barber_name' => $barber->user->name ?? 'Unknown',
                    'schedule' => $schedule,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving schedule',
                'error_code' => 'GET_SCHEDULE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format barber data for response
     */
    private function formatBarberData($barber): array
    {
        return [
            'id_barber' => $barber->id_barber,
            'id_user' => $barber->id_user,
            'id_salon' => $barber->id_salon,
            'years_of_experience' => $barber->years_of_experience,
            'biography' => $barber->biography,
            'status' => $barber->status,
            'user' => $barber->user ? [
                'id_user' => $barber->user->id_user,
                'name' => $barber->user->name,
                'email' => $barber->user->email,
                'phone_number' => $barber->user->phone_number,
            ] : null,
            'salon' => $barber->salon ? [
                'id_salon' => $barber->salon->id_salon,
                'name' => $barber->salon->name,
            ] : null,
            'services' => $barber->services ? $barber->services->map(function ($service) {
                return [
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'price' => $service->price,
                ];
            }) : [],
            'created_at' => $barber->created_at,
            'updated_at' => $barber->updated_at,
        ];
    }

    /**
     * Get barber dashboard with all stats
     * GET /api/barber/dashboard
     */
    public function getDashboard(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            // Verify user is a barber (check primary_role OR active_roles)
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent accéder au dashboard',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Get today's date
            $today = Carbon::today();

            // ====== 1. PROFILE DATA ======
            $profileData = [
                'id' => $barber->id_barber,
                'name' => $user->name,
                'avatar_url' => $user->avatar ?? null,
                'role' => 'barber',
                'rating' => $this->getBarberRating($barber->id_barber),
                'review_count' => $this->getReviewCount($barber->id_barber),
                'followers_count' => $this->getFollowersCount($barber->id_barber),
                'total_bookings_count' => $this->getTotalBookings($barber->id_barber),
                'specialties' => $this->getBarberSpecialties($barber->id_barber),
            ];

            // ====== 2. DAILY STATS ======
            $dailyStats = $this->calculateDailyStats($barber->id_barber, $today);

            // ====== 3. APPOINTMENTS TODAY ======
            $appointmentsToday = $this->getAppointmentsToday($barber->id_barber, $today);

            // ====== 4. PENDING RESERVATIONS ======
            $pendingReservations = $this->getPendingReservations($barber->id_barber);

            // ====== 5. NOTIFICATIONS ======
            $notifications = $this->getNotifications($user->id_user);

            // ====== 6. REVENUE CHART (Last 7 days) ======
            $revenueChart = $this->getRevenueChart($barber->id_barber);

            return response()->json([
                'success' => true,
                'data' => [
                    'profile' => $profileData,
                    'daily_stats' => $dailyStats,
                    'appointments_today' => $appointmentsToday,
                    'pending_reservations' => $pendingReservations,
                    'notifications' => $notifications,
                    'revenue_chart' => $revenueChart,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'barber_dashboard_error',
                'table_name' => 'barbers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement du dashboard',
                'error_code' => 'DASHBOARD_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get barber rating (average from reviews)
     */
    private function getBarberRating($barberId): float
    {
        $rating = Review::where('id_barber', $barberId)
            ->avg('rating');
        
        return round($rating ?? 0, 1);
    }

    /**
     * Get number of reviews for barber
     */
    private function getReviewCount($barberId): int
    {
        return Review::where('id_barber', $barberId)->count();
    }

    /**
     * Get followers count (users who have marked barber's salon as favorite)
     */
    private function getFollowersCount($barberId): int
    {
        // Get barber's salon
        $barber = Barber::find($barberId);
        
        if (!$barber || !$barber->id_salon) {
            return 0;
        }

        // Count users who have marked this salon as favorite
        return DB::table('user_favorites')
            ->where('salon_id', $barber->id_salon)
            ->distinct('user_id')
            ->count('user_id');
    }

    /**
     * Get total bookings for barber
     */
    private function getTotalBookings($barberId): int
    {
        return ReservationService::where('id_barber', $barberId)
            ->whereHas('reservation', function ($q) {
                $q->whereIn('status', ['completed', 'confirmed', 'pending']);
            })
            ->count();
    }

    /**
     * Get barber specialties (services they offer)
     */
    private function getBarberSpecialties($barberId): array
    {
        return Barber::find($barberId)
            ->services()
            ->pluck('name')
            ->toArray();
    }

    /**
     * Calculate daily stats for barber
     */
    private function calculateDailyStats($barberId, $today): array
    {
        // Get reservations for today via reservation_services
        $reservationServices = ReservationService::where('id_barber', $barberId)
            ->whereHas('reservation', function ($q) use ($today) {
                $q->where('reservation_date', $today)
                  ->whereNotIn('status', ['cancelled']);
            })
            ->with('reservation')
            ->get();

        $reservationsCount = $reservationServices->count();

        // Count walk-ins today
        $walkInsCount = $reservationServices->filter(function ($rs) {
            return $rs->reservation->is_walk_in;
        })->count();

        // Calculate revenue
        $revenue = $reservationServices->filter(function ($rs) {
            return $rs->reservation->status !== 'cancelled';
        })->sum(function ($rs) {
            return $rs->price_at_booking - ($rs->discounted_price ?? 0);
        });

        // Calculate completion rate
        $completedToday = $reservationServices->filter(function ($rs) {
            return $rs->status === 'completed';
        })->count();

        $completionRate = $reservationsCount > 0 ? round(($completedToday / $reservationsCount) * 100) : 0;

        // Calculate booking rate (reservations / working hours)
        $totalHours = $this->getWorkingHours($barberId, $today);
        $bookingRate = $totalHours > 0 ? round(($reservationsCount / $totalHours) * 100) : 0;

        // No-show rate (last 30 days)
        $noShowCount = ReservationService::where('id_barber', $barberId)
            ->where('status', 'no_show')
            ->whereHas('reservation', function ($q) use ($today) {
                $q->where('reservation_date', '>=', $today->copy()->subDays(30))
                  ->where('reservation_date', '<=', $today);
            })
            ->count();

        $last30Days = ReservationService::where('id_barber', $barberId)
            ->whereHas('reservation', function ($q) use ($today) {
                $q->where('reservation_date', '>=', $today->copy()->subDays(30))
                  ->where('reservation_date', '<=', $today);
            })
            ->count();

        $noShowRate = $last30Days > 0 ? round(($noShowCount / $last30Days) * 100) : 0;

        // Daily objective (can be set per barber or default to 2000)
        $dailyObjective = 2000.00;

        return [
            'date' => $today->format('Y-m-d'),
            'reservations_count' => $reservationsCount,
            'walk_ins_count' => $walkInsCount,
            'revenue' => round($revenue ?? 0, 2),
            'completion_rate' => $completionRate,
            'booking_rate' => $bookingRate,
            'no_show_rate' => $noShowRate,
            'daily_objective_amount' => $dailyObjective,
        ];
    }

    /**
     * Get working hours for today
     */
    private function getWorkingHours($barberId, $today): float
    {
        $barber = Barber::find($barberId);
        
        if (!$barber || !$barber->id_salon) {
            return 8; // Default 8 hours
        }

        $salon = $barber->salon;

        // Get day of week (0=Sunday, 1=Monday, etc.)
        $dayOfWeek = $today->dayOfWeek;
        // Convert PHP day of week (0=Sunday) to match DB format (0=Sunday)
        // This should match what the database uses
        
        $availability = SalonAvailability::where('id_salon', $salon->id_salon)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$availability || $availability->is_closed) {
            return 8; // Default 8 hours if no availability or closed
        }

        $startTime = $availability->opening_time;
        $endTime = $availability->closing_time;
        
        return $endTime->diffInHours($startTime);
    }

    /**
     * Get appointments for today
     */
    private function getAppointmentsToday($barberId, $today): array
    {
        $reservationServices = ReservationService::where('id_barber', $barberId)
            ->whereHas('reservation', function ($q) use ($today) {
                $q->where('reservation_date', $today)
                  ->whereNotIn('status', ['cancelled']);
            })
            ->with(['reservation', 'service'])
            ->orderBy('start_time')
            ->get();

        return $reservationServices->map(function ($rs) {
            $client = User::find($rs->reservation->id_client);

            return [
                'id' => $rs->reservation->id_reservation,
                'time' => optional($rs->start_time)->format('H:i') ?? 'TBD',
                'duration' => $this->formatDuration($rs->duration_at_booking),
                'client_name' => $client->name ?? 'Unknown',
                'client_avatar' => $client->avatar ?? null,
                'service_name' => $rs->service->name ?? 'Unknown',
                'status' => strtolower($rs->status),
                'is_paid' => false, // Assuming based on reservation total_price
            ];
        })->toArray();
    }

    /**
     * Format duration in minutes to readable format
     */
    private function formatDuration($minutes): string
    {
        if ($minutes < 60) {
            return "{$minutes}m";
        }
        
        $hours = intdiv($minutes, 60);
        $mins = $minutes % 60;
        
        if ($mins === 0) {
            return "{$hours}h";
        }
        
        return "{$hours}h{$mins}m";
    }

    /**
     * Get pending reservations
     */
    private function getPendingReservations($barberId): array
    {
        $reservationServices = ReservationService::where('id_barber', $barberId)
            ->where('status', 'pending')
            ->whereHas('reservation', function ($q) {
                $q->where('reservation_date', '>=', Carbon::today());
            })
            ->with(['reservation', 'service'])
            ->orderBy('start_time')
            ->limit(10)
            ->get();

        return $reservationServices->map(function ($rs) {
            $client = User::find($rs->reservation->id_client);

            return [
                'id' => $rs->reservation->id_reservation,
                'client_name' => $client->name ?? 'Unknown',
                'service_name' => $rs->service->name ?? 'Unknown',
                'requested_date' => $rs->reservation->reservation_date->format('Y-m-d'),
                'requested_time' => optional($rs->start_time)->format('H:i') ?? 'TBD',
                'created_at' => $rs->created_at->format('Y-m-d\TH:i:s\Z'),
            ];
        })->toArray();
    }

    /**
     * Get notifications
     */
    private function getNotifications($userId): array
    {
        // Get barber ID from user
        $barber = Barber::where('id_user', $userId)->first();
        
        if (!$barber) {
            return [];
        }

        $notifications = [];

        // Get reminders from upcoming appointments (tomorrow)
        $tomorrow = Carbon::tomorrow();
        $upcomingAppointment = ReservationService::where('id_barber', $barber->id_barber)
            ->whereHas('reservation', function ($q) use ($tomorrow) {
                $q->where('reservation_date', $tomorrow)
                  ->whereNotIn('status', ['cancelled']);
            })
            ->with(['reservation.client.user'])
            ->orderBy('start_time')
            ->first();

        if ($upcomingAppointment) {
            $clientName = $upcomingAppointment->reservation->client->user->name ?? 'Client';
            $time = optional($upcomingAppointment->start_time)->format('H:i') ?? 'TBD';
            
            $notifications[] = [
                'id' => 1,
                'type' => 'reminder',
                'title' => 'Prochain rendez-vous',
                'message' => "Préparation pour {$clientName} à {$time}",
                'created_at' => Carbon::now()->format('Y-m-d\TH:i:s\Z'),
                'is_read' => false,
            ];
        }

        // Get pending reservations alert
        $pendingCount = ReservationService::where('id_barber', $barber->id_barber)
            ->where('status', 'pending')
            ->whereHas('reservation', function ($q) {
                $q->where('reservation_date', '>=', Carbon::today());
            })
            ->count();

        if ($pendingCount > 0) {
            $notifications[] = [
                'id' => 2,
                'type' => 'alert',
                'title' => 'Réservations en attente',
                'message' => "{$pendingCount} réservation(s) en attente de confirmation",
                'created_at' => Carbon::now()->format('Y-m-d\TH:i:s\Z'),
                'is_read' => false,
            ];
        }

        return $notifications;
    }

    /**
     * Get revenue chart (last 7 days)
     */
    private function getRevenueChart($barberId): array
    {
        $days = [];
        $daysOfWeek = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dayIndex = $date->dayOfWeek === 0 ? 6 : $date->dayOfWeek - 1;
            
            $revenue = ReservationService::where('id_barber', $barberId)
                ->where('status', 'completed')
                ->whereHas('reservation', function ($q) use ($date) {
                    $q->where('reservation_date', $date);
                })
                ->sum(DB::raw('(price_at_booking - COALESCE(discounted_price, 0))'));

            $days[] = [
                'day' => $daysOfWeek[$dayIndex],
                'amount' => round($revenue ?? 0, 2),
            ];
        }

        return $days;
    }

    /**
     * Check if user has barber role in active_roles
     */
    private function hasBarberRole(User $user): bool
    {
        if (empty($user->active_roles)) {
            return false;
        }

        $activeRoles = is_array($user->active_roles)
            ? $user->active_roles
            : json_decode($user->active_roles, true);

        return in_array('barber', (array)$activeRoles);
    }
}
