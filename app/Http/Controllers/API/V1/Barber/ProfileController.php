<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Barber\UpdateBarberProfileRequest;
use App\Http\Requests\API\V1\Barber\UpdateBiographyRequest;
use App\Http\Requests\API\V1\Barber\UpdateSpecializationsRequest;
use App\Http\Requests\API\V1\Barber\UpdateProficiencyRequest;
use App\Http\Requests\API\V1\Barber\UpdateExperienceRequest;
use App\Http\Requests\API\V1\UploadImageRequest;
use App\Models\Barber;
use App\Models\BarberSpecialization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Profile Management
     */

    /**
     * Get the authenticated barber's complete profile
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile(Request $request)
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
            $barber = Barber::where('id_user', $user->id_user)
                ->with(['user', 'salon'])
                ->first();

            if (!$barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Format response with all barber fields
            $profileData = [
                'id_barber' => $barber->id_barber,
                'id_user' => $barber->id_user,
                'id_salon' => $barber->id_salon,
                'personal_info' => [
                    'first_name' => $barber->user->first_name ?? null,
                    'last_name' => $barber->user->last_name ?? null,
                    'email' => $barber->user->email ?? null,
                    'phone' => $barber->user->phone ?? null,
                    'profile_picture_url' => $barber->user->profile_picture_url ?? null,
                ],
                'professional_info' => [
                    'years_of_experience' => $barber->years_of_experience,
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'status' => $barber->status,
                    'is_owner' => (bool) $barber->is_owner,
                ],
                'performance_metrics' => [
                    'average_rating' => (float) $barber->average_rating,
                    'number_of_reviews' => $barber->number_of_reviews,
                ],
                'settings' => [
                    'commission_rate' => (float) $barber->commission_rate,
                    'max_daily_appointments' => $barber->max_daily_appointments,
                    'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                    'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    'daily_objective_amount' => (float) $barber->daily_objective_amount,
                ],
                'salon_info' => [
                    'id_salon' => $barber->salon->id_salon,
                    'name' => $barber->salon->name ?? null,
                ],
                'additional_info' => [
                    'qr_code_url' => $barber->qr_code_url,
                    'created_at' => $barber->created_at,
                    'updated_at' => $barber->updated_at,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Profil barbier récupéré avec succès',
                'data' => $profileData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getProfile: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du profil',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update the authenticated barber's profile
     * 
     * @param UpdateBarberProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(UpdateBarberProfileRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $validated = $request->validated();

            // Update only provided fields
            $updateData = [];
            
            if ($request->has('years_of_experience')) {
                $updateData['years_of_experience'] = $validated['years_of_experience'];
            }
            
            if ($request->has('specialization')) {
                $updateData['specialization'] = $validated['specialization'];
            }
            
            if ($request->has('status')) {
                $updateData['status'] = $validated['status'];
            }
            
            if ($request->has('commission_rate')) {
                $updateData['commission_rate'] = $validated['commission_rate'];
            }
            
            if ($request->has('max_daily_appointments')) {
                $updateData['max_daily_appointments'] = $validated['max_daily_appointments'];
            }
            
            if ($request->has('min_booking_delay_hours')) {
                $updateData['min_booking_delay_hours'] = $validated['min_booking_delay_hours'];
            }
            
            if ($request->has('walk_in_enabled')) {
                $updateData['walk_in_enabled'] = $validated['walk_in_enabled'];
            }
            
            if ($request->has('daily_objective_amount')) {
                $updateData['daily_objective_amount'] = $validated['daily_objective_amount'];
            }

            // Update barber
            $barber->update($updateData);

            // Reload with relations
            $barber->load(['user', 'salon']);

            // Format response
            $profileData = [
                'id_barber' => $barber->id_barber,
                'id_user' => $barber->id_user,
                'id_salon' => $barber->id_salon,
                'personal_info' => [
                    'first_name' => $barber->user->first_name ?? null,
                    'last_name' => $barber->user->last_name ?? null,
                    'email' => $barber->user->email ?? null,
                    'phone' => $barber->user->phone ?? null,
                    'profile_picture_url' => $barber->user->profile_picture_url ?? null,
                ],
                'professional_info' => [
                    'years_of_experience' => $barber->years_of_experience,
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'status' => $barber->status,
                    'is_owner' => (bool) $barber->is_owner,
                ],
                'performance_metrics' => [
                    'average_rating' => (float) $barber->average_rating,
                    'number_of_reviews' => $barber->number_of_reviews,
                ],
                'settings' => [
                    'commission_rate' => (float) $barber->commission_rate,
                    'max_daily_appointments' => $barber->max_daily_appointments,
                    'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                    'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    'daily_objective_amount' => (float) $barber->daily_objective_amount,
                ],
                'salon_info' => [
                    'id_salon' => $barber->salon->id_salon,
                    'name' => $barber->salon->name ?? null,
                ],
                'additional_info' => [
                    'qr_code_url' => $barber->qr_code_url,
                    'created_at' => $barber->created_at,
                    'updated_at' => $barber->updated_at,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Profil barbier mis à jour avec succès',
                'data' => $profileData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateProfile: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du profil',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update the authenticated barber's profile picture
     * 
     * @param UploadImageRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfilePicture(UploadImageRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Delete old profile picture if exists
            if ($user->profile_picture_url) {
                // Extract file path from URL
                $oldPath = str_replace(config('app.url') . '/storage/', '', $user->profile_picture_url);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // Store new profile picture
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $fileName = 'barber_' . $user->id_user . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('profile-pictures', $fileName, 'public');

                // Update user profile picture URL
                $user->update([
                    'profile_picture_url' => asset('storage/' . $path)
                ]);
            }

            // Reload user data
            $user->refresh();
            $barber->load('user');

            // Format response
            $profileData = [
                'id_barber' => $barber->id_barber,
                'id_user' => $barber->id_user,
                'id_salon' => $barber->id_salon,
                'personal_info' => [
                    'first_name' => $barber->user->first_name ?? null,
                    'last_name' => $barber->user->last_name ?? null,
                    'email' => $barber->user->email ?? null,
                    'phone' => $barber->user->phone ?? null,
                    'profile_picture_url' => $barber->user->profile_picture_url ?? null,
                ],
                'professional_info' => [
                    'years_of_experience' => $barber->years_of_experience,
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'status' => $barber->status,
                    'is_owner' => (bool) $barber->is_owner,
                ],
                'performance_metrics' => [
                    'average_rating' => (float) $barber->average_rating,
                    'number_of_reviews' => $barber->number_of_reviews,
                ],
                'settings' => [
                    'commission_rate' => (float) $barber->commission_rate,
                    'max_daily_appointments' => $barber->max_daily_appointments,
                    'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                    'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    'daily_objective_amount' => (float) $barber->daily_objective_amount,
                ],
                'salon_info' => [
                    'id_salon' => $barber->salon->id_salon,
                    'name' => $barber->salon->name ?? null,
                ],
                'additional_info' => [
                    'qr_code_url' => $barber->qr_code_url,
                    'created_at' => $barber->created_at,
                    'updated_at' => $barber->updated_at,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Photo de profil mise à jour avec succès',
                'data' => $profileData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateProfilePicture: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la photo de profil',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update the authenticated barber's biography
     * 
     * @param UpdateBiographyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBiography(UpdateBiographyRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $validated = $request->validated();

            // Update biography
            $barber->update([
                'biography' => $validated['biography']
            ]);

            // Reload with relations
            $barber->load(['user', 'salon']);

            // Format response
            $profileData = [
                'id_barber' => $barber->id_barber,
                'id_user' => $barber->id_user,
                'id_salon' => $barber->id_salon,
                'personal_info' => [
                    'first_name' => $barber->user->first_name ?? null,
                    'last_name' => $barber->user->last_name ?? null,
                    'email' => $barber->user->email ?? null,
                    'phone' => $barber->user->phone ?? null,
                    'profile_picture_url' => $barber->user->profile_picture_url ?? null,
                ],
                'professional_info' => [
                    'years_of_experience' => $barber->years_of_experience,
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'status' => $barber->status,
                    'is_owner' => (bool) $barber->is_owner,
                ],
                'performance_metrics' => [
                    'average_rating' => (float) $barber->average_rating,
                    'number_of_reviews' => $barber->number_of_reviews,
                ],
                'settings' => [
                    'commission_rate' => (float) $barber->commission_rate,
                    'max_daily_appointments' => $barber->max_daily_appointments,
                    'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                    'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    'daily_objective_amount' => (float) $barber->daily_objective_amount,
                ],
                'salon_info' => [
                    'id_salon' => $barber->salon->id_salon,
                    'name' => $barber->salon->name ?? null,
                ],
                'additional_info' => [
                    'qr_code_url' => $barber->qr_code_url,
                    'created_at' => $barber->created_at,
                    'updated_at' => $barber->updated_at,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Biographie mise à jour avec succès',
                'data' => $profileData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateBiography: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la biographie',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Professional Info
     */

    /**
     * Update barber specializations
     * 
     * @param UpdateSpecializationsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSpecializations(UpdateSpecializationsRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $validated = $request->validated();

            // Delete existing specializations
            BarberSpecialization::where('barber_id', $barber->id_barber)->delete();

            // Create new specializations
            $specializations = [];
            foreach ($validated['specializations'] as $specialization) {
                $created = BarberSpecialization::create([
                    'barber_id' => $barber->id_barber,
                    'name' => $specialization['name'],
                    'description' => $specialization['description'] ?? null,
                    'experience_years' => $specialization['experience_years'] ?? null,
                    'is_certified' => $specialization['is_certified'] ?? false,
                    'certification_number' => $specialization['certification_number'] ?? null,
                    'certification_date' => $specialization['certification_date'] ?? null,
                    'is_featured' => $specialization['is_featured'] ?? false,
                    'display_order' => $specialization['display_order'] ?? 0,
                    'is_active' => $specialization['is_active'] ?? true,
                ]);

                $specializations[] = [
                    'id' => $created->id,
                    'name' => $created->name,
                    'description' => $created->description,
                    'experience_years' => $created->experience_years,
                    'is_certified' => (bool) $created->is_certified,
                    'certification_number' => $created->certification_number,
                    'certification_date' => $created->certification_date,
                    'is_featured' => (bool) $created->is_featured,
                    'display_order' => $created->display_order,
                    'is_active' => (bool) $created->is_active,
                    'created_at' => $created->created_at,
                    'updated_at' => $created->updated_at,
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Spécialisations mises à jour avec succès',
                'data' => [
                    'id_barber' => $barber->id_barber,
                    'specializations' => $specializations,
                    'total_specializations' => count($specializations),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateSpecializations: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des spécialisations',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update service proficiency levels
     * 
     * @param UpdateProficiencyRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProficiencyLevel(UpdateProficiencyRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $validated = $request->validated();

            // Update service proficiencies
            $proficiencies = [];
            foreach ($validated['service_proficiencies'] as $proficiency) {
                // Sync with pivot data
                $barber->services()->syncWithoutDetaching([
                    $proficiency['id_service'] => [
                        'proficiency_level' => $proficiency['proficiency_level'],
                        'rating' => $proficiency['rating'] ?? null,
                        'review_count' => $proficiency['review_count'] ?? 0,
                        'is_preferred' => $proficiency['is_preferred'] ?? false,
                    ]
                ]);

                // Get the updated service relationship
                $service = $barber->services()->find($proficiency['id_service']);
                
                if ($service) {
                    $proficiencies[] = [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                        'proficiency_level' => $service->pivot->proficiency_level,
                        'rating' => $service->pivot->rating,
                        'review_count' => $service->pivot->review_count,
                        'is_preferred' => (bool) $service->pivot->is_preferred,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Niveaux de compétence mis à jour avec succès',
                'data' => [
                    'id_barber' => $barber->id_barber,
                    'service_proficiencies' => $proficiencies,
                    'total_services' => count($proficiencies),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateProficiencyLevel: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des niveaux de compétence',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update years of experience
     * 
     * @param UpdateExperienceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateYearsOfExperience(UpdateExperienceRequest $request)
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
                    'message' => 'Profil de barbier non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $validated = $request->validated();

            // Update years of experience
            $barber->update([
                'years_of_experience' => $validated['years_of_experience']
            ]);

            // Reload with relations
            $barber->load(['user', 'salon']);

            // Format response
            $profileData = [
                'id_barber' => $barber->id_barber,
                'id_user' => $barber->id_user,
                'id_salon' => $barber->id_salon,
                'personal_info' => [
                    'first_name' => $barber->user->first_name ?? null,
                    'last_name' => $barber->user->last_name ?? null,
                    'email' => $barber->user->email ?? null,
                    'phone' => $barber->user->phone ?? null,
                    'profile_picture_url' => $barber->user->profile_picture_url ?? null,
                ],
                'professional_info' => [
                    'years_of_experience' => $barber->years_of_experience,
                    'biography' => $barber->biography,
                    'specialization' => $barber->specialization,
                    'status' => $barber->status,
                    'is_owner' => (bool) $barber->is_owner,
                ],
                'performance_metrics' => [
                    'average_rating' => (float) $barber->average_rating,
                    'number_of_reviews' => $barber->number_of_reviews,
                ],
                'settings' => [
                    'commission_rate' => (float) $barber->commission_rate,
                    'max_daily_appointments' => $barber->max_daily_appointments,
                    'min_booking_delay_hours' => $barber->min_booking_delay_hours,
                    'walk_in_enabled' => (bool) $barber->walk_in_enabled,
                    'daily_objective_amount' => (float) $barber->daily_objective_amount,
                ],
                'salon_info' => [
                    'id_salon' => $barber->salon->id_salon,
                    'name' => $barber->salon->name ?? null,
                ],
                'additional_info' => [
                    'qr_code_url' => $barber->qr_code_url,
                    'created_at' => $barber->created_at,
                    'updated_at' => $barber->updated_at,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Années d\'expérience mises à jour avec succès',
                'data' => $profileData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateYearsOfExperience: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des années d\'expérience',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
