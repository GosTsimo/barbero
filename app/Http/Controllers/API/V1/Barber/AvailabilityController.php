<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateScheduleRequest;
use App\Http\Requests\SetDayAvailabilityRequest;
use App\Http\Requests\ListBlockedTimesRequest;
use App\Http\Requests\BlockTimeRequest;
use App\Http\Requests\UpdateBlockedTimeRequest;
use App\Http\Requests\AddHolidayRequest;
use App\Http\Requests\UpdateHolidayRequest;
use App\Http\Requests\UpdateAvailabilitySettingsRequest;
use App\Models\Barber;
use App\Models\SalonAvailability;
use App\Models\BlockedTime;
use App\Models\BarberHoliday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AvailabilityController extends Controller
{
    /**
     * Weekly Schedule Management
     */

    /**
     * Get the barber's weekly schedule
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWeeklySchedule(Request $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get salon availabilities for the entire week
            $schedules = SalonAvailability::where('id_salon', $barber->id_salon)
                ->orderBy('day_of_week')
                ->get();

            // Map to more readable format
            $dayNames = [0 => 'Dimanche', 1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'];
            
            $weeklySchedule = $schedules->map(function ($schedule) use ($dayNames) {
                return [
                    'id_salon_availability' => $schedule->id_salon_availability,
                    'day_of_week' => $schedule->day_of_week,
                    'day_name' => $dayNames[$schedule->day_of_week] ?? 'Inconnu',
                    'opening_time' => $schedule->opening_time,
                    'closing_time' => $schedule->closing_time,
                    'is_closed' => (bool) $schedule->is_closed,
                    'created_at' => $schedule->created_at,
                    'updated_at' => $schedule->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Planning hebdomadaire récupéré avec succès',
                'data' => [
                    'salon_id' => $barber->id_salon,
                    'weekly_schedule' => $weeklySchedule,
                    'total_days' => $weeklySchedule->count(),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getWeeklySchedule: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du planning hebdomadaire',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update the complete weekly schedule
     * 
     * @param UpdateScheduleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateWeeklySchedule(UpdateScheduleRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Validate that all 7 days are provided
            $daysProvided = collect($request->schedule)->pluck('day_of_week')->unique()->count();
            if ($daysProvided < 7) {
                return response()->json([
                    'success' => false,
                    'message' => 'Les 7 jours de la semaine doivent être fournis',
                    'data' => null,
                    'timestamp' => now()
                ], 422);
            }

            // Check for duplicate days
            $dayCount = collect($request->schedule)->groupBy('day_of_week')->filter(function ($group) {
                return $group->count() > 1;
            })->count();

            if ($dayCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Les jours de la semaine ne doivent pas être dupliqués',
                    'data' => null,
                    'timestamp' => now()
                ], 422);
            }

            // Update each day's availability
            foreach ($request->schedule as $daySchedule) {
                $availability = SalonAvailability::where('id_salon', $barber->id_salon)
                    ->where('day_of_week', $daySchedule['day_of_week'])
                    ->first();

                if ($availability) {
                    // Update existing record
                    $availability->update([
                        'opening_time' => $daySchedule['is_closed'] ? null : $daySchedule['opening_time'],
                        'closing_time' => $daySchedule['is_closed'] ? null : $daySchedule['closing_time'],
                        'is_closed' => $daySchedule['is_closed'],
                    ]);
                } else {
                    // Create new record if doesn't exist
                    SalonAvailability::create([
                        'id_salon' => $barber->id_salon,
                        'day_of_week' => $daySchedule['day_of_week'],
                        'opening_time' => $daySchedule['is_closed'] ? null : $daySchedule['opening_time'],
                        'closing_time' => $daySchedule['is_closed'] ? null : $daySchedule['closing_time'],
                        'is_closed' => $daySchedule['is_closed'],
                    ]);
                }
            }

            // Get updated schedule
            $updatedSchedules = SalonAvailability::where('id_salon', $barber->id_salon)
                ->orderBy('day_of_week')
                ->get();

            $dayNames = [0 => 'Dimanche', 1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'];
            
            $weeklySchedule = $updatedSchedules->map(function ($schedule) use ($dayNames) {
                return [
                    'id_salon_availability' => $schedule->id_salon_availability,
                    'day_of_week' => $schedule->day_of_week,
                    'day_name' => $dayNames[$schedule->day_of_week] ?? 'Inconnu',
                    'opening_time' => $schedule->opening_time,
                    'closing_time' => $schedule->closing_time,
                    'is_closed' => (bool) $schedule->is_closed,
                    'created_at' => $schedule->created_at,
                    'updated_at' => $schedule->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Planning hebdomadaire mis à jour avec succès',
                'data' => [
                    'salon_id' => $barber->id_salon,
                    'weekly_schedule' => $weeklySchedule,
                    'total_days' => $weeklySchedule->count(),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateWeeklySchedule: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du planning hebdomadaire',
                'error' => [
                    'type' => class_basename($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => config('app.debug') ? $e->getTraceAsString() : null
                ],
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Set availability for a specific day
     * 
     * @param SetDayAvailabilityRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setDayAvailability(SetDayAvailabilityRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Find or create availability for the specific day
            $availability = SalonAvailability::where('id_salon', $barber->id_salon)
                ->where('day_of_week', $request->day_of_week)
                ->first();

            if ($availability) {
                // Update existing record
                $availability->update([
                    'opening_time' => $request->is_closed ? null : $request->opening_time,
                    'closing_time' => $request->is_closed ? null : $request->closing_time,
                    'is_closed' => $request->is_closed,
                ]);
            } else {
                // Create new record
                $availability = SalonAvailability::create([
                    'id_salon' => $barber->id_salon,
                    'day_of_week' => $request->day_of_week,
                    'opening_time' => $request->is_closed ? null : $request->opening_time,
                    'closing_time' => $request->is_closed ? null : $request->closing_time,
                    'is_closed' => $request->is_closed,
                ]);
            }

            $dayNames = [0 => 'Dimanche', 1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi'];
            
            $dayData = [
                'id_salon_availability' => $availability->id_salon_availability,
                'day_of_week' => $availability->day_of_week,
                'day_name' => $dayNames[$availability->day_of_week] ?? 'Inconnu',
                'opening_time' => $availability->opening_time,
                'closing_time' => $availability->closing_time,
                'is_closed' => (bool) $availability->is_closed,
                'created_at' => $availability->created_at,
                'updated_at' => $availability->updated_at,
            ];

            $action = $availability->wasRecentlyCreated ? 'créée' : 'mise à jour';

            return response()->json([
                'success' => true,
                'message' => 'Disponibilité du jour ' . $action . ' avec succès',
                'data' => $dayData,
                'timestamp' => now()
            ], $availability->wasRecentlyCreated ? 201 : 200);

        } catch (\Exception $e) {
            Log::error('Error in setDayAvailability: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la configuration de la disponibilité du jour',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Blocked Times
     */

    /**
     * Get list of blocked times for the barber
     * 
     * @param ListBlockedTimesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBlockedTimes(ListBlockedTimesRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Build query for blocked times
            $query = BlockedTime::where('id_barber', $barber->id_barber);

            // Filter by date range if provided
            if ($request->filled('start_date')) {
                $query->whereDate('block_date', '>=', $request->input('start_date'));
            }

            if ($request->filled('end_date')) {
                $query->whereDate('block_date', '<=', $request->input('end_date'));
            }

            // Order by date descending
            $query->orderBy('block_date', 'DESC')->orderBy('start_time', 'DESC');

            // Paginate results
            $perPage = $request->input('per_page', 15);
            $blockedTimes = $query->paginate($perPage);

            // Format response data
            $formattedData = $blockedTimes->map(function ($blockedTime) {
                return [
                    'id_block' => $blockedTime->id_block,
                    'block_date' => $blockedTime->block_date->format('Y-m-d'),
                    'start_time' => $blockedTime->start_time->format('H:i'),
                    'end_time' => $blockedTime->end_time->format('H:i'),
                    'reason' => $blockedTime->reason,
                    'description' => $blockedTime->description,
                    'created_at' => $blockedTime->created_at,
                    'updated_at' => $blockedTime->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Créneaux bloqués récupérés avec succès',
                'data' => [
                    'blocked_times' => $formattedData,
                    'pagination' => [
                        'total' => $blockedTimes->total(),
                        'per_page' => $blockedTimes->perPage(),
                        'current_page' => $blockedTimes->currentPage(),
                        'last_page' => $blockedTimes->lastPage(),
                        'from' => $blockedTimes->firstItem(),
                        'to' => $blockedTimes->lastItem(),
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getBlockedTimes: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des créneaux bloqués',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Block a time slot for the barber
     * 
     * @param BlockTimeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function blockTime(BlockTimeRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Combine date and time for start_time and end_time
            $blockDate = $request->input('block_date');
            $startTime = $blockDate . ' ' . $request->input('start_time');
            $endTime = $blockDate . ' ' . $request->input('end_time');

            // Create blocked time
            $blockedTime = BlockedTime::create([
                'id_barber' => $barber->id_barber,
                'block_date' => $blockDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'reason' => $request->input('reason'),
                'description' => $request->input('description')
            ]);

            $responseData = [
                'id_block' => $blockedTime->id_block,
                'block_date' => $blockedTime->block_date->format('Y-m-d'),
                'start_time' => $blockedTime->start_time->format('H:i'),
                'end_time' => $blockedTime->end_time->format('H:i'),
                'reason' => $blockedTime->reason,
                'description' => $blockedTime->description,
                'created_at' => $blockedTime->created_at,
                'updated_at' => $blockedTime->updated_at,
            ];

            Log::info('Blocked time created for barber', [
                'id_barber' => $barber->id_barber,
                'id_block' => $blockedTime->id_block,
                'block_date' => $blockDate
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau bloqué avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error in blockTime: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du blocage du créneau',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update a blocked time
     * 
     * @param int $blockId
     * @param UpdateBlockedTimeRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBlockedTime($blockId, UpdateBlockedTimeRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get blocked time
            $blockedTime = BlockedTime::where('id_block', $blockId)
                ->where('id_barber', $barber->id_barber)
                ->first();

            if (!$blockedTime) {
                return response()->json([
                    'success' => false,
                    'message' => 'Créneau bloqué non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Prepare update data
            $updateData = [];

            if ($request->filled('block_date')) {
                $updateData['block_date'] = $request->input('block_date');
            }

            if ($request->filled('start_time')) {
                $blockDate = $request->filled('block_date') 
                    ? $request->input('block_date') 
                    : $blockedTime->block_date->format('Y-m-d');
                $updateData['start_time'] = $blockDate . ' ' . $request->input('start_time');
            }

            if ($request->filled('end_time')) {
                $blockDate = $request->filled('block_date') 
                    ? $request->input('block_date') 
                    : $blockedTime->block_date->format('Y-m-d');
                $updateData['end_time'] = $blockDate . ' ' . $request->input('end_time');
            }

            if ($request->filled('reason')) {
                $updateData['reason'] = $request->input('reason');
            }

            if ($request->filled('description')) {
                $updateData['description'] = $request->input('description');
            }

            // Update blocked time
            $blockedTime->update($updateData);

            $responseData = [
                'id_block' => $blockedTime->id_block,
                'block_date' => $blockedTime->block_date->format('Y-m-d'),
                'start_time' => $blockedTime->start_time->format('H:i'),
                'end_time' => $blockedTime->end_time->format('H:i'),
                'reason' => $blockedTime->reason,
                'description' => $blockedTime->description,
                'created_at' => $blockedTime->created_at,
                'updated_at' => $blockedTime->updated_at,
            ];

            Log::info('Blocked time updated for barber', [
                'id_barber' => $barber->id_barber,
                'id_block' => $blockedTime->id_block
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau bloqué mis à jour avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateBlockedTime: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du créneau bloqué',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Unblock a time slot
     * 
     * @param int $blockId
     * @return \Illuminate\Http\JsonResponse
     */
    public function unblockTime($blockId)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get blocked time
            $blockedTime = BlockedTime::where('id_block', $blockId)
                ->where('id_barber', $barber->id_barber)
                ->first();

            if (!$blockedTime) {
                return response()->json([
                    'success' => false,
                    'message' => 'Créneau bloqué non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Store data before deletion for response
            $deletedData = [
                'id_block' => $blockedTime->id_block,
                'block_date' => $blockedTime->block_date->format('Y-m-d'),
                'start_time' => $blockedTime->start_time->format('H:i'),
                'end_time' => $blockedTime->end_time->format('H:i'),
                'reason' => $blockedTime->reason,
            ];

            // Delete blocked time
            $blockedTime->delete();

            Log::info('Blocked time deleted for barber', [
                'id_barber' => $barber->id_barber,
                'id_block' => $blockId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Créneau débloqué avec succès',
                'data' => $deletedData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in unblockTime: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du déblocage du créneau',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Holidays
     */

    /**
     * Get all holidays for the barber
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHolidays()
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get all holidays for the barber
            $holidays = BarberHoliday::where('id_barber', $barber->id_barber)
                ->orderBy('start_date', 'DESC')
                ->get();

            // Format response data
            $formattedHolidays = $holidays->map(function ($holiday) {
                return [
                    'id_barber_holiday' => $holiday->id_barber_holiday,
                    'start_date' => $holiday->start_date->format('Y-m-d'),
                    'end_date' => $holiday->end_date->format('Y-m-d'),
                    'reason' => $holiday->reason,
                    'description' => $holiday->description,
                    'status' => $holiday->status,
                    'created_at' => $holiday->created_at,
                    'updated_at' => $holiday->updated_at,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Jours fériés récupérés avec succès',
                'data' => [
                    'holidays' => $formattedHolidays,
                    'total' => $holidays->count()
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getHolidays: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des jours fériés',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add a holiday for the barber
     * 
     * @param AddHolidayRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addHoliday(AddHolidayRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check for overlapping holidays
            $overlappingHoliday = BarberHoliday::where('id_barber', $barber->id_barber)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->input('start_date'), $request->input('end_date')])
                        ->orWhereBetween('end_date', [$request->input('start_date'), $request->input('end_date')])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_date', '<=', $request->input('start_date'))
                              ->where('end_date', '>=', $request->input('end_date'));
                        });
                })
                ->first();

            if ($overlappingHoliday) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une période de congé existe déjà pour ces dates',
                    'data' => null,
                    'timestamp' => now()
                ], 409);
            }

            // Create holiday
            $holiday = BarberHoliday::create([
                'id_barber' => $barber->id_barber,
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'reason' => $request->input('reason'),
                'description' => $request->input('description'),
                'status' => $request->input('status', 'pending')
            ]);

            $responseData = [
                'id_barber_holiday' => $holiday->id_barber_holiday,
                'start_date' => $holiday->start_date->format('Y-m-d'),
                'end_date' => $holiday->end_date->format('Y-m-d'),
                'reason' => $holiday->reason,
                'description' => $holiday->description,
                'status' => $holiday->status,
                'created_at' => $holiday->created_at,
                'updated_at' => $holiday->updated_at,
            ];

            Log::info('Holiday added for barber', [
                'id_barber' => $barber->id_barber,
                'id_barber_holiday' => $holiday->id_barber_holiday,
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jour férié ajouté avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error in addHoliday: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du jour férié',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update a holiday
     * 
     * @param int $holidayId
     * @param UpdateHolidayRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateHoliday($holidayId, UpdateHolidayRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get holiday
            $holiday = BarberHoliday::where('id_barber_holiday', $holidayId)
                ->where('id_barber', $barber->id_barber)
                ->first();

            if (!$holiday) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jour férié non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // If dates are being updated, check for overlapping holidays
            if ($request->filled('start_date') || $request->filled('end_date')) {
                $startDate = $request->input('start_date', $holiday->start_date->format('Y-m-d'));
                $endDate = $request->input('end_date', $holiday->end_date->format('Y-m-d'));

                $overlappingHoliday = BarberHoliday::where('id_barber', $barber->id_barber)
                    ->where('id_barber_holiday', '!=', $holidayId)
                    ->where(function ($query) use ($startDate, $endDate) {
                        $query->whereBetween('start_date', [$startDate, $endDate])
                            ->orWhereBetween('end_date', [$startDate, $endDate])
                            ->orWhere(function ($q) use ($startDate, $endDate) {
                                $q->where('start_date', '<=', $startDate)
                                  ->where('end_date', '>=', $endDate);
                            });
                    })
                    ->first();

                if ($overlappingHoliday) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Une période de congé existe déjà pour ces dates',
                        'data' => null,
                        'timestamp' => now()
                    ], 409);
                }
            }

            // Prepare update data
            $updateData = [];

            if ($request->filled('start_date')) {
                $updateData['start_date'] = $request->input('start_date');
            }

            if ($request->filled('end_date')) {
                $updateData['end_date'] = $request->input('end_date');
            }

            if ($request->filled('reason')) {
                $updateData['reason'] = $request->input('reason');
            }

            if ($request->filled('description')) {
                $updateData['description'] = $request->input('description');
            }

            if ($request->filled('status')) {
                $updateData['status'] = $request->input('status');
            }

            // Update holiday
            $holiday->update($updateData);

            $responseData = [
                'id_barber_holiday' => $holiday->id_barber_holiday,
                'start_date' => $holiday->start_date->format('Y-m-d'),
                'end_date' => $holiday->end_date->format('Y-m-d'),
                'reason' => $holiday->reason,
                'description' => $holiday->description,
                'status' => $holiday->status,
                'created_at' => $holiday->created_at,
                'updated_at' => $holiday->updated_at,
            ];

            Log::info('Holiday updated for barber', [
                'id_barber' => $barber->id_barber,
                'id_barber_holiday' => $holidayId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jour férié mis à jour avec succès',
                'data' => $responseData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateHoliday: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du jour férié',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Remove a holiday
     * 
     * @param int $holidayId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeHoliday($holidayId)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get holiday
            $holiday = BarberHoliday::where('id_barber_holiday', $holidayId)
                ->where('id_barber', $barber->id_barber)
                ->first();

            if (!$holiday) {
                return response()->json([
                    'success' => false,
                    'message' => 'Jour férié non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Store data before deletion for response
            $deletedData = [
                'id_barber_holiday' => $holiday->id_barber_holiday,
                'start_date' => $holiday->start_date->format('Y-m-d'),
                'end_date' => $holiday->end_date->format('Y-m-d'),
                'reason' => $holiday->reason,
            ];

            // Delete holiday
            $holiday->delete();

            Log::info('Holiday deleted for barber', [
                'id_barber' => $barber->id_barber,
                'id_barber_holiday' => $holidayId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jour férié supprimé avec succès',
                'data' => $deletedData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in removeHoliday: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du jour férié',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Settings
     */

    /**
     * Get availability settings for the barber
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailabilitySettings()
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Prepare availability settings
            $settings = [
                'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                'max_daily_appointments' => $barber->max_daily_appointments,
                'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                'daily_objective_amount' => $barber->daily_objective_amount,
                'commission_rate' => $barber->commission_rate,
                'buffer_before_minutes' => $barber->buffer_before_minutes ?? 0,
                'buffer_after_minutes' => $barber->buffer_after_minutes ?? 0,
                'auto_confirmation_enabled' => (bool) ($barber->auto_confirmation_enabled ?? false),
                'advance_booking_limit_days' => $barber->advance_booking_limit_days ?? 30,
                'allow_same_day_booking' => (bool) ($barber->allow_same_day_booking ?? true),
                'require_client_confirmation' => (bool) ($barber->require_client_confirmation ?? false)
            ];

            Log::info('Availability settings retrieved for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de disponibilité récupérés avec succès',
                'data' => $settings,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getAvailabilitySettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des paramètres de disponibilité',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update availability settings for the barber
     * 
     * @param UpdateAvailabilitySettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateAvailabilitySettings(UpdateAvailabilitySettingsRequest $request)
    {
        try {
            // Get authenticated user
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Get barber profile
            $barber = Barber::where('id_user', $user->id_user)->first();
            
            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Store old values for logging
            $oldValues = [
                'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                'max_daily_appointments' => $barber->max_daily_appointments,
                'walk_in_enabled' => $barber->walk_in_enabled
            ];

            // Prepare update data
            $updateData = [];

            if ($request->filled('min_booking_delay_hours')) {
                $updateData['min_booking_delay_hours'] = $request->input('min_booking_delay_hours');
            }

            if ($request->filled('max_daily_appointments')) {
                $updateData['max_daily_appointments'] = $request->input('max_daily_appointments');
            }

            if ($request->filled('walk_in_enabled')) {
                $updateData['walk_in_enabled'] = $request->input('walk_in_enabled');
            }

            if ($request->filled('buffer_before_minutes')) {
                $updateData['buffer_before_minutes'] = $request->input('buffer_before_minutes');
            }

            if ($request->filled('buffer_after_minutes')) {
                $updateData['buffer_after_minutes'] = $request->input('buffer_after_minutes');
            }

            if ($request->filled('auto_confirmation_enabled')) {
                $updateData['auto_confirmation_enabled'] = $request->input('auto_confirmation_enabled');
            }

            if ($request->filled('advance_booking_limit_days')) {
                $updateData['advance_booking_limit_days'] = $request->input('advance_booking_limit_days');
            }

            if ($request->filled('allow_same_day_booking')) {
                $updateData['allow_same_day_booking'] = $request->input('allow_same_day_booking');
            }

            if ($request->filled('require_client_confirmation')) {
                $updateData['require_client_confirmation'] = $request->input('require_client_confirmation');
            }

            // If no updates, return current settings
            if (empty($updateData)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Aucune modification à appliquer',
                    'data' => [
                        'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                        'max_daily_appointments' => $barber->max_daily_appointments,
                        'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    ],
                    'timestamp' => now()
                ], 200);
            }

            // Update barber settings
            $barber->update($updateData);

            // Prepare response settings
            $settings = [
                'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                'max_daily_appointments' => $barber->max_daily_appointments,
                'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                'daily_objective_amount' => $barber->daily_objective_amount,
                'commission_rate' => $barber->commission_rate,
                'buffer_before_minutes' => $barber->buffer_before_minutes ?? 0,
                'buffer_after_minutes' => $barber->buffer_after_minutes ?? 0,
                'auto_confirmation_enabled' => (bool) ($barber->auto_confirmation_enabled ?? false),
                'advance_booking_limit_days' => $barber->advance_booking_limit_days ?? 30,
                'allow_same_day_booking' => (bool) ($barber->allow_same_day_booking ?? true),
                'require_client_confirmation' => (bool) ($barber->require_client_confirmation ?? false)
            ];

            Log::info('Availability settings updated for barber', [
                'id_barber' => $barber->id_barber,
                'id_user' => $user->id_user,
                'old_values' => $oldValues,
                'new_values' => $updateData
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de disponibilité mis à jour avec succès',
                'data' => $settings,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateAvailabilitySettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres de disponibilité',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
