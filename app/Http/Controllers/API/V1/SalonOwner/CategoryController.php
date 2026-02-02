<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\CreateCategoryRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateCategoryRequest;
use App\Http\Requests\API\V1\SalonOwner\ReorderCategoriesRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    /**
     * Get all service categories
     * GET /api/v1/salon-owner/categories
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCategories()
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

            // Get all categories ordered by display_order
            $categories = DB::table('service_categories')
                ->where('is_active', 1)
                ->orderBy('display_order', 'asc')
                ->get();

            Log::info('Categories retrieved by owner', [
                'id_owner' => $user->id_user,
                'total' => $categories->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Catégories récupérées avec succès',
                'data' => [
                    'categories' => $categories,
                    'total' => $categories->count()
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getCategories: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des catégories',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Create a new service category
     * POST /api/v1/salon-owner/categories
     * 
     * @param CreateCategoryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createCategory(CreateCategoryRequest $request)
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

            // Check if user is admin (only admins can create categories)
            $isAdmin = DB::table('role_user')
                ->where('id_user', $user->id_user)
                ->where('role_id', 1) // Admin role ID
                ->exists();

            if (!$isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas la permission de créer des catégories',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            DB::beginTransaction();

            // Get the next display_order
            $maxOrder = DB::table('service_categories')->max('display_order') ?? 0;

            // Create the category
            $categoryId = DB::table('service_categories')->insertGetId([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'icon_url' => $request->input('icon_url'),
                'display_order' => $request->input('display_order', $maxOrder + 1),
                'is_active' => (bool)$request->input('is_active', true),
                'created_at' => now(),
            ]);

            // Log the activity
            Log::info('New category created by admin', [
                'id_user' => $user->id_user,
                'id_category' => $categoryId,
                'category_name' => $request->input('name'),
                'action' => 'create_category'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'service_categories',
                'record_id' => $categoryId,
                'action' => 'create',
                'new_values' => json_encode([
                    'name' => $request->input('name'),
                    'description' => $request->input('description'),
                ]),
                'description' => 'Nouvelle catégorie de service créée',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            $category = DB::table('service_categories')->find($categoryId);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie créée avec succès',
                'data' => $category,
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
            
            Log::error('Error in createCategory: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la catégorie',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update a service category
     * PUT /api/v1/salon-owner/categories/{categoryId}
     * 
     * @param int $categoryId
     * @param UpdateCategoryRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCategory($categoryId, UpdateCategoryRequest $request)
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

            // Check if user is admin
            $isAdmin = DB::table('role_user')
                ->where('id_user', $user->id_user)
                ->where('role_id', 1)
                ->exists();

            if (!$isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas la permission de modifier les catégories',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            // Get the category and verify it exists
            $category = DB::table('service_categories')
                ->where('id_category', $categoryId)
                ->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catégorie non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Store old values for audit trail
            $oldValues = [
                'name' => $category->name,
                'description' => $category->description,
                'is_active' => $category->is_active,
            ];

            // Update the category
            $updateData = array_filter([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'icon_url' => $request->input('icon_url'),
                'display_order' => $request->input('display_order'),
                'is_active' => $request->input('is_active'),
            ], function($value) { return $value !== null; });

            DB::table('service_categories')
                ->where('id_category', $categoryId)
                ->update($updateData);

            // Log the activity
            Log::info('Category updated by admin', [
                'id_user' => $user->id_user,
                'id_category' => $categoryId,
                'changes' => $updateData,
                'action' => 'update_category'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'service_categories',
                'record_id' => $categoryId,
                'action' => 'update',
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode($updateData),
                'description' => 'Catégorie de service mise à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            $updatedCategory = DB::table('service_categories')->find($categoryId);

            return response()->json([
                'success' => true,
                'message' => 'Catégorie mise à jour avec succès',
                'data' => $updatedCategory,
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
            
            Log::error('Error in updateCategory: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'category_id' => $categoryId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la catégorie',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Delete a service category
     * DELETE /api/v1/salon-owner/categories/{categoryId}
     * 
     * @param int $categoryId
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteCategory($categoryId)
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

            // Check if user is admin
            $isAdmin = DB::table('role_user')
                ->where('id_user', $user->id_user)
                ->where('role_id', 1)
                ->exists();

            if (!$isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas la permission de supprimer les catégories',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            // Get the category
            $category = DB::table('service_categories')
                ->where('id_category', $categoryId)
                ->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Catégorie non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if any services use this category
            $servicesCount = DB::table('services')
                ->where('id_category', $categoryId)
                ->count();

            if ($servicesCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Impossible de supprimer cette catégorie car elle contient ' . $servicesCount . ' service(s)',
                    'data' => ['affected_services' => $servicesCount],
                    'timestamp' => now()
                ], 409);
            }

            DB::beginTransaction();

            // Delete the category (set is_active to 0 for soft delete)
            DB::table('service_categories')
                ->where('id_category', $categoryId)
                ->update(['is_active' => 0]);

            // Log the activity
            Log::info('Category deleted by admin', [
                'id_user' => $user->id_user,
                'id_category' => $categoryId,
                'category_name' => $category->name,
                'action' => 'delete_category'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'service_categories',
                'record_id' => $categoryId,
                'action' => 'delete',
                'old_values' => json_encode([
                    'id_category' => $category->id_category,
                    'name' => $category->name,
                ]),
                'description' => 'Catégorie de service supprimée',
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Catégorie supprimée avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in deleteCategory: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'category_id' => $categoryId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la catégorie',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Reorder multiple categories
     * POST /api/v1/salon-owner/categories/reorder
     * 
     * @param ReorderCategoriesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reorderCategories(ReorderCategoriesRequest $request)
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

            // Check if user is admin
            $isAdmin = DB::table('role_user')
                ->where('id_user', $user->id_user)
                ->where('role_id', 1)
                ->exists();

            if (!$isAdmin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas la permission de réorganiser les catégories',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            DB::beginTransaction();

            $categories = $request->input('categories');
            $updatedCount = 0;

            foreach ($categories as $category) {
                DB::table('service_categories')
                    ->where('id_category', $category['id_category'])
                    ->update([
                        'display_order' => $category['display_order'],
                        'updated_at' => now()
                    ]);

                $updatedCount++;
            }

            // Log the activity
            Log::info('Categories reordered by admin', [
                'id_user' => $user->id_user,
                'total_reordered' => $updatedCount,
                'action' => 'reorder_categories'
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'service_categories',
                'record_id' => null,
                'action' => 'update',
                'new_values' => json_encode($categories),
                'description' => 'Réorganisation de ' . $updatedCount . ' catégories',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            // Get all categories in new order
            $allCategories = DB::table('service_categories')
                ->where('is_active', 1)
                ->orderBy('display_order', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Catégories réorganisées avec succès',
                'data' => [
                    'categories' => $allCategories,
                    'total_reordered' => $updatedCount
                ],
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
            
            Log::error('Error in reorderCategories: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réorganisation des catégories',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
