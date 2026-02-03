<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\UpdateWeeklyHoursRequest;
use App\Http\Requests\API\V1\SalonOwner\SetSpecialHoursRequest;
use App\Http\Requests\API\V1\SalonOwner\AddClosureRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateClosureRequest;
use App\Http\Requests\API\V1\SalonOwner\AddExceptionRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateExceptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AvailabilityController extends Controller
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
     * ========================================
     * WEEKLY HOURS MANAGEMENT
     * ========================================
     */

    /**
     * Get weekly hours for the salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWeeklyHours(Request $request)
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

            // Get authenticated salon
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

            // Get weekly hours from salon_availabilities table
            $weeklyHours = DB::table('salon_availabilities')
                ->where('id_salon', $salon->id_salon)
                ->orderBy('day_of_week')
                ->get()
                ->map(function ($hour) {
                    return [
                        'id_salon_availability' => $hour->id_salon_availability,
                        'id_salon' => $hour->id_salon,
                        'day_of_week' => $hour->day_of_week,
                        'opening_time' => $hour->opening_time,
                        'closing_time' => $hour->closing_time,
                        'is_closed' => (bool)$hour->is_closed,
                    ];
                });

            Log::info('Weekly hours retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Horaires hebdomadaires récupérés avec succès',
                'data' => $weeklyHours,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getWeeklyHours: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des horaires',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update weekly hours for a specific day
     * 
     * @param UpdateWeeklyHoursRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateWeeklyHours(UpdateWeeklyHoursRequest $request)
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

            // Get authenticated salon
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

            // Update or create the weekly hours
            DB::table('salon_availabilities')->updateOrInsert(
                [
                    'id_salon' => $salon->id_salon,
                    'day_of_week' => $request->input('day_of_week')
                ],
                [
                    'opening_time' => $request->input('opening_time'),
                    'closing_time' => $request->input('closing_time'),
                    'is_closed' => (bool)$request->input('is_closed', false),
                    'updated_at' => now()
                ]
            );

            // Log the activity
            Log::info('Weekly hours updated', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'day_of_week' => $request->input('day_of_week')
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_availabilities',
                'record_id' => $salon->id_salon,
                'action' => 'update',
                'new_values' => json_encode([
                    'day_of_week' => $request->input('day_of_week'),
                    'opening_time' => $request->input('opening_time'),
                    'closing_time' => $request->input('closing_time'),
                ]),
                'description' => 'Horaires hebdomadaires mis à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Horaires mis à jour avec succès',
                'data' => [
                    'day_of_week' => $request->input('day_of_week'),
                    'opening_time' => $request->input('opening_time'),
                    'closing_time' => $request->input('closing_time'),
                    'is_closed' => (bool)$request->input('is_closed', false),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateWeeklyHours: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des horaires',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Set special hours for a specific date
     * 
     * @param SetSpecialHoursRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setSpecialHours(SetSpecialHoursRequest $request)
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

            // Get authenticated salon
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

            // Create special hours exception
            $exceptionId = DB::table('opening_hours_exceptions')->insertGetId([
                'salon_id' => $salon->id_salon,
                'date' => $request->input('date'),
                'type' => $request->input('type'),
                'opening_time' => $request->input('opening_time'),
                'closing_time' => $request->input('closing_time'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'affects_all_staff' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the activity
            Log::info('Special hours set', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'date' => $request->input('date'),
                'type' => $request->input('type')
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'opening_hours_exceptions',
                'record_id' => $exceptionId,
                'action' => 'create',
                'new_values' => json_encode([
                    'date' => $request->input('date'),
                    'type' => $request->input('type'),
                ]),
                'description' => 'Horaires spéciaux définis',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Horaires spéciaux définis avec succès',
                'data' => [
                    'id' => $exceptionId,
                    'date' => $request->input('date'),
                    'type' => $request->input('type'),
                    'opening_time' => $request->input('opening_time'),
                    'closing_time' => $request->input('closing_time'),
                    'reason' => $request->input('reason'),
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in setSpecialHours: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la définition des horaires spéciaux',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * ========================================
     * CLOSURES MANAGEMENT
     * ========================================
     */

    /**
     * Get all closures for the salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClosures(Request $request)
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

            // Get authenticated salon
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

            // Get closures
            $closures = DB::table('salon_closures')
                ->where('id_salon', $salon->id_salon)
                ->orderBy('closure_date', 'desc')
                ->paginate(20);

            Log::info('Closures retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'count' => $closures->total()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fermetures récupérées avec succès',
                'data' => [
                    'closures' => $closures->items(),
                    'pagination' => [
                        'total' => $closures->total(),
                        'per_page' => $closures->perPage(),
                        'current_page' => $closures->currentPage(),
                        'last_page' => $closures->lastPage(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getClosures: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des fermetures',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add a closure for the salon
     * 
     * @param AddClosureRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addClosure(AddClosureRequest $request)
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

            // Get authenticated salon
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

            // Add closure
            $closureId = DB::table('salon_closures')->insertGetId([
                'id_salon' => $salon->id_salon,
                'closure_date' => $request->input('closure_date'),
                'start_time' => $request->input('start_time'),
                'end_time' => $request->input('end_time'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the activity
            Log::info('Closure added', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'closure_date' => $request->input('closure_date'),
                'reason' => $request->input('reason')
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_closures',
                'record_id' => $closureId,
                'action' => 'create',
                'new_values' => json_encode([
                    'closure_date' => $request->input('closure_date'),
                    'reason' => $request->input('reason'),
                ]),
                'description' => 'Fermeture ajoutée',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Fermeture ajoutée avec succès',
                'data' => [
                    'id_closure' => $closureId,
                    'closure_date' => $request->input('closure_date'),
                    'reason' => $request->input('reason'),
                    'description' => $request->input('description'),
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in addClosure: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de la fermeture',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update a closure
     * 
     * @param int $closureId
     * @param UpdateClosureRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateClosure($closureId, UpdateClosureRequest $request)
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

            // Get authenticated salon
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

            // Verify closure exists and belongs to salon
            $closure = DB::table('salon_closures')
                ->where('id_closure', $closureId)
                ->where('id_salon', $salon->id_salon)
                ->first();

            if (!$closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fermeture non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Update closure
            $updateData = array_filter([
                'closure_date' => $request->input('closure_date'),
                'start_time' => $request->input('start_time'),
                'end_time' => $request->input('end_time'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'updated_at' => now()
            ], function ($value) {
                return $value !== null;
            });

            DB::table('salon_closures')
                ->where('id_closure', $closureId)
                ->update($updateData);

            // Log the activity
            Log::info('Closure updated', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'closure_id' => $closureId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_closures',
                'record_id' => $closureId,
                'action' => 'update',
                'new_values' => json_encode($updateData),
                'description' => 'Fermeture mise à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Fermeture mise à jour avec succès',
                'data' => $updateData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateClosure: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'closure_id' => $closureId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la fermeture',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Remove a closure
     * 
     * @param int $closureId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeClosure($closureId)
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

            // Get authenticated salon
            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Verify closure exists and belongs to salon
            $closure = DB::table('salon_closures')
                ->where('id_closure', $closureId)
                ->where('id_salon', $salon->id_salon)
                ->first();

            if (!$closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fermeture non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Delete closure
            DB::table('salon_closures')
                ->where('id_closure', $closureId)
                ->delete();

            // Log the activity
            Log::info('Closure removed', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'closure_id' => $closureId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_closures',
                'record_id' => $closureId,
                'action' => 'delete',
                'old_values' => json_encode([
                    'closure_date' => $closure->closure_date,
                    'reason' => $closure->reason,
                ]),
                'description' => 'Fermeture supprimée',
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Fermeture supprimée avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in removeClosure: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'closure_id' => $closureId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la fermeture',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * ========================================
     * EXCEPTIONS MANAGEMENT
     * ========================================
     */

    /**
     * Get all exceptions for the salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExceptions(Request $request)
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

            // Get authenticated salon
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

            // Get exceptions
            $exceptions = DB::table('opening_hours_exceptions')
                ->where('salon_id', $salon->id_salon)
                ->orderBy('date', 'desc')
                ->paginate(20);

            Log::info('Exceptions retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'count' => $exceptions->total()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Exceptions récupérées avec succès',
                'data' => [
                    'exceptions' => $exceptions->items(),
                    'pagination' => [
                        'total' => $exceptions->total(),
                        'per_page' => $exceptions->perPage(),
                        'current_page' => $exceptions->currentPage(),
                        'last_page' => $exceptions->lastPage(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getExceptions: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des exceptions',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add an exception for the salon
     * 
     * @param AddExceptionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addException(AddExceptionRequest $request)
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

            // Get authenticated salon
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

            // Add exception
            $exceptionId = DB::table('opening_hours_exceptions')->insertGetId([
                'salon_id' => $salon->id_salon,
                'date' => $request->input('date'),
                'type' => $request->input('type'),
                'opening_time' => $request->input('opening_time'),
                'closing_time' => $request->input('closing_time'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'affects_all_staff' => (bool)$request->input('affects_all_staff', true),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the activity
            Log::info('Exception added', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'date' => $request->input('date'),
                'type' => $request->input('type')
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'opening_hours_exceptions',
                'record_id' => $exceptionId,
                'action' => 'create',
                'new_values' => json_encode([
                    'date' => $request->input('date'),
                    'type' => $request->input('type'),
                ]),
                'description' => 'Exception d\'horaire ajoutée',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Exception ajoutée avec succès',
                'data' => [
                    'id' => $exceptionId,
                    'date' => $request->input('date'),
                    'type' => $request->input('type'),
                    'opening_time' => $request->input('opening_time'),
                    'closing_time' => $request->input('closing_time'),
                    'reason' => $request->input('reason'),
                    'affects_all_staff' => (bool)$request->input('affects_all_staff', true),
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in addException: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout de l\'exception',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update an exception
     * 
     * @param int $exceptionId
     * @param UpdateExceptionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateException($exceptionId, UpdateExceptionRequest $request)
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

            // Get authenticated salon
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

            // Verify exception exists and belongs to salon
            $exception = DB::table('opening_hours_exceptions')
                ->where('id', $exceptionId)
                ->where('salon_id', $salon->id_salon)
                ->first();

            if (!$exception) {
                return response()->json([
                    'success' => false,
                    'message' => 'Exception non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Update exception
            $updateData = array_filter([
                'date' => $request->input('date'),
                'type' => $request->input('type'),
                'opening_time' => $request->input('opening_time'),
                'closing_time' => $request->input('closing_time'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'affects_all_staff' => $request->input('affects_all_staff') !== null ? (bool)$request->input('affects_all_staff') : null,
                'updated_at' => now()
            ], function ($value) {
                return $value !== null;
            });

            DB::table('opening_hours_exceptions')
                ->where('id', $exceptionId)
                ->update($updateData);

            // Log the activity
            Log::info('Exception updated', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'exception_id' => $exceptionId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'opening_hours_exceptions',
                'record_id' => $exceptionId,
                'action' => 'update',
                'new_values' => json_encode($updateData),
                'description' => 'Exception d\'horaire mise à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Exception mise à jour avec succès',
                'data' => $updateData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateException: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'exception_id' => $exceptionId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'exception',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Remove an exception
     * 
     * @param int $exceptionId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeException($exceptionId)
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

            // Get authenticated salon
            $salon = $this->getAuthenticatedSalon();
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Verify exception exists and belongs to salon
            $exception = DB::table('opening_hours_exceptions')
                ->where('id', $exceptionId)
                ->where('salon_id', $salon->id_salon)
                ->first();

            if (!$exception) {
                return response()->json([
                    'success' => false,
                    'message' => 'Exception non trouvée',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Delete exception
            DB::table('opening_hours_exceptions')
                ->where('id', $exceptionId)
                ->delete();

            // Log the activity
            Log::info('Exception removed', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'exception_id' => $exceptionId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'opening_hours_exceptions',
                'record_id' => $exceptionId,
                'action' => 'delete',
                'old_values' => json_encode([
                    'date' => $exception->date,
                    'type' => $exception->type,
                ]),
                'description' => 'Exception d\'horaire supprimée',
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Exception supprimée avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in removeException: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'exception_id' => $exceptionId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'exception',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
