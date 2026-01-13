<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateBarberRequest;
use App\Http\Requests\UpdateBarberRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Utils\RoleChecker;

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
}
