<?php

namespace App\Http\Controllers;

use App\Models\SalonClosure;
use App\Models\Salon;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateSalonClosureRequest;
use App\Http\Requests\UpdateSalonClosureRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalonClosuresController extends Controller
{
    /**
     * List all closures for a salon
     * GET /api/salons/{id_salon}/closures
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

            $closures = SalonClosure::where('id_salon', $id_salon)
                ->orderBy('closure_date', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Fermetures récupérées avec succès',
                'data' => [
                    'closures' => $closures->map(fn($closure) => $this->formatClosureData($closure)),
                    'total' => $closures->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_closure_list_error',
                'table_name' => 'salon_closures',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des fermetures',
                'error_code' => 'LIST_CLOSURES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific closure
     * GET /api/closures/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $closure = SalonClosure::with('salon')->find($id);

            if (!$closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fermeture non trouvée',
                    'error_code' => 'CLOSURE_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Fermeture récupérée avec succès',
                'data' => [
                    'closure' => $this->formatClosureData($closure),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_closure_show_error',
                'table_name' => 'salon_closures',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la fermeture',
                'error_code' => 'SHOW_CLOSURE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new closure for a salon
     * POST /api/salons/{id_salon}/closures
     */
    public function store($id_salon, CreateSalonClosureRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $salon = Salon::find($id_salon);

            // Verify salon exists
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
                    'log_name' => 'salon_closure',
                    'action' => 'create',
                    'description' => 'Tentative de création de fermeture par non-propriétaire du salon: ' . $salon->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à créer une fermeture pour ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if closure already exists for this date
            $existingClosure = SalonClosure::where('id_salon', $id_salon)
                ->where('closure_date', $request->closure_date)
                ->first();

            if ($existingClosure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une fermeture existe déjà pour cette date',
                    'error_code' => 'CLOSURE_ALREADY_EXISTS',
                ], 422);
            }

            // Create closure
            $closure = SalonClosure::create([
                'id_salon' => $id_salon,
                'closure_date' => $request->closure_date,
                'start_time' => $request->start_time ?? null,
                'end_time' => $request->end_time ?? null,
                'reason' => $request->reason,
                'description' => $request->description ?? null,
            ]);

            ActivityLog::create([
                'log_name' => 'salon_closure',
                'action' => 'create',
                'description' => 'Fermeture créée pour le salon: ' . $salon->name . ' - Raison: ' . $request->reason,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\SalonClosure',
                'subject_id' => $closure->id_closure,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fermeture créée avec succès',
                'data' => [
                    'closure' => $this->formatClosureData($closure),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_closure_create_error',
                'table_name' => 'salon_closures',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la fermeture',
                'error_code' => 'CREATE_CLOSURE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a closure
     * PUT /api/closures/{id}
     */
    public function update($id, UpdateSalonClosureRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $closure = SalonClosure::with('salon')->find($id);

            // Verify closure exists
            if (!$closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fermeture non trouvée',
                    'error_code' => 'CLOSURE_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $closure->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'salon_closure',
                    'action' => 'update',
                    'description' => 'Tentative de modification de fermeture par non-propriétaire: ' . $closure->closure_date,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier cette fermeture',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if new closure_date is already used (if changing)
            if ($request->has('closure_date') && $request->closure_date !== $closure->closure_date->format('Y-m-d')) {
                $existingClosure = SalonClosure::where('id_salon', $closure->id_salon)
                    ->where('closure_date', $request->closure_date)
                    ->first();

                if ($existingClosure) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Une fermeture existe déjà pour cette date',
                        'error_code' => 'CLOSURE_ALREADY_EXISTS',
                    ], 422);
                }
            }

            // Update closure
            $closure->update($request->only([
                'closure_date',
                'start_time',
                'end_time',
                'reason',
                'description',
            ]));

            ActivityLog::create([
                'log_name' => 'salon_closure',
                'action' => 'update',
                'description' => 'Fermeture modifiée pour la date: ' . $closure->closure_date->format('Y-m-d'),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\SalonClosure',
                'subject_id' => $closure->id_closure,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fermeture modifiée avec succès',
                'data' => [
                    'closure' => $this->formatClosureData($closure),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_closure_update_error',
                'table_name' => 'salon_closures',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification de la fermeture',
                'error_code' => 'UPDATE_CLOSURE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a closure
     * DELETE /api/closures/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $closure = SalonClosure::with('salon')->find($id);

            // Verify closure exists
            if (!$closure) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fermeture non trouvée',
                    'error_code' => 'CLOSURE_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $closure->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'salon_closure',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression de fermeture par non-propriétaire: ' . $closure->closure_date,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à supprimer cette fermeture',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $closureDate = $closure->closure_date->format('Y-m-d');

            // Delete closure
            $closure->delete();

            ActivityLog::create([
                'log_name' => 'salon_closure',
                'action' => 'delete',
                'description' => 'Fermeture supprimée pour la date: ' . $closureDate,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Fermeture supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_closure_delete_error',
                'table_name' => 'salon_closures',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la fermeture',
                'error_code' => 'DELETE_CLOSURE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format closure data for response
     */
    private function formatClosureData($closure): array
    {
        return [
            'id_closure' => $closure->id_closure,
            'id_salon' => $closure->id_salon,
            'closure_date' => $closure->closure_date->format('Y-m-d'),
            'start_time' => $closure->start_time ? $closure->start_time->format('H:i:s') : null,
            'end_time' => $closure->end_time ? $closure->end_time->format('H:i:s') : null,
            'reason' => $closure->reason,
            'reason_label' => $this->getReasonLabel($closure->reason),
            'description' => $closure->description,
            'created_at' => $closure->created_at,
            'updated_at' => $closure->updated_at,
        ];
    }

    /**
     * Get reason label in French
     */
    private function getReasonLabel($reason): string
    {
        $labels = [
            'holiday' => 'Jour Férié',
            'maintenance' => 'Maintenance',
            'private_event' => 'Événement Privé',
            'emergency' => 'Urgence',
            'other' => 'Autre',
        ];

        return $labels[$reason] ?? $reason;
    }
}
