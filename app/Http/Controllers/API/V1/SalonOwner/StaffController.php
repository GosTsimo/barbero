<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\ListStaffRequest;
use App\Http\Requests\API\V1\SalonOwner\InviteStaffRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateStaffRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateRoleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaffController extends Controller
{
    /**
     * Helper method to get the salon for authenticated salon owner
     * 
     * @param int|null $salonId Optional salon ID
     * @return \stdClass|null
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
     * STAFF MANAGEMENT
     * ========================================
     */

    /**
     * Get all staff members for the salon
     * 
     * @param ListStaffRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStaff(ListStaffRequest $request)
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

            // Get filters
            $status = $request->input('status');
            $role = $request->input('role');
            $search = $request->input('search');
            $sortBy = $request->input('sort_by', 'created_at');
            $sortOrder = $request->input('sort_order', 'desc');
            $perPage = $request->input('per_page', 20);

            // Build query
            $query = DB::table('salon_staff')
                ->where('salon_id', $salon->id_salon)
                ->where('salon_staff.status', '!=', 'TERMINATED')
                ->join('users', 'salon_staff.user_id', '=', 'users.id_user')
                ->select(
                    'salon_staff.id',
                    'salon_staff.role',
                    'salon_staff.status',
                    'salon_staff.start_date',
                    'salon_staff.commission_percentage',
                    'salon_staff.fixed_salary',
                    'users.id_user',
                    'users.name',
                    'users.email',
                    'users.phone_number',
                    'users.profile_picture_url',
                    'salon_staff.created_at',
                    'salon_staff.updated_at'
                );

            // Apply filters
            if ($status) {
                $query->where('salon_staff.status', $status);
            }
            if ($role) {
                $query->where('salon_staff.role', $role);
            }
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('users.name', 'like', "%{$search}%")
                      ->orWhere('users.email', 'like', "%{$search}%")
                      ->orWhere('users.phone_number', 'like', "%{$search}%");
                });
            }

            // Apply sorting
            $query->orderBy('salon_staff.' . $sortBy, $sortOrder);

            // Paginate
            $staff = $query->paginate($perPage);

            Log::info('Staff list retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'count' => $staff->total()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Personnel du salon récupéré avec succès',
                'data' => [
                    'staff' => $staff->items(),
                    'pagination' => [
                        'total' => $staff->total(),
                        'per_page' => $staff->perPage(),
                        'current_page' => $staff->currentPage(),
                        'last_page' => $staff->lastPage(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getStaff: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du personnel',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Get details of a specific staff member
     * 
     * @param int $staffId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStaffDetails($staffId)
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

            // Get staff member
            $staff = DB::table('salon_staff')
                ->where('salon_staff.id', $staffId)
                ->where('salon_staff.salon_id', $salon->id_salon)
                ->join('users', 'salon_staff.user_id', '=', 'users.id_user')
                ->select(
                    'salon_staff.id',
                    'salon_staff.role',
                    'salon_staff.status',
                    'salon_staff.start_date',
                    'salon_staff.end_date',
                    'salon_staff.commission_percentage',
                    'salon_staff.fixed_salary',
                    'salon_staff.notes',
                    'users.id_user',
                    'users.name',
                    'users.email',
                    'users.phone_number',
                    'users.profile_picture_url',
                    'salon_staff.created_at',
                    'salon_staff.updated_at'
                )
                ->first();

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membre du personnel non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('Staff details retrieved', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'staff_id' => $staffId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Détails du personnel récupérés avec succès',
                'data' => $staff,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getStaffDetails: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'staff_id' => $staffId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des détails',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Invite a new staff member to the salon
     * 
     * @param InviteStaffRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function inviteStaff(InviteStaffRequest $request)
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

            // Check if user exists
            $staffUser = DB::table('users')
                ->where('email', $request->input('email'))
                ->first();

            if (!$staffUser) {
                // Create new user for staff
                $staffUser = DB::table('users')->insertGetId([
                    'name' => $request->input('name'),
                    'email' => $request->input('email'),
                    'phone_number' => $request->input('phone_number'),
                    'password' => bcrypt(Str::random(16)),
                    'email_verified_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Get the inserted user
                $staffUser = DB::table('users')->where('id_user', $staffUser)->first();
            } else {
                // Check if already staff in this salon
                $existingStaff = DB::table('salon_staff')
                    ->where('salon_id', $salon->id_salon)
                    ->where('user_id', $staffUser->id_user)
                    ->first();

                if ($existingStaff) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Ce membre est déjà personnel du salon',
                        'data' => null,
                        'timestamp' => now()
                    ], 422);
                }
            }

            // Add staff member to salon_staff table
            $staffId = DB::table('salon_staff')->insertGetId([
                'salon_id' => $salon->id_salon,
                'user_id' => $staffUser->id_user,
                'role' => $request->input('role', 'barber'),
                'status' => 'INACTIVE',
                'start_date' => $request->input('start_date', now()->toDateString()),
                'commission_percentage' => $request->input('commission_percentage'),
                'fixed_salary' => $request->input('fixed_salary'),
                'notes' => $request->input('notes'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Log the activity
            Log::info('Staff member invited', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'staff_user_id' => $staffUser->id_user,
                'role' => $request->input('role')
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_staff',
                'record_id' => $staffId,
                'action' => 'create',
                'new_values' => json_encode([
                    'role' => $request->input('role'),
                    'email' => $request->input('email'),
                    'name' => $request->input('name'),
                ]),
                'description' => 'Membre du personnel invité',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel invité avec succès',
                'data' => [
                    'id' => $staffId,
                    'user_id' => $staffUser->id_user,
                    'name' => $staffUser->name,
                    'email' => $staffUser->email,
                    'role' => $request->input('role'),
                    'status' => 'INACTIVE',
                    'start_date' => $request->input('start_date'),
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in inviteStaff: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'invitation du personnel',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update staff member information
     * 
     * @param int $staffId
     * @param UpdateStaffRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStaff($staffId, UpdateStaffRequest $request)
    {
        try {
            Log::info('🔄 updateStaff: Starting staff update', [
                'staff_id' => $staffId,
                'request_data' => $request->all()
            ]);

            $user = auth('sanctum')->user();
            
            if (!$user) {
                Log::warning('❌ updateStaff: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            Log::info('✅ updateStaff: User authenticated', [
                'user_id' => $user->id_user,
                'user_email' => $user->email
            ]);

            // Get authenticated salon
            $salonId = $request->input('salon_id');
            Log::info('📍 updateStaff: Getting salon', [
                'requested_salon_id' => $salonId,
                'user_id' => $user->id_user
            ]);

            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                Log::error('❌ updateStaff: Salon not found or not owned by user', [
                    'user_id' => $user->id_user,
                    'requested_salon_id' => $salonId
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('✅ updateStaff: Salon found', [
                'salon_id' => $salon->id_salon,
                'salon_name' => $salon->name
            ]);

            // Verify staff exists and belongs to salon
            Log::info('🔍 updateStaff: Searching for staff member', [
                'staff_id' => $staffId,
                'salon_id' => $salon->id_salon
            ]);

            $staff = DB::table('salon_staff')
                ->where('id', $staffId)
                ->where('salon_id', $salon->id_salon)
                ->first();

            if (!$staff) {
                // Get all details for better debugging
                $allStaffInSalon = DB::table('salon_staff')
                    ->where('salon_id', $salon->id_salon)
                    ->get();
                
                $staffWithId = DB::table('salon_staff')
                    ->where('id', $staffId)
                    ->first();

                $debugInfo = [
                    'requested_staff_id' => $staffId,
                    'salon_id' => $salon->id_salon,
                    'staff_found_with_id' => $staffWithId ? true : false,
                    'staff_exists_in_other_salon' => $staffWithId ? $staffWithId->salon_id : null,
                    'all_staff_in_salon_count' => $allStaffInSalon->count(),
                    'all_staff_ids_in_salon' => $allStaffInSalon->pluck('id')->toArray()
                ];

                Log::error('❌ updateStaff: Staff member not found or doesn\'t belong to salon', $debugInfo);

                return response()->json([
                    'success' => false,
                    'message' => 'Membre du personnel non trouvé',
                    'data' => null,
                    'debug' => config('app.debug') ? $debugInfo : null,
                    'timestamp' => now()
                ], 404);
            }

            Log::info('✅ updateStaff: Staff member found', [
                'staff_id' => $staff->id,
                'user_id' => $staff->user_id,
                'role' => $staff->role,
                'status' => $staff->status
            ]);

            DB::beginTransaction();

            // Prepare update data (only non-null values)
            $updateData = array_filter([
                'status' => $request->input('status'),
                'end_date' => $request->input('end_date'),
                'commission_percentage' => $request->input('commission_percentage'),
                'fixed_salary' => $request->input('fixed_salary'),
                'notes' => $request->input('notes'),
                'updated_at' => now()
            ], function ($value) {
                return $value !== null;
            });

            Log::info('📝 updateStaff: Preparing update data', [
                'update_fields' => array_keys($updateData),
                'update_values' => $updateData
            ]);

            // Update staff
            $updateResult = DB::table('salon_staff')
                ->where('id', $staffId)
                ->update($updateData);

            Log::info('✅ updateStaff: Staff table updated', [
                'staff_id' => $staffId,
                'rows_affected' => $updateResult,
                'updated_fields' => $updateData
            ]);

            // Update user info if provided
            $userUpdateData = array_filter([
                'name' => $request->input('name'),
                'phone_number' => $request->input('phone_number'),
                'updated_at' => now()
            ], function ($value) {
                return $value !== null;
            });

            if (!empty($userUpdateData)) {
                Log::info('📝 updateStaff: Preparing user info update', [
                    'user_id' => $staff->user_id,
                    'update_fields' => array_keys($userUpdateData)
                ]);

                $userUpdateResult = DB::table('users')
                    ->where('id_user', $staff->user_id)
                    ->update($userUpdateData);

                Log::info('✅ updateStaff: User table updated', [
                    'user_id' => $staff->user_id,
                    'rows_affected' => $userUpdateResult
                ]);
            } else {
                Log::info('ℹ️ updateStaff: No user info update provided');
            }

            // Log the activity
            Log::info('📋 updateStaff: Recording audit log', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'staff_id' => $staffId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_staff',
                'record_id' => $staffId,
                'action' => 'update',
                'new_values' => json_encode($updateData),
                'description' => 'Membre du personnel mis à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            Log::info('✅ updateStaff: Audit log recorded');

            DB::commit();

            Log::info('✅ updateStaff: Transaction committed successfully', [
                'staff_id' => $staffId,
                'salon_id' => $salon->id_salon,
                'updated_fields' => array_keys($updateData)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel mis à jour avec succès',
                'data' => $updateData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('❌ Error in updateStaff: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'staff_id' => $staffId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'exception' => get_class($e),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du personnel',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Remove a staff member from the salon
     * 
     * @param int $staffId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeStaff($staffId)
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

            // Verify staff exists and belongs to salon
            $staff = DB::table('salon_staff')
                ->where('id', $staffId)
                ->where('salon_id', $salon->id_salon)
                ->first();

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membre du personnel non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Mark as terminated instead of deleting
            DB::table('salon_staff')
                ->where('id', $staffId)
                ->update([
                    'status' => 'terminated',
                    'end_date' => now()->toDateString(),
                    'updated_at' => now()
                ]);

            // Log the activity
            Log::info('Staff member removed', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'staff_id' => $staffId,
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_staff',
                'record_id' => $staffId,
                'action' => 'delete',
                'old_values' => json_encode([
                    'status' => $staff->status,
                    'role' => $staff->role,
                ]),
                'description' => 'Membre du personnel supprimé',
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Membre du personnel supprimé avec succès',
                'data' => null,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in removeStaff: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'staff_id' => $staffId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du personnel',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update staff member role
     * 
     * @param int $staffId
     * @param UpdateRoleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStaffRole($staffId, UpdateRoleRequest $request)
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

            // Verify staff exists and belongs to salon
            $staff = DB::table('salon_staff')
                ->where('id', $staffId)
                ->where('salon_id', $salon->id_salon)
                ->first();

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membre du personnel non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Get old role for audit trail
            $oldRole = $staff->role;
            $newRole = $request->input('role');

            // Update role
            DB::table('salon_staff')
                ->where('id', $staffId)
                ->update([
                    'role' => $newRole,
                    'updated_at' => now()
                ]);

            // Log the activity
            Log::info('Staff role updated', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'staff_id' => $staffId,
                'old_role' => $oldRole,
                'new_role' => $newRole
            ]);

            // Register in audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salon_staff',
                'record_id' => $staffId,
                'action' => 'update',
                'old_values' => json_encode(['role' => $oldRole]),
                'new_values' => json_encode(['role' => $newRole]),
                'description' => 'Rôle du personnel mis à jour',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rôle du personnel mis à jour avec succès',
                'data' => [
                    'staff_id' => $staffId,
                    'old_role' => $oldRole,
                    'new_role' => $newRole,
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateStaffRole: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'staff_id' => $staffId,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du rôle',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
