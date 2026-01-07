<?php

namespace App\Http\Controllers;

use App\Models\SalonAvailability;
use App\Models\Salon;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Http\Requests\CreateSalonAvailabilityRequest;
use App\Http\Requests\UpdateSalonAvailabilityRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class SalonAvailabilitiesController extends Controller
{
    /**
     * List all availabilities for a salon
     * GET /api/salons/{id_salon}/availabilities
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

            $availabilities = SalonAvailability::where('id_salon', $id_salon)
                ->orderBy('day_of_week')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Disponibilités récupérées avec succès',
                'data' => [
                    'availabilities' => $availabilities->map(fn($avail) => $this->formatAvailabilityData($avail)),
                    'total' => $availabilities->count(),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_availability_list_error',
                'table_name' => 'salon_availabilities',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des disponibilités',
                'error_code' => 'LIST_AVAILABILITIES_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a specific availability
     * GET /api/availabilities/{id}
     */
    public function show($id): JsonResponse
    {
        try {
            $availability = SalonAvailability::with('salon')->find($id);

            if (!$availability) {
                return response()->json([
                    'success' => false,
                    'message' => 'Disponibilité non trouvée',
                    'error_code' => 'AVAILABILITY_NOT_FOUND',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Disponibilité récupérée avec succès',
                'data' => [
                    'availability' => $this->formatAvailabilityData($availability),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_availability_show_error',
                'table_name' => 'salon_availabilities',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la disponibilité',
                'error_code' => 'SHOW_AVAILABILITY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new availability for a salon
     * POST /api/salons/{id_salon}/availabilities
     */
    public function store($id_salon, CreateSalonAvailabilityRequest $request): JsonResponse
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
                    'log_name' => 'salon_availability',
                    'action' => 'create',
                    'description' => 'Tentative de création de disponibilité par non-propriétaire du salon: ' . $salon->name,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à créer une disponibilité pour ce salon',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if availability already exists for this day
            $existingAvailability = SalonAvailability::where('id_salon', $id_salon)
                ->where('day_of_week', $request->day_of_week)
                ->first();

            if ($existingAvailability) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une disponibilité existe déjà pour ce jour',
                    'error_code' => 'AVAILABILITY_ALREADY_EXISTS',
                ], 422);
            }

            // Create availability
            $availability = SalonAvailability::create([
                'id_salon' => $id_salon,
                'day_of_week' => $request->day_of_week,
                'opening_time' => $request->opening_time,
                'closing_time' => $request->closing_time,
                'is_closed' => $request->is_closed ?? false,
            ]);

            ActivityLog::create([
                'log_name' => 'salon_availability',
                'action' => 'create',
                'description' => 'Disponibilité créée pour le salon: ' . $salon->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\SalonAvailability',
                'subject_id' => $availability->id_salon_availability,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Disponibilité créée avec succès',
                'data' => [
                    'availability' => $this->formatAvailabilityData($availability),
                ],
            ], 201);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_availability_create_error',
                'table_name' => 'salon_availabilities',
                'record_id' => $id_salon,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la disponibilité',
                'error_code' => 'CREATE_AVAILABILITY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update an availability
     * PUT /api/availabilities/{id}
     */
    public function update($id, UpdateSalonAvailabilityRequest $request): JsonResponse
    {
        try {
            $user = Auth::user();
            $availability = SalonAvailability::with('salon')->find($id);

            // Verify availability exists
            if (!$availability) {
                return response()->json([
                    'success' => false,
                    'message' => 'Disponibilité non trouvée',
                    'error_code' => 'AVAILABILITY_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $availability->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'salon_availability',
                    'action' => 'update',
                    'description' => 'Tentative de modification de disponibilité par non-propriétaire: jour ' . $availability->day_of_week,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à modifier cette disponibilité',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            // Check if new day_of_week is already used (if changing)
            if ($request->has('day_of_week') && $request->day_of_week !== $availability->day_of_week) {
                $existingAvailability = SalonAvailability::where('id_salon', $availability->id_salon)
                    ->where('day_of_week', $request->day_of_week)
                    ->first();

                if ($existingAvailability) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Une disponibilité existe déjà pour ce jour',
                        'error_code' => 'AVAILABILITY_ALREADY_EXISTS',
                    ], 422);
                }
            }

            // Update availability
            $availability->update($request->only([
                'day_of_week',
                'opening_time',
                'closing_time',
                'is_closed',
            ]));

            ActivityLog::create([
                'log_name' => 'salon_availability',
                'action' => 'update',
                'description' => 'Disponibilité modifiée pour le jour: ' . $availability->day_of_week,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\SalonAvailability',
                'subject_id' => $availability->id_salon_availability,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Disponibilité modifiée avec succès',
                'data' => [
                    'availability' => $this->formatAvailabilityData($availability),
                ],
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_availability_update_error',
                'table_name' => 'salon_availabilities',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la modification de la disponibilité',
                'error_code' => 'UPDATE_AVAILABILITY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an availability
     * DELETE /api/availabilities/{id}
     */
    public function destroy($id): JsonResponse
    {
        try {
            $user = Auth::user();
            $availability = SalonAvailability::with('salon')->find($id);

            // Verify availability exists
            if (!$availability) {
                return response()->json([
                    'success' => false,
                    'message' => 'Disponibilité non trouvée',
                    'error_code' => 'AVAILABILITY_NOT_FOUND',
                ], 404);
            }

            // Verify user is the salon owner
            $owner = $availability->salon->salon_owner;
            if (!$owner || $owner->id_user !== $user->id_user) {
                ActivityLog::create([
                    'log_name' => 'salon_availability',
                    'action' => 'delete',
                    'description' => 'Tentative de suppression de disponibilité par non-propriétaire: jour ' . $availability->day_of_week,
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas autorisé à supprimer cette disponibilité',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $dayName = $this->getDayName($availability->day_of_week);

            // Delete availability
            $availability->delete();

            ActivityLog::create([
                'log_name' => 'salon_availability',
                'action' => 'delete',
                'description' => 'Disponibilité supprimée pour le jour: ' . $dayName,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Disponibilité supprimée avec succès',
            ]);
        } catch (\Exception $e) {
            $user = Auth::user();

            SystemLog::create([
                'id_user' => $user->id_user ?? null,
                'action_type' => 'salon_availability_delete_error',
                'table_name' => 'salon_availabilities',
                'record_id' => $id,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la disponibilité',
                'error_code' => 'DELETE_AVAILABILITY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format availability data for response
     */
    private function formatAvailabilityData($availability): array
    {
        return [
            'id_salon_availability' => $availability->id_salon_availability,
            'id_salon' => $availability->id_salon,
            'day_of_week' => $availability->day_of_week,
            'day_name' => $this->getDayName($availability->day_of_week),
            'opening_time' => $availability->opening_time->format('H:i:s'),
            'closing_time' => $availability->closing_time->format('H:i:s'),
            'is_closed' => $availability->is_closed,
            'created_at' => $availability->created_at,
            'updated_at' => $availability->updated_at,
        ];
    }

    /**
     * Get day name from day_of_week number
     */
    private function getDayName($dayOfWeek): string
    {
        $days = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
        ];

        return $days[$dayOfWeek] ?? 'Inconnu';
    }
}
