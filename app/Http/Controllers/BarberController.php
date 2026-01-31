<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\BarberHoliday;
use App\Models\NotificationPreference;
use App\Models\SecuritySetting;
use App\Models\UserSession;
use App\Models\Salon;
use App\Models\Service;
use App\Models\User;
use App\Models\Client;
use App\Models\ClientGallery;
use App\Models\LoyaltyPoint;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Models\Reservation;
use App\Models\ReservationService;
use App\Models\SalonAvailability;
use App\Models\SalonClosure;
use App\Models\Review;
use App\Models\FlashPromo;
use App\Models\BarberSlot;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\PortfolioTechnique;
use App\Models\PortfolioProduct;
use App\Models\PortfolioTool;
use App\Models\PortfolioTag;
use App\Models\PortfolioLike;
use App\Models\PortfolioSave;
use App\Models\PortfolioStyleCategory;
use App\Http\Requests\CreateBarberRequest;
use App\Http\Requests\UpdateBarberRequest;
use App\Http\Requests\StorePortfolioRequest;
use App\Http\Requests\UpdatePortfolioRequest;
use App\Http\Requests\ToggleLookbookRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Utils\RoleChecker;
use Carbon\Carbon;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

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
                ->with('service_category')
                ->get()
                ->map(function ($service) {
                    return [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                        'description' => $service->description,
                        'price' => $service->price,
                        'duration' => $service->duration,
                        'category' => $service->service_category ? [
                            'id_category' => $service->service_category->id_category,
                            'name' => $service->service_category->name,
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
     * Detach service from barber
     * DELETE /api/barbers/{id}/services/{service_id}
     */
    public function detachServiceFromBarber($id, $service_id, Request $request): JsonResponse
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

            // Authorization: Barber can only remove services from their own profile
            // OR admin/salon_owner can remove services from any barber in their salon
            if (RoleChecker::hasRole($user, 'barber')) {
                // Barber can only manage their own services
                $userBarber = Barber::where('id_user', $user->id_user)->first();
                if (!$userBarber || $userBarber->id_barber !== $barber->id_barber) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement gérer vos propres services',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            } elseif (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                // Admin can do anything, salon owner can only manage barbers in their salon
                if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                    $salonOwner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
                    if (!$salonOwner || !in_array($barber->id_salon, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vous pouvez seulement gérer les services des coiffeurs dans votre salon',
                            'error_code' => 'UNAUTHORIZED',
                        ], 403);
                    }
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à effectuer cette action',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if service is attached to barber
            $isAttached = $barber->services()->where('services.id_service', $service_id)->exists();
            if (!$isAttached) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce service n\'est pas associé à ce coiffeur',
                    'error_code' => 'SERVICE_NOT_ATTACHED',
                ], 404);
            }

            // Detach the service
            $barber->services()->detach($service_id);

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'detach_service',
                'description' => 'Service supprimé du coiffeur: ' . $barber->user->name . ' (Service ID: ' . $service_id . ')',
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
                'message' => 'Service supprimé avec succès',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'service_id' => $service_id,
                    'remaining_services' => $barber->services()->pluck('services.id_service')->toArray(),
                    'count' => $barber->services()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'detach_service_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du service',
                'error_code' => 'DETACH_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detach all services from barber
     * DELETE /api/barbers/{id}/services
     */
    public function detachAllServicesFromBarber($id, Request $request): JsonResponse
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

            // Authorization: Barber can only remove services from their own profile
            // OR admin/salon_owner can remove services from any barber in their salon
            if (RoleChecker::hasRole($user, 'barber')) {
                // Barber can only manage their own services
                $userBarber = Barber::where('id_user', $user->id_user)->first();
                if (!$userBarber || $userBarber->id_barber !== $barber->id_barber) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement gérer vos propres services',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            } elseif (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                // Admin can do anything, salon owner can only manage barbers in their salon
                if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                    $salonOwner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
                    if (!$salonOwner || !in_array($barber->id_salon, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vous pouvez seulement gérer les services des coiffeurs dans votre salon',
                            'error_code' => 'UNAUTHORIZED',
                        ], 403);
                    }
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à effectuer cette action',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $previousServices = $barber->services()->pluck('services.id_service')->toArray();

            // Detach all services
            $barber->services()->detach();

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'detach_all_services',
                'description' => 'Tous les services supprimés du coiffeur: ' . $barber->user->name,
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
                'message' => 'Tous les services ont été supprimés',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'removed_services' => $previousServices,
                    'removed_count' => count($previousServices),
                    'remaining_services' => [],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'detach_all_services_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression des services',
                'error_code' => 'DETACH_ALL_SERVICES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Attach services to barber (by the barber themselves)
     * POST /api/barbers/{id}/services
     */
    public function attachServicesToBarber($id, Request $request): JsonResponse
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

            // Authorization: Barber can only add services to their own profile
            // OR admin/salon_owner can add services to any barber in their salon
            if (RoleChecker::hasRole($user, 'barber')) {
                // Barber can only manage their own services
                $userBarber = Barber::where('id_user', $user->id_user)->first();
                if (!$userBarber || $userBarber->id_barber !== $barber->id_barber) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Vous pouvez seulement gérer vos propres services',
                        'error_code' => 'UNAUTHORIZED',
                    ], 403);
                }
            } elseif (RoleChecker::hasAnyRole($user, ['admin', 'salon_owner'])) {
                // Admin can do anything, salon owner can only manage barbers in their salon
                if (RoleChecker::hasRole($user, 'salon_owner') && !RoleChecker::hasRole($user, 'admin')) {
                    $salonOwner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
                    if (!$salonOwner || !in_array($barber->id_salon, $salonOwner->salons()->pluck('id_salon')->toArray())) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Vous pouvez seulement gérer les services des coiffeurs dans votre salon',
                            'error_code' => 'UNAUTHORIZED',
                        ], 403);
                    }
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à effectuer cette action',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Validate services array
            $services = $request->input('services', []);
            if (empty($services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Au moins un service est requis',
                    'error_code' => 'VALIDATION_ERROR',
                ], 422);
            }

            // Verify all services exist and belong to the same salon
            $validServices = Service::whereIn('id_service', $services)
                ->where('id_salon', $barber->id_salon)
                ->pluck('id_service')
                ->toArray();

            if (count($validServices) !== count($services)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Un ou plusieurs services n\'existent pas ou n\'appartiennent pas à ce salon',
                    'error_code' => 'INVALID_SERVICES',
                ], 422);
            }

            // Attach services (add without removing existing)
            $barber->services()->attach($services);

            ActivityLog::create([
                'log_name' => 'barber',
                'action' => 'attach_services',
                'description' => 'Services ajoutés au coiffeur: ' . $barber->user->name,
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
                'message' => 'Services ajoutés avec succès',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'services' => $barber->services()->pluck('services.id_service')->toArray(),
                    'count' => $barber->services()->count(),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'attach_services_error',
                'table_name' => 'barbers',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout des services',
                'error_code' => 'ATTACH_SERVICES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get services offered by the authenticated barber
     * GET /api/barber/services
     */
    public function getMyServices(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Debug: Log user details
            \Log::info('getMyServices', [
                'user_id' => $user->id_user,
                'primary_role' => $user->primary_role,
                'active_roles' => $user->active_roles,
                'has_barber_role' => $this->hasBarberRole($user),
            ]);

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent accéder à cette ressource',
                    'error_code' => 'FORBIDDEN',
                    'debug' => [
                        'primary_role' => $user->primary_role,
                        'has_barber_role' => $this->hasBarberRole($user),
                        'active_roles_raw' => $user->active_roles,
                    ],
                ], 403);
            }

            // Get barber profile for this user
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            // If barber profile not found, return specific error
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil coiffeur non trouvé. Assurez-vous que votre compte coiffeur est correctement configuré.',
                    'error_code' => 'BARBER_PROFILE_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'user_role' => $user->primary_role,
                    ],
                ], 404);
            }

            // Get services offered by this barber
            $services = $barber->services()
                ->where('is_active', true)
                ->with('service_category')
                ->get()
                ->map(function ($service) {
                    return [
                        'id' => $service->id_service,
                        'name' => $service->name,
                        'description' => $service->description,
                        'price' => $service->price,
                        'duration' => $service->duration,
                        'category' => $service->service_category ? [
                            'id' => $service->service_category->id_category,
                            'name' => $service->service_category->name,
                        ] : null,
                        'is_active' => $service->is_active,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'barber' => [
                        'id' => $barber->id_barber,
                        'name' => $user->name,
                        'salon' => [
                            'id' => $barber->salon->id_salon,
                            'name' => $barber->salon->name,
                        ],
                    ],
                    'services' => $services,
                    'count' => $services->count(),
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'error_code' => 'GET_MY_SERVICES_ERROR',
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
        $totalHours = $this->calculateWorkingHours($barberId, $today);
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

        // Daily objective - fetch from barber settings or default to 2000
        $barber = Barber::find($barberId);
        $dailyObjective = $barber ? $barber->daily_objective_amount : 2000.00;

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
     * Get working hours for a specific date
     */
    private function calculateWorkingHours($barberId, $today): float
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
                  ->whereNotIn('status', ['CANCELLED']);
            })
            ->with(['reservation.client.user', 'service'])
            ->orderBy('start_time')
            ->get();

        return $reservationServices->map(function ($rs) {
            // Get client user properly through the relationship
            $clientUser = $rs->reservation->client->user ?? null;
            $clientName = $clientUser ? $clientUser->name : ($rs->reservation->client->name ?? 'Unknown');
            $clientAvatar = $clientUser ? $clientUser->avatar : null;

            return [
                'id' => $rs->reservation->id_reservation,
                'time' => optional($rs->start_time)->format('H:i') ?? 'TBD',
                'duration' => $this->formatDuration($rs->duration_at_booking),
                'client_name' => $clientName,
                'client_avatar' => $clientAvatar,
                'service_name' => $rs->service->name ?? 'Unknown',
                'status' => strtolower($rs->reservation->status),
                'is_paid' => (bool)$rs->reservation->is_paid,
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

    /**
     * Get appointments for a barber filtered by date range
     * GET /api/barber/appointments?startDate=2026-01-01&endDate=2026-01-31
     */
    public function getAppointments(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent accéder à cette ressource',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();
            $startDate = $request->get('startDate');
            $endDate = $request->get('endDate');
            $pageSize = $request->get('pageSize', 50);
            $page = $request->get('page', 1);

            if (!$startDate || !$endDate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Les paramètres startDate et endDate sont requis',
                    'error_code' => 'MISSING_PARAMETERS',
                ], 422);
            }

            $query = ReservationService::where('id_barber', $barber->id_barber)
                ->with(['reservation.client.user', 'service'])
                ->whereHas('reservation', function ($q) use ($startDate, $endDate) {
                    $q->whereDate('reservation_date', '>=', $startDate)
                      ->whereDate('reservation_date', '<=', $endDate);
                });

            $appointments = $query->paginate($pageSize, ['*'], 'page', $page);

            $formattedData = $appointments->items();
            $data = [];

            foreach ($formattedData as $appointment) {
                $reservation = $appointment->reservation;
                $client = $reservation->client;
                $clientUser = $client->user ?? null;
                $service = $appointment->service;

                // Get the correct price from ReservationService price field
                $price = (float)$appointment->price ?? 0;
                
                // If price is 0, try to get from service
                if ($price == 0 && $service) {
                    $price = (float)$service->price ?? 0;
                }

                // For walk-in reservations, use client name. Otherwise use user name
                $clientName = $clientUser ? $clientUser->name : ($client->name ?? 'N/A');
                $clientPhone = $clientUser ? $clientUser->phone_number : ($client->guest_phone ?? 'N/A');
                
                $data[] = [
                    'id' => $reservation->id_reservation,
                    'appointment_date' => $reservation->reservation_date->format('Y-m-d'),
                    'appointment_time' => $reservation->reservation_date->format('H:i'),
                    'duration' => $appointment->duration ?? 45,
                    'client_name' => $clientName,
                    'client_phone' => $clientPhone,
                    'is_vip' => (bool)($client->is_vip ?? false),
                    'service_name' => $service->name ?? 'N/A',
                    'price' => $price,
                    'status' => strtolower($reservation->status),
                    'is_paid' => (bool)$reservation->is_paid,
                    'notes' => $reservation->notes ?? '',
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $data,
                    'pagination' => [
                        'page' => $appointments->currentPage(),
                        'pageSize' => $appointments->perPage(),
                        'total' => $appointments->total(),
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des rendez-vous',
                'error_code' => 'GET_APPOINTMENTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get available slots for a barber on a specific date
     * GET /api/barber/available-slots?date=2026-01-15
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $date = $request->get('date');
            if (!$date) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le paramètre date est requis',
                    'error_code' => 'MISSING_DATE',
                ], 422);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();
            $carbonDate = Carbon::parse($date);

            // Get salon info
            $salon = Salon::find($barber->id_salon);
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Get salon availability
            $dayOfWeek = $carbonDate->dayOfWeek;
            $availability = SalonAvailability::where('id_salon', $barber->id_salon)
                ->where('day_of_week', $dayOfWeek)
                ->first();

            if (!$availability || $availability->is_closed) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'data' => [],
                    ],
                ], 200);
            }

            // Check for salon closures
            $closure = SalonClosure::where('id_salon', $barber->id_salon)
                ->whereDate('closure_date', $date)
                ->first();

            if ($closure) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'data' => [],
                    ],
                ], 200);
            }

            // Generate available slots based on salon hours and existing appointments
            $slots = [];
            // Extract just the time from opening_time and closing_time (they're datetime objects)
            $openingTime = Carbon::parse($date . ' ' . $availability->opening_time->format('H:i:s'));
            $closingTime = Carbon::parse($date . ' ' . $availability->closing_time->format('H:i:s'));
            $slotDuration = 60; // Default slot duration in minutes

            // Get barber's appointments for the day
            $appointments = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($date) {
                    $q->whereDate('reservation_date', $date);
                })
                ->get();

            $current = $openingTime->copy();
            while ($current->addMinutes($slotDuration)->lte($closingTime)) {
                $slotStart = $current->copy();
                $slotEnd = $current->copy()->addMinutes($slotDuration);

                // Check if slot is available
                $isBooked = false;
                foreach ($appointments as $apt) {
                    // ReservationService.start_time and end_time are already datetime objects
                    $aptStart = Carbon::parse($apt->start_time);
                    $aptEnd = Carbon::parse($apt->end_time);

                    if (!($slotEnd->lte($aptStart) || $slotStart->gte($aptEnd))) {
                        $isBooked = true;
                        break;
                    }
                }

                if (!$isBooked) {
                    $slots[] = [
                        'startTime' => $slotStart->format('H:i'),
                        'endTime' => $slotEnd->format('H:i'),
                        'duration' => $slotDuration,
                        'isUrgent' => false,
                    ];
                }

                $current = $slotEnd;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $slots,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux disponibles',
                'error_code' => 'GET_SLOTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get calendar statistics for a barber by month
     * GET /api/barber/calendar/stats?month=1&year=2026
     */
    public function getCalendarStats(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $month = $request->get('month', Carbon::now()->month);
            $year = $request->get('year', Carbon::now()->year);

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Get start and end dates for the month
            $startDate = Carbon::create($year, $month, 1)->startOfDay();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

            // Count appointments by status
            $appointments = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('reservation_date', [$startDate, $endDate]);
                })
                ->with('reservation')
                ->get();

            $stats = [
                'totalAppointments' => count($appointments),
                'completedAppointments' => 0,
                'cancelledAppointments' => 0,
                'noShowAppointments' => 0,
                'totalRevenue' => 0,
                'occupancyRate' => 0,
            ];

            foreach ($appointments as $apt) {
                $status = strtolower($apt->reservation->status);
                if ($status === 'completed') {
                    $stats['completedAppointments']++;
                } elseif ($status === 'cancelled') {
                    $stats['cancelledAppointments']++;
                } elseif ($status === 'noshow') {
                    $stats['noShowAppointments']++;
                }

                if ($status === 'completed' || $status === 'confirmed') {
                    $stats['totalRevenue'] += (float)$apt->price ?? 0;
                }
            }

            // Calculate occupancy rate
            $daysInMonth = $endDate->diffInDays($startDate) + 1;
            $totalPossibleSlots = $daysInMonth * 8; // Assuming 8 slots per day
            if ($totalPossibleSlots > 0) {
                $stats['occupancyRate'] = round(($stats['totalAppointments'] / $totalPossibleSlots) * 100, 1);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $stats,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du calcul des statistiques',
                'error_code' => 'STATS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get unavailable dates for a barber
     * GET /api/barber/unavailable-dates
     */
    public function getUnavailableDates(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Get salon closures
            $closures = SalonClosure::where('id_salon', $barber->id_salon)
                ->orderBy('closure_date', 'asc')
                ->get();

            $data = [];
            foreach ($closures as $closure) {
                $endDate = $closure->closure_end_date ?? $closure->closure_date;
                $data[] = [
                    'date' => $closure->closure_date->format('Y-m-d'),
                    'reason' => $closure->reason ?? 'Indisponibilité',
                    'type' => $this->mapClosureType($closure->reason),
                    'endDate' => Carbon::parse($endDate)->format('Y-m-d'),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $data,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des dates indisponibles',
                'error_code' => 'GET_UNAVAILABLE_DATES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new available slot for a barber
     * POST /api/barber/slots
     */
    public function createSlot(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $validated = $request->validate([
                'startTime' => 'required|date_format:H:i',
                'endTime' => 'required|date_format:H:i',
                'date' => 'required|date_format:Y-m-d',
                'isUrgent' => 'boolean',
            ]);

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Create barber slot
            $slot = BarberSlot::create([
                'id_barber' => $barber->id_barber,
                'slot_date' => $validated['date'],
                'start_time' => $validated['startTime'],
                'end_time' => $validated['endTime'],
                'is_urgent' => $validated['isUrgent'] ?? false,
                'status' => 'available',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $slot->id_barber_slot,
                    'startTime' => $slot->start_time,
                    'endTime' => $slot->end_time,
                    'date' => $slot->slot_date->format('Y-m-d'),
                    'isUrgent' => (bool)$slot->is_urgent,
                    'createdAt' => $slot->created_at->toIso8601String(),
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du créneau',
                'error_code' => 'CREATE_SLOT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a flash promotion
     * POST /api/barber/flash-promo
     */
    public function createFlashPromo(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $validated = $request->validate([
                'discountPercentage' => 'required|numeric|min:0|max:100',
                'services' => 'required|array',
                'validUntil' => 'required|date_format:Y-m-d',
                'description' => 'nullable|string',
            ]);

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Create flash promo
            $promo = FlashPromo::create([
                'id_barber' => $barber->id_barber,
                'discount_percentage' => (int)$validated['discountPercentage'],
                'services' => $validated['services'],
                'valid_until' => $validated['validUntil'],
                'description' => $validated['description'] ?? null,
                'status' => 'active',
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $promo->id_flash_promo,
                    'discountPercentage' => $promo->discount_percentage,
                    'services' => $promo->services,
                    'validUntil' => $promo->valid_until->format('Y-m-d'),
                    'createdAt' => $promo->created_at->toIso8601String(),
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la promo',
                'error_code' => 'CREATE_PROMO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an appointment
     * PATCH /api/barber/appointments/{appointmentId}
     */
    public function updateAppointment(Request $request, $appointmentId): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            $reservation = Reservation::findOrFail($appointmentId);

            // Verify the barber is associated with this reservation
            $isBarberAssociated = ReservationService::where('id_reservation', $appointmentId)
                ->where('id_barber', $barber->id_barber)
                ->exists();

            if (!$isBarberAssociated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas accès à cette réservation',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Update allowed fields
            if ($request->has('status')) {
                $reservation->status = strtoupper($request->get('status'));
            }
            if ($request->has('is_paid')) {
                $reservation->is_paid = (bool)$request->get('is_paid');
            }
            if ($request->has('notes')) {
                $reservation->notes = $request->get('notes');
            }

            $reservation->save();

            // Prepare response with proper client and service data
            $reservationService = ReservationService::where('id_reservation', $appointmentId)
                ->with(['service'])
                ->first();
            $client = $reservation->client;
            $clientUser = $client->user ?? null;
            $service = $reservationService->service ?? null;

            // Get the correct price
            $price = (float)$reservationService->price ?? 0;
            if ($price == 0 && $service) {
                $price = (float)$service->price ?? 0;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $reservation->id_reservation,
                    'appointment_date' => $reservation->reservation_date->format('Y-m-d'),
                    'appointment_time' => $reservation->reservation_date->format('H:i'),
                    'duration' => $reservationService->duration ?? 45,
                    'client_name' => $clientUser ? $clientUser->name : ($client->name ?? 'N/A'),
                    'client_phone' => $clientUser ? $clientUser->phone_number : 'N/A',
                    'is_vip' => (bool)($client->is_vip ?? false),
                    'service_name' => $service->name ?? 'N/A',
                    'price' => $price,
                    'status' => strtolower($reservation->status),
                    'is_paid' => (bool)$reservation->is_paid,
                    'notes' => $reservation->notes ?? '',
                    'updatedAt' => $reservation->updated_at->toIso8601String(),
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du rendez-vous',
                'error_code' => 'UPDATE_APPOINTMENT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Map closure reason to closure type
     */
    private function mapClosureType($reason): string
    {
        if (stripos($reason, 'vacation') !== false || stripos($reason, 'congé') !== false) {
            return 'vacation';
        } elseif (stripos($reason, 'training') !== false || stripos($reason, 'formation') !== false) {
            return 'training';
        } else {
            return 'maintenance';
        }
    }

    /**
     * Get all clients for a barber
     * GET /api/barber/clients
     */
    public function getClients(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent accéder à cette ressource',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();
            
            $page = $request->get('page', 1);
            $pageSize = $request->get('pageSize', 20);
            $status = $request->get('status'); // 'VIP', 'Fidèle', 'Nouveau'
            $search = $request->get('search');

            // Get unique clients who have made reservations with this barber
            $query = DB::table('reservation_services as rs')
                ->join('reservations as r', 'rs.id_reservation', '=', 'r.id_reservation')
                ->join('clients as c', 'r.id_client', '=', 'c.id_clients')
                ->join('users as u', 'c.id_user', '=', 'u.id_user')
                ->select(
                    'c.id_clients',
                    'u.id_user',
                    'u.name',
                    'u.profile_picture_url',
                    'u.phone_number',
                    'u.email',
                    'c.is_vip',
                    'u.created_at as user_created_at',
                    DB::raw('COUNT(r.id_reservation) as visit_count'),
                    DB::raw('MAX(r.reservation_date) as last_appointment_date'),
                    DB::raw('COALESCE(SUM(r.total_price), 0) as total_spent')
                )
                ->where('rs.id_barber', $barber->id_barber)
                ->whereIn('r.status', ['COMPLETED', 'CONFIRMED', 'PENDING'])
                ->groupBy('c.id_clients', 'u.id_user', 'u.name', 'u.profile_picture_url', 'u.phone_number', 'u.email', 'c.is_vip', 'u.created_at');

            // Apply search filter
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('u.name', 'like', "%{$search}%")
                        ->orWhere('u.email', 'like', "%{$search}%")
                        ->orWhere('u.phone_number', 'like', "%{$search}%");
                });
            }

            // Apply status filter
            if ($status === 'VIP') {
                $query->where('c.is_vip', true);
            } elseif ($status === 'Nouveau') {
                $query->where('u.created_at', '>=', Carbon::now()->subMonth());
            } elseif ($status === 'Fidèle') {
                $query->havingRaw('COUNT(r.id_reservation) >= 5');
            }

            // Order by latest appointment
            $query->orderBy('last_appointment_date', 'desc');

            // Paginate results
            $clients = $query->paginate($pageSize, ['*'], 'page', $page);

            // Format client data
            $formattedClients = $clients->items();
            $clientsData = [];

            foreach ($formattedClients as $client) {
                // Get next appointment
                $nextAppointment = ReservationService::where('id_barber', $barber->id_barber)
                    ->whereHas('reservation', function ($q) use ($client) {
                        $q->where('id_client', $client->id_clients)
                            ->where('reservation_date', '>', Carbon::now())
                            ->orderBy('reservation_date', 'asc');
                    })
                    ->with('reservation')
                    ->first();

                // Get loyalty points from loyalty_points table
                $lastLoyalty = LoyaltyPoint::where('id_client', $client->id_clients)
                    ->where('status', 'active')
                    ->orderBy('created_at', 'desc')
                    ->first();
                $loyaltyPoints = $lastLoyalty ? $lastLoyalty->current_balance : 0;

                // Determine client status
                $clientStatus = $client->is_vip ? 'VIP' : ($client->visit_count >= 5 ? 'Fidèle' : 'Nouveau');

                // Get tags
                $tags = [];
                if ($client->is_vip) {
                    $tags[] = 'VIP';
                }
                if ($client->visit_count >= 10) {
                    $tags[] = 'Habitué';
                }

                $clientsData[] = [
                    'id' => $client->id_clients,
                    'name' => $client->name,
                    'avatar_url' => $client->profile_picture_url,
                    'phone' => $client->phone_number,
                    'email' => $client->email,
                    'status' => $clientStatus,
                    'last_appointment' => $client->last_appointment_date ? 
                        Carbon::parse($client->last_appointment_date)->toIso8601String() : null,
                    'next_appointment' => $nextAppointment ? 
                        $nextAppointment->reservation->reservation_date->toIso8601String() : null,
                    'total_spent' => round($client->total_spent ?? 0, 2),
                    'visit_count' => (int)$client->visit_count,
                    'loyalty_points' => $loyaltyPoints,
                    'tags' => $tags,
                    'notes' => '',
                    'created_at' => Carbon::parse($client->user_created_at)->toIso8601String(),
                ];
            }

            // Calculate stats
            $statsQuery = DB::table('reservation_services as rs')
                ->join('reservations as r', 'rs.id_reservation', '=', 'r.id_reservation')
                ->join('clients as c', 'r.id_client', '=', 'c.id_clients')
                ->where('rs.id_barber', $barber->id_barber)
                ->whereIn('r.status', ['COMPLETED', 'CONFIRMED', 'PENDING']);

            $totalClients = $statsQuery->distinct('c.id_clients')->count('c.id_clients');

            $vipClients = DB::table('reservation_services as rs')
                ->join('reservations as r', 'rs.id_reservation', '=', 'r.id_reservation')
                ->join('clients as c', 'r.id_client', '=', 'c.id_clients')
                ->where('rs.id_barber', $barber->id_barber)
                ->where('c.is_vip', true)
                ->whereIn('r.status', ['COMPLETED', 'CONFIRMED', 'PENDING'])
                ->distinct('c.id_clients')
                ->count('c.id_clients');

            $newClientsThisMonth = DB::table('reservation_services as rs')
                ->join('reservations as r', 'rs.id_reservation', '=', 'r.id_reservation')
                ->join('clients as c', 'r.id_client', '=', 'c.id_clients')
                ->join('users as u', 'c.id_user', '=', 'u.id_user')
                ->where('rs.id_barber', $barber->id_barber)
                ->where('u.created_at', '>=', Carbon::now()->subMonth())
                ->whereIn('r.status', ['COMPLETED', 'CONFIRMED', 'PENDING'])
                ->distinct('c.id_clients')
                ->count('c.id_clients');

            $totalRevenue = DB::table('reservation_services as rs')
                ->join('reservations as r', 'rs.id_reservation', '=', 'r.id_reservation')
                ->where('rs.id_barber', $barber->id_barber)
                ->where('r.status', 'COMPLETED')
                ->sum('r.total_price');

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => $clientsData,
                    'pagination' => [
                        'total' => $clients->total(),
                        'page' => $clients->currentPage(),
                        'pageSize' => $clients->perPage(),
                        'totalPages' => $clients->lastPage(),
                    ],
                    'stats' => [
                        'total_clients' => $totalClients,
                        'vip_clients' => $vipClients,
                        'new_clients_this_month' => $newClientsThisMonth,
                        'total_revenue' => round($totalRevenue ?? 0, 2),
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des clients',
                'error_code' => 'GET_CLIENTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get client details for a barber
     * GET /api/barber/clients/{clientId}
     */
    public function showClient($clientId): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent accéder à cette ressource',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Get client
            $client = Client::with('user')->find($clientId);
            
            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé',
                    'error_code' => 'CLIENT_NOT_FOUND',
                ], 404);
            }

            // Verify barber has appointments with this client
            $hasAppointments = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId);
                })
                ->exists();

            if (!$hasAppointments) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas d\'historique avec ce client',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $clientUser = $client->user;

            // 1. Basic info
            $joinDate = $clientUser->created_at->format('Y-m-d');
            // Get loyalty points from loyalty_points table
            $lastLoyalty = LoyaltyPoint::where('id_client', $clientId)
                ->where('status', 'active')
                ->orderBy('created_at', 'desc')
                ->first();
            $loyaltyPoints = $lastLoyalty ? $lastLoyalty->current_balance : 0;
            $clientStatus = $client->is_vip ? 'VIP' : ($client->number_of_visits >= 5 ? 'Fidèle' : 'Nouveau');

            // 2. Get last and next appointments
            $lastAppointment = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId)
                        ->where('reservation_date', '<=', Carbon::now())
                        ->orderBy('reservation_date', 'desc');
                })
                ->with('reservation')
                ->first();

            $nextAppointment = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId)
                        ->where('reservation_date', '>', Carbon::now())
                        ->orderBy('reservation_date', 'asc');
                })
                ->with('reservation')
                ->first();

            // 3. Get preferred services (most booked)
            $preferredServices = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId);
                })
                ->with('service')
                ->select('id_service', DB::raw('COUNT(*) as booking_count'))
                ->groupBy('id_service')
                ->orderBy('booking_count', 'desc')
                ->limit(5)
                ->get();

            $preferredServicesData = $preferredServices->map(function ($rs) {
                return [
                    'id' => $rs->service->id_service,
                    'name' => $rs->service->name,
                    'duration' => $rs->service->duration ?? 0,
                    'price' => round($rs->service->price ?? 0, 2),
                ];
            })->toArray();

            // 4. Get appointment history (last 20)
            $appointmentsHistory = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId)
                        ->orderBy('reservation_date', 'desc');
                })
                ->with(['reservation', 'service'])
                ->orderBy('start_time', 'desc')
                ->limit(20)
                ->get();

            $historyData = $appointmentsHistory->map(function ($rs) {
                return [
                    'id' => $rs->id_reservation,
                    'date' => $rs->reservation->reservation_date->format('Y-m-d'),
                    'time' => optional($rs->start_time)->format('H:i') ?? 'TBD',
                    'service' => $rs->service->name ?? 'Unknown',
                    'price' => round($rs->price ?? 0, 2),
                    'duration' => $rs->duration_at_booking ?? 0,
                    'status' => ucfirst(strtolower($rs->status)) ?? 'Unknown',
                    'notes' => $rs->reservation->status_notes ?? '',
                ];
            })->toArray();

            // 5. Get gallery
            $galleryPhotos = ClientGallery::where('id_client', $clientId)
                ->where('id_barber', $barber->id_barber)
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $galleryData = $galleryPhotos->map(function ($photo) {
                return [
                    'id' => $photo->id_gallery,
                    'url' => $photo->image_url,
                    'date' => $photo->created_at->format('Y-m-d'),
                    'appointmentId' => $photo->id_reservation,
                ];
            })->toArray();

            // 6. Calculate statistics
            $allAppointments = ReservationService::where('id_barber', $barber->id_barber)
                ->whereHas('reservation', function ($q) use ($clientId) {
                    $q->where('id_client', $clientId);
                })
                ->with('reservation')
                ->get();

            $totalAppointments = $allAppointments->count();
            $cancelledAppointments = $allAppointments->filter(function ($apt) {
                return $apt->reservation->status === 'CANCELLED';
            })->count();
            $noShowCount = $allAppointments->filter(function ($apt) {
                return $apt->status === 'no_show';
            })->count();

            // Average rating from reviews
            $reviews = Review::where('id_client', $clientId)
                ->where('id_barber', $barber->id_barber)
                ->get();
            $averageRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;

            // Appointment frequency
            if ($totalAppointments > 1) {
                $firstAppointment = $allAppointments->last();
                $lastAppointmentData = $allAppointments->first();
                $daysDiff = $firstAppointment->reservation->reservation_date->diffInDays(
                    $lastAppointmentData->reservation->reservation_date
                );
                $frequency = $daysDiff > 0 ? round(($totalAppointments - 1) / ($daysDiff / 30)) : $totalAppointments;
                
                if ($frequency >= 4) {
                    $appointmentFrequency = 'Hebdomadaire';
                } elseif ($frequency >= 2) {
                    $appointmentFrequency = 'Bihebdomadaire';
                } elseif ($frequency >= 1) {
                    $appointmentFrequency = 'Mensuel';
                } else {
                    $appointmentFrequency = 'Occasionnel';
                }
            } else {
                $appointmentFrequency = 'Premier RDV';
            }

            // Average spending
            $averageSpending = $totalAppointments > 0 ? 
                round(($client->total_spent ?? 0) / $totalAppointments, 2) : 0;

            // Tags
            $tags = [];
            if ($client->is_vip) {
                $tags[] = 'VIP';
            }
            if ($totalAppointments >= 10) {
                $tags[] = 'Habitué';
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'data' => [
                        'id' => $client->id_clients,
                        'name' => $clientUser->name,
                        'avatar' => $clientUser->profile_picture_url,
                        'phone' => $clientUser->phone_number,
                        'email' => $clientUser->email,
                        'status' => $clientStatus,
                        'joinDate' => $joinDate,
                        'lastAppointment' => $lastAppointment ? 
                            $lastAppointment->reservation->reservation_date->toIso8601String() : null,
                        'nextAppointment' => $nextAppointment ? 
                            $nextAppointment->reservation->reservation_date->toIso8601String() : null,
                        'totalSpent' => round($client->total_spent ?? 0, 2),
                        'visitCount' => (int)$client->number_of_visits,
                        'averageSpending' => $averageSpending,
                        'tags' => $tags,
                        'notes' => '', // You may want to add a notes field to Client model
                        'loyaltyPoints' => $loyaltyPoints,
                        'preferredServices' => $preferredServicesData,
                        'history' => $historyData,
                        'gallery' => $galleryData,
                        'statistics' => [
                            'totalAppointments' => $totalAppointments,
                            'cancelledAppointments' => $cancelledAppointments,
                            'averageRating' => $averageRating,
                            'noShowCount' => $noShowCount,
                            'appointmentFrequency' => $appointmentFrequency,
                        ],
                        'createdAt' => $clientUser->created_at->toIso8601String(),
                        'updatedAt' => $clientUser->updated_at->toIso8601String(),
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails du client',
                'error_code' => 'SHOW_CLIENT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a bulk promo for specific clients
     * POST /api/barber/clients/bulk/promo
     */
    public function createBulkClientPromo(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is a barber
            if ($user->primary_role !== 'barber' && !$this->hasBarberRole($user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les coiffeurs peuvent créer des promos',
                    'error_code' => 'FORBIDDEN',
                ], 403);
            }

            $barber = Barber::where('id_user', $user->id_user)->firstOrFail();

            // Validate request
            $validated = $request->validate([
                'clientIds' => 'required|array|min:1',
                'clientIds.*' => 'required|integer|exists:clients,id_clients',
                'discount' => 'required|numeric|min:1|max:100',
                'services' => 'required|array|min:1',
                'services.*' => 'required|integer|exists:services,id_service',
                'validUntil' => 'required|string',
                'description' => 'nullable|string|max:500',
            ]);

            // Validate services belong to the barber's salon and are offered by this barber
            $serviceIds = $validated['services'];
            $barberServices = $barber->services()->pluck('services.id_service')->toArray();
            
            $validServices = Service::where('id_salon', $barber->id_salon)
                ->whereIn('id_service', $serviceIds)
                ->where('is_active', true)
                ->get();

            if ($validServices->count() !== count($serviceIds)) {
                $invalidIds = array_diff($serviceIds, $validServices->pluck('id_service')->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Certains services n\'appartiennent pas à votre salon',
                    'error_code' => 'INVALID_SERVICES',
                    'invalid_service_ids' => array_values($invalidIds),
                ], 422);
            }

            // Check if barber offers these services
            $servicesNotOffered = array_diff($serviceIds, $barberServices);
            if (!empty($servicesNotOffered)) {
                $notOfferedNames = Service::whereIn('id_service', $servicesNotOffered)->pluck('name')->toArray();
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne proposez pas ces services: ' . implode(', ', $notOfferedNames),
                    'error_code' => 'SERVICES_NOT_OFFERED',
                    'services_not_offered' => $notOfferedNames,
                ], 422);
            }

            // Parse date (DD/MM/YYYY format)
            $validUntilDate = Carbon::createFromFormat('d/m/Y', $validated['validUntil']);

            if ($validUntilDate->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'La date d\'expiration doit être dans le futur',
                    'error_code' => 'INVALID_DATE',
                ], 422);
            }

            // Verify all clients have appointments with this barber
            $clientIds = $validated['clientIds'];
            foreach ($clientIds as $clientId) {
                $hasAppointments = ReservationService::where('id_barber', $barber->id_barber)
                    ->whereHas('reservation', function ($q) use ($clientId) {
                        $q->where('id_client', $clientId);
                    })
                    ->exists();

                if (!$hasAppointments) {
                    $client = Client::find($clientId);
                    $clientName = $client && $client->user ? $client->user->name : "ID: $clientId";
                    return response()->json([
                        'success' => false,
                        'message' => "Vous n'avez pas d'historique avec le client: $clientName",
                        'error_code' => 'UNAUTHORIZED_CLIENT',
                    ], 403);
                }
            }

            // Format services data for storage (IDs and names)
            $servicesData = $validServices->map(function ($service) {
                return [
                    'id' => $service->id_service,
                    'name' => $service->name,
                    'price' => $service->price,
                    'duration' => $service->duration,
                ];
            })->toArray();

            // Create the bulk promo
            $promo = FlashPromo::create([
                'id_barber' => $barber->id_barber,
                'discount_percentage' => (int) $validated['discount'],
                'services' => $servicesData,
                'client_ids' => $clientIds,
                'is_bulk_promo' => true,
                'valid_until' => $validUntilDate,
                'description' => $validated['description'] ?? null,
                'status' => 'active',
            ]);

            // Get client names for response
            $clients = Client::with('user')
                ->whereIn('id_clients', $clientIds)
                ->get()
                ->map(function ($client) {
                    return [
                        'id' => $client->id_clients,
                        'name' => $client->user->name ?? 'Unknown',
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Promo créée avec succès pour ' . count($clientIds) . ' client(s)',
                'data' => [
                    'promo' => [
                        'id' => $promo->id_flash_promo,
                        'discount' => $promo->discount_percentage,
                        'services' => $promo->services,
                        'validUntil' => $promo->valid_until->format('Y-m-d'),
                        'description' => $promo->description,
                        'status' => $promo->status,
                        'clients' => $clients,
                        'createdAt' => $promo->created_at->toIso8601String(),
                    ],
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la promo',
                'error_code' => 'CREATE_BULK_PROMO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get barber's portfolio with optional filters
     * GET /api/barbers/{barberId}/portfolio
     *
     * @param int $barberId
     * @param Request $request
     * @return JsonResponse
     */
    public function getPortfolio(int $barberId, Request $request): JsonResponse
    {
        try {
            // Verify barber exists
            $barber = Barber::find($barberId);
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Get pagination and filter parameters
            $page = $request->get('page', 1);
            $limit = $request->get('limit', 20);
            $category = $request->get('category');
            $filterPublic = $request->get('filterPublic');
            $sortBy = $request->get('sortBy', 'published');
            $search = $request->get('search');

            // Build query
            $query = Portfolio::where('id_barber', $barberId);

            // Filter by category
            if ($category) {
                $query->where('category', $category);
            }

            // Filter by public/private
            if ($filterPublic === 'public') {
                $query->where('is_public', true);
            } elseif ($filterPublic === 'private') {
                $query->where('is_public', false);
            }

            // Search by title or description
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%");
                });
            }

            // Apply sorting
            switch ($sortBy) {
                case 'popular':
                    $query->orderBy('views_count', 'desc');
                    break;
                case 'recent':
                    $query->orderBy('published_at', 'desc');
                    break;
                case 'liked':
                    $query->orderBy('likes_count', 'desc');
                    break;
                case 'rated':
                    $query->orderBy('average_rating', 'desc');
                    break;
                case 'published':
                default:
                    $query->orderBy('published_at', 'desc');
                    break;
            }

            // Get paginated results
            $portfolios = $query->paginate($limit, ['*'], 'page', $page);

            // Transform data
            $data = $portfolios->map(function ($portfolio) {
                return $this->transformPortfolioData($portfolio);
            });

            return response()->json([
                'success' => true,
                'message' => 'Portfolio récupéré avec succès',
                'data' => $data,
                'pagination' => [
                    'current_page' => $portfolios->currentPage(),
                    'total_pages' => $portfolios->lastPage(),
                    'per_page' => $portfolios->perPage(),
                    'total' => $portfolios->total(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_portfolio_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du portfolio',
                'error_code' => 'GET_PORTFOLIO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Transform portfolio data to the desired format
     *
     * @param Portfolio $portfolio
     * @return array
     */
    private function transformPortfolioData(Portfolio $portfolio): array
    {
        // Get related data
        $portfolio->load('images', 'techniques', 'products', 'tools', 'tags', 'service', 'client');

        return [
            'id' => 'port-' . $portfolio->id,
            'barber_id' => $portfolio->id_barber,
            'title' => $portfolio->title,
            'description' => $portfolio->description,
            'short_description' => $portfolio->short_description,
            'main_image' => $portfolio->main_image,
            'images' => $portfolio->images->sortBy('sort_order')->pluck('image_url')->values()->toArray(),
            'category' => $portfolio->category,
            'style' => $portfolio->style,
            'hair_type' => $portfolio->hair_type,
            'techniques' => $portfolio->techniques->pluck('technique_name')->toArray(),
            'products' => $portfolio->products->pluck('product_name')->toArray(),
            'tools' => $portfolio->tools->pluck('tool_name')->toArray(),
            'service_id' => $portfolio->service_id,
            'service_name' => $portfolio->service?->name ?? null,
            'client_id' => $portfolio->client_id,
            'client_name' => $portfolio->client?->user?->name ?? null,
            'client_image' => $portfolio->client?->profile_picture ?? null,
            'duration_minutes' => $portfolio->duration_minutes,
            'is_public' => $portfolio->is_public,
            'in_lookbook' => $portfolio->in_lookbook,
            'views_count' => $portfolio->views_count,
            'likes_count' => $portfolio->likes_count,
            'saves_count' => $portfolio->saves_count,
            'shares_count' => $portfolio->shares_count,
            'average_rating' => $portfolio->average_rating,
            'tags' => $portfolio->tags->pluck('tag_name')->toArray(),
            'created_at' => $portfolio->created_at->toIso8601String(),
            'updated_at' => $portfolio->updated_at->toIso8601String(),
            'published_at' => $portfolio->published_at?->toIso8601String(),
        ];
    }

    /**
     * Get barber's portfolio statistics
     * GET /api/barbers/{barberId}/portfolio/stats
     *
     * @param int $barberId
     * @return JsonResponse
     */
    public function getPortfolioStats(int $barberId): JsonResponse
    {
        try {
            // Verify barber exists
            $barber = Barber::find($barberId);
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Coiffeur non trouvé',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Get all portfolios for this barber
            $portfolios = Portfolio::where('id_barber', $barberId)->get();

            if ($portfolios->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'total_items' => 0,
                        'public_items' => 0,
                        'in_lookbook' => 0,
                        'total_views' => 0,
                        'total_likes' => 0,
                        'average_rating' => 0,
                        'total_saves' => 0,
                        'total_shares' => 0,
                        'items_by_category' => [],
                        'engagement_rate' => 0,
                        'last_updated' => now()->toIso8601String(),
                    ],
                ]);
            }

            // Calculate statistics
            $totalItems = $portfolios->count();
            $publicItems = $portfolios->where('is_public', true)->count();
            $inLookbook = $portfolios->where('in_lookbook', true)->count();
            $totalViews = $portfolios->sum('views_count');
            $totalLikes = $portfolios->sum('likes_count');
            $totalSaves = $portfolios->sum('saves_count');
            $totalShares = $portfolios->sum('shares_count');
            
            // Calculate average rating
            $ratingsSum = $portfolios->sum('average_rating');
            $averageRating = $totalItems > 0 ? round($ratingsSum / $totalItems, 2) : 0;

            // Group by category
            $itemsByCategory = $portfolios
                ->groupBy('category')
                ->map(function ($items) {
                    return $items->count();
                })
                ->toArray();

            // Calculate engagement rate (total interactions / total items / 100)
            $totalInteractions = $totalLikes + $totalSaves + $totalShares;
            $engagementRate = $totalItems > 0 ? round(($totalInteractions / $totalItems / 100) * 100, 2) : 0;

            // Get last updated date
            $lastUpdated = $portfolios->max('updated_at');

            return response()->json([
                'success' => true,
                'data' => [
                    'total_items' => $totalItems,
                    'public_items' => $publicItems,
                    'in_lookbook' => $inLookbook,
                    'total_views' => $totalViews,
                    'total_likes' => $totalLikes,
                    'average_rating' => $averageRating,
                    'total_saves' => $totalSaves,
                    'total_shares' => $totalShares,
                    'items_by_category' => $itemsByCategory,
                    'engagement_rate' => $engagementRate,
                    'last_updated' => $lastUpdated->toIso8601String(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'get_portfolio_stats_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques du portfolio',
                'error_code' => 'GET_PORTFOLIO_STATS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new portfolio item
     * POST /api/barbers/{barberId}/portfolio
     *
     * @param int $barberId
     * @param StorePortfolioRequest $request
     * @return JsonResponse
     */
    public function storePortfolio(int $barberId, StorePortfolioRequest $request): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Check if user has barber role
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas un coiffeur enregistré',
                    'error' => 'BARBER_NOT_FOUND',
                ], 403);
            }

            // Verify authorization: barberId must match authenticated barber's id
            if ($barber->id_barber != $barberId) {
                \Log::warning('Portfolio creation denied', [
                    'user_id' => $user->id_user,
                    'barber_id_from_db' => $barber->id_barber,
                    'barber_id_from_route' => $barberId,
                    'request_path' => request()->getPathInfo(),
                    'request_url' => request()->url(),
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez créer que dans votre propre portfolio',
                    'error' => 'FORBIDDEN_ACCESS',
                    'debug' => [
                        'your_barber_id' => $barber->id_barber,
                        'requested_barber_id' => $barberId,
                    ]
                ], 403);
            }

            // Create portfolio
            $validated = $request->validated();
            
            // Get main image (first with is_main=true or first image)
            $mainImage = null;
            // Get main image (first with is_main=true or first image)
            $mainImage = null;
            if (!empty($validated['images'])) {
                foreach ($validated['images'] as $imageData) {
                    if ($imageData['is_main'] ?? false) {
                        $mainImage = $imageData['url'];
                        break;
                    }
                }
                if (!$mainImage) {
                    $mainImage = $validated['images'][0]['url'];
                }
            }

            // Upload base64 images to Cloudinary (REQUIRED)
            if ($mainImage && strpos($mainImage, 'data:') === 0) {
                \Log::info('📸 [Portfolio] Uploading main image to Cloudinary');
                $uploadedUrl = $this->uploadImageToCloudinary($mainImage);
                $mainImage = $uploadedUrl;
                \Log::info('✓ [Portfolio] Main image uploaded to Cloudinary', ['url' => $mainImage]);
            }

            // Create portfolio with main_image
            $portfolio = Portfolio::create([
                'id_barber' => $barberId,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'short_description' => $validated['title'],
                'category' => $validated['category'],
                'style' => $validated['style'] ?? null,
                'hair_type' => $validated['hair_type'] ?? null,
                'service_id' => $validated['service_id'] ?? null,
                'client_id' => $validated['client_id'] ?? null,
                'duration_minutes' => $validated['duration_minutes'] ?? null,
                'is_public' => $validated['is_public'] ?? true,
                'in_lookbook' => $validated['submit_to_lookbook'] ?? false,
                'published_at' => now(),
                'main_image' => $mainImage ?? '',
            ]);

            \Log::info('✓ [Portfolio] Portfolio record created', ['portfolio_id' => $portfolio->id]);

            // Create portfolio images
            foreach ($validated['images'] as $imageData) {
                $imageUrl = $imageData['url'];
                
                // Upload base64 images to Cloudinary (REQUIRED)
                if (strpos($imageUrl, 'data:') === 0) {
                    \Log::info('📸 [Portfolio] Uploading portfolio image to Cloudinary', ['order' => $imageData['order'] ?? 0]);
                    $imageUrl = $this->uploadImageToCloudinary($imageUrl);
                    \Log::info('✓ [Portfolio] Portfolio image uploaded to Cloudinary', ['url' => $imageUrl]);
                }
                
                PortfolioImage::create([
                    'portfolio_id' => $portfolio->id,
                    'image_url' => $imageUrl,
                    'sort_order' => $imageData['order'] ?? 0,
                ]);
                
                \Log::info('✓ [Portfolio] Portfolio image record saved to DB', [
                    'portfolio_id' => $portfolio->id,
                    'image_url_length' => strlen($imageUrl),
                ]);
            }

            // Create techniques
            if (!empty($validated['techniques'])) {
                foreach ($validated['techniques'] as $technique) {
                    PortfolioTechnique::create([
                        'portfolio_id' => $portfolio->id,
                        'technique_name' => $technique,
                    ]);
                }
            }

            // Create products
            if (!empty($validated['products'])) {
                foreach ($validated['products'] as $product) {
                    PortfolioProduct::create([
                        'portfolio_id' => $portfolio->id,
                        'product_name' => $product,
                    ]);
                }
            }

            // Create tools
            if (!empty($validated['tools'])) {
                foreach ($validated['tools'] as $tool) {
                    PortfolioTool::create([
                        'portfolio_id' => $portfolio->id,
                        'tool_name' => $tool,
                    ]);
                }
            }

            // Create tags
            if (!empty($validated['tags'])) {
                foreach ($validated['tags'] as $tag) {
                    PortfolioTag::create([
                        'portfolio_id' => $portfolio->id,
                        'tag_name' => $tag,
                    ]);
                }
            }

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_created',
                'table_name' => 'portfolios',
                'record_id' => $portfolio->id,
                'description' => 'Portfolio item created: ' . $portfolio->title,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Portfolio item created successfully',
                'data' => [
                    'id' => 'port-' . $portfolio->id,
                    'barber_id' => $portfolio->id_barber,
                    'title' => $portfolio->title,
                    'created_at' => $portfolio->created_at->toIso8601String(),
                ],
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_creation_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du portfolio',
                'error_code' => 'STORE_PORTFOLIO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a portfolio item
     * PUT /api/barbers/{barberId}/portfolio/{portfolioId}
     *
     * @param int $barberId
     * @param int $portfolioId
     * @param UpdatePortfolioRequest $request
     * @return JsonResponse
     */
    public function updatePortfolio(int $barberId, int $portfolioId, UpdatePortfolioRequest $request): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Check if user has barber role
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas un coiffeur enregistré',
                    'error' => 'BARBER_NOT_FOUND',
                ], 403);
            }

            // Verify authorization: barberId must match authenticated barber's id
            if ($barber->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez modifier que votre propre portfolio',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Élément de portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Verify portfolio belongs to this barber
            if ($portfolio->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce portfolio n\'appartient pas à ce coiffeur',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Get validated data
            $validated = $request->validated();

            // Update main portfolio fields
            if (isset($validated['title'])) {
                $portfolio->title = $validated['title'];
            }
            if (isset($validated['description'])) {
                $portfolio->description = $validated['description'];
            }
            if (isset($validated['short_description'])) {
                $portfolio->short_description = $validated['short_description'];
            }
            if (isset($validated['category'])) {
                $portfolio->category = $validated['category'];
            }
            if (isset($validated['style'])) {
                $portfolio->style = $validated['style'];
            }
            if (isset($validated['hair_type'])) {
                $portfolio->hair_type = $validated['hair_type'];
            }
            if (isset($validated['service_id'])) {
                $portfolio->service_id = $validated['service_id'];
            }
            if (isset($validated['client_id'])) {
                $portfolio->client_id = $validated['client_id'];
            }
            if (isset($validated['duration_minutes'])) {
                $portfolio->duration_minutes = $validated['duration_minutes'];
            }
            if (isset($validated['is_public'])) {
                $portfolio->is_public = $validated['is_public'];
            }
            if (isset($validated['in_lookbook'])) {
                $portfolio->in_lookbook = $validated['in_lookbook'];
            }

            $portfolio->save();

            // Update images if provided
            if (!empty($validated['images'])) {
                // Delete existing images
                PortfolioImage::where('portfolio_id', $portfolio->id)->delete();
                
                // Create new images
                foreach ($validated['images'] as $imageData) {
                    PortfolioImage::create([
                        'portfolio_id' => $portfolio->id,
                        'image_url' => $imageData['url'],
                        'sort_order' => $imageData['order'] ?? 0,
                    ]);
                }

                // Update main_image
                $mainImage = null;
                foreach ($validated['images'] as $imageData) {
                    if ($imageData['is_main'] ?? false) {
                        $mainImage = $imageData['url'];
                        break;
                    }
                }
                if (!$mainImage && !empty($validated['images'])) {
                    $mainImage = $validated['images'][0]['url'];
                }

                if ($mainImage) {
                    $portfolio->main_image = $mainImage;
                    $portfolio->save();
                }
            }

            // Update techniques if provided
            if (isset($validated['techniques'])) {
                PortfolioTechnique::where('portfolio_id', $portfolio->id)->delete();
                foreach ($validated['techniques'] as $technique) {
                    PortfolioTechnique::create([
                        'portfolio_id' => $portfolio->id,
                        'technique_name' => $technique,
                    ]);
                }
            }

            // Update products if provided
            if (isset($validated['products'])) {
                PortfolioProduct::where('portfolio_id', $portfolio->id)->delete();
                foreach ($validated['products'] as $product) {
                    PortfolioProduct::create([
                        'portfolio_id' => $portfolio->id,
                        'product_name' => $product,
                    ]);
                }
            }

            // Update tools if provided
            if (isset($validated['tools'])) {
                PortfolioTool::where('portfolio_id', $portfolio->id)->delete();
                foreach ($validated['tools'] as $tool) {
                    PortfolioTool::create([
                        'portfolio_id' => $portfolio->id,
                        'tool_name' => $tool,
                    ]);
                }
            }

            // Update tags if provided
            if (isset($validated['tags'])) {
                PortfolioTag::where('portfolio_id', $portfolio->id)->delete();
                foreach ($validated['tags'] as $tag) {
                    PortfolioTag::create([
                        'portfolio_id' => $portfolio->id,
                        'tag_name' => $tag,
                    ]);
                }
            }

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_updated',
                'table_name' => 'portfolios',
                'record_id' => $portfolio->id,
                'description' => 'Portfolio item updated: ' . $portfolio->title,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Portfolio item updated successfully',
                'data' => [
                    'id' => 'port-' . $portfolio->id,
                    'title' => $portfolio->title,
                    'updated_at' => $portfolio->updated_at->toIso8601String(),
                ],
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_update_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du portfolio',
                'error_code' => 'UPDATE_PORTFOLIO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a portfolio item (soft delete)
     * DELETE /api/barbers/{barberId}/portfolio/{portfolioId}
     *
     * @param int $barberId
     * @param int $portfolioId
     * @return JsonResponse
     */
    public function deletePortfolio(int $barberId, int $portfolioId): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Check if user has barber role
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas un coiffeur enregistré',
                    'error' => 'BARBER_NOT_FOUND',
                ], 403);
            }

            // Verify authorization: barberId must match authenticated barber's id
            if ($barber->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez supprimer que votre propre portfolio',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Élément de portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Verify portfolio belongs to this barber
            if ($portfolio->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce portfolio n\'appartient pas à ce coiffeur',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Store portfolio title before deletion for logging
            $portfolioTitle = $portfolio->title;

            // Soft delete the portfolio
            $portfolio->delete();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_deleted',
                'table_name' => 'portfolios',
                'record_id' => $portfolio->id,
                'description' => 'Portfolio item soft deleted: ' . $portfolioTitle,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Portfolio item deleted successfully',
                'data' => null,
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_delete_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du portfolio',
                'error_code' => 'DELETE_PORTFOLIO_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Toggle portfolio lookbook status
     * POST /api/barbers/{barberId}/portfolio/{portfolioId}/lookbook
     *
     * @param int $barberId
     * @param int $portfolioId
     * @param ToggleLookbookRequest $request
     * @return JsonResponse
     */
    public function toggleLookbook(int $barberId, int $portfolioId, ToggleLookbookRequest $request): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Check if user has barber role
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas un coiffeur enregistré',
                    'error' => 'BARBER_NOT_FOUND',
                ], 403);
            }

            // Verify authorization: barberId must match authenticated barber's id
            if ($barber->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez modifier que votre propre portfolio',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Élément de portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Verify portfolio belongs to this barber
            if ($portfolio->id_barber != $barberId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce portfolio n\'appartient pas à ce coiffeur',
                    'error' => 'FORBIDDEN_ACCESS',
                ], 403);
            }

            // Get validated data
            $validated = $request->validated();

            // Update lookbook status
            $portfolio->in_lookbook = $validated['in_lookbook'];
            $portfolio->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_lookbook_toggled',
                'table_name' => 'portfolios',
                'record_id' => $portfolio->id,
                'description' => 'Portfolio lookbook status toggled to: ' . ($portfolio->in_lookbook ? 'true' : 'false'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lookbook status updated',
                'data' => [
                    'id' => 'port-' . $portfolio->id,
                    'in_lookbook' => $portfolio->in_lookbook,
                ],
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_lookbook_toggle_error',
                'table_name' => 'portfolios',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut lookbook',
                'error_code' => 'TOGGLE_LOOKBOOK_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add a like to a portfolio
     * POST /api/portfolio/{portfolioId}/like
     *
     * @param int $portfolioId
     * @return JsonResponse
     */
    public function addLike(int $portfolioId): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check if user already liked this portfolio
            $existingLike = PortfolioLike::where('portfolio_id', $portfolioId)
                ->where('id_user', $user->id_user)
                ->first();

            if ($existingLike) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà aimé ce portfolio',
                    'error' => 'ALREADY_LIKED',
                ], 409);
            }

            // Create like
            PortfolioLike::create([
                'portfolio_id' => $portfolioId,
                'id_user' => $user->id_user,
            ]);

            // Update likes count
            $portfolio->likes_count = $portfolio->likes_count + 1;
            $portfolio->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_liked',
                'table_name' => 'portfolio_likes',
                'record_id' => $portfolioId,
                'description' => 'Portfolio liked',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Like added',
                'data' => [
                    'likes_count' => $portfolio->likes_count,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_like_error',
                'table_name' => 'portfolio_likes',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du like',
                'error_code' => 'ADD_LIKE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove a like from a portfolio
     * DELETE /api/portfolio/{portfolioId}/like
     *
     * @param int $portfolioId
     * @return JsonResponse
     */
    public function removeLike(int $portfolioId): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check if user liked this portfolio
            $like = PortfolioLike::where('portfolio_id', $portfolioId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$like) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas aimé ce portfolio',
                    'error' => 'LIKE_NOT_FOUND',
                ], 404);
            }

            // Delete like
            $like->delete();

            // Update likes count
            $portfolio->likes_count = max(0, $portfolio->likes_count - 1);
            $portfolio->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_unliked',
                'table_name' => 'portfolio_likes',
                'record_id' => $portfolioId,
                'description' => 'Portfolio unliked',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Like removed',
                'data' => [
                    'likes_count' => $portfolio->likes_count,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_unlike_error',
                'table_name' => 'portfolio_likes',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait du like',
                'error_code' => 'REMOVE_LIKE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add a save to a portfolio
     * POST /api/portfolio/{portfolioId}/save
     *
     * @param int $portfolioId
     * @return JsonResponse
     */
    public function addSave(int $portfolioId): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check if user already saved this portfolio
            $existingSave = PortfolioSave::where('portfolio_id', $portfolioId)
                ->where('id_user', $user->id_user)
                ->first();

            if ($existingSave) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà enregistré ce portfolio',
                    'error' => 'ALREADY_SAVED',
                ], 409);
            }

            // Create save
            PortfolioSave::create([
                'portfolio_id' => $portfolioId,
                'id_user' => $user->id_user,
            ]);

            // Update saves count
            $portfolio->saves_count = $portfolio->saves_count + 1;
            $portfolio->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_saved',
                'table_name' => 'portfolio_saves',
                'record_id' => $portfolioId,
                'description' => 'Portfolio saved',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Save added',
                'data' => [
                    'saves_count' => $portfolio->saves_count,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_save_error',
                'table_name' => 'portfolio_saves',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de la sauvegarde',
                'error_code' => 'ADD_SAVE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove a save from a portfolio
     * DELETE /api/portfolio/{portfolioId}/save
     *
     * @param int $portfolioId
     * @return JsonResponse
     */
    public function removeSave(int $portfolioId): JsonResponse
    {
        try {
            // Get authenticated user
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant ou invalide',
                    'error' => 'UNAUTHORIZED',
                ], 401);
            }

            // Get portfolio
            $portfolio = Portfolio::find($portfolioId);
            if (!$portfolio) {
                return response()->json([
                    'success' => false,
                    'message' => 'Portfolio non trouvé',
                    'error' => 'PORTFOLIO_NOT_FOUND',
                ], 404);
            }

            // Check if user saved this portfolio
            $save = PortfolioSave::where('portfolio_id', $portfolioId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$save) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas enregistré ce portfolio',
                    'error' => 'SAVE_NOT_FOUND',
                ], 404);
            }

            // Delete save
            $save->delete();

            // Update saves count
            $portfolio->saves_count = max(0, $portfolio->saves_count - 1);
            $portfolio->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'portfolio_unsaved',
                'table_name' => 'portfolio_saves',
                'record_id' => $portfolioId,
                'description' => 'Portfolio unsaved',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Save removed',
                'data' => [
                    'saves_count' => $portfolio->saves_count,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'portfolio_unsave_error',
                'table_name' => 'portfolio_saves',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du retrait de la sauvegarde',
                'error_code' => 'REMOVE_SAVE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all portfolio style categories
     * GET /api/portfolio/style-categories
     */
    public function getStyleCategories(): JsonResponse
    {
        try {
            $categories = PortfolioStyleCategory::all();

            return response()->json([
                'success' => true,
                'data' => $categories->toArray(),
            ], 200);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()?->id_user ?? null,
                'action_type' => 'get_style_categories_error',
                'table_name' => 'portfolio_style_categories',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des catégories',
                'error_code' => 'GET_STYLE_CATEGORIES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload a base64 image to Cloudinary (REQUIRED)
     * 
     * @param string $base64ImageData The base64 image data string
     * @return string The Cloudinary URL of the uploaded image
     * @throws \Exception If Cloudinary upload fails
     */
    private function uploadImageToCloudinary(string $base64ImageData): string
    {
        try {
            \Log::info('📸 [uploadImageToCloudinary] Starting upload process', [
                'input_size' => strlen($base64ImageData),
                'has_data_prefix' => strpos($base64ImageData, 'data:') === 0 ? 'yes' : 'no',
                'has_comma' => strpos($base64ImageData, ',') !== false ? 'yes' : 'no',
            ]);

            // Validate input
            if (empty($base64ImageData)) {
                throw new \Exception('Image data is empty');
            }

            $base64Only = $base64ImageData;

            // Extract base64 data from data URI if it has the prefix
            if (strpos($base64ImageData, 'data:') === 0) {
                \Log::info('📸 [uploadImageToCloudinary] Has data: prefix, extracting base64');
                
                if (strpos($base64ImageData, ',') === false) {
                    throw new \Exception('Invalid base64 data URI format - missing comma separator between header and data');
                }
                
                $parts = explode(',', $base64ImageData, 2);
                \Log::info('📸 [uploadImageToCloudinary] Exploded parts', [
                    'part_count' => count($parts),
                    'has_part_0' => isset($parts[0]),
                    'has_part_1' => isset($parts[1]),
                    'part_1_length' => isset($parts[1]) ? strlen($parts[1]) : 0,
                ]);

                if (!isset($parts[1]) || empty($parts[1])) {
                    throw new \Exception('Invalid base64 data URI - no data after comma (parts[1] missing or empty)');
                }
                
                $base64Only = $parts[1];
                \Log::info('📸 [uploadImageToCloudinary] Extracted base64 data', [
                    'extracted_size' => strlen($base64Only),
                ]);
            }

            // Validate base64 string
            if (empty($base64Only)) {
                throw new \Exception('Base64 data is empty after extraction');
            }

            // Decode base64 to binary
            \Log::info('📸 [uploadImageToCloudinary] Decoding base64');
            $imageData = base64_decode($base64Only, true);
            
            if ($imageData === false) {
                throw new \Exception('Failed to decode base64 image data - invalid base64 string');
            }

            if (empty($imageData)) {
                throw new \Exception('Image data is empty after decoding - decoded size is 0 bytes');
            }

            \Log::info('📸 [uploadImageToCloudinary] Base64 decoded successfully', [
                'decoded_size' => strlen($imageData),
            ]);

            // Create temporary file
            \Log::info('📸 [uploadImageToCloudinary] Creating temporary file');
            $tempFile = tempnam(sys_get_temp_dir(), 'barbero_');
            if ($tempFile === false) {
                throw new \Exception('Failed to create temporary file');
            }

            \Log::info('📸 [uploadImageToCloudinary] Temporary file created', [
                'temp_file' => $tempFile,
            ]);

            $bytesWritten = file_put_contents($tempFile, $imageData);
            if ($bytesWritten === false) {
                @unlink($tempFile);
                throw new \Exception('Failed to write image data to temporary file');
            }

            if ($bytesWritten === 0) {
                @unlink($tempFile);
                throw new \Exception('No bytes written to temporary file');
            }

            \Log::info('📸 [uploadImageToCloudinary] Image data written to temp file', [
                'bytes_written' => $bytesWritten,
            ]);

            try {
                // Validate Cloudinary configuration
                $cloudName = config('filesystems.disks.cloudinary.cloud');
                $apiKey = config('filesystems.disks.cloudinary.key');
                $apiSecret = config('filesystems.disks.cloudinary.secret');

                \Log::info('📸 [uploadImageToCloudinary] Checking Cloudinary config', [
                    'has_cloud_name' => !empty($cloudName),
                    'has_api_key' => !empty($apiKey),
                    'has_api_secret' => !empty($apiSecret),
                ]);

                if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
                    throw new \Exception('Cloudinary configuration incomplete: cloud_name=' . ($cloudName ? 'set' : 'MISSING') . ', api_key=' . ($apiKey ? 'set' : 'MISSING') . ', api_secret=' . ($apiSecret ? 'set' : 'MISSING'));
                }

                // Configure Cloudinary SDK
                \Log::info('📸 [uploadImageToCloudinary] Configuring Cloudinary SDK');
                \Cloudinary\Configuration\Configuration::instance([
                    'cloud' => [
                        'cloud_name' => $cloudName,
                        'api_key' => $apiKey,
                        'api_secret' => $apiSecret,
                    ]
                ]);

                // Upload to Cloudinary using UploadApi
                \Log::info('📸 [uploadImageToCloudinary] Starting Cloudinary upload');
                
                $cloudinary = new \Cloudinary\Cloudinary([
                    'cloud' => [
                        'cloud_name' => $cloudName,
                        'api_key' => $apiKey,
                        'api_secret' => $apiSecret,
                    ]
                ]);
                
                $uploadResponse = $cloudinary->uploadApi()->upload($tempFile, [
                    'folder' => 'barbero/portfolios',
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ]);

                if (empty($uploadResponse)) {
                    throw new \Exception('Cloudinary upload returned empty response');
                }

                // Extract secure URL from response
                $secureUrl = $uploadResponse['secure_url'] ?? null;
                if (empty($secureUrl)) {
                    throw new \Exception('Cloudinary response missing secure_url field');
                }

                \Log::info('✓ Image uploaded to Cloudinary', [
                    'url' => $secureUrl,
                    'size_bytes' => strlen($imageData),
                    'public_id' => $uploadResponse['public_id'] ?? 'unknown',
                ]);

                return $secureUrl;
            } finally {
                // Always clean up temporary file
                @unlink($tempFile);
            }
        } catch (\Exception $e) {
            \Log::error('✗ Cloudinary upload FAILED - IMAGE NOT SAVED', [
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'input_size' => strlen($base64ImageData ?? ''),
                'has_data_prefix' => isset($base64ImageData) && strpos($base64ImageData, 'data:') === 0 ? 'yes' : 'no',
            ]);
            
            // Re-throw the exception - DO NOT FALLBACK
            throw new \Exception('Cloudinary image upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Get the authenticated barber's information
     * GET /api/barbers/me
     */
    public function me(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                ], 401);
            }

            $barber = $user->barber()->with('user', 'salon', 'services')->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur n\'est pas un coiffeur',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Profil du coiffeur récupéré avec succès',
                'data' => $barber,
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id,
                'action_type' => 'barber.me',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du profil',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update the authenticated barber's information
     * PUT /api/barbers/me
     */
    public function updateMe(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                ], 401);
            }

            $barber = $user->barber()->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur n\'est pas un coiffeur',
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'biography' => 'nullable|string|max:1000',
                'years_of_experience' => 'nullable|integer|min:0',
                'specialization' => 'nullable|string|max:255',
                'status' => 'nullable|in:ACTIVE,INACTIVE,ON_LEAVE',
            ]);

            // Update barber
            $barber->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profil du coiffeur mis à jour avec succès',
                'data' => $barber->load('user', 'salon', 'services'),
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id,
                'action_type' => 'barber.updateMe',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du profil',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 1. GET - Horaires de travail du coiffeur connecté
     * GET /api/barber/me/working-hours
     */
    public function getWorkingHours(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            $barber = Barber::with('availabilities', 'user')
                ->where('id_user', $user->id_user)
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'expected_relationship' => 'Barber.id_user should equal User.id_user'
                    ]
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
            $workingHours = collect($daysOfWeek)->map(function ($dayName, $dayIndex) use ($barber) {
                $availability = $barber->availabilities->where('day_of_week', $dayIndex)->first();

                if ($availability) {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => $availability->start_time->format('H:i'),
                        'end_time' => $availability->end_time->format('H:i'),
                        'is_active' => true,
                    ];
                } else {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => null,
                        'end_time' => null,
                        'is_active' => false,
                    ];
                }
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Working hours retrieved successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'barber_name' => $user->name,
                    'working_hours' => $workingHours,
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.getWorkingHours',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving working hours',
                'error_code' => 'GET_WORKING_HOURS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 2. PUT - Mettre à jour les horaires de travail
     * PUT /api/barber/me/working-hours
     */
    public function updateWorkingHours(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            $barber = Barber::with('availabilities')
                ->where('id_user', $user->id_user)
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'expected_relationship' => 'Barber.id_user should equal User.id_user'
                    ]
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'working_hours' => 'required|array|min:1',
                'working_hours.*.day_of_week' => 'required|integer|min:0|max:6',
                'working_hours.*.is_active' => 'required|boolean',
                'working_hours.*.start_time' => 'required_if:working_hours.*.is_active,true|date_format:H:i|nullable',
                'working_hours.*.end_time' => 'required_if:working_hours.*.is_active,true|date_format:H:i|nullable',
            ]);

            DB::beginTransaction();

            foreach ($validated['working_hours'] as $hours) {
                $dayOfWeek = $hours['day_of_week'];
                $availability = $barber->availabilities()->where('day_of_week', $dayOfWeek)->first();

                if ($hours['is_active']) {
                    if ($availability) {
                        // Update existing
                        $availability->update([
                            'start_time' => Carbon::createFromFormat('H:i', $hours['start_time']),
                            'end_time' => Carbon::createFromFormat('H:i', $hours['end_time']),
                        ]);
                    } else {
                        // Create new
                        $barber->availabilities()->create([
                            'day_of_week' => $dayOfWeek,
                            'start_time' => Carbon::createFromFormat('H:i', $hours['start_time']),
                            'end_time' => Carbon::createFromFormat('H:i', $hours['end_time']),
                        ]);
                    }
                } else {
                    // Delete if day is inactive
                    if ($availability) {
                        $availability->delete();
                    }
                }
            }

            DB::commit();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'barber.update_working_hours',
                'description' => 'Updated working hours',
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Working hours updated successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'updated_at' => now(),
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.updateWorkingHours',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating working hours',
                'error_code' => 'UPDATE_WORKING_HOURS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 3. PUT - Configurer les pauses automatiques
     * PUT /api/barber/me/auto-breaks
     */
    public function updateAutoBreaks(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $barber = Barber::with('user')->where('id_user', $user->id)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'enable_auto_breaks' => 'required|boolean',
                'break_duration' => 'required_if:enable_auto_breaks,true|integer|min:5|max:120|nullable',
                'break_interval_hours' => 'required_if:enable_auto_breaks,true|integer|min:1|max:8|nullable',
            ]);

            // Update barber preferences
            $preferences = $barber->preferences ?? [];
            $preferences['enable_auto_breaks'] = $validated['enable_auto_breaks'];
            if ($validated['enable_auto_breaks']) {
                $preferences['break_duration'] = $validated['break_duration'] ?? 15;
                $preferences['break_interval_hours'] = $validated['break_interval_hours'] ?? 4;
            }

            $barber->update(['preferences' => $preferences]);

            ActivityLog::create([
                'id_user' => $user->id,
                'action' => 'barber.update_auto_breaks',
                'description' => 'Updated auto breaks configuration',
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Auto breaks configuration updated successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'enable_auto_breaks' => $validated['enable_auto_breaks'],
                    'break_duration' => $preferences['break_duration'] ?? null,
                    'break_interval_hours' => $preferences['break_interval_hours'] ?? null,
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.updateAutoBreaks',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating auto breaks',
                'error_code' => 'UPDATE_AUTO_BREAKS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 4. GET - Jours de congés planifiés
     * GET /api/barber/me/holidays
     */
    public function getHolidays(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            $barber = Barber::with('user')->where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'expected_relationship' => 'Barber.id_user should equal User.id_user'
                    ]
                ], 404);
            }

            // Get holidays for barber (from barber_holidays table, not salon_closures)
            $holidays = BarberHoliday::where('id_barber', $barber->id_barber)
                ->whereDate('start_date', '>=', now())
                ->orderBy('start_date', 'asc')
                ->get()
                ->map(function ($holiday) {
                    return [
                        'id' => $holiday->id_barber_holiday,
                        'start_date' => $holiday->start_date->format('Y-m-d'),
                        'end_date' => $holiday->end_date->format('Y-m-d'),
                        'reason' => $holiday->reason,
                        'description' => $holiday->description,
                        'status' => $holiday->status,
                        'created_at' => $holiday->created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Holidays retrieved successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'total_holidays' => $holidays->count(),
                    'holidays' => $holidays,
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.getHolidays',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving holidays',
                'error_code' => 'GET_HOLIDAYS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 5. POST - Créer une période de congé
     * POST /api/barber/me/holidays
     */
    public function createHoliday(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            $barber = Barber::with('user')->where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'expected_relationship' => 'Barber.id_user should equal User.id_user'
                    ]
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'start_date' => 'required|date_format:Y-m-d|after_or_equal:today',
                'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
                'reason' => 'required|string|max:100',
                'description' => 'nullable|string|max:500',
            ]);

            $holiday = BarberHoliday::create([
                'id_barber' => $barber->id_barber,
                'start_date' => Carbon::createFromFormat('Y-m-d', $validated['start_date']),
                'end_date' => Carbon::createFromFormat('Y-m-d', $validated['end_date']),
                'reason' => $validated['reason'],
                'description' => $validated['description'],
                'status' => 'pending',
            ]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'barber.create_holiday',
                'description' => "Created holiday from {$validated['start_date']} to {$validated['end_date']}",
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Holiday created successfully',
                'data' => [
                    'id' => $holiday->id_barber_holiday,
                    'start_date' => $holiday->start_date->format('Y-m-d'),
                    'end_date' => $holiday->end_date->format('Y-m-d'),
                    'reason' => $holiday->reason,
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.createHoliday',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error creating holiday',
                'error_code' => 'CREATE_HOLIDAY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 6. DELETE - Supprimer une période de congé
     * DELETE /api/barber/me/holidays/{holidayId}
     */
    public function deleteHoliday($holidayId): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            $barber = Barber::with('user')->where('id_user', $user->id_user)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                    'debug' => [
                        'user_id' => $user->id_user,
                        'expected_relationship' => 'Barber.id_user should equal User.id_user'
                    ]
                ], 404);
            }

            $holiday = BarberHoliday::where('id_barber_holiday', $holidayId)
                ->where('id_barber', $barber->id_barber)
                ->first();

            if (!$holiday) {
                return response()->json([
                    'success' => false,
                    'message' => 'Holiday not found',
                    'error_code' => 'HOLIDAY_NOT_FOUND',
                ], 404);
            }

            $holiday->delete();

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'barber.delete_holiday',
                'description' => "Deleted holiday ID: {$holidayId}",
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Holiday deleted successfully',
                'data' => [
                    'deleted_id' => $holidayId,
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.deleteHoliday',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error deleting holiday',
                'error_code' => 'DELETE_HOLIDAY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 7. PUT - Synchronisation calendrier (Google, Outlook, Apple)
     * PUT /api/barber/me/calendar-sync
     */
    public function updateCalendarSync(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $barber = Barber::with('user')->where('id_user', $user->id)->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'google_calendar_enabled' => 'sometimes|boolean',
                'outlook_calendar_enabled' => 'sometimes|boolean',
                'apple_calendar_enabled' => 'sometimes|boolean',
                'google_calendar_token' => 'nullable|string',
                'outlook_calendar_token' => 'nullable|string',
                'apple_calendar_token' => 'nullable|string',
            ]);

            // Update calendar sync preferences
            $preferences = $barber->preferences ?? [];
            $preferences['calendar_sync'] = [
                'google_enabled' => $validated['google_calendar_enabled'] ?? false,
                'outlook_enabled' => $validated['outlook_calendar_enabled'] ?? false,
                'apple_enabled' => $validated['apple_calendar_enabled'] ?? false,
                'google_token' => $validated['google_calendar_token'] ?? null,
                'outlook_token' => $validated['outlook_calendar_token'] ?? null,
                'apple_token' => $validated['apple_calendar_token'] ?? null,
            ];

            $barber->update(['preferences' => $preferences]);

            ActivityLog::create([
                'id_user' => $user->id,
                'action' => 'barber.update_calendar_sync',
                'description' => 'Updated calendar synchronization settings',
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Calendar sync updated successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'google_enabled' => $preferences['calendar_sync']['google_enabled'],
                    'outlook_enabled' => $preferences['calendar_sync']['outlook_enabled'],
                    'apple_enabled' => $preferences['calendar_sync']['apple_enabled'],
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id,
                'action_type' => 'barber.updateCalendarSync',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating calendar sync',
                'error_code' => 'UPDATE_CALENDAR_SYNC_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 8. GET - Planning complet du coiffeur
     * GET /api/barber/me/schedule
     */
    public function getMySchedule(): JsonResponse
    {
        try {
            $user = Auth::user();
            $barber = Barber::with('availabilities', 'user')->where('id_user', $user->id)->first();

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

            // Get working hours
            $schedule = collect($daysOfWeek)->map(function ($dayName, $dayIndex) use ($barber) {
                $availability = $barber->availabilities->where('day_of_week', $dayIndex)->first();

                if ($availability) {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => $availability->start_time->format('H:i'),
                        'end_time' => $availability->end_time->format('H:i'),
                        'is_working' => true,
                    ];
                } else {
                    return [
                        'day' => $dayName,
                        'day_of_week' => $dayIndex,
                        'start_time' => null,
                        'end_time' => null,
                        'is_working' => false,
                    ];
                }
            })->values();

            // Get upcoming reservations (next 7 days)
            $upcomingReservations = Reservation::whereHas('barber', function ($query) use ($barber) {
                $query->where('id_barber', $barber->id_barber);
            })
                ->whereBetween('reservation_date', [now(), now()->addDays(7)])
                ->orderBy('reservation_date', 'asc')
                ->get()
                ->map(function ($reservation) {
                    return [
                        'id' => $reservation->id_reservation,
                        'date' => $reservation->reservation_date->format('Y-m-d'),
                        'time' => $reservation->reservation_date->format('H:i'),
                        'client_name' => $reservation->client->user->name ?? 'Unknown',
                        'service' => $reservation->reservationServices->first()?->service->name ?? 'N/A',
                        'status' => $reservation->status,
                    ];
                });

            // Get holidays
            $holidays = SalonClosure::where('id_salon', $barber->id_salon)
                ->whereDate('closure_date', '>=', now())
                ->orderBy('closure_date', 'asc')
                ->get()
                ->map(function ($closure) {
                    return [
                        'id' => $closure->id_closure,
                        'start_date' => $closure->closure_date->format('Y-m-d'),
                        'end_date' => $closure->end_time ? $closure->end_time->format('Y-m-d') : $closure->closure_date->format('Y-m-d'),
                        'reason' => $closure->reason,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Schedule retrieved successfully',
                'data' => [
                    'barber_id' => $barber->id_barber,
                    'barber_name' => $user->name,
                    'working_hours' => $schedule,
                    'upcoming_reservations' => $upcomingReservations,
                    'holidays' => $holidays,
                    'total_reservations_next_7_days' => $upcomingReservations->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id,
                'action_type' => 'barber.getMySchedule',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving schedule',
                'error_code' => 'GET_SCHEDULE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 9. GET - Paramètres de notifications du coiffeur
     * GET /api/barber/me/notification-settings
     */
    public function getNotificationSettings(): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            // Get or create notification preferences
            $preferences = NotificationPreference::where('id_user', $user->id_user)->first();
            
            if (!$preferences) {
                // Créer les préférences par défaut si elles n'existent pas
                $preferences = NotificationPreference::create([
                    'id_user' => $user->id_user,
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $preferences->toArray(),
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.getNotificationSettings',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving notification settings',
                'error_code' => 'GET_NOTIFICATION_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * 10. PUT - Mettre à jour les paramètres de notifications
     * PUT /api/barber/me/notification-settings
     */
    public function updateNotificationSettings(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            
            if (!$user || !isset($user->id_user)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or invalid authentication',
                    'error_code' => 'INVALID_USER',
                ], 401);
            }

            // Validation
            $validated = $request->validate([
                'emailNotifications.enabled' => 'boolean',
                'emailNotifications.categories.newBooking' => 'boolean',
                'emailNotifications.categories.bookingCancelled' => 'boolean',
                'emailNotifications.categories.bookingRescheduled' => 'boolean',
                'emailNotifications.categories.reminderBefore' => 'boolean',
                'emailNotifications.categories.clientMessage' => 'boolean',
                'emailNotifications.categories.promotions' => 'boolean',
                
                'smsNotifications.enabled' => 'boolean',
                'smsNotifications.categories.newBooking' => 'boolean',
                'smsNotifications.categories.bookingCancelled' => 'boolean',
                'smsNotifications.categories.bookingRescheduled' => 'boolean',
                'smsNotifications.categories.reminderBefore' => 'boolean',
                'smsNotifications.categories.clientMessage' => 'boolean',
                'smsNotifications.categories.promotions' => 'boolean',
                
                'pushNotifications.enabled' => 'boolean',
                'pushNotifications.categories.newBooking' => 'boolean',
                'pushNotifications.categories.bookingCancelled' => 'boolean',
                'pushNotifications.categories.bookingRescheduled' => 'boolean',
                'pushNotifications.categories.reminderBefore' => 'boolean',
                'pushNotifications.categories.clientMessage' => 'boolean',
                'pushNotifications.categories.promotions' => 'boolean',
                
                'inAppNotifications.enabled' => 'boolean',
                'inAppNotifications.soundEnabled' => 'boolean',
                'inAppNotifications.vibrationEnabled' => 'boolean',
                
                'quietHours.enabled' => 'boolean',
                'quietHours.startTime' => 'nullable|date_format:H:i',
                'quietHours.endTime' => 'nullable|date_format:H:i',
            ]);

            // Get or create preferences
            $preferences = NotificationPreference::where('id_user', $user->id_user)->first();
            
            if (!$preferences) {
                $preferences = new NotificationPreference([
                    'id_user' => $user->id_user,
                ]);
            }

            // Map JSON request to DB fields
            $data = [
                'email_enabled' => $validated['emailNotifications']['enabled'] ?? true,
                'email_new_booking' => $validated['emailNotifications']['categories']['newBooking'] ?? true,
                'email_booking_cancelled' => $validated['emailNotifications']['categories']['bookingCancelled'] ?? true,
                'email_booking_rescheduled' => $validated['emailNotifications']['categories']['bookingRescheduled'] ?? true,
                'email_reminder_before' => $validated['emailNotifications']['categories']['reminderBefore'] ?? true,
                'email_client_message' => $validated['emailNotifications']['categories']['clientMessage'] ?? true,
                'email_promotions' => $validated['emailNotifications']['categories']['promotions'] ?? false,
                
                'sms_enabled' => $validated['smsNotifications']['enabled'] ?? true,
                'sms_new_booking' => $validated['smsNotifications']['categories']['newBooking'] ?? true,
                'sms_booking_cancelled' => $validated['smsNotifications']['categories']['bookingCancelled'] ?? true,
                'sms_booking_rescheduled' => $validated['smsNotifications']['categories']['bookingRescheduled'] ?? true,
                'sms_reminder_before' => $validated['smsNotifications']['categories']['reminderBefore'] ?? true,
                'sms_client_message' => $validated['smsNotifications']['categories']['clientMessage'] ?? false,
                'sms_promotions' => $validated['smsNotifications']['categories']['promotions'] ?? false,
                
                'push_enabled' => $validated['pushNotifications']['enabled'] ?? true,
                'push_new_booking' => $validated['pushNotifications']['categories']['newBooking'] ?? true,
                'push_booking_cancelled' => $validated['pushNotifications']['categories']['bookingCancelled'] ?? true,
                'push_booking_rescheduled' => $validated['pushNotifications']['categories']['bookingRescheduled'] ?? true,
                'push_reminder_before' => $validated['pushNotifications']['categories']['reminderBefore'] ?? true,
                'push_client_message' => $validated['pushNotifications']['categories']['clientMessage'] ?? true,
                'push_promotions' => $validated['pushNotifications']['categories']['promotions'] ?? true,
                
                'in_app_enabled' => $validated['inAppNotifications']['enabled'] ?? true,
                'in_app_sound_enabled' => $validated['inAppNotifications']['soundEnabled'] ?? true,
                'in_app_vibration_enabled' => $validated['inAppNotifications']['vibrationEnabled'] ?? true,
                
                'quiet_hours_enabled' => $validated['quietHours']['enabled'] ?? false,
                'quiet_hours_start_time' => $validated['quietHours']['startTime'] ?? null,
                'quiet_hours_end_time' => $validated['quietHours']['endTime'] ?? null,
            ];

            $preferences->fill($data)->save();

            // Log activity
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'barber.update_notification_settings',
                'description' => 'Updated notification preferences',
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification settings updated successfully',
                'data' => $preferences->toArray(),
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();
            SystemLog::create([
                'id_user' => $user?->id_user,
                'action_type' => 'barber.updateNotificationSettings',
                'status' => 'error',
                'details' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating notification settings',
                'error_code' => 'UPDATE_NOTIFICATION_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/barber/me/booking-settings
     * Récupérer les paramètres de réservation du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getBookingSettings(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer le coiffeur
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'GET_BOOKING_SETTINGS',
                    'description' => 'Barber not found',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Récupérer les paramètres de notification
            $notificationPrefs = NotificationPreference::where('id_user', $user->id_user)->first();

            // Formater la réponse
            $bookingSettings = [
                'minBookingDelay' => $barber->min_booking_delay_hours . 'h',
                'maxBookingsPerDay' => $barber->max_daily_appointments,
                'cancellationDelay' => '48h', // À implémenter si nécessaire
                'walkInEnabled' => (bool) $barber->walk_in_enabled,
                'reminderSettings' => [
                    'sms' => $notificationPrefs?->sms_reminder_before ?? true,
                    'email' => $notificationPrefs?->email_reminder_before ?? true,
                    'push' => $notificationPrefs?->push_reminder_before ?? true,
                    'timeBeforeAppointment' => $notificationPrefs?->reminder_time_hours ?? 24,
                ],
            ];

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'GET_BOOKING_SETTINGS',
                'description' => 'Retrieved booking settings',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'data' => $bookingSettings,
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'GET_BOOKING_SETTINGS_ERROR',
                    'description' => 'Error retrieving booking settings: ' . $e->getMessage(),
                    'error_code' => 'GET_BOOKING_SETTINGS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving booking settings',
                'error_code' => 'GET_BOOKING_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * PUT /api/barber/me/booking-settings
     * Mettre à jour les paramètres de réservation du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateBookingSettings(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer le coiffeur
            $barber = Barber::where('id_user', $user->id_user)->first();
            if (!$barber) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'UPDATE_BOOKING_SETTINGS',
                    'description' => 'Barber not found',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Barber not found',
                    'error_code' => 'BARBER_NOT_FOUND',
                ], 404);
            }

            // Valider les données reçues
            $validated = $request->validate([
                'minBookingDelay' => 'sometimes|regex:/^\d+h$/', // Format: "24h"
                'maxBookingsPerDay' => 'sometimes|integer|min:1|max:100',
                'cancellationDelay' => 'sometimes|regex:/^\d+h$/', // Format: "48h"
                'walkInEnabled' => 'sometimes|boolean',
                'reminderSettings' => 'sometimes|array',
                'reminderSettings.sms' => 'sometimes|boolean',
                'reminderSettings.email' => 'sometimes|boolean',
                'reminderSettings.push' => 'sometimes|boolean',
                'reminderSettings.timeBeforeAppointment' => 'sometimes|integer|min:1|max:168', // Max 7 days
            ]);

            // Mettre à jour les paramètres du coiffeur
            if (isset($validated['minBookingDelay'])) {
                $hours = (int) str_replace('h', '', $validated['minBookingDelay']);
                $barber->min_booking_delay_hours = $hours;
            }

            if (isset($validated['maxBookingsPerDay'])) {
                $barber->max_daily_appointments = $validated['maxBookingsPerDay'];
            }

            if (isset($validated['walkInEnabled'])) {
                $barber->walk_in_enabled = $validated['walkInEnabled'];
            }

            $barber->save();

            // Mettre à jour les paramètres de notification si fournis
            if (isset($validated['reminderSettings'])) {
                $notificationPrefs = NotificationPreference::firstOrCreate(
                    ['id_user' => $user->id_user],
                    ['id_user' => $user->id_user]
                );

                if (isset($validated['reminderSettings']['sms'])) {
                    $notificationPrefs->sms_reminder_before = $validated['reminderSettings']['sms'];
                }

                if (isset($validated['reminderSettings']['email'])) {
                    $notificationPrefs->email_reminder_before = $validated['reminderSettings']['email'];
                }

                if (isset($validated['reminderSettings']['push'])) {
                    $notificationPrefs->push_reminder_before = $validated['reminderSettings']['push'];
                }

                if (isset($validated['reminderSettings']['timeBeforeAppointment'])) {
                    $notificationPrefs->reminder_time_hours = $validated['reminderSettings']['timeBeforeAppointment'];
                }

                $notificationPrefs->save();
            }

            // Récupérer les paramètres mis à jour
            $notificationPrefs = NotificationPreference::where('id_user', $user->id_user)->first();

            // Formater la réponse
            $bookingSettings = [
                'minBookingDelay' => $barber->min_booking_delay_hours . 'h',
                'maxBookingsPerDay' => $barber->max_daily_appointments,
                'cancellationDelay' => '48h',
                'walkInEnabled' => (bool) $barber->walk_in_enabled,
                'reminderSettings' => [
                    'sms' => $notificationPrefs?->sms_reminder_before ?? true,
                    'email' => $notificationPrefs?->email_reminder_before ?? true,
                    'push' => $notificationPrefs?->push_reminder_before ?? true,
                    'timeBeforeAppointment' => $notificationPrefs?->reminder_time_hours ?? 24,
                ],
                'updated_at' => now()->toIso8601String(),
            ];

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'UPDATE_BOOKING_SETTINGS',
                'description' => 'Updated booking settings',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de réservation mis à jour avec succès',
                'data' => $bookingSettings,
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $user = Auth::user();
            if ($user) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'UPDATE_BOOKING_SETTINGS',
                    'description' => 'Validation error',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'UPDATE_BOOKING_SETTINGS_ERROR',
                    'description' => 'Error updating booking settings: ' . $e->getMessage(),
                    'error_code' => 'UPDATE_BOOKING_SETTINGS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error updating booking settings',
                'error_code' => 'UPDATE_BOOKING_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/barber/me/security-settings
     * Récupérer les paramètres de sécurité du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getSecuritySettings(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer ou créer les paramètres de sécurité
            $securitySettings = SecuritySetting::firstOrCreate(
                ['id_user' => $user->id_user],
                [
                    'id_user' => $user->id_user,
                    'two_factor_enabled' => false,
                    'two_factor_method' => 'email',
                    'login_notifications' => true,
                    'profile_public' => false,
                    'show_phone' => false,
                    'show_email' => false,
                ]
            );

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'GET_SECURITY_SETTINGS',
                'description' => 'Retrieved security settings',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'twoFactorEnabled' => (bool) $securitySettings->two_factor_enabled,
                    'twoFactorMethod' => $securitySettings->two_factor_method,
                    'loginNotifications' => (bool) $securitySettings->login_notifications,
                    'profilePublic' => (bool) $securitySettings->profile_public,
                    'showPhone' => (bool) $securitySettings->show_phone,
                    'showEmail' => (bool) $securitySettings->show_email,
                ],
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'GET_SECURITY_SETTINGS_ERROR',
                    'description' => 'Error retrieving security settings: ' . $e->getMessage(),
                    'error_code' => 'GET_SECURITY_SETTINGS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving security settings',
                'error_code' => 'GET_SECURITY_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * PUT /api/barber/me/security-settings
     * Mettre à jour les paramètres de sécurité du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function updateSecuritySettings(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Valider les données reçues
            $validated = $request->validate([
                'twoFactorEnabled' => 'sometimes|boolean',
                'twoFactorMethod' => 'sometimes|nullable|in:sms,email,app',
                'loginNotifications' => 'sometimes|boolean',
                'profilePublic' => 'sometimes|boolean',
                'showPhone' => 'sometimes|boolean',
                'showEmail' => 'sometimes|boolean',
            ]);

            // Récupérer ou créer les paramètres de sécurité
            $securitySettings = SecuritySetting::firstOrCreate(
                ['id_user' => $user->id_user],
                [
                    'id_user' => $user->id_user,
                    'two_factor_enabled' => false,
                    'two_factor_method' => 'email',
                    'login_notifications' => true,
                    'profile_public' => false,
                    'show_phone' => false,
                    'show_email' => false,
                ]
            );

            // Mettre à jour les paramètres
            if (isset($validated['twoFactorEnabled'])) {
                $securitySettings->two_factor_enabled = $validated['twoFactorEnabled'];
            }

            if (isset($validated['twoFactorMethod'])) {
                $securitySettings->two_factor_method = $validated['twoFactorMethod'];
            }

            if (isset($validated['loginNotifications'])) {
                $securitySettings->login_notifications = $validated['loginNotifications'];
            }

            if (isset($validated['profilePublic'])) {
                $securitySettings->profile_public = $validated['profilePublic'];
            }

            if (isset($validated['showPhone'])) {
                $securitySettings->show_phone = $validated['showPhone'];
            }

            if (isset($validated['showEmail'])) {
                $securitySettings->show_email = $validated['showEmail'];
            }

            $securitySettings->save();

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'UPDATE_SECURITY_SETTINGS',
                'description' => 'Updated security settings',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de sécurité mis à jour avec succès',
                'data' => [
                    'twoFactorEnabled' => (bool) $securitySettings->two_factor_enabled,
                    'twoFactorMethod' => $securitySettings->two_factor_method,
                    'loginNotifications' => (bool) $securitySettings->login_notifications,
                    'profilePublic' => (bool) $securitySettings->profile_public,
                    'showPhone' => (bool) $securitySettings->show_phone,
                    'showEmail' => (bool) $securitySettings->show_email,
                ],
                'updated_at' => now()->toIso8601String(),
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $user = Auth::user();
            if ($user) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'UPDATE_SECURITY_SETTINGS',
                    'description' => 'Validation error',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'UPDATE_SECURITY_SETTINGS_ERROR',
                    'description' => 'Error updating security settings: ' . $e->getMessage(),
                    'error_code' => 'UPDATE_SECURITY_SETTINGS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error updating security settings',
                'error_code' => 'UPDATE_SECURITY_SETTINGS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST /api/barber/me/change-password
     * Changer le mot de passe du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function changePassword(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Valider les données reçues
            $validated = $request->validate([
                'current_password' => 'required|string|min:8',
                'new_password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?])/u',
            ], [
                'current_password.required' => 'Le mot de passe actuel est requis',
                'current_password.string' => 'Le mot de passe actuel doit être une chaîne',
                'current_password.min' => 'Le mot de passe actuel doit contenir au moins 8 caractères',
                'new_password.required' => 'Le nouveau mot de passe est requis',
                'new_password.string' => 'Le nouveau mot de passe doit être une chaîne',
                'new_password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères',
                'new_password.regex' => 'Le nouveau mot de passe doit contenir au moins: une majuscule (A-Z), une minuscule (a-z), un chiffre (0-9) et un caractère spécial (!@#$%^&* etc)',
            ]);

            // Vérifier que le mot de passe actuel est correct
            if (!Hash::check($validated['current_password'], $user->password_hash)) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'CHANGE_PASSWORD',
                    'description' => 'Invalid current password',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Le mot de passe actuel est incorrect',
                    'error_code' => 'INVALID_CURRENT_PASSWORD',
                ], 401);
            }

            // Vérifier que le nouveau mot de passe est différent du mot de passe actuel
            if (Hash::check($validated['new_password'], $user->password_hash)) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'CHANGE_PASSWORD',
                    'description' => 'New password same as current',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Le nouveau mot de passe doit être différent du mot de passe actuel',
                    'error_code' => 'SAME_PASSWORD',
                ], 422);
            }

            // Mettre à jour le mot de passe
            $user->password_hash = Hash::make($validated['new_password']);
            $user->save();

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'CHANGE_PASSWORD',
                'description' => 'Password changed successfully',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe changé avec succès',
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $user = Auth::user();
            if ($user) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'CHANGE_PASSWORD',
                    'description' => 'Validation error',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);
            }

            // Formater les erreurs pour le frontend
            $formattedErrors = [];
            foreach ($e->errors() as $field => $messages) {
                $formattedErrors[$field] = [
                    'message' => $messages[0] ?? 'Erreur de validation',
                    'field' => $field,
                ];
            }

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $formattedErrors,
                'validation_details' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'CHANGE_PASSWORD_ERROR',
                    'description' => 'Error changing password: ' . $e->getMessage(),
                    'error_code' => 'CHANGE_PASSWORD_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de mot de passe',
                'error_code' => 'CHANGE_PASSWORD_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/barber/me/sessions
     * Récupérer toutes les sessions actives du coiffeur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getSessions(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer toutes les sessions actives de l'utilisateur
            $sessions = UserSession::where('id_user', $user->id_user)
                ->active()
                ->orderBy('last_activity', 'desc')
                ->get();

            // Formater les sessions pour la réponse
            $formattedSessions = $sessions->map(function ($session) use ($user, $request) {
                $currentToken = $request->bearerToken();
                $isCurrentSession = $currentToken && hash_equals(
                    hash('sha256', $currentToken),
                    $session->token_hash
                );

                return [
                    'id' => (string) $session->id_session,
                    'device_name' => $session->device_name ?? 'Unknown Device',
                    'browser' => $session->browser ?? 'Unknown Browser',
                    'os' => $session->os ?? 'Unknown OS',
                    'ip_address' => $session->ip_address ?? 'Unknown',
                    'last_activity' => $session->last_activity?->toIso8601String() ?? now()->toIso8601String(),
                    'is_current' => $isCurrentSession,
                ];
            });

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'GET_SESSIONS',
                'description' => 'Retrieved all sessions',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'data' => $formattedSessions,
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'GET_SESSIONS_ERROR',
                    'description' => 'Error retrieving sessions: ' . $e->getMessage(),
                    'error_code' => 'GET_SESSIONS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving sessions',
                'error_code' => 'GET_SESSIONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/barber/me/sessions/{sessionId}
     * Terminer une session
     *
     * @param Request $request
     * @param int $sessionId
     * @return JsonResponse
     */
    public function deleteSession(Request $request, int $sessionId): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer la session
            $session = UserSession::where('id_session', $sessionId)
                ->where('id_user', $user->id_user)
                ->first();

            if (!$session) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_SESSION',
                    'description' => 'Session not found',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Session not found',
                    'error_code' => 'SESSION_NOT_FOUND',
                ], 404);
            }

            // Vérifier que l'utilisateur ne supprime pas sa session actuelle
            $currentToken = $request->bearerToken();
            $isCurrentSession = $currentToken && hash_equals(
                hash('sha256', $currentToken),
                $session->token_hash
            );

            if ($isCurrentSession) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_SESSION',
                    'description' => 'Cannot delete current session',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete the current session',
                    'error_code' => 'CANNOT_DELETE_CURRENT_SESSION',
                ], 422);
            }

            // Désactiver la session
            $session->is_active = false;
            $session->save();

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'DELETE_SESSION',
                'description' => 'Session terminated successfully',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Session terminée avec succès',
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_SESSION_ERROR',
                    'description' => 'Error deleting session: ' . $e->getMessage(),
                    'error_code' => 'DELETE_SESSION_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error deleting session',
                'error_code' => 'DELETE_SESSION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/barber/me/sessions/current
     * Déconnecter la session actuelle (cet appareil)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteCurrentSession(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Récupérer le token du header Authorization
            $currentToken = $request->bearerToken();
            if (!$currentToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'No token provided',
                    'error_code' => 'NO_TOKEN',
                ], 401);
            }

            // Hasher le token pour le comparer avec celui stocké
            $tokenHash = hash('sha256', $currentToken);

            // Trouver la session correspondante
            $session = UserSession::where('id_user', $user->id_user)
                ->where('token_hash', $tokenHash)
                ->where('is_active', true)
                ->first();

            if (!$session) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_CURRENT_SESSION',
                    'description' => 'Current session not found',
                    'status' => 'error',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Current session not found',
                    'error_code' => 'CURRENT_SESSION_NOT_FOUND',
                ], 404);
            }

            // Désactiver la session actuelle
            $session->is_active = false;
            $session->save();

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'DELETE_CURRENT_SESSION',
                'description' => 'Current session terminated (logout)',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Déconnecté avec succès',
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_CURRENT_SESSION_ERROR',
                    'description' => 'Error deleting current session: ' . $e->getMessage(),
                    'error_code' => 'DELETE_CURRENT_SESSION_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error deleting current session',
                'error_code' => 'DELETE_CURRENT_SESSION_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * DELETE /api/barber/me/sessions/all
     * Déconnecter TOUTES les sessions de l'utilisateur
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function deleteAllSessions(Request $request): JsonResponse
    {
        try {
            // Récupérer l'utilisateur authentifié
            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 401);
            }

            // Compter les sessions actives avant suppression
            $activeSessions = UserSession::where('id_user', $user->id_user)
                ->where('is_active', true)
                ->count();

            if ($activeSessions === 0) {
                ActivityLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_ALL_SESSIONS',
                    'description' => 'No active sessions to delete',
                    'status' => 'warning',
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Aucune session active à supprimer',
                    'deleted_count' => 0,
                ], 200);
            }

            // Désactiver TOUTES les sessions de l'utilisateur
            $deletedCount = UserSession::where('id_user', $user->id_user)
                ->where('is_active', true)
                ->update(['is_active' => false]);

            // Log l'action
            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'DELETE_ALL_SESSIONS',
                'description' => 'All sessions terminated (' . $deletedCount . ' sessions)',
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Toutes les sessions ont été déconnectées avec succès',
                'deleted_count' => $deletedCount,
            ], 200);
        } catch (\Exception $e) {
            $user = Auth::user();
            if ($user) {
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action' => 'DELETE_ALL_SESSIONS_ERROR',
                    'description' => 'Error deleting all sessions: ' . $e->getMessage(),
                    'error_code' => 'DELETE_ALL_SESSIONS_ERROR',
                    'stack_trace' => $e->getTraceAsString(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error deleting all sessions',
                'error_code' => 'DELETE_ALL_SESSIONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}







