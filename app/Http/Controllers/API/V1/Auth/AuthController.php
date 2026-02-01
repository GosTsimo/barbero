<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\AuditLog;
use App\Models\UserConsent;
use App\Models\ActivityLog;
use App\Http\Requests\API\V1\RegisterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Enregistrer un nouvel utilisateur
     * 
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();

            // 1. Créer l'utilisateur
            $user = $this->createUser($request);

            // 2. Créer le profil client associé
            $client = $this->createClientProfile($user, $request);

            // 3. Enregistrer les consentements RGPD
            $this->recordUserConsents($user, $request);

            // 4. Enregistrer dans l'audit trail
            $this->logAuditTrail($user, 'create', 'User registration');

            // 5. Enregistrer l'activité
            $this->logActivity($user, 'registration', 'Nouvel utilisateur inscrit');

            // 6. Sauvegarder le device token si fourni
            if ($request->has('device_token') && $request->filled('device_token')) {
                $user->userDevices()->create([
                    'device_type' => $request->input('device_type', 'mobile'),
                    'device_id' => $request->input('device_id'),
                    'expo_push_token' => $request->input('device_token'),
                    'last_active' => now(),
                ]);
            }

            DB::commit();

            // Générer le token d'authentification
            $token = $user->createToken('api_token', ['*'])->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie',
                'data' => [
                    'id_user' => $user->id_user,
                    'email' => $user->email,
                    'name' => $user->name,
                    'phone_number' => $user->phone_number,
                    'primary_role' => $user->primary_role,
                    'is_active' => $user->is_active,
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            $this->logAuditTrail(null, 'create', 'User registration validation failed', [
                'errors' => $e->validator->errors(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Registration error: ' . $e->getMessage(), [
                'email' => $request->email,
                'ip_address' => $request->ip(),
                'exception' => $e,
            ]);

            $this->logAuditTrail(null, 'create', 'User registration failed', [
                'error' => $e->getMessage(),
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription. Veuillez réessayer.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Créer un nouvel utilisateur
     * 
     * @param RegisterRequest $request
     * @return User
     */
    private function createUser(RegisterRequest $request): User
    {
        return User::create([
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password_hash' => Hash::make($request->password),
            'name' => $request->name,
            'primary_role' => 'client', // Rôle par défaut
            'active_roles' => json_encode(['client']),
            'is_active' => true,
            'is_deleted' => false,
            'language' => $request->input('language', 'FR'),
        ]);
    }

    /**
     * Créer le profil client associé
     * 
     * @param User $user
     * @param RegisterRequest $request
     * @return Client
     */
    private function createClientProfile(User $user, RegisterRequest $request): Client
    {
        return Client::create([
            'id_user' => $user->id_user,
            'phone_number' => $request->phone_number,
            'gender' => $request->input('gender'),
            'date_of_birth' => $request->input('date_of_birth'),
            'preferred_service' => $request->input('preferred_service'),
            'referral_code' => $this->generateReferralCode(),
            'referrals_count' => 0,
            'total_spent' => 0,
            'preferred_barber_id' => null,
            'preferred_salon_id' => null,
            'is_active' => true,
            'is_deleted' => false,
        ]);
    }

    /**
     * Enregistrer les consentements RGPD
     * 
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function recordUserConsents(User $user, RegisterRequest $request): void
    {
        $consentTypes = [
            'data_processing' => true, // Obligatoire
            'marketing' => $request->input('consent_marketing', false),
            'analytics' => $request->input('consent_analytics', false),
            'cookies' => $request->input('consent_cookies', false),
            'sms' => $request->input('consent_sms', false),
            'email' => $request->input('consent_email', true),
        ];

        foreach ($consentTypes as $type => $accepted) {
            UserConsent::create([
                'id_user' => $user->id_user,
                'id_salon' => null,
                'consent_type' => $type,
                'status' => $accepted ? 'accepted' : 'declined',
                'consent_date' => now(),
                'is_explicit' => true,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'channel' => 'mobile_app',
                'version' => config('app.terms_version', '1.0'),
            ]);
        }
    }

    /**
     * Enregistrer dans l'audit trail
     * 
     * @param User|null $user
     * @param string $action
     * @param string $description
     * @param array $metadata
     * @return void
     */
    private function logAuditTrail(?User $user, string $action, string $description, array $metadata = []): void
    {
        try {
            AuditLog::create([
                'id_user' => $user?->id_user,
                'table_name' => 'users',
                'record_id' => $user?->id_user,
                'action' => $action,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'additional_metadata' => json_encode($metadata),
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to log audit trail: ' . $e->getMessage());
        }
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
        try {
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => $action,
                'description' => $description,
                'causer_type' => User::class,
                'causer_id' => $user->id_user,
                'subject_type' => User::class,
                'subject_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to log activity: ' . $e->getMessage());
        }
    }

    /**
     * Générer un code de parrainage unique
     * 
     * @return string
     */
    private function generateReferralCode(): string
    {
        do {
            $code = strtoupper(substr(md5(uniqid()), 0, 8));
        } while (Client::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Se connecter (login)
     * 
     * @param LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request)
    {
        try {
            $user = User::where('email', $request->email)
                ->where('is_deleted', false)
                ->first();

            if (!$user || !Hash::check($request->password, $user->password_hash)) {
                $this->logAuditTrail(null, 'update', 'Failed login attempt', [
                    'email' => $request->email,
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Identifiants invalides'
                ], 401);
            }

            if (!$user->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce compte est désactivé'
                ], 403);
            }

            // Enregistrer le login
            $user->update(['last_login' => now()]);
            
            $this->logActivity($user, 'login', 'Connexion réussie');
            $this->logAuditTrail($user, 'update', 'User login successful');

            // Sauvegarder le device token si fourni
            if ($request->has('device_token') && $request->filled('device_token')) {
                $user->userDevices()->updateOrCreate(
                    ['expo_push_token' => $request->input('device_token')],
                    [
                        'device_type' => $request->input('device_type', 'mobile'),
                        'device_id' => $request->input('device_id'),
                        'last_active' => now(),
                    ]
                );
            }

            $token = $user->createToken('api_token', ['*'])->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'data' => [
                    'id_user' => $user->id_user,
                    'email' => $user->email,
                    'name' => $user->name,
                    'primary_role' => $user->primary_role,
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la connexion'
            ], 500);
        }
    }

    /**
     * Se déconnecter (logout)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Révoquer tous les tokens
            $user->tokens()->delete();

            $this->logActivity($user, 'logout', 'Déconnexion réussie');
            $this->logAuditTrail($user, 'update', 'User logout');

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion'
            ], 500);
        }
    }
}
