<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Salon;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ServicesController extends Controller
{
    /**
     * List all services for a salon
     * GET /api/salons/{id_salon}/services
     */
    public function index($id_salon): JsonResponse
    {
        try {
            $salon = Salon::find($id_salon);

            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            $services = Service::where('id_salon', $id_salon)
                ->with('service_category', 'barbers')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Services récupérés avec succès',
                'data' => [
                    'services' => $services->map(fn($service) => $this->formatServiceData($service)),
                    'total' => $services->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_list_error',
                'table_name' => 'services',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'error_code' => 'LIST_SERVICES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific service
     * GET /api/services/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $service = Service::with('service_category', 'barbers', 'salon')->find($id);

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Service récupéré avec succès',
                'data' => [
                    'service' => $this->formatServiceData($service),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_show_error',
                'table_name' => 'services',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du service',
                'error_code' => 'SHOW_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new service
     * POST /api/salons/{id_salon}/services
     */
    public function store($id_salon, CreateServiceRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $salon = Salon::find($id_salon);

            // Vérify salon exists
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'error_code' => 'SALON_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'service',
                    'action' => 'create',
                    'description' => 'Tentative de création de service par non-propriétaire du salon: ' . $salon->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à créer un service pour ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Create service
            $service = Service::create([
                'id_salon' => $id_salon,
                'name' => $request->name,
                'description' => $request->description,
                'duration' => $request->duration,
                'price' => $request->price,
                'id_category' => $request->id_category,
                'gender_target' => $request->gender_target,
                'skill_level_required' => $request->skill_level_required ?? 'regular',
                'buffer_before_minutes' => $request->buffer_before_minutes ?? 0,
                'buffer_after_minutes' => $request->buffer_after_minutes ?? 0,
                'is_active' => $request->is_active ?? true,
                'popularity_score' => $request->popularity_score ?? 0,
            ]);

            $service->load('service_category', 'barbers');

            // Log success
            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'create',
                'description' => 'Service créé: ' . $service->name . ' pour le salon: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Service',
                'subject_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_created',
                'table_name' => 'services',
                'record_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service créé avec succès',
                'data' => [
                    'service' => $this->formatServiceData($service),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'create',
                'description' => 'Erreur lors de la création du service: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Salon',
                'subject_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_create_error',
                'table_name' => 'services',
                'record_id' => null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du service',
                'error_code' => 'CREATE_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a service
     * PUT /api/services/{id}
     */
    public function update($id, UpdateServiceRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $service = Service::with('salon')->find($id);

            // Verify service exists
            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $service->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'service',
                    'action' => 'update',
                    'description' => 'Tentative de modification de service par non-propriétaire: ' . $service->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\Service',
                    'subject_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier ce service',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Update service
            $service->update($request->validated());
            $service->load('service_category', 'barbers');

            // Log success
            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'update',
                'description' => 'Service modifié: ' . $service->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Service',
                'subject_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_updated',
                'table_name' => 'services',
                'record_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service modifié avec succès',
                'data' => [
                    'service' => $this->formatServiceData($service),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'update',
                'description' => 'Erreur lors de la modification du service: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Service',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_update_error',
                'table_name' => 'services',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification du service',
                'error_code' => 'UPDATE_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a service (soft delete - set is_active to false)
     * DELETE /api/services/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $service = Service::with('salon')->find($id);

            // Verify service exists
            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé',
                    'error_code' => 'SERVICE_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $service->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'service',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression de service par non-propriétaire: ' . $service->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\Service',
                    'subject_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à supprimer ce service',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Soft delete service
            $service->update(['is_active' => false]);

            // Log success
            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'delete',
                'description' => 'Service supprimé: ' . $service->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Service',
                'subject_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_deleted',
                'table_name' => 'services',
                'record_id' => $service->id_service,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Service supprimé avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service',
                'action' => 'delete',
                'description' => 'Erreur lors de la suppression du service: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\Service',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_delete_error',
                'table_name' => 'services',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du service',
                'error_code' => 'DELETE_SERVICE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format service data for response
     */
    private function formatServiceData($service)
    {
        return [
            'id_service' => $service->id_service,
            'id_salon' => $service->id_salon,
            'name' => $service->name,
            'description' => $service->description,
            'duration' => $service->duration,
            'price' => $service->price,
            'id_category' => $service->id_category,
            'category' => [
                'id_category' => $service->service_category?->id_category,
                'name' => $service->service_category?->name,
                'icon_url' => $service->service_category?->icon_url,
            ],
            'gender_target' => $service->gender_target,
            'skill_level_required' => $service->skill_level_required,
            'buffer_before_minutes' => $service->buffer_before_minutes,
            'buffer_after_minutes' => $service->buffer_after_minutes,
            'is_active' => $service->is_active,
            'popularity_score' => $service->popularity_score,
            'barbers_count' => $service->barbers->count(),
            'barbers' => $service->barbers->map(fn($barber) => [
                'id_barber' => $barber->id_barber,
                'business_name' => $barber->business_name,
                'pivot' => [
                    'rating' => $barber->pivot->rating,
                    'review_count' => $barber->pivot->review_count,
                    'is_preferred' => $barber->pivot->is_preferred,
                    'proficiency_level' => $barber->pivot->proficiency_level,
                ],
            ]),
            'created_at' => $service->created_at,
            'updated_at' => $service->updated_at,
        ];
    }
}
