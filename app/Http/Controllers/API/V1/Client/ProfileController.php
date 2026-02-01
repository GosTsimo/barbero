<?php

namespace App\Http\Controllers\API\V1\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Http\Requests\API\V1\UpdateProfileRequest;
use App\Http\Requests\API\V1\UploadImageRequest;
use App\Http\Requests\API\V1\DeleteAccountRequest;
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
}
