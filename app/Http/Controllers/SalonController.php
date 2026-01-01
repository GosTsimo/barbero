<?php

namespace App\Http\Controllers;

use App\Models\Salon;
use App\Models\SalonOwner;
use App\Http\Requests\CreateSalonRequest;
use App\Http\Requests\UpdateSalonRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                return response()->json([
                    'success' => false,
                    'message' => 'Vous devez être propriétaire de salon pour créer un salon',
                    'error_code' => 'NOT_SALON_OWNER',
                ], 403);
            }

            $salonData = $request->validated();
            $salonData['id_owner'] = $owner->id_owner;
            $salonData['is_active'] = true;
            $salonData['status'] = 'active';
            $salonData['rating'] = 0;
            $salonData['total_reviews'] = 0;

            $salon = Salon::create($salonData);

            return response()->json([
                'success' => true,
                'message' => 'Salon créé avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon->load('salon_owner')),
                ],
            ], 201);
        } catch (\Exception $e) {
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
                    'message' => 'Vous n\'êtes pas autorisé à modifier ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $salonData = $request->validated();
            $salon->update($salonData);

            return response()->json([
                'success' => true,
                'message' => 'Salon mis à jour avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon->refresh()),
                ],
            ]);
        } catch (\Exception $e) {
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
                    'message' => 'Vous n\'êtes pas autorisé à supprimer ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Soft delete by deactivating
            $salon->update([
                'is_active' => false,
                'status' => 'inactive',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon désactivé avec succès',
            ]);
        } catch (\Exception $e) {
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
                    'message' => 'Vous n\'êtes pas autorisé à activer ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $salon->update([
                'is_active' => true,
                'status' => 'active',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Salon activé avec succès',
                'data' => [
                    'salon' => $this->formatSalonData($salon),
                ],
            ]);
        } catch (\Exception $e) {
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
}
