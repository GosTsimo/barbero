<?php

namespace App\Http\Controllers\API\V1\Barber;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Barber\UpdateBarberProfileRequest;
use App\Http\Requests\API\V1\Barber\UpdateBiographyRequest;
use App\Http\Requests\API\V1\Barber\UpdateSpecializationsRequest;
use App\Http\Requests\API\V1\Barber\UpdateProficiencyRequest;
use App\Http\Requests\API\V1\Barber\UpdateExperienceRequest;
use App\Http\Requests\AddBarberServiceRequest;
use App\Http\Requests\UpdateBarberServiceRequest;
use App\Http\Requests\UpdateServicePricingRequest;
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

    /**
     * Service Management
     */

    /**
     * Get all services associated with the barber
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyServices(Request $request)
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

            // Get all services with pivot data
            $services = $barber->services()
                ->with('service_category:id_category,name')
                ->select('services.*')
                ->get()
                ->map(function ($service) {
                    return [
                        'id_service' => $service->id_service,
                        'name' => $service->name,
                        'description' => $service->description,
                        'price' => (float) $service->price,
                        'duration' => $service->duration,
                        'gender_target' => $service->gender_target,
                        'skill_level_required' => $service->skill_level_required,
                        'is_active' => (bool) $service->is_active,
                        'popularity_score' => $service->popularity_score,
                        'buffer_before_minutes' => $service->buffer_before_minutes,
                        'buffer_after_minutes' => $service->buffer_after_minutes,
                        'category' => $service->service_category ? [
                            'id' => $service->service_category->id_category,
                            'name' => $service->service_category->name,
                        ] : null,
                        'barber_info' => [
                            'proficiency_level' => $service->pivot->proficiency_level,
                            'rating' => $service->pivot->rating ? (float) $service->pivot->rating : null,
                            'review_count' => $service->pivot->review_count,
                            'is_preferred' => (bool) $service->pivot->is_preferred,
                        ],
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Services récupérés avec succès',
                'data' => [
                    'services' => $services,
                    'total_services' => $services->count(),
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getMyServices: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des services',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Add a new service to the barber's catalog
     * 
     * @param AddBarberServiceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addService(AddBarberServiceRequest $request)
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

            // Check if service belongs to the same salon
            $service = \App\Models\Service::where('id_service', $request->id_service)
                ->where('id_salon', $barber->id_salon)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le service n\'existe pas ou n\'appartient pas à votre salon',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if service is already added
            $existing = $barber->services()
                ->where('id_service', $request->id_service)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce service est déjà dans votre catalogue',
                    'data' => null,
                    'timestamp' => now()
                ], 409);
            }

            // Attach service with pivot data
            $barber->services()->attach($request->id_service, [
                'proficiency_level' => $request->proficiency_level,
                'is_preferred' => $request->is_preferred ?? false,
                'rating' => null,
                'review_count' => 0,
            ]);

            // Get the added service with all details
            $addedService = $barber->services()
                ->where('id_service', $request->id_service)
                ->with('service_category:id_category,name')
                ->first();

            $serviceData = [
                'id_service' => $addedService->id_service,
                'name' => $addedService->name,
                'description' => $addedService->description,
                'price' => (float) $addedService->price,
                'duration' => $addedService->duration,
                'gender_target' => $addedService->gender_target,
                'skill_level_required' => $addedService->skill_level_required,
                'is_active' => (bool) $addedService->is_active,
                'popularity_score' => $addedService->popularity_score,
                'buffer_before_minutes' => $addedService->buffer_before_minutes,
                'buffer_after_minutes' => $addedService->buffer_after_minutes,
                'category' => $addedService->service_category ? [
                    'id' => $addedService->service_category->id_category,
                    'name' => $addedService->service_category->name,
                ] : null,
                'barber_info' => [
                    'proficiency_level' => $addedService->pivot->proficiency_level,
                    'rating' => $addedService->pivot->rating ? (float) $addedService->pivot->rating : null,
                    'review_count' => $addedService->pivot->review_count,
                    'is_preferred' => (bool) $addedService->pivot->is_preferred,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Service ajouté avec succès',
                'data' => $serviceData,
                'timestamp' => now()
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error in addService: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du service',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update service details for the barber
     * 
     * @param int $serviceId
     * @param UpdateBarberServiceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateService($serviceId, UpdateBarberServiceRequest $request)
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

            // Check if barber has this service
            $service = $barber->services()
                ->where('id_service', $serviceId)
                ->with('service_category:id_category,name')
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé dans votre catalogue',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Prepare pivot data updates
            $pivotData = [];
            if ($request->has('proficiency_level')) {
                $pivotData['proficiency_level'] = $request->proficiency_level;
            }
            if ($request->has('is_preferred')) {
                $pivotData['is_preferred'] = $request->is_preferred;
            }
            if ($request->has('rating')) {
                $pivotData['rating'] = $request->rating;
            }
            if ($request->has('review_count')) {
                $pivotData['review_count'] = $request->review_count;
            }

            // Update pivot data
            if (!empty($pivotData)) {
                $barber->services()->updateExistingPivot($serviceId, $pivotData);
            }

            // Get updated service
            $updatedService = $barber->services()
                ->where('id_service', $serviceId)
                ->with('service_category:id_category,name')
                ->first();

            $serviceData = [
                'id_service' => $updatedService->id_service,
                'name' => $updatedService->name,
                'description' => $updatedService->description,
                'price' => (float) $updatedService->price,
                'duration' => $updatedService->duration,
                'gender_target' => $updatedService->gender_target,
                'skill_level_required' => $updatedService->skill_level_required,
                'is_active' => (bool) $updatedService->is_active,
                'popularity_score' => $updatedService->popularity_score,
                'buffer_before_minutes' => $updatedService->buffer_before_minutes,
                'buffer_after_minutes' => $updatedService->buffer_after_minutes,
                'category' => $updatedService->service_category ? [
                    'id' => $updatedService->service_category->id_category,
                    'name' => $updatedService->service_category->name,
                ] : null,
                'barber_info' => [
                    'proficiency_level' => $updatedService->pivot->proficiency_level,
                    'rating' => $updatedService->pivot->rating ? (float) $updatedService->pivot->rating : null,
                    'review_count' => $updatedService->pivot->review_count,
                    'is_preferred' => (bool) $updatedService->pivot->is_preferred,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Service mis à jour avec succès',
                'data' => $serviceData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateService: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du service',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Remove a service from the barber's catalog
     * 
     * @param int $serviceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function removeService($serviceId)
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

            // Check if barber has this service
            $service = $barber->services()
                ->where('id_service', $serviceId)
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé dans votre catalogue',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get service details before deletion
            $serviceName = $service->name;

            // Detach service
            $barber->services()->detach($serviceId);

            return response()->json([
                'success' => true,
                'message' => 'Service supprimé avec succès',
                'data' => [
                    'id_service' => $serviceId,
                    'name' => $serviceName,
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in removeService: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du service',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update service pricing specifically
     * 
     * @param int $serviceId
     * @param UpdateServicePricingRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateServicePricing($serviceId, UpdateServicePricingRequest $request)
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

            // Check if barber has this service
            $service = $barber->services()
                ->where('id_service', $serviceId)
                ->with('service_category:id_category,name')
                ->first();

            if (!$service) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service non trouvé dans votre catalogue',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if service belongs to the same salon
            if ($service->id_salon !== $barber->id_salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'avez pas les permissions pour modifier ce service',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            // Update service pricing
            $updateData = [];
            if ($request->has('price')) {
                $updateData['price'] = $request->price;
            }
            if ($request->has('duration')) {
                $updateData['duration'] = $request->duration;
            }

            $service->update($updateData);

            // Get updated service
            $updatedService = $barber->services()
                ->where('id_service', $serviceId)
                ->with('service_category:id_category,name')
                ->first();

            $serviceData = [
                'id_service' => $updatedService->id_service,
                'name' => $updatedService->name,
                'description' => $updatedService->description,
                'price' => (float) $updatedService->price,
                'duration' => $updatedService->duration,
                'gender_target' => $updatedService->gender_target,
                'skill_level_required' => $updatedService->skill_level_required,
                'is_active' => (bool) $updatedService->is_active,
                'popularity_score' => $updatedService->popularity_score,
                'buffer_before_minutes' => $updatedService->buffer_before_minutes,
                'buffer_after_minutes' => $updatedService->buffer_after_minutes,
                'category' => $updatedService->service_category ? [
                    'id' => $updatedService->service_category->id_category,
                    'name' => $updatedService->service_category->name,
                ] : null,
                'barber_info' => [
                    'proficiency_level' => $updatedService->pivot->proficiency_level,
                    'rating' => $updatedService->pivot->rating ? (float) $updatedService->pivot->rating : null,
                    'review_count' => $updatedService->pivot->review_count,
                    'is_preferred' => (bool) $updatedService->pivot->is_preferred,
                ],
            ];

            return response()->json([
                'success' => true,
                'message' => 'Tarification du service mise à jour avec succès',
                'data' => $serviceData,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateServicePricing: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du tarif du service',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }
}
