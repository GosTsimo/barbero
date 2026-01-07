<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Utils\RoleChecker;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateServiceCategoryRequest;
use App\Http\Requests\UpdateServiceCategoryRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ServiceCategoryController extends Controller
{
    /**
     * List all service categories
     * GET /api/service-categories
     */
    public function index(): JsonResponse
    {
        try {
            $categories = ServiceCategory::orderBy('display_order', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Catégories récupérées avec succès',
                'data' => [
                    'categories' => $categories->map(fn($category) => $this->formatCategoryData($category)),
                    'total' => $categories->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_category_list_error',
                'table_name' => 'service_categories',
                'record_id' => null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des catégories',
                'error_code' => 'LIST_CATEGORIES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific service category
     * GET /api/service-categories/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $category = ServiceCategory::with('services')->find($id);

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catégorie non trouvée',
                    'error_code' => 'CATEGORY_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Catégorie récupérée avec succès',
                'data' => [
                    'category' => $this->formatCategoryData($category),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_category_show_error',
                'table_name' => 'service_categories',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la catégorie',
                'error_code' => 'SHOW_CATEGORY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new service category
     * POST /api/service-categories
     * Admin only
     */
    public function store(CreateServiceCategoryRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();

            // Verify user is admin (vérifie aussi active_roles)
            if (!RoleChecker::hasRole($user, 'admin')) {
                ActivityLog::create([
                    'log_name' => 'service_category',
                    'action' => 'create',
                    'description' => 'Tentative de création de catégorie par non-admin',
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les administrateurs peuvent créer des catégories',
                    'error_code' => 'ADMIN_ONLY',
                ], 403);
            }

            // Create category
            $category = ServiceCategory::create([
                'name' => $request->name,
                'description' => $request->description,
                'icon_url' => $request->icon_url,
                'display_order' => $request->display_order,
                'is_active' => $request->is_active ?? true,
            ]);

            // Log success
            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'create',
                'description' => 'Catégorie créée: ' . $category->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\ServiceCategory',
                'subject_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_category_created',
                'table_name' => 'service_categories',
                'record_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie créée avec succès',
                'data' => [
                    'category' => $this->formatCategoryData($category),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'create',
                'description' => 'Erreur lors de la création de la catégorie: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_category_create_error',
                'table_name' => 'service_categories',
                'record_id' => null,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la catégorie',
                'error_code' => 'CREATE_CATEGORY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a service category
     * PUT /api/service-categories/{id}
     * Admin only
     */
    public function update($id, UpdateServiceCategoryRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $category = ServiceCategory::find($id);

            // Verify category exists
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catégorie non trouvée',
                    'error_code' => 'CATEGORY_NOT_FOUND',
                ], 404);
            }

            // Verify user is admin (vérifie aussi active_roles)
            if (!RoleChecker::hasRole($user, 'admin')) {
                ActivityLog::create([
                    'log_name' => 'service_category',
                    'action' => 'update',
                    'description' => 'Tentative de modification de catégorie par non-admin: ' . $category->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\ServiceCategory',
                    'subject_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les administrateurs peuvent modifier les catégories',
                    'error_code' => 'ADMIN_ONLY',
                ], 403);
            }

            // Update category
            $category->update($request->validated());

            // Log success
            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'update',
                'description' => 'Catégorie modifiée: ' . $category->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\ServiceCategory',
                'subject_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_category_updated',
                'table_name' => 'service_categories',
                'record_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie modifiée avec succès',
                'data' => [
                    'category' => $this->formatCategoryData($category),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'update',
                'description' => 'Erreur lors de la modification de la catégorie: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\ServiceCategory',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_category_update_error',
                'table_name' => 'service_categories',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification de la catégorie',
                'error_code' => 'UPDATE_CATEGORY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a service category
     * DELETE /api/service-categories/{id}
     * Admin only
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $category = ServiceCategory::find($id);

            // Verify category exists
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catégorie non trouvée',
                    'error_code' => 'CATEGORY_NOT_FOUND',
                ], 404);
            }

            // Verify user is admin (vérifie aussi active_roles)
            if (!RoleChecker::hasRole($user, 'admin')) {
                ActivityLog::create([
                    'log_name' => 'service_category',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression de catégorie par non-admin: ' . $category->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\ServiceCategory',
                    'subject_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Seuls les administrateurs peuvent supprimer les catégories',
                    'error_code' => 'ADMIN_ONLY',
                ], 403);
            }

            // Check if category has services
            $servicesCount = $category->services()->count();
            if ($servicesCount > 0) {
                ActivityLog::create([
                    'log_name' => 'service_category',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression de catégorie avec services: ' . $category->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\ServiceCategory',
                    'subject_id' => $id,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer une catégorie contenant ' . $servicesCount . ' service(s)',
                    'error_code' => 'CATEGORY_HAS_SERVICES',
                    'services_count' => $servicesCount,
                ], 409);
            }

            // Soft delete - set is_active to false
            $category->update(['is_active' => false]);

            // Log success
            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'delete',
                'description' => 'Catégorie supprimée: ' . $category->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\ServiceCategory',
                'subject_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'service_category_deleted',
                'table_name' => 'service_categories',
                'record_id' => $category->id_category,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            ActivityLog::create([
                'log_name' => 'service_category',
                'action' => 'delete',
                'description' => 'Erreur lors de la suppression de la catégorie: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user ?? null,
                'subject_type' => 'App\Models\ServiceCategory',
                'subject_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'service_category_delete_error',
                'table_name' => 'service_categories',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la catégorie',
                'error_code' => 'DELETE_CATEGORY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format category data for response
     */
    private function formatCategoryData($category)
    {
        return [
            'id_category' => $category->id_category,
            'name' => $category->name,
            'description' => $category->description,
            'icon_url' => $category->icon_url,
            'display_order' => $category->display_order,
            'is_active' => $category->is_active,
            'services_count' => $category->services->count(),
            'created_at' => $category->created_at,
        ];
    }
}
