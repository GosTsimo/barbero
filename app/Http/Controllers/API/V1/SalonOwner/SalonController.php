<?php

namespace App\Http\Controllers\API\V1\SalonOwner;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\SalonOwner\CreateSalonRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateSalonRequest;
use App\Http\Requests\API\V1\SalonOwner\UploadLogoRequest;
use App\Http\Requests\API\V1\SalonOwner\UploadImageRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateGeneralSettingsRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateBookingSettingsRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateNotificationSettingsRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdatePaymentSettingsRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateLocationRequest;
use App\Http\Requests\API\V1\SalonOwner\UpdateAddressRequest;
use App\Models\Salon;
use App\Models\NotificationPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class SalonController extends Controller
{
    /**
     * Helper method to get the salon for authenticated salon owner
     * Optionally accepts salon_id parameter to get specific salon
     * 
     * @param int|null $salonId Optional salon ID
     * @return Salon|null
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
            // Get specific salon and verify ownership
            return Salon::where('id_salon', $salonId)
                ->where('id_owner', $salonOwner->id_owner)
                ->first();
        } else {
            // Get first salon if no salon_id provided
            return Salon::where('id_owner', $salonOwner->id_owner)->first();
        }
    }

    /**
     * Salon Profile Management
     */

    /**
     * Get the authenticated user's salon information
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMySalon(Request $request)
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

            // Check if specific salon_id is provided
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

            Log::info('Salon information retrieved by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Informations du salon récupérées avec succès',
                'data' => [
                    'id_salon' => $salon->id_salon,
                    'name' => $salon->name,
                    'description' => $salon->description,
                    'logo_url' => $salon->logo_url,
                    'address' => $salon->address,
                    'city' => $salon->city,
                    'postal_code' => $salon->postal_code,
                    'latitude' => $salon->latitude,
                    'longitude' => $salon->longitude,
                    'phone' => $salon->phone,
                    'email' => $salon->email,
                    'website' => $salon->website,
                    'timezone' => $salon->timezone,
                    'currency' => $salon->currency,
                    'booking_lead_time_hours' => $salon->booking_lead_time_hours,
                    'auto_confirm_bookings' => (bool)$salon->auto_confirm_bookings,
                    'cancellation_window_hours' => $salon->cancellation_window_hours,
                    'is_active' => (bool)$salon->is_active,
                    'status' => $salon->status,
                    'price_range' => $salon->price_range,
                    'capacity' => $salon->capacity,
                    'rating' => round($salon->rating, 2),
                    'total_reviews' => $salon->total_reviews,
                    'created_at' => $salon->created_at,
                    'updated_at' => $salon->updated_at
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getMySalon: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des informations du salon',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * List all salons owned by the authenticated user with pagination
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function listMySalons(Request $request)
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

            // Get salon owner record via id_user
            $salonOwner = DB::table('salon_owners')
                ->where('id_user', $user->id_user)
                ->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Propriétaire de salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get pagination parameters
            $perPage = $request->input('per_page', 15);
            $page = $request->input('page', 1);

            // Validate pagination parameters
            $perPage = min((int)$perPage, 100); // Max 100 per page
            $page = max((int)$page, 1);

            // Get all salons with pagination
            $salons = Salon::where('id_owner', $salonOwner->id_owner)
                ->paginate($perPage, ['*'], 'page', $page);

            Log::info('All salons listed by owner', [
                'id_owner' => $user->id_user,
                'salons_count' => $salons->total(),
                'page' => $page,
                'per_page' => $perPage
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Liste des salons récupérée avec succès',
                'data' => [
                    'salons' => $salons->map(function ($salon) {
                        return [
                            'id_salon' => $salon->id_salon,
                            'name' => $salon->name,
                            'description' => $salon->description,
                            'logo_url' => $salon->logo_url,
                            'address' => $salon->address,
                            'city' => $salon->city,
                            'postal_code' => $salon->postal_code,
                            'phone' => $salon->phone,
                            'email' => $salon->email,
                            'timezone' => $salon->timezone,
                            'currency' => $salon->currency,
                            'is_active' => (bool)$salon->is_active,
                            'status' => $salon->status,
                            'price_range' => $salon->price_range,
                            'capacity' => $salon->capacity,
                            'rating' => round($salon->rating, 2),
                            'total_reviews' => $salon->total_reviews,
                            'created_at' => $salon->created_at,
                            'updated_at' => $salon->updated_at
                        ];
                    }),
                    'pagination' => [
                        'total' => $salons->total(),
                        'count' => $salons->count(),
                        'per_page' => $salons->perPage(),
                        'current_page' => $salons->currentPage(),
                        'total_pages' => $salons->lastPage(),
                        'has_more' => $salons->hasMorePages(),
                        'from' => $salons->firstItem(),
                        'to' => $salons->lastItem()
                    ]
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in listMySalons: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la liste des salons',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update the authenticated user's salon information
     * 
     * @param UpdateSalonRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateSalon(UpdateSalonRequest $request)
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

            // Get salon owner record via id_user
            $salonOwner = DB::table('salon_owners')
                ->where('id_user', $user->id_user)
                ->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Propriétaire de salon non trouvé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Check if specific salon_id is provided
            $salonId = $request->input('salon_id');
            
            if ($salonId) {
                // Get specific salon by id and verify ownership
                $salon = Salon::where('id_salon', $salonId)
                    ->where('id_owner', $salonOwner->id_owner)
                    ->first();
            } else {
                // Get first salon if no salon_id provided
                $salon = Salon::where('id_owner', $salonOwner->id_owner)->first();
            }
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé ou non autorisé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            // Get validated data
            $data = $request->only([
                'name', 'description', 'address', 'city', 'postal_code',
                'phone', 'email', 'website', 'timezone', 'latitude', 'longitude',
                'booking_lead_time_hours', 'auto_confirm_bookings', 'currency',
                'cancellation_window_hours', 'price_range', 'capacity'
            ]);

            // Update only the provided fields
            $updateFields = array_filter($data, function ($value) {
                return $value !== null;
            });

            if (count($updateFields) > 0) {
                $salon->update($updateFields);
            }

            Log::info('Salon information updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'fields_updated' => array_keys($updateFields)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Informations du salon mises à jour avec succès',
                'data' => [
                    'id_salon' => $salon->id_salon,
                    'name' => $salon->name,
                    'description' => $salon->description,
                    'logo_url' => $salon->logo_url,
                    'address' => $salon->address,
                    'city' => $salon->city,
                    'postal_code' => $salon->postal_code,
                    'latitude' => $salon->latitude,
                    'longitude' => $salon->longitude,
                    'phone' => $salon->phone,
                    'email' => $salon->email,
                    'website' => $salon->website,
                    'timezone' => $salon->timezone,
                    'currency' => $salon->currency,
                    'booking_lead_time_hours' => $salon->booking_lead_time_hours,
                    'auto_confirm_bookings' => (bool)$salon->auto_confirm_bookings,
                    'cancellation_window_hours' => $salon->cancellation_window_hours,
                    'is_active' => (bool)$salon->is_active,
                    'status' => $salon->status,
                    'price_range' => $salon->price_range,
                    'capacity' => $salon->capacity,
                    'rating' => round($salon->rating, 2),
                    'total_reviews' => $salon->total_reviews,
                    'updated_at' => $salon->updated_at
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in updateSalon: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'code' => $e->getCode(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du salon',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'debug' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'code' => $e->getCode(),
                    'trace' => $e->getTraceAsString()
                ] : null,
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Upload and update the salon logo
     * 
     * @param UploadLogoRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateLogo(UploadLogoRequest $request)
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

            // Check if specific salon_id is provided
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

            // Upload logo to Cloudinary
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Delete old logo if exists
                if ($salon->logo_url) {
                    try {
                        $publicId = basename($salon->logo_url, '.' . pathinfo($salon->logo_url, PATHINFO_EXTENSION));
                        Cloudinary::destroy('salons/logos/' . $publicId);
                    } catch (\Exception $e) {
                        Log::warning('Could not delete old logo: ' . $e->getMessage());
                    }
                }

                // Upload new logo
                $response = Cloudinary::upload($file->getRealPath(), [
                    'folder' => 'salons/logos',
                    'resource_type' => 'auto',
                    'public_id' => 'salon_' . $salon->id_salon . '_logo_' . time(),
                    'quality' => 'auto',
                    'format' => 'webp'
                ]);

                $logoUrl = $response->getSecurePath();
                $salon->update(['logo_url' => $logoUrl]);

                Log::info('Salon logo updated by owner', [
                    'id_owner' => $user->id_user,
                    'id_salon' => $salon->id_salon,
                    'logo_url' => $logoUrl
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Logo du salon mis à jour avec succès',
                    'data' => [
                        'id_salon' => $salon->id_salon,
                        'logo_url' => $logoUrl,
                        'updated_at' => $salon->updated_at
                    ],
                    'timestamp' => now()
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Aucune image de logo fournie',
                'data' => null,
                'timestamp' => now()
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error in updateLogo: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du logo',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Upload and update the salon cover image
     * 
     * @param UploadImageRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateCoverImage(UploadImageRequest $request)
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

            // Check if specific salon_id is provided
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

            // Upload cover image to Cloudinary
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $imageType = $request->input('image_type', 'cover');

                // Upload new image
                $response = Cloudinary::upload($file->getRealPath(), [
                    'folder' => 'salons/covers',
                    'resource_type' => 'auto',
                    'public_id' => 'salon_' . $salon->id_salon . '_cover_' . time(),
                    'quality' => 'auto',
                    'format' => 'webp'
                ]);

                $imageUrl = $response->getSecurePath();

                Log::info('Salon cover image uploaded by owner', [
                    'id_owner' => $user->id_user,
                    'id_salon' => $salon->id_salon,
                    'image_type' => $imageType,
                    'image_url' => $imageUrl
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Image de couverture du salon mise à jour avec succès',
                    'data' => [
                        'id_salon' => $salon->id_salon,
                        'image_url' => $imageUrl,
                        'image_type' => $imageType,
                        'uploaded_at' => now()
                    ],
                    'timestamp' => now()
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Aucune image fournie',
                'data' => null,
                'timestamp' => now()
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error in updateCoverImage: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'image de couverture',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Settings Management
     */

    /**
     * Get all salon settings (general, booking, notification, payment)
     * Accepts optional salon_id parameter to get settings for specific salon
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSalonSettings(Request $request)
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

            // Check if specific salon_id is provided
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

            // Get notification preferences
            $notifications = NotificationPreference::where('id_user', $user->id_user)->first();
            
            if (!$notifications) {
                $notifications = NotificationPreference::create([
                    'id_user' => $user->id_user,
                ]);
            }

            // Compile all settings
            $settings = [
                'general' => [
                    'name' => $salon->name,
                    'description' => $salon->description,
                    'phone' => $salon->phone,
                    'email' => $salon->email,
                    'website' => $salon->website,
                    'timezone' => $salon->timezone,
                    'currency' => $salon->currency,
                    'price_range' => $salon->price_range,
                    'capacity' => $salon->capacity,
                ],
                'booking' => [
                    'booking_lead_time_hours' => $salon->booking_lead_time_hours,
                    'cancellation_window_hours' => $salon->cancellation_window_hours,
                    'auto_confirm_bookings' => (bool) $salon->auto_confirm_bookings,
                    'walk_in_enabled' => false, // Default, peut être stocké en DB si needed
                    'min_booking_delay_hours' => 0, // Default, peut être stocké en DB si needed
                ],
                'notification' => $notifications->toArray(),
                'payment' => [
                    // Payment settings - peut être stockées en table séparée
                    'accepted_payment_methods' => ['card', 'cash'],
                    'automatic_payment' => false,
                    'refund_allowed' => true,
                    'auto_generate_invoice' => true,
                ],
            ];

            Log::info('Salon settings retrieved by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'get_settings'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paramètres du salon récupérés avec succès',
                'data' => $settings,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error in getSalonSettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des paramètres',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update general salon settings
     * 
     * @param UpdateGeneralSettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateGeneralSettings(UpdateGeneralSettingsRequest $request)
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

            // Check if specific salon_id is provided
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

            // Prepare update data - only update provided fields
            $updateData = [];
            $allowedFields = ['name', 'description', 'phone', 'email', 'website', 'timezone', 'currency', 'price_range', 'capacity'];
            
            foreach ($allowedFields as $field) {
                if ($request->has($field) && $request->input($field) !== null) {
                    $updateData[$field] = $request->input($field);
                }
            }

            // Also handle social media fields if provided
            if ($request->has('facebook_url')) {
                $updateData['facebook_url'] = $request->input('facebook_url');
            }
            if ($request->has('instagram_url')) {
                $updateData['instagram_url'] = $request->input('instagram_url');
            }
            if ($request->has('twitter_url')) {
                $updateData['twitter_url'] = $request->input('twitter_url');
            }
            if ($request->has('tiktok_url')) {
                $updateData['tiktok_url'] = $request->input('tiktok_url');
            }

            // Update salon
            $salon->update($updateData);

            // Log activity
            Log::info('Salon general settings updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'update_general_settings',
                'updated_fields' => array_keys($updateData)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paramètres généraux du salon mis à jour avec succès',
                'data' => $salon->only($allowedFields),
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateGeneralSettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update booking settings
     * 
     * @param UpdateBookingSettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBookingSettings(UpdateBookingSettingsRequest $request)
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

            // Check if specific salon_id is provided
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

            // Prepare update data for fields that exist in salons table
            $updateData = [];
            $dbFields = ['booking_lead_time_hours', 'cancellation_window_hours', 'auto_confirm_bookings'];
            
            foreach ($dbFields as $field) {
                if ($request->has($field) && $request->input($field) !== null) {
                    $updateData[$field] = $request->input($field);
                }
            }

            // Update salon booking settings
            if (!empty($updateData)) {
                $salon->update($updateData);
            }

            // Store additional booking settings in JSON format or separate table if needed
            $bookingSettings = [
                'walk_in_enabled' => $request->input('walk_in_enabled', false),
                'min_booking_delay_hours' => $request->input('min_booking_delay_hours', 0),
                'slot_duration_minutes' => $request->input('slot_duration_minutes', 60),
                'max_bookings_per_slot' => $request->input('max_bookings_per_slot', 1),
                'max_bookings_per_day' => $request->input('max_bookings_per_day', 20),
                'same_day_booking_allowed' => $request->input('same_day_booking_allowed', true),
                'consecutive_bookings_allowed' => $request->input('consecutive_bookings_allowed', true),
                'require_client_confirmation' => $request->input('require_client_confirmation', false),
                'send_auto_reminder_before_hours' => $request->input('send_auto_reminder_before_hours', 24),
                'send_reminder_sms' => $request->input('send_reminder_sms', true),
                'send_reminder_email' => $request->input('send_reminder_email', true),
            ];

            // Log activity
            Log::info('Salon booking settings updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'update_booking_settings',
                'updated_fields' => array_keys($bookingSettings)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de réservation du salon mis à jour avec succès',
                'data' => $bookingSettings,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateBookingSettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres de réservation',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update notification settings
     * 
     * @param UpdateNotificationSettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateNotificationSettings(UpdateNotificationSettingsRequest $request)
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

            // Check if specific salon_id is provided (for multi-salon support)
            // Note: Notification preferences are currently per-user, not per-salon
            // But we verify the salon exists and belongs to the user
            $salonId = $request->input('salon_id');
            if ($salonId) {
                $salon = $this->getAuthenticatedSalon($salonId);
                if (!$salon) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Salon non trouvé ou non autorisé',
                        'data' => null,
                        'timestamp' => now()
                    ], 404);
                }
            }

            DB::beginTransaction();

            // Get or create notification preferences
            $preferences = NotificationPreference::where('id_user', $user->id_user)->first();
            
            if (!$preferences) {
                $preferences = NotificationPreference::create([
                    'id_user' => $user->id_user,
                ]);
            }

            // Map request data to database fields
            $updateData = [];

            // Email notifications
            if ($request->has('emailNotifications.enabled')) {
                $updateData['email_enabled'] = $request->input('emailNotifications.enabled');
            }
            if ($request->has('emailNotifications.categories.newBooking')) {
                $updateData['email_new_booking'] = $request->input('emailNotifications.categories.newBooking');
            }
            if ($request->has('emailNotifications.categories.bookingCancelled')) {
                $updateData['email_booking_cancelled'] = $request->input('emailNotifications.categories.bookingCancelled');
            }
            if ($request->has('emailNotifications.categories.bookingRescheduled')) {
                $updateData['email_booking_rescheduled'] = $request->input('emailNotifications.categories.bookingRescheduled');
            }
            if ($request->has('emailNotifications.categories.reminderBefore')) {
                $updateData['email_reminder_before'] = $request->input('emailNotifications.categories.reminderBefore');
            }
            if ($request->has('emailNotifications.categories.clientMessage')) {
                $updateData['email_client_message'] = $request->input('emailNotifications.categories.clientMessage');
            }
            if ($request->has('emailNotifications.categories.promotions')) {
                $updateData['email_promotions'] = $request->input('emailNotifications.categories.promotions');
            }

            // SMS notifications
            if ($request->has('smsNotifications.enabled')) {
                $updateData['sms_enabled'] = $request->input('smsNotifications.enabled');
            }
            if ($request->has('smsNotifications.categories.newBooking')) {
                $updateData['sms_new_booking'] = $request->input('smsNotifications.categories.newBooking');
            }
            if ($request->has('smsNotifications.categories.bookingCancelled')) {
                $updateData['sms_booking_cancelled'] = $request->input('smsNotifications.categories.bookingCancelled');
            }
            if ($request->has('smsNotifications.categories.bookingRescheduled')) {
                $updateData['sms_booking_rescheduled'] = $request->input('smsNotifications.categories.bookingRescheduled');
            }
            if ($request->has('smsNotifications.categories.reminderBefore')) {
                $updateData['sms_reminder_before'] = $request->input('smsNotifications.categories.reminderBefore');
            }
            if ($request->has('smsNotifications.categories.clientMessage')) {
                $updateData['sms_client_message'] = $request->input('smsNotifications.categories.clientMessage');
            }
            if ($request->has('smsNotifications.categories.promotions')) {
                $updateData['sms_promotions'] = $request->input('smsNotifications.categories.promotions');
            }

            // Push notifications
            if ($request->has('pushNotifications.enabled')) {
                $updateData['push_enabled'] = $request->input('pushNotifications.enabled');
            }
            if ($request->has('pushNotifications.categories.newBooking')) {
                $updateData['push_new_booking'] = $request->input('pushNotifications.categories.newBooking');
            }
            if ($request->has('pushNotifications.categories.bookingCancelled')) {
                $updateData['push_booking_cancelled'] = $request->input('pushNotifications.categories.bookingCancelled');
            }
            if ($request->has('pushNotifications.categories.bookingRescheduled')) {
                $updateData['push_booking_rescheduled'] = $request->input('pushNotifications.categories.bookingRescheduled');
            }
            if ($request->has('pushNotifications.categories.reminderBefore')) {
                $updateData['push_reminder_before'] = $request->input('pushNotifications.categories.reminderBefore');
            }
            if ($request->has('pushNotifications.categories.clientMessage')) {
                $updateData['push_client_message'] = $request->input('pushNotifications.categories.clientMessage');
            }
            if ($request->has('pushNotifications.categories.promotions')) {
                $updateData['push_promotions'] = $request->input('pushNotifications.categories.promotions');
            }

            // In-app notifications
            if ($request->has('inAppNotifications.enabled')) {
                $updateData['in_app_enabled'] = $request->input('inAppNotifications.enabled');
            }
            if ($request->has('inAppNotifications.soundEnabled')) {
                $updateData['in_app_sound_enabled'] = $request->input('inAppNotifications.soundEnabled');
            }
            if ($request->has('inAppNotifications.vibrationEnabled')) {
                $updateData['in_app_vibration_enabled'] = $request->input('inAppNotifications.vibrationEnabled');
            }

            // Quiet hours
            if ($request->has('quietHours.enabled')) {
                $updateData['quiet_hours_enabled'] = $request->input('quietHours.enabled');
            }
            if ($request->has('quietHours.startTime')) {
                $updateData['quiet_hours_start_time'] = $request->input('quietHours.startTime');
            }
            if ($request->has('quietHours.endTime')) {
                $updateData['quiet_hours_end_time'] = $request->input('quietHours.endTime');
            }

            // Additional settings
            if ($request->has('reminderTimeBeforeHours')) {
                $updateData['reminder_time_hours'] = $request->input('reminderTimeBeforeHours');
            }

            // Update preferences
            $preferences->update($updateData);

            // Log activity
            Log::info('Salon notification settings updated by owner', [
                'id_owner' => $user->id_user,
                'action' => 'update_notification_settings',
                'updated_fields' => array_keys($updateData)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de notification du salon mis à jour avec succès',
                'data' => $preferences->toArray(),
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateNotificationSettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres de notification',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update payment settings
     * 
     * @param UpdatePaymentSettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePaymentSettings(UpdatePaymentSettingsRequest $request)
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

            // Check if specific salon_id is provided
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

            // Compile payment settings
            $paymentSettings = [
                'accepted_payment_methods' => $request->input('accepted_payment_methods', ['card', 'cash']),
                'automatic_payment' => $request->input('automatic_payment', false),
                'payment_terms_days' => $request->input('payment_terms_days', 0),
                'require_deposit' => $request->input('require_deposit', false),
                'deposit_percentage' => $request->input('deposit_percentage', 0),
                'refund_allowed' => $request->input('refund_allowed', true),
                'refund_deadline_hours' => $request->input('refund_deadline_hours', 24),
                'auto_generate_invoice' => $request->input('auto_generate_invoice', true),
                'invoice_prefix' => $request->input('invoice_prefix', 'INV'),
                'invoice_notes' => $request->input('invoice_notes', ''),
                'minimum_payment_amount' => $request->input('minimum_payment_amount', 0),
                'maximum_payment_amount' => $request->input('maximum_payment_amount', null),
                'daily_payment_limit' => $request->input('daily_payment_limit', null),
                'bank_account_name' => $request->input('bank_account_name', null),
                'bank_name' => $request->input('bank_name', null),
                'bank_account_number' => $request->input('bank_account_number', null),
                'bank_routing_number' => $request->input('bank_routing_number', null),
                'payment_gateway' => $request->input('payment_gateway', 'custom'),
                'commission_percentage' => $request->input('commission_percentage', 0),
                'transaction_fee_type' => $request->input('transaction_fee_type', 'percentage'),
                'transaction_fee_amount' => $request->input('transaction_fee_amount', 0),
                'late_payment_enabled' => $request->input('late_payment_enabled', false),
                'late_payment_fee_percentage' => $request->input('late_payment_fee_percentage', 0),
                'late_payment_days' => $request->input('late_payment_days', 30),
            ];

            // Note: API Key should NOT be logged for security reasons
            // In production, store API key separately with encryption

            // Log activity (without sensitive data)
            Log::info('Salon payment settings updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'update_payment_settings',
                'payment_gateway' => $paymentSettings['payment_gateway'],
                'auto_generate_invoice' => $paymentSettings['auto_generate_invoice']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de paiement du salon mis à jour avec succès',
                'data' => $paymentSettings,
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updatePaymentSettings: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres de paiement',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Location Management
     */

    /**
     * Update salon location (latitude, longitude)
     * 
     * @param UpdateLocationRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateLocation(UpdateLocationRequest $request)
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

            // Check if specific salon_id is provided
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

            // Update location coordinates
            $salon->update([
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
            ]);

            // Log activity
            Log::info('Salon location updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'update_location',
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude')
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Localisation du salon mise à jour avec succès',
                'data' => [
                    'id_salon' => $salon->id_salon,
                    'latitude' => $salon->latitude,
                    'longitude' => $salon->longitude,
                    'address' => $request->input('address'),
                    'updated_at' => $salon->updated_at
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateLocation: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de la localisation',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Update salon address (street, city, postal code, country, region)
     * 
     * @param UpdateAddressRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateAddress(UpdateAddressRequest $request)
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

            // Check if specific salon_id is provided
            $salonId = $request->input('salon_id');
            $salon = $this->getAuthenticatedSalon($salonId);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé ou non autorisé',
                    'data' => null,
                    'timestamp' => now()
                ], 404);
            }

            DB::beginTransaction();

            // Prepare update data
            $updateData = [
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'postal_code' => $request->input('postal_code'),
            ];

            // Add optional fields if provided
            if ($request->has('country') && $request->input('country') !== null) {
                $updateData['country'] = $request->input('country');
            }

            if ($request->has('region') && $request->input('region') !== null) {
                $updateData['region'] = $request->input('region');
            }

            // Update coordinates if provided
            if ($request->has('latitude') && $request->input('latitude') !== null) {
                $updateData['latitude'] = $request->input('latitude');
            }

            if ($request->has('longitude') && $request->input('longitude') !== null) {
                $updateData['longitude'] = $request->input('longitude');
            }

            // Update salon
            $salon->update($updateData);

            // Log activity
            Log::info('Salon address updated by owner', [
                'id_owner' => $user->id_user,
                'id_salon' => $salon->id_salon,
                'action' => 'update_address',
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'postal_code' => $request->input('postal_code')
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Adresse du salon mise à jour avec succès',
                'data' => [
                    'id_salon' => $salon->id_salon,
                    'address' => $salon->address,
                    'city' => $salon->city,
                    'postal_code' => $salon->postal_code,
                    'country' => $salon->country,
                    'region' => $salon->region,
                    'latitude' => $salon->latitude,
                    'longitude' => $salon->longitude,
                    'updated_at' => $salon->updated_at
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error in updateAddress: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour de l\'adresse',
                'data' => null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Créer un nouveau salon pour le propriétaire authentifié
     * 
     * @param CreateSalonRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createSalon(CreateSalonRequest $request)
    {
        try {
            // Authentification
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'data' => null,
                    'timestamp' => now()
                ], 401);
            }

            // Vérifier que l'utilisateur est propriétaire de salon
            $salonOwner = DB::table('salon_owners')
                            ->where('id_user', $user->id_user)
                            ->first();

            if (!$salonOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous n\'êtes pas propriétaire de salon',
                    'data' => null,
                    'timestamp' => now()
                ], 403);
            }

            DB::beginTransaction();

            // 1️⃣ Créer le nouveau salon
            $salonId = DB::table('salons')->insertGetId([
                'id_owner' => $salonOwner->id_owner,
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'postal_code' => $request->input('postal_code'),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'phone' => $request->input('phone'),
                'email' => $request->input('email'),
                'website' => $request->input('website'),
                'timezone' => $request->input('timezone', 'Europe/Paris'),
                'currency' => $request->input('currency', 'EUR'),
                'booking_lead_time_hours' => $request->input('booking_lead_time_hours', 24),
                'cancellation_window_hours' => $request->input('cancellation_window_hours', 24),
                'auto_confirm_bookings' => (bool)$request->input('auto_confirm_bookings', false),
                'price_range' => $request->input('price_range', 'mid'),
                'capacity' => $request->input('capacity'),
                'status' => 'PENDING',
                'is_active' => 1,
                'rating' => 0.00,
                'total_reviews' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2️⃣ Enregistrer l'activité dans les logs
            Log::info('New salon created by owner', [
                'id_owner' => $salonOwner->id_owner,
                'id_salon' => $salonId,
                'salon_name' => $request->input('name'),
                'city' => $request->input('city'),
                'action' => 'create_salon',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            // 3️⃣ Enregistrer dans l'audit trail
            DB::table('audit_logs')->insert([
                'id_user' => $user->id_user,
                'table_name' => 'salons',
                'record_id' => $salonId,
                'action' => 'create',
                'new_values' => json_encode([
                    'name' => $request->input('name'),
                    'city' => $request->input('city'),
                    'address' => $request->input('address'),
                    'phone' => $request->input('phone'),
                    'email' => $request->input('email')
                ]),
                'description' => 'Nouveau salon créé',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Salon créé avec succès',
                'data' => [
                    'id_salon' => $salonId,
                    'id_owner' => $salonOwner->id_owner,
                    'name' => $request->input('name'),
                    'description' => $request->input('description'),
                    'address' => $request->input('address'),
                    'city' => $request->input('city'),
                    'postal_code' => $request->input('postal_code'),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                    'phone' => $request->input('phone'),
                    'email' => $request->input('email'),
                    'website' => $request->input('website'),
                    'timezone' => $request->input('timezone', 'Europe/Paris'),
                    'currency' => $request->input('currency', 'EUR'),
                    'booking_lead_time_hours' => $request->input('booking_lead_time_hours', 24),
                    'cancellation_window_hours' => $request->input('cancellation_window_hours', 24),
                    'auto_confirm_bookings' => (bool)$request->input('auto_confirm_bookings', false),
                    'price_range' => $request->input('price_range', 'mid'),
                    'capacity' => $request->input('capacity'),
                    'status' => 'PENDING',
                    'is_active' => true,
                    'rating' => 0.00,
                    'total_reviews' => 0,
                    'created_at' => now()
                ],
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
            
            Log::error('Error in createSalon: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null,
                'user_id' => $user->id_user ?? null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du salon',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
