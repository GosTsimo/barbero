<?php

namespace App\Http\Controllers;

use App\Models\Salon;
use App\Utils\RoleChecker;
use App\Models\SalonOwner;
use App\Models\SalonImage;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateSalonRequest;
use App\Http\Requests\UpdateSalonRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class SalonController extends Controller
{
    /**
     * Get all salons with pagination and filtering
     * GET /api/salons
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $per_page = $request->get('per_page', 15);
            $page = $request->get('page', 1);
            $city = $request->get('city');
            $status = $request->get('status');
            $search = $request->get('search');
            $category_id = $request->get('category_id');

            $query = Salon::query();

            // Filter by city
            if ($city) {
                $query->where('city', 'like', "%{$city}%");
            }

            // Filter by status
            if ($status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                } elseif ($status === 'pending') {
                    $query->where('status', 'PENDING');
                }
            } else {
                // By default, show active salons (not inactive)
                $query->where('is_active', true);
            }

            // Search by name or email
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            // Filter by service category
            if ($category_id) {
                $query->whereHas('services', function ($q) use ($category_id) {
                    $q->where('id_category', $category_id)
                      ->where('is_active', true);
                })->distinct();
            }

            $salons = $query->with('salon_owner', 'barbers', 'services')
                ->paginate($per_page, ['*'], 'page', $page);

            return response()->json([
                'success' => true,
                'data' => [
                    'salons' => $salons->items(),
                    'pagination' => [
                        'total' => $salons->total(),
                        'per_page' => $salons->perPage(),
                        'current_page' => $salons->currentPage(),
                        'last_page' => $salons->lastPage(),
                        'from' => $salons->firstItem(),
                        'to' => $salons->lastItem(),
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des salons',
                'error_code' => 'FETCH_SALONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific salon by ID
     * GET /api/salons/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $salon = Salon::with([
                'salon_owner',
                'barbers',
                'services',
                'reviews',
                'salon_availabilities',
                'inventories',
            ])->find($id);

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'salon' => $this->formatSalonData($salon),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du salon',
                'error_code' => 'FETCH_SALON_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new salon
     * POST /api/salons
     */
    public function store(CreateSalonRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is salon owner
            $owner = SalonOwner::where('id_user', $user->id_user)->first();
            if (!$owner) {
                // Log échec: utilisateur pas propriétaire
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action_type' => 'salon_creation_failed',
                    'table_name' => 'salons',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous devez être propriétaire de salon pour créer un salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            $salonData = $request->validated();
            $salonData['id_owner'] = $owner->id_owner;

            // Vérifier si un salon avec les mêmes coordonnées existe déjà pour ce propriétaire
            if (isset($salonData['latitude']) && isset($salonData['longitude'])) {
                $existingSalon = Salon::where('id_owner', $owner->id_owner)
                    ->where('latitude', $salonData['latitude'])
                    ->where('longitude', $salonData['longitude'])
                    ->first();

                if ($existingSalon) {
                    // Log échec: doublons de coordonnées
                    SystemLog::create([
                        'id_user' => $user->id_user,
                        'action_type' => 'salon_creation_failed',
                        'table_name' => 'salons',
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Vous avez déjà un salon aux mêmes coordonnées (latitude/longitude)',
                        'error_code' => 'DUPLICATE_SALON_LOCATION',
                    ], 409);
                }
            }

            $salonData['is_active'] = true;
            $salonData['status'] = 'PENDING';
            $salonData['rating'] = 0;
            $salonData['total_reviews'] = 0;

            $salon = Salon::create($salonData);

            // Log succès: création du salon
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'create',
                'description' => 'Salon créé: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $salon->id_salon,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'salon_created',
                'table_name' => 'salons',
                'record_id' => $salon->id_salon,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon créé avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon->load('salon_owner')),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            // Log erreur: exception lors de la création
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'create',
                'description' => 'Erreur lors de la création du salon: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_creation_error',
                'table_name' => 'salons',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du salon',
                'error_code' => 'CREATE_SALON_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update salon information
     * PUT /api/salons/{id}
     */
    public function update($id, UpdateSalonRequest $request): JsonResponse
    {
        try {
            $salon = Salon::find($id);
            $user = Auth::user();

            if (!$salon) {
                // Log: salon non trouvé
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action_type' => 'salon_update_failed',
                    'table_name' => 'salons',
                    'record_id' => $id,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            $owner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$owner || $salon->id_owner !== $owner->id_owner) {
                // Log: accès non autorisé
                ActivityLog::create([
                    'log_name' => 'salon',
                    'action' => 'update',
                    'description' => 'Tentative de modification non autorisée du salon: ' . $salon->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\Salon',
                    'subject_id' => $salon->id_salon,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $salonData = $request->validated();
            $salon->update($salonData);

            // Log succès: mise à jour du salon
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'update',
                'description' => 'Salon mis à jour: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $salon->id_salon,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'salon_updated',
                'table_name' => 'salons',
                'record_id' => $salon->id_salon,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon mis à jour avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon->refresh()),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            // Log erreur: exception lors de la mise à jour
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'update',
                'description' => 'Erreur lors de la mise à jour du salon: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_update_error',
                'table_name' => 'salons',
                'record_id' => $id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du salon',
                'error_code' => 'UPDATE_SALON_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete (deactivate) salon
     * DELETE /api/salons/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $salon = Salon::find($id);
            $user = Auth::user();

            if (!$salon) {
                // Log: salon non trouvé
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action_type' => 'salon_delete_failed',
                    'table_name' => 'salons',
                    'record_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            $owner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$owner || $salon->id_owner !== $owner->id_owner) {
                // Log: accès non autorisé
                ActivityLog::create([
                    'log_name' => 'salon',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression non autorisée du salon: ' . $salon->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\Salon',
                    'subject_id' => $salon->id_salon,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à supprimer ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Soft delete by deactivating
            $salon->update([
                'is_active' => false,
                'status' => 'SUSPENDED',
            ]);

            // Log succès: suppression du salon
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'delete',
                'description' => 'Salon désactivé: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $salon->id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'salon_deleted',
                'table_name' => 'salons',
                'record_id' => $salon->id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon désactivé avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            // Log erreur: exception lors de la suppression
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'delete',
                'description' => 'Erreur lors de la désactivation du salon: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_delete_error',
                'table_name' => 'salons',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du salon',
                'error_code' => 'DELETE_SALON_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salons for current owner
     * GET /api/salons/owner/my-salons
     */
    public function getOwnedSalons(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $owner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            $salons = $owner->salons()
                ->with('barbers', 'services', 'reviews')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'salons' => $salons->map(fn ($salon) => $this->formatSalonData($salon)),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de vos salons',
                'error_code' => 'FETCH_OWNED_SALONS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salon statistics
     * GET /api/salons/{id}/stats
     */
    public function getStats($id): JsonResponse
    {
        try {
            $salon = Salon::find($id);

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Check authorization
            $user = Auth::user();
            $owner = SalonOwner::where('id_user', $user->id_user)->first();

            if (!$owner || $salon->id_owner !== $owner->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à voir ces statistiques',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $stats = [
                'salon_id' => $salon->id_salon,
                'name' => $salon->name,
                'total_barbers' => $salon->barbers()->count(),
                'total_services' => $salon->services()->count(),
                'total_reviews' => $salon->total_reviews,
                'rating' => $salon->rating,
                'total_reservations' => $salon->reservations()->count(),
                'active_reservations' => $salon->reservations()
                    ->where('status', 'confirmed')
                    ->count(),
                'inventory_items' => $salon->inventories()->count(),
                'status' => $salon->status,
                'is_active' => $salon->is_active,
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error_code' => 'FETCH_STATS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Activate salon
     * POST /api/salons/{id}/activate
     */
    public function activate($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $salon = Salon::find($id);

            // Vérifier que l'utilisateur est admin (vérifie aussi active_roles)
            if (!RoleChecker::hasRole($user, 'admin')) {
                // Log: accès non autorisé (pas admin)
                ActivityLog::create([
                    'log_name' => 'salon',
                    'action' => 'activate',
                    'description' => 'Tentative d\'activation par non-admin du salon ID: ' . $id,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les administrateurs peuvent activer les salons',
                    'error_code' => 'ADMIN_ONLY',
                ], 403);
            }

            if (!$salon) {
                // Log: salon non trouvé
                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action_type' => 'salon_activate_failed',
                    'table_name' => 'salons',
                    'record_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            $salon->update([
                'is_active' => true,
                'status' => 'APPROVED',
            ]);

            // Log succès: activation du salon
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'activate',
                'description' => 'Salon activé par admin: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $salon->id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'salon_activated',
                'table_name' => 'salons',
                'record_id' => $salon->id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon activé avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            // Log erreur: exception lors de l'activation
            ActivityLog::create([
                'log_name' => 'salon',
                'action' => 'activate',
                'description' => 'Erreur lors de l\'activation du salon: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_activate_error',
                'table_name' => 'salons',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'activation du salon',
                'error_code' => 'ACTIVATE_SALON_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format salon data for response
     */
    private function formatSalonData(Salon $salon): array
    {
        return [
            'id_salon' => $salon->id_salon,
            'id_owner' => $salon->id_owner,
            'name' => $salon->name,
            'description' => $salon->description,
            'logo_url' => $salon->logo_url,
            'address' => $salon->address,
            'city' => $salon->city,
            'postal_code' => $salon->postal_code,
            'latitude' => $salon->latitude,
            'longitude' => $salon->longitude,
            'phone' => $salon->phone,
            'email' => $salon->email,
            'website' => $salon->website,
            'currency' => $salon->currency,
            'cancellation_window_hours' => $salon->cancellation_window_hours,
            'is_active' => $salon->is_active,
            'status' => $salon->status,
            'rating' => $salon->rating,
            'total_reviews' => $salon->total_reviews,
            'price_range' => $salon->price_range,
            'capacity' => $salon->capacity ?? null,
            'owner' => $salon->salon_owner ? [
                'id_owner' => $salon->salon_owner->id_owner,
                'business_name' => $salon->salon_owner->business_name,
                'verified' => $salon->salon_owner->verified,
            ] : null,
            'barbers_count' => $salon->barbers()->count(),
            'services_count' => $salon->services()->count(),
            'created_at' => $salon->created_at,
            'updated_at' => $salon->updated_at,
        ];
    }

    /**
     * Récupérer toutes les images du salon
     * GET /api/salons/{id}/images
     */
    public function getImages($id): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);
            
            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $images = SalonImage::where('id_salon', $id)
                ->orderBy('display_order')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Images du salon récupérées',
                'data' => $images,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des images',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Uploader une image du salon (fichier)
     * POST /api/salons/{id}/images
     */
    public function uploadImages($id, Request $request): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);
            
            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'images' => 'required|array',
                'images.*' => 'required|file|image|max:5120', // 5MB max
                'alt_text' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_logo' => 'nullable|boolean',
                'is_cover' => 'nullable|boolean',
            ]);

            // Vérifier le nombre d'images existantes
            $existingImagesCount = SalonImage::where('id_salon', $id)->count();
            $newImagesCount = count($request->file('images'));
            $totalImages = $existingImagesCount + $newImagesCount;

            if ($totalImages > 6) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite de 6 photos par salon atteinte',
                    'data' => [
                        'existing_images' => $existingImagesCount,
                        'max_allowed' => 6,
                        'remaining_slots' => 6 - $existingImagesCount,
                    ],
                ], 422);
            }

            $uploadedImages = [];

            foreach ($request->file('images') as $file) {
                // Lire le fichier et le convertir en base64
                $fileContent = file_get_contents($file->getRealPath());
                $base64Image = base64_encode($fileContent);

                // Uploader sur Cloudinary
                $uploadResponse = $this->uploadImageToCloudinary($base64Image, "barbero/salons/{$id}");

                // Créer l'entrée dans la base de données
                $maxOrder = SalonImage::where('id_salon', $id)->max('display_order') ?? -1;

                $image = SalonImage::create([
                    'id_salon' => $id,
                    'image_url' => $uploadResponse['url'],
                    'public_id' => $uploadResponse['public_id'],
                    'alt_text' => $request->input('alt_text'),
                    'description' => $request->input('description'),
                    'display_order' => $maxOrder + 1,
                    'is_logo' => $request->boolean('is_logo'),
                    'is_cover' => $request->boolean('is_cover'),
                ]);

                $uploadedImages[] = $image;
            }

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_IMAGES_UPLOADED',
                'description' => 'Uploaded ' . count($uploadedImages) . ' image(s) for salon ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => count($uploadedImages) . ' image(s) uploadée(s) avec succès',
                'data' => $uploadedImages,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload des images',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Uploader une image du salon (base64)
     * POST /api/salons/{id}/images/base64
     */
    public function uploadBase64($id, Request $request): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);
            
            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'image' => 'required|string',
                'alt_text' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'is_logo' => 'nullable|boolean',
                'is_cover' => 'nullable|boolean',
            ]);

            // Vérifier le nombre d'images existantes
            $existingImagesCount = SalonImage::where('id_salon', $id)->count();
            if ($existingImagesCount >= 6) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite de 6 photos par salon atteinte',
                    'data' => [
                        'existing_images' => $existingImagesCount,
                        'max_allowed' => 6,
                        'remaining_slots' => 0,
                    ],
                ], 422);
            }

            $base64ImageData = $request->input('image');

            // Upload to Cloudinary
            $uploadResponse = $this->uploadImageToCloudinary($base64ImageData, "barbero/salons/{$id}");

            // Créer l'entrée dans la base de données
            $maxOrder = SalonImage::where('id_salon', $id)->max('display_order') ?? -1;

            $image = SalonImage::create([
                'id_salon' => $id,
                'image_url' => $uploadResponse['url'],
                'public_id' => $uploadResponse['public_id'],
                'alt_text' => $request->input('alt_text'),
                'description' => $request->input('description'),
                'display_order' => $maxOrder + 1,
                'is_logo' => $request->boolean('is_logo'),
                'is_cover' => $request->boolean('is_cover'),
            ]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_IMAGE_UPLOADED_BASE64',
                'description' => 'Uploaded image (base64) for salon ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploadée avec succès',
                'data' => $image,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'upload de l\'image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Uploader une nouvelle image et la définir comme logo du salon
     * POST /api/salons/{id}/images/upload-logo
     */
    public function uploadLogoImage($id, Request $request): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);
            $user = Auth::user();

            // Vérifier que l'utilisateur est propriétaire du salon
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'image' => 'required|string',
                'alt_text' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            // Vérifier le nombre d'images existantes
            $existingImagesCount = SalonImage::where('id_salon', $id)->count();
            if ($existingImagesCount >= 6) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite de 6 photos par salon atteinte',
                    'data' => [
                        'existing_images' => $existingImagesCount,
                        'max_allowed' => 6,
                        'remaining_slots' => 0,
                    ],
                ], 422);
            }

            $base64ImageData = $request->input('image');

            // Upload to Cloudinary
            $uploadResponse = $this->uploadImageToCloudinary($base64ImageData, "barbero/salons/{$id}");

            // Enlever le flag logo des autres images
            SalonImage::where('id_salon', $id)->update(['is_logo' => false]);

            // Créer l'entrée dans la base de données avec is_logo = true
            $maxOrder = SalonImage::where('id_salon', $id)->max('display_order') ?? -1;

            $image = SalonImage::create([
                'id_salon' => $id,
                'image_url' => $uploadResponse['url'],
                'public_id' => $uploadResponse['public_id'],
                'alt_text' => $request->input('alt_text'),
                'description' => $request->input('description'),
                'display_order' => $maxOrder + 1,
                'is_logo' => true, // Définir comme logo directement
                'is_cover' => false,
            ]);

            // Mettre à jour le logo_url du salon
            $salon->update(['logo_url' => $image->image_url]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_LOGO_UPLOADED',
                'description' => 'Uploaded and set as logo image for salon ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Logo du salon ajouté avec succès',
                'data' => $image,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du logo',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Uploader une nouvelle image et la définir comme photo de couverture du salon
     * POST /api/salons/{id}/images/upload-cover
     */
    public function uploadCoverImage($id, Request $request): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);
            $user = Auth::user();

            // Vérifier que l'utilisateur est propriétaire du salon
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'image' => 'required|string',
                'alt_text' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            // Vérifier le nombre d'images existantes
            $existingImagesCount = SalonImage::where('id_salon', $id)->count();
            if ($existingImagesCount >= 6) {
                return response()->json([
                    'success' => false,
                    'message' => 'Limite de 6 photos par salon atteinte',
                    'data' => [
                        'existing_images' => $existingImagesCount,
                        'max_allowed' => 6,
                        'remaining_slots' => 0,
                    ],
                ], 422);
            }

            $base64ImageData = $request->input('image');

            // Upload to Cloudinary
            $uploadResponse = $this->uploadImageToCloudinary($base64ImageData, "barbero/salons/{$id}");

            // Enlever le flag cover des autres images
            SalonImage::where('id_salon', $id)->update(['is_cover' => false]);

            // Créer l'entrée dans la base de données avec is_cover = true
            $maxOrder = SalonImage::where('id_salon', $id)->max('display_order') ?? -1;

            $image = SalonImage::create([
                'id_salon' => $id,
                'image_url' => $uploadResponse['url'],
                'public_id' => $uploadResponse['public_id'],
                'alt_text' => $request->input('alt_text'),
                'description' => $request->input('description'),
                'display_order' => $maxOrder + 1,
                'is_logo' => false,
                'is_cover' => true, // Définir comme cover directement
            ]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_COVER_UPLOADED',
                'description' => 'Uploaded and set as cover image for salon ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Photo de couverture du salon ajoutée avec succès',
                'data' => $image,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de la photo de couverture',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mettre à jour les informations d'une image
     * PUT /api/salons/{id}/images/{imageId}
     */
    public function updateImage($id, $imageId, Request $request): JsonResponse
    {
        try {
            // Valider imageId
            if (!is_numeric($imageId) || (int)$imageId <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID image invalide',
                ], 400);
            }

            $salon = Salon::findOrFail($id);
            $image = SalonImage::where('id_salon', $id)->where('id_salon_image', $imageId)->firstOrFail();

            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'alt_text' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
            ]);

            $image->update($request->only(['alt_text', 'description']));

            return response()->json([
                'success' => true,
                'message' => 'Image mise à jour avec succès',
                'data' => $image,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Supprimer une image du salon
     * DELETE /api/salons/{id}/images/{imageId}
     */
    public function deleteImage($id, $imageId, Request $request): JsonResponse
    {
        try {
            // Valider imageId
            if (!is_numeric($imageId) || (int)$imageId <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID image invalide',
                ], 400);
            }

            $salon = Salon::findOrFail($id);
            $image = SalonImage::where('id_salon', $id)->where('id_salon_image', $imageId)->firstOrFail();

            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            // Supprimer de Cloudinary
            $this->deleteImageFromCloudinary($image->public_id);

            // Supprimer de la base de données
            $image->delete();

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_IMAGE_DELETED',
                'description' => 'Deleted image for salon ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'image',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Réordonner les images du salon
     * PUT /api/salons/{id}/images/reorder
     */
    public function reorderImages($id, Request $request): JsonResponse
    {
        try {
            $salon = Salon::findOrFail($id);

            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            $request->validate([
                'images' => 'required|array',
                'images.*.id' => 'required|integer',
                'images.*.order' => 'required|integer',
            ]);

            foreach ($request->input('images') as $imageData) {
                SalonImage::where('id_salon', $id)
                    ->where('id_salon_image', $imageData['id'])
                    ->update(['display_order' => $imageData['order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ordre des images mis à jour',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réorganisation des images',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Définir une image comme logo du salon
     * POST /api/salons/{id}/images/{imageId}/set-logo
     */
    public function setLogoImage($id, $imageId, Request $request): JsonResponse
    {
        try {
            // Valider imageId
            if (!is_numeric($imageId) || (int)$imageId <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID image invalide',
                ], 400);
            }

            $salon = Salon::findOrFail($id);
            $image = SalonImage::where('id_salon', $id)->where('id_salon_image', $imageId)->firstOrFail();

            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            // Enlever le flag logo des autres images
            SalonImage::where('id_salon', $id)->update(['is_logo' => false]);

            // Ajouter le flag logo à cette image
            $image->update(['is_logo' => true]);

            // Mettre à jour le logo_url du salon
            $salon->update(['logo_url' => $image->image_url]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_LOGO_UPDATED',
                'description' => 'Updated salon logo for ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Logo du salon mis à jour',
                'data' => $image,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du logo',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Définir une image comme couverture du salon
     * POST /api/salons/{id}/images/{imageId}/set-cover
     */
    public function setCoverImage($id, $imageId, Request $request): JsonResponse
    {
        try {
            // Valider imageId
            if (!is_numeric($imageId) || (int)$imageId <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID image invalide',
                ], 400);
            }

            $salon = Salon::findOrFail($id);
            $image = SalonImage::where('id_salon', $id)->where('id_salon_image', $imageId)->firstOrFail();

            // Vérifier que l'utilisateur est propriétaire du salon
            $user = Auth::user();
            if ($salon->id_owner !== $user->salon_owner?->id_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé',
                ], 403);
            }

            // Enlever le flag cover des autres images
            SalonImage::where('id_salon', $id)->update(['is_cover' => false]);

            // Ajouter le flag cover à cette image
            $image->update(['is_cover' => true]);

            ActivityLog::create([
                'id_user' => $user->id_user,
                'action' => 'SALON_COVER_UPDATED',
                'description' => 'Updated salon cover for ' . $salon->name,
                'status' => 'success',
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Couverture du salon mise à jour',
                'data' => $image,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la couverture',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload an image to Cloudinary
     * @param string $base64ImageData Base64 encoded image data (with or without data: prefix)
     * @param string $folder Cloudinary folder path
     * @return array Array with 'url' and 'public_id' keys
     */
    private function uploadImageToCloudinary(string $base64ImageData, string $folder = 'barbero/salons'): array
    {
        try {
            // Extract base64 data from data URI if it has the prefix
            $base64Only = $base64ImageData;
            if (strpos($base64ImageData, 'data:') === 0) {
                if (strpos($base64ImageData, ',') === false) {
                    throw new \Exception('Invalid base64 data URI format - missing comma separator');
                }
                $parts = explode(',', $base64ImageData, 2);
                if (!isset($parts[1]) || empty($parts[1])) {
                    throw new \Exception('Invalid base64 data URI - no data after comma');
                }
                $base64Only = $parts[1];
            }

            // Decode base64 to binary
            $imageData = base64_decode($base64Only, true);
            if ($imageData === false || empty($imageData)) {
                throw new \Exception('Failed to decode base64 image data');
            }

            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'barbero_salon_');
            if ($tempFile === false) {
                throw new \Exception('Failed to create temporary file');
            }

            // Write image data to temporary file
            $bytesWritten = file_put_contents($tempFile, $imageData);
            if ($bytesWritten === false || $bytesWritten === 0) {
                @unlink($tempFile);
                throw new \Exception('Failed to write image data to temporary file');
            }

            try {
                // Validate Cloudinary configuration
                $cloudName = config('filesystems.disks.cloudinary.cloud');
                $apiKey = config('filesystems.disks.cloudinary.key');
                $apiSecret = config('filesystems.disks.cloudinary.secret');

                if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
                    throw new \Exception('Cloudinary configuration incomplete');
                }

                // Configure Cloudinary SDK
                \Cloudinary\Configuration\Configuration::instance([
                    'cloud' => [
                        'cloud_name' => $cloudName,
                        'api_key' => $apiKey,
                        'api_secret' => $apiSecret,
                    ]
                ]);

                // Create Cloudinary instance
                $cloudinary = new \Cloudinary\Cloudinary([
                    'cloud' => [
                        'cloud_name' => $cloudName,
                        'api_key' => $apiKey,
                        'api_secret' => $apiSecret,
                    ]
                ]);

                // Upload to Cloudinary using UploadApi
                $uploadResponse = $cloudinary->uploadApi()->upload($tempFile, [
                    'folder' => $folder,
                    'resource_type' => 'auto',
                    'quality' => 'auto',
                    'fetch_format' => 'auto',
                ]);

                if (empty($uploadResponse)) {
                    throw new \Exception('Cloudinary upload returned empty response');
                }

                // Extract secure URL from response
                $secureUrl = $uploadResponse['secure_url'] ?? null;
                $publicId = $uploadResponse['public_id'] ?? null;

                if (empty($secureUrl) || empty($publicId)) {
                    throw new \Exception('Cloudinary response missing secure_url or public_id field');
                }

                return [
                    'url' => $secureUrl,
                    'public_id' => $publicId,
                ];
            } finally {
                // Always clean up temporary file
                @unlink($tempFile);
            }
        } catch (\Exception $e) {
            \Log::error('Cloudinary upload failed', [
                'error' => $e->getMessage(),
                'folder' => $folder,
            ]);
            throw new \Exception('Erreur lors de l\'upload vers Cloudinary: ' . $e->getMessage());
        }
    }

    /**
     * Delete an image from Cloudinary
     * @param string $publicId Cloudinary public ID
     */
    private function deleteImageFromCloudinary(string $publicId): void
    {
        try {
            // Validate Cloudinary configuration
            $cloudName = config('filesystems.disks.cloudinary.cloud');
            $apiKey = config('filesystems.disks.cloudinary.key');
            $apiSecret = config('filesystems.disks.cloudinary.secret');

            if (empty($cloudName) || empty($apiKey) || empty($apiSecret)) {
                throw new \Exception('Cloudinary configuration incomplete');
            }

            // Configure Cloudinary SDK
            \Cloudinary\Configuration\Configuration::instance([
                'cloud' => [
                    'cloud_name' => $cloudName,
                    'api_key' => $apiKey,
                    'api_secret' => $apiSecret,
                ]
            ]);

            // Create Cloudinary instance
            $cloudinary = new \Cloudinary\Cloudinary([
                'cloud' => [
                    'cloud_name' => $cloudName,
                    'api_key' => $apiKey,
                    'api_secret' => $apiSecret,
                ]
            ]);

            // Delete from Cloudinary
            $cloudinary->uploadApi()->destroy($publicId);
        } catch (\Exception $e) {
            \Log::error('Cloudinary delete failed', [
                'error' => $e->getMessage(),
                'public_id' => $publicId,
            ]);
            // Don't throw - silently fail for deletes
        }
    }
}
