<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\ListServicesRequest;
use App\Http\Requests\API\V1\SalonOwner\CreateServiceRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    /**
     * Helper method to get the salon for authenticated salon owner
     * 
     * @param int|null $salonId Optional salon ID
     * @return \App\Models\Salon|null
     */
    private function getAuthenticatedSalon($salonId = null)
    {
        $user = auth('sanctum')->user();
        
        if (!$user) {
            return null;
        }

        // Get salon owner record via id_user
        $salonOwner = DB::table('salon_owners')
            ->where('id_user', $user->id_user)
            ->first();

        if (!$salonOwner) {
            return null;
        }

        // Get salon via id_owner
        if ($salonId) {
            return DB::table('salons')
                ->where('id_salon', $salonId)
                ->where('id_owner', $salonOwner->id_owner)
                ->first();
        } else {
            return DB::table('salons')
                ->where('id_owner', $salonOwner->id_owner)
                ->first();
        }
    }

    /**
     * List all services for the authenticated salon owner
     * Supports filtering, searching and pagination
     * 
     * @param ListServicesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getServices(ListServicesRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Build the query
            $query = Service::where('id_salon', $salon->id_salon)
                ->with('service_category');

            // Apply search filter
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%$search%")
                      ->orWhere('description', 'LIKE', "%$search%");
                });
            }

            // Apply category filter
            if ($request->has('category_id') && $request->category_id) {
                $query->where('id_category', $request->category_id);
            }

            // Apply status filter
            if ($request->has('status') && $request->status !== 'all') {
                if ($request->status === 'active') {
                    $query->where('is_active', 1);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', 0);
                }
            }

            // Apply sorting
            $sortBy = $request->input('sort_by', 'created_at');
            $sortDirection = $request->input('sort_direction', 'desc');
            $query->orderBy($sortBy, $sortDirection);

            // Paginate results
            $perPage = $request->input('per_page', 15);
            $services = $query->paginate($perPage);

            Log::info('Services listed by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'total' => $services->total()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Services récupérés avec succès',
                'data' => [
                    'services' => $services->items(),
                    'pagination' => [
                        'total' => $services->total(),
                        'per_page' => $services->perPage(),
                        'current_page' => $services->currentPage(),
                        'last_page' => $services->lastPage(),
                        'from' => $services->firstItem(),
                        'to' => $services->lastItem(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getServices: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get details of a specific service
     * 
     * @param int $serviceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getServiceDetails($serviceId, Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get the service and verify ownership
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salon->id_salon)
                ->with(['service_category', 'barbers', 'lookbook_posts'])
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get service variants
            $variants = DB::table('service_variants')
                ->where('service_id', $serviceId)
                ->where('is_active', 1)
                ->orderBy('display_order')
                ->get();

            // Get service features
            $features = DB::table('service_features')
                ->where('service_id', $serviceId)
                ->get();

            Log::info('Service details retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'id_service' => $serviceId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Détails du service récupérés avec succès',
                'data' => [
                    'service' => $service,
                    'variants' => $variants,
                    'features' => $features,
                    'barber_count' => $service->barbers->count(),
                    'lookbook_posts_count' => $service->lookbook_posts->count(),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getServiceDetails: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'service_id' => $serviceId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails du service',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Create a new service for the authenticated salon owner
     * 
     * @param CreateServiceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createService(CreateServiceRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Create the service
            $serviceId = DB::table('services')->insertGetId([
                'id_salon' => $salon->id_salon,
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'duration' => $request->input('duration'),
                'price' => $request->input('price'),
                'id_category' => $request->input('id_category'),
                'gender_target' => $request->input('gender_target', 'unisex'),
                'skill_level_required' => $request->input('skill_level_required', 'regular'),
                'buffer_before_minutes' => $request->input('buffer_before_minutes', 0),
                'buffer_after_minutes' => $request->input('buffer_after_minutes', 0),
                'is_active' => (bool)$request->input('is_active', true),
                'popularity_score' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the activity
            Log::info('New service created by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'id_service' => $serviceId,
                'service_name' => $request->input('name'),
                'action' => 'create_service'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'services',
                'record_id' => $serviceId,
                'action' => 'create',
                'new_values' => json_encode([
                    'name' => $request->input('name'),
                    'price' => $request->input('price'),
                    'duration' => $request->input('duration'),
                ]),
                'description' => 'Nouveau service créé',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            $service = Service::find($serviceId);

            return response()->json([
                'success' => true,
                'message' => 'Service créé avec succès',
                'data' => $service,
                'timestamp' => now()
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors(),
                'timestamp' => now()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in createService: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du service',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update an existing service
     * 
     * @param int $serviceId
     * @param UpdateServiceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateService($serviceId, UpdateServiceRequest $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get the service and verify ownership
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salon->id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Store old values for audit trail
            $oldValues = [
                'name' => $service->name,
                'price' => $service->price,
                'duration' => $service->duration,
                'is_active' => $service->is_active,
            ];

            // Update the service
            $updateData = $request->validated();
            $updateData['updated_at'] = now();
            
            DB::table('services')
                ->where('id_service', $serviceId)
                ->update($updateData);

            // Log the activity
            Log::info('Service updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'id_service' => $serviceId,
                'changes' => array_filter($updateData),
                'action' => 'update_service'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'services',
                'record_id' => $serviceId,
                'action' => 'update',
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($updateData),
                'description' => 'Service mis à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            $updatedService = Service::find($serviceId);

            return response()->json([
                'success' => true,
                'message' => 'Service mis à jour avec succès',
                'data' => $updatedService,
                'timestamp' => now()
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors(),
                'timestamp' => now()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateService: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'service_id' => $serviceId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du service',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Delete (soft delete) a service
     * 
     * @param int $serviceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteService($serviceId, Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get the service and verify ownership
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salon->id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Soft delete the service
            DB::table('services')
                ->where('id_service', $serviceId)
                ->update([
                    'deleted_at' => now(),
                    'updated_at' => now()
                ]);

            // Log the activity
            Log::info('Service deleted by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'id_service' => $serviceId,
                'service_name' => $service->name,
                'action' => 'delete_service'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'services',
                'record_id' => $serviceId,
                'action' => 'delete',
                'old_values' => json_encode([
                    'id_service' => $service->id_service,
                    'name' => $service->name,
                    'price' => $service->price,
                ]),
                'description' => 'Service supprimé',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Service supprimé avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in deleteService: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'service_id' => $serviceId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du service',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Toggle the status (active/inactive) of a service
     * 
     * @param int $serviceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleServiceStatus($serviceId, Request $request)
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get authenticated salon (with optional salon_id parameter)
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get the service and verify ownership
            $service = Service::where('id_service', $serviceId)
                ->where('id_salon', $salon->id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Toggle the status
            $newStatus = !$service->is_active;
            
            DB::table('services')
                ->where('id_service', $serviceId)
                ->update([
                    'is_active' => $newStatus,
                    'updated_at' => now()
                ]);

            // Log the activity
            Log::info('Service status toggled by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'id_service' => $serviceId,
                'old_status' => $service->is_active,
                'new_status' => $newStatus,
                'action' => 'toggle_service_status'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'services',
                'record_id' => $serviceId,
                'action' => 'update',
                'old_values' => json_encode(['is_active' => $service->is_active]),
                'new_values' => json_encode(['is_active' => $newStatus]),
                'description' => 'Statut du service modifié',
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            $updatedService = Service::find($serviceId);

            return response()->json([
                'success' => true,
                'message' => $newStatus ? 'Service activé avec succès' : 'Service désactivé avec succès',
                'data' => [
                    'id_service' => $updatedService->id_service,
                    'name' => $updatedService->name,
                    'is_active' => (bool)$updatedService->is_active,
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in toggleServiceStatus: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'service_id' => $serviceId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement du statut du service',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
