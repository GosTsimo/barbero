<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\UserPreference;
use App\Models\NotificationPreference;
use App\Http\Requests\API\V1\UpdateProfileRequest;
use App\Http\Requests\API\V1\UploadImageRequest;
use App\Http\Requests\API\V1\DeleteAccountRequest;
use App\Http\Requests\API\V1\UpdatePreferencesRequest;
use App\Http\Requests\API\V1\UpdateNotificationPreferencesRequest;
use App\Http\Requests\API\V1\UpdateHairProfileRequest;
use App\Http\Requests\API\V1\UpdateClipperSettingsRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Cloudinary\Cloudinary;

class ProfileController extends Controller
{
    private $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('cloudinary.cloud_name'),
                'api_key' => config('cloudinary.api_key'),
                'api_secret' => config('cloudinary.api_secret'),
            ]
        ]);
    }

    /**
     * Obtenir le profil complet de l'utilisateur
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProfile()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Charger les relations
            $user->load(['client', 'security_settings', 'user_preference', 'roles']);

            return response()->json([
                'success' => true,
                'message' => 'Profil récupéré avec succès',
                'data' => [
                    'id' => $user->id_user,
                    'email' => $user->email,
                    'name' => $user->name,
                    'phone_number' => $user->phone_number,
                    'primary_role' => $user->primary_role,
                    'is_active' => $user->is_active,
                    'last_login' => $user->last_login,
                    'created_at' => $user->created_at,
                    'client' => $user->client ? [
                        'gender' => $user->client->gender,
                        'date_of_birth' => $user->client->date_of_birth,
                        'preferred_service' => $user->client->preferred_service,
                        'profile_picture_url' => $user->client->profile_picture_url,
                        'preferences' => json_decode($user->client->preferences, true),
                    ] : null,
                    'security_settings' => $user->security_settings ? [
                        'two_factor_enabled' => $user->security_settings->two_factor_enabled,
                        'two_factor_method' => $user->security_settings->two_factor_method,
                        'login_notifications' => $user->security_settings->login_notifications,
                        'profile_public' => $user->security_settings->profile_public,
                    ] : null,
                    'preferences' => $user->user_preference ? [
                        'notifications' => $user->user_preference->notifications,
                        'email_updates' => $user->user_preference->email_updates,
                        'sms_reminders' => $user->user_preference->sms_reminders,
                        'promotional_offers' => $user->user_preference->promotional_offers,
                        'theme_mode' => $user->user_preference->theme_mode,
                        'timezone' => $user->user_preference->timezone,
                    ] : null,
                    'roles' => $user->roles->pluck('name'),
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get profile error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du profil',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Mettre à jour le profil de l'utilisateur
     * 
     * @param UpdateProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            DB::beginTransaction();

            // Mettre à jour les données utilisateur
            $user->update($request->only([
                'name',
                'phone_number',
            ]));

            // Mettre à jour les données du client
            if ($user->client) {
                $client = $user->client;
                $preferences = json_decode($client->preferences, true) ?? [];

                // Ajouter les nouvelles préférences
                if ($request->has('hair_type')) {
                    $preferences['hair_type'] = $request->hair_type;
                }
                if ($request->has('beard_type')) {
                    $preferences['beard_type'] = $request->beard_type;
                }

                $updateData = [
                    'preferences' => json_encode($preferences),
                ];

                // Mettre à jour les champs si présents dans la requête
                if ($request->has('gender')) {
                    $updateData['gender'] = $request->gender;
                }
                if ($request->has('date_of_birth')) {
                    $updateData['date_of_birth'] = $request->date_of_birth;
                }
                if ($request->has('preferred_service')) {
                    $updateData['preferred_service'] = $request->preferred_service;
                }

                $client->update($updateData);
            }

            // Mettre à jour les préférences utilisateur
            if ($user->user_preference && $request->has('language')) {
                $user->user_preference->update([
                    'timezone' => $request->input('timezone', $user->user_preference->timezone),
                ]);
            }

            DB::commit();

            // Log d'audit
            $this->logAuditTrail($user, 'update', 'Profile updated', [
                'fields' => $request->keys(),
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_profile', 'Profil mis à jour');

            return response()->json([
                'success' => true,
                'message' => 'Profil mis à jour avec succès',
                'data' => [
                    'id' => $user->id_user,
                    'name' => $user->name,
                    'phone_number' => $user->phone_number,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update profile error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du profil',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Mettre à jour la photo de profil
     * 
     * @param UploadImageRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfilePicture(UploadImageRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            if (!$user->client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            // Supprimer l'ancienne photo si elle existe
            if ($user->client->profile_picture_url) {
                $this->deleteCloudinaryImage($user->client->profile_picture_url);
            }

            // Uploader la nouvelle photo à Cloudinary
            $file = $request->file('profile_picture');
            $uploadResponse = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
                'folder' => 'barbero/profiles',
                'public_id' => 'user_' . $user->id_user . '_' . time(),
                'resource_type' => 'auto',
                'quality' => 'auto',
                'fetch_format' => 'auto',
            ]);

            // Mettre à jour le client avec la nouvelle URL
            $user->client->update([
                'profile_picture_url' => $uploadResponse['secure_url'],
            ]);

            $this->logAuditTrail($user, 'update', 'Profile picture updated', [
                'cloudinary_id' => $uploadResponse['public_id'],
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_profile_picture', 'Photo de profil mise à jour');

            return response()->json([
                'success' => true,
                'message' => 'Photo de profil mise à jour avec succès',
                'data' => [
                    'profile_picture_url' => $user->client->profile_picture_url,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Update profile picture error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement de la photo',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprimer la photo de profil
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteProfilePicture()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            if (!$user->client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            if (!$user->client->profile_picture_url) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune photo de profil à supprimer'
                ], 404);
            }

            // Supprimer l'image de Cloudinary
            $this->deleteCloudinaryImage($user->client->profile_picture_url);

            // Supprimer l'URL du client
            $user->client->update([
                'profile_picture_url' => null,
            ]);

            $this->logAuditTrail($user, 'delete', 'Profile picture deleted', [
                'ip_address' => request()->ip(),
            ]);

            $this->logActivity($user, 'delete_profile_picture', 'Photo de profil supprimée');

            return response()->json([
                'success' => true,
                'message' => 'Photo de profil supprimée avec succès'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Delete profile picture error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la photo',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprimer le compte utilisateur
     * Nécessite confirmation avec mot de passe
     * 
     * @param DeleteAccountRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteAccount(DeleteAccountRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Vérifier le mot de passe
            if (!Hash::check($request->password, $user->password_hash)) {
                $this->logAuditTrail($user, 'delete', 'Failed account deletion attempt', [
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Mot de passe incorrect'
                ], 401);
            }

            DB::beginTransaction();

            // Supprimer la photo de profil si elle existe
            if ($user->client && $user->client->profile_picture_url) {
                $this->deleteCloudinaryImage($user->client->profile_picture_url);
            }

            // Révoquer tous les tokens
            $user->tokens()->delete();

            // Marquer le compte comme supprimé (soft delete)
            $user->update([
                'is_deleted' => true,
                'is_active' => false,
            ]);

            // Optionnel: Supprimer les données sensibles
            $user->update([
                'email' => 'deleted_' . $user->id_user . '_' . time() . '@deleted.local',
                'phone_number' => null,
                'password_hash' => Hash::make(uniqid()),
            ]);

            DB::commit();

            $this->logAuditTrail($user, 'delete', 'Account deleted', [
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Compte supprimé avec succès. Toutes vos données ont été anonymisées.'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delete account error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du compte',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Supprimer une image de Cloudinary par URL
     * 
     * @param string $imageUrl
     * @return void
     */
    private function deleteCloudinaryImage(string $imageUrl)
    {
        try {
            // Extraire le public_id de l'URL
            $parts = parse_url($imageUrl);
            $pathParts = explode('/', $parts['path']);
            $filename = end($pathParts);
            $publicId = 'barbero/profiles/' . pathinfo($filename, PATHINFO_FILENAME);

            $this->cloudinary->uploadApi()->destroy($publicId);
        } catch (\Exception $e) {
            Log::warning('Failed to delete Cloudinary image: ' . $e->getMessage());
            // Ne pas lever d'exception, continuer
        }
    }

    /**
     * Enregistrer dans l'audit trail
     * 
     * @param User $user
     * @param string $action
     * @param string $description
     * @param array $metadata
     * @return void
     */
    private function logAuditTrail(User $user, string $action, string $description, array $metadata = []): void
    {
        DB::table('audit_logs')->insert([
            'id_user' => $user->id_user,
            'table_name' => 'users',
            'record_id' => $user->id_user,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'additional_metadata' => json_encode($metadata),
            'created_at' => now(),
        ]);
    }

    /**
     * Enregistrer l'activité utilisateur
     * 
     * @param User $user
     * @param string $action
     * @param string $description
     * @return void
     */
    private function logActivity(User $user, string $action, string $description): void
    {
        DB::table('activity_logs')->insert([
            'log_name' => 'client',
            'description' => $description,
            'causer_type' => User::class,
            'causer_id' => $user->id_user,
            'subject_type' => User::class,
            'subject_id' => $user->id_user,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 'success',
            'properties' => json_encode(['action' => $action]),
            'created_at' => now(),
        ]);
    }

    /**
     * Obtenir les préférences de l'utilisateur
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPreferences()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $preferences = $user->user_preference;

            if (!$preferences) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune préférence trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Préférences récupérées avec succès',
                'data' => [
                    'notifications' => $preferences->notifications,
                    'email_updates' => $preferences->email_updates,
                    'sms_reminders' => $preferences->sms_reminders,
                    'promotional_offers' => $preferences->promotional_offers,
                    'theme_mode' => $preferences->theme_mode,
                    'timezone' => $preferences->timezone,
                    'color_scheme' => $preferences->color_scheme,
                    'date_format' => $preferences->date_format,
                    'time_format' => $preferences->time_format,
                    'auto_booking_confirmation' => $preferences->auto_booking_confirmation,
                    'profile_visibility' => $preferences->profile_visibility,
                    'show_online_status' => $preferences->show_online_status,
                    'created_at' => $preferences->created_at,
                    'updated_at' => $preferences->updated_at,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get preferences error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des préférences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour les préférences de l'utilisateur
     * 
     * @param UpdatePreferencesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePreferences(UpdatePreferencesRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            DB::beginTransaction();

            $preferences = $user->user_preference;

            if (!$preferences) {
                // Créer les préférences par défaut si elles n'existent pas
                $preferences = UserPreference::create([
                    'id_user' => $user->id_user,
                    'notifications' => true,
                    'email_updates' => true,
                    'sms_reminders' => false,
                    'promotional_offers' => true,
                    'theme_mode' => 'light',
                    'timezone' => 'Africa/Casablanca',
                    'color_scheme' => 'blue',
                    'date_format' => 'DD/MM/YYYY',
                    'time_format' => '24H',
                    'auto_booking_confirmation' => true,
                    'profile_visibility' => 'private',
                    'show_online_status' => false,
                ]);
            }

            // Collecter les données à mettre à jour
            $updateData = [];
            foreach ($request->validated() as $key => $value) {
                if ($request->has($key)) {
                    $updateData[$key] = $value;
                }
            }

            // Mettre à jour les préférences
            $preferences->update($updateData);

            DB::commit();

            // Log d'audit
            $this->logAuditTrail($user, 'update', 'Preferences updated', [
                'fields' => array_keys($updateData),
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_preferences', 'Préférences mises à jour');

            return response()->json([
                'success' => true,
                'message' => 'Préférences mises à jour avec succès',
                'data' => $preferences->refresh()->toArray()
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update preferences error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des préférences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les préférences de notification de l'utilisateur
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getNotificationPreferences()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $notifPreferences = NotificationPreference::where('id_user', $user->id_user)->first();

            // Si aucune préférence existe, créer les préférences par défaut
            if (!$notifPreferences) {
                $notifPreferences = NotificationPreference::create([
                    'id_user' => $user->id_user,
                    'email_enabled' => true,
                    'email_new_booking' => true,
                    'email_booking_cancelled' => true,
                    'email_booking_rescheduled' => true,
                    'email_reminder_before' => true,
                    'email_client_message' => true,
                    'email_promotions' => true,
                    'sms_enabled' => false,
                    'sms_new_booking' => false,
                    'sms_booking_cancelled' => false,
                    'sms_booking_rescheduled' => false,
                    'sms_reminder_before' => false,
                    'sms_client_message' => false,
                    'sms_promotions' => false,
                    'push_enabled' => true,
                    'push_new_booking' => true,
                    'push_booking_cancelled' => true,
                    'push_booking_rescheduled' => true,
                    'push_reminder_before' => true,
                    'push_client_message' => true,
                    'push_promotions' => true,
                    'in_app_enabled' => true,
                    'in_app_sound_enabled' => true,
                    'in_app_vibration_enabled' => true,
                    'quiet_hours_enabled' => false,
                    'quiet_hours_start_time' => null,
                    'quiet_hours_end_time' => null,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Préférences de notification récupérées avec succès',
                'data' => [
                    'email' => [
                        'enabled' => $notifPreferences->email_enabled,
                        'new_booking' => $notifPreferences->email_new_booking,
                        'booking_cancelled' => $notifPreferences->email_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->email_booking_rescheduled,
                        'reminder_before' => $notifPreferences->email_reminder_before,
                        'client_message' => $notifPreferences->email_client_message,
                        'promotions' => $notifPreferences->email_promotions,
                    ],
                    'sms' => [
                        'enabled' => $notifPreferences->sms_enabled,
                        'new_booking' => $notifPreferences->sms_new_booking,
                        'booking_cancelled' => $notifPreferences->sms_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->sms_booking_rescheduled,
                        'reminder_before' => $notifPreferences->sms_reminder_before,
                        'client_message' => $notifPreferences->sms_client_message,
                        'promotions' => $notifPreferences->sms_promotions,
                    ],
                    'push' => [
                        'enabled' => $notifPreferences->push_enabled,
                        'new_booking' => $notifPreferences->push_new_booking,
                        'booking_cancelled' => $notifPreferences->push_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->push_booking_rescheduled,
                        'reminder_before' => $notifPreferences->push_reminder_before,
                        'client_message' => $notifPreferences->push_client_message,
                        'promotions' => $notifPreferences->push_promotions,
                    ],
                    'in_app' => [
                        'enabled' => $notifPreferences->in_app_enabled,
                        'sound_enabled' => $notifPreferences->in_app_sound_enabled,
                        'vibration_enabled' => $notifPreferences->in_app_vibration_enabled,
                    ],
                    'quiet_hours' => [
                        'enabled' => $notifPreferences->quiet_hours_enabled,
                        'start_time' => $notifPreferences->quiet_hours_start_time,
                        'end_time' => $notifPreferences->quiet_hours_end_time,
                    ],
                    'created_at' => $notifPreferences->created_at,
                    'updated_at' => $notifPreferences->updated_at,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get notification preferences error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des préférences de notification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour les préférences de notification de l'utilisateur
     * 
     * @param UpdateNotificationPreferencesRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateNotificationPreferences(UpdateNotificationPreferencesRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            DB::beginTransaction();

            $notifPreferences = NotificationPreference::where('id_user', $user->id_user)->first();

            if (!$notifPreferences) {
                // Créer les préférences par défaut si elles n'existent pas
                $notifPreferences = NotificationPreference::create([
                    'id_user' => $user->id_user,
                    'email_enabled' => true,
                    'email_new_booking' => true,
                    'email_booking_cancelled' => true,
                    'email_booking_rescheduled' => true,
                    'email_reminder_before' => true,
                    'email_client_message' => true,
                    'email_promotions' => true,
                    'sms_enabled' => false,
                    'sms_new_booking' => false,
                    'sms_booking_cancelled' => false,
                    'sms_booking_rescheduled' => false,
                    'sms_reminder_before' => false,
                    'sms_client_message' => false,
                    'sms_promotions' => false,
                    'push_enabled' => true,
                    'push_new_booking' => true,
                    'push_booking_cancelled' => true,
                    'push_booking_rescheduled' => true,
                    'push_reminder_before' => true,
                    'push_client_message' => true,
                    'push_promotions' => true,
                    'in_app_enabled' => true,
                    'in_app_sound_enabled' => true,
                    'in_app_vibration_enabled' => true,
                    'quiet_hours_enabled' => false,
                    'quiet_hours_start_time' => null,
                    'quiet_hours_end_time' => null,
                ]);
            }

            // Collecter les données à mettre à jour
            $updateData = [];
            foreach ($request->validated() as $key => $value) {
                if ($request->has($key)) {
                    $updateData[$key] = $value;
                }
            }

            // Mettre à jour les préférences de notification
            $notifPreferences->update($updateData);

            DB::commit();

            // Log d'audit
            $this->logAuditTrail($user, 'update', 'Notification preferences updated', [
                'fields' => array_keys($updateData),
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_notification_preferences', 'Préférences de notification mises à jour');

            return response()->json([
                'success' => true,
                'message' => 'Préférences de notification mises à jour avec succès',
                'data' => [
                    'email' => [
                        'enabled' => $notifPreferences->email_enabled,
                        'new_booking' => $notifPreferences->email_new_booking,
                        'booking_cancelled' => $notifPreferences->email_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->email_booking_rescheduled,
                        'reminder_before' => $notifPreferences->email_reminder_before,
                        'client_message' => $notifPreferences->email_client_message,
                        'promotions' => $notifPreferences->email_promotions,
                    ],
                    'sms' => [
                        'enabled' => $notifPreferences->sms_enabled,
                        'new_booking' => $notifPreferences->sms_new_booking,
                        'booking_cancelled' => $notifPreferences->sms_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->sms_booking_rescheduled,
                        'reminder_before' => $notifPreferences->sms_reminder_before,
                        'client_message' => $notifPreferences->sms_client_message,
                        'promotions' => $notifPreferences->sms_promotions,
                    ],
                    'push' => [
                        'enabled' => $notifPreferences->push_enabled,
                        'new_booking' => $notifPreferences->push_new_booking,
                        'booking_cancelled' => $notifPreferences->push_booking_cancelled,
                        'booking_rescheduled' => $notifPreferences->push_booking_rescheduled,
                        'reminder_before' => $notifPreferences->push_reminder_before,
                        'client_message' => $notifPreferences->push_client_message,
                        'promotions' => $notifPreferences->push_promotions,
                    ],
                    'in_app' => [
                        'enabled' => $notifPreferences->in_app_enabled,
                        'sound_enabled' => $notifPreferences->in_app_sound_enabled,
                        'vibration_enabled' => $notifPreferences->in_app_vibration_enabled,
                    ],
                    'quiet_hours' => [
                        'enabled' => $notifPreferences->quiet_hours_enabled,
                        'start_time' => $notifPreferences->quiet_hours_start_time,
                        'end_time' => $notifPreferences->quiet_hours_end_time,
                    ],
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update notification preferences error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des préférences de notification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir le profil de cheveux du client
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHairProfile()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            // Récupérer les données de cheveux stockées en JSON dans preferences
            $preferences = json_decode($client->preferences, true) ?? [];

            return response()->json([
                'success' => true,
                'message' => 'Profil de cheveux récupéré avec succès',
                'data' => [
                    'hair_type' => $client->hair_type,
                    'beard_type' => $client->beard_type,
                    'hair_color' => $preferences['hair_color'] ?? null,
                    'hair_texture' => $preferences['hair_texture'] ?? null,
                    'hair_density' => $preferences['hair_density'] ?? null,
                    'hair_length' => $preferences['hair_length'] ?? null,
                    'scalp_condition' => $preferences['scalp_condition'] ?? null,
                    'allergies' => $preferences['allergies'] ?? null,
                    'preferences' => $preferences['hair_preferences'] ?? null,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get hair profile error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du profil de cheveux',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour le profil de cheveux du client
     * 
     * @param UpdateHairProfileRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateHairProfile(UpdateHairProfileRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            DB::beginTransaction();

            // Mettre à jour les champs directs
            $updateData = [];
            if ($request->has('hair_type')) {
                $updateData['hair_type'] = $request->hair_type;
            }
            if ($request->has('beard_type')) {
                $updateData['beard_type'] = $request->beard_type;
            }

            // Mettre à jour les préférences JSON
            $preferences = json_decode($client->preferences, true) ?? [];
            
            if ($request->has('hair_color')) {
                $preferences['hair_color'] = $request->hair_color;
            }
            if ($request->has('hair_texture')) {
                $preferences['hair_texture'] = $request->hair_texture;
            }
            if ($request->has('hair_density')) {
                $preferences['hair_density'] = $request->hair_density;
            }
            if ($request->has('hair_length')) {
                $preferences['hair_length'] = $request->hair_length;
            }
            if ($request->has('scalp_condition')) {
                $preferences['scalp_condition'] = $request->scalp_condition;
            }
            if ($request->has('allergies')) {
                $preferences['allergies'] = $request->allergies;
            }
            if ($request->has('preferences')) {
                $preferences['hair_preferences'] = $request->preferences;
            }

            $updateData['preferences'] = json_encode($preferences);

            // Mettre à jour le client
            $client->update($updateData);

            DB::commit();

            // Log d'audit
            $this->logAuditTrail($user, 'update', 'Hair profile updated', [
                'fields' => array_keys($request->validated()),
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_hair_profile', 'Profil de cheveux mis à jour');

            return response()->json([
                'success' => true,
                'message' => 'Profil de cheveux mis à jour avec succès',
                'data' => [
                    'hair_type' => $client->hair_type,
                    'beard_type' => $client->beard_type,
                    'hair_color' => $preferences['hair_color'] ?? null,
                    'hair_texture' => $preferences['hair_texture'] ?? null,
                    'hair_density' => $preferences['hair_density'] ?? null,
                    'hair_length' => $preferences['hair_length'] ?? null,
                    'scalp_condition' => $preferences['scalp_condition'] ?? null,
                    'allergies' => $preferences['allergies'] ?? null,
                    'preferences' => $preferences['hair_preferences'] ?? null,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update hair profile error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du profil de cheveux',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtenir les paramètres de tondeuse du client
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getClipperSettings()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            // Récupérer les données de tondeuse stockées en JSON dans preferences
            $preferences = json_decode($client->preferences, true) ?? [];

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de tondeuse récupérés avec succès',
                'data' => [
                    'preferred_clipper_size' => $preferences['preferred_clipper_size'] ?? null,
                    'clipper_fade_style' => $preferences['clipper_fade_style'] ?? null,
                    'beard_style' => $preferences['beard_style'] ?? null,
                    'beard_length' => $preferences['beard_length'] ?? null,
                    'preferred_edge_style' => $preferences['preferred_edge_style'] ?? null,
                    'line_up_preference' => $preferences['line_up_preference'] ?? null,
                    'sensitive_areas' => $preferences['sensitive_areas'] ?? null,
                    'special_instructions' => $preferences['special_instructions'] ?? null,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get clipper settings error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des paramètres de tondeuse',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour les paramètres de tondeuse du client
     * 
     * @param UpdateClipperSettingsRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateClipperSettings(UpdateClipperSettingsRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $client = $user->client;

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil client non trouvé'
                ], 404);
            }

            DB::beginTransaction();

            // Mettre à jour les préférences JSON
            $preferences = json_decode($client->preferences, true) ?? [];
            
            if ($request->has('preferred_clipper_size')) {
                $preferences['preferred_clipper_size'] = $request->preferred_clipper_size;
            }
            if ($request->has('clipper_fade_style')) {
                $preferences['clipper_fade_style'] = $request->clipper_fade_style;
            }
            if ($request->has('beard_style')) {
                $preferences['beard_style'] = $request->beard_style;
            }
            if ($request->has('beard_length')) {
                $preferences['beard_length'] = $request->beard_length;
            }
            if ($request->has('preferred_edge_style')) {
                $preferences['preferred_edge_style'] = $request->preferred_edge_style;
            }
            if ($request->has('line_up_preference')) {
                $preferences['line_up_preference'] = $request->line_up_preference;
            }
            if ($request->has('sensitive_areas')) {
                $preferences['sensitive_areas'] = $request->sensitive_areas;
            }
            if ($request->has('special_instructions')) {
                $preferences['special_instructions'] = $request->special_instructions;
            }

            // Mettre à jour le client
            $client->update([
                'preferences' => json_encode($preferences),
            ]);

            DB::commit();

            // Log d'audit
            $this->logAuditTrail($user, 'update', 'Clipper settings updated', [
                'fields' => array_keys($request->validated()),
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_clipper_settings', 'Paramètres de tondeuse mis à jour');

            return response()->json([
                'success' => true,
                'message' => 'Paramètres de tondeuse mis à jour avec succès',
                'data' => [
                    'preferred_clipper_size' => $preferences['preferred_clipper_size'] ?? null,
                    'clipper_fade_style' => $preferences['clipper_fade_style'] ?? null,
                    'beard_style' => $preferences['beard_style'] ?? null,
                    'beard_length' => $preferences['beard_length'] ?? null,
                    'preferred_edge_style' => $preferences['preferred_edge_style'] ?? null,
                    'line_up_preference' => $preferences['line_up_preference'] ?? null,
                    'sensitive_areas' => $preferences['sensitive_areas'] ?? null,
                    'special_instructions' => $preferences['special_instructions'] ?? null,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update clipper settings error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres de tondeuse',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
