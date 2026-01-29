<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Models\ActivityLog;
use App\Models\SystemLog;
use App\Models\UserDevice;
use App\Models\UserSession;
use App\Models\LoyaltyPoint;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use App\Services\PasswordResetService;
use App\Http\Requests\AddBarberRoleRequest;
use App\Http\Requests\AddSalonOwnerRoleRequest;
use App\Http\Requests\SendPasswordResetLinkRequest;
use App\Http\Requests\VerifyResetCodeRequest;
use App\Http\Requests\ConfirmPasswordResetRequest;
use App\Http\Requests\CreateAdminRequest;
use App\Http\Requests\MergeGuestAccountRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    protected $authService;
    protected $passwordResetService;

    public function __construct(AuthService $authService, PasswordResetService $passwordResetService)
    {
        $this->authService = $authService;
        $this->passwordResetService = $passwordResetService;
    }

    /**
     * Inscrire un nouvel utilisateur avec gestion des rôles
     */
    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();

            // Log tentative si 'admin' est fourni (double protection)
            if ($request->filled('role') && $request->input('role') === 'admin') {
                SystemLog::create([
                    'action_type' => 'register_admin_attempt',
                    'table_name' => 'users',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            }
            
            // Créer l'utilisateur
            $user = $this->authService->registerUser($request->validated());

            // 1. Enregistrer l'activité de création de compte
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'registration',
                'description' => 'Création initiale du compte ' . $user->primary_role,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $user->id_user,
                'ip_address' => $request->ip(),
                'status' => 'success',
            ]);

            // 2. Enregistrer dans les logs système
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'user_created',
                'table_name' => 'users',
                'record_id' => $user->id_user,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // 3. Enregistrer le device si fourni (pour les notifications push)
            if ($request->has('device_token') && $request->filled('device_token')) {
                UserDevice::create([
                    'id_user' => $user->id_user,
                    'expo_push_token' => $request->input('device_token'),
                    'device_type' => $request->input('device_type', 'mobile'),
                    'device_id' => null,
                    'last_active' => now(),
                ]);
            }

            // 4. Initialiser les points de fidélité (bonus de bienvenue = 0)
            // Créer seulement pour les clients
            if ($user->primary_role === 'client') {
                $client = $this->authService->getClientProfile($user);
                if ($client) {
                    LoyaltyPoint::create([
                        'id_client' => $client->id_clients,
                        'transaction_type' => 'earned',
                        'source_type' => 'REGISTRATION',
                        'points' => 0,
                        'current_balance' => 0,
                        'status' => 'active',
                        'notes' => 'Points de bienvenue - Inscription',
                    ]);
                }
            }

            // 5. Gérer le parrainage si un code de référence est fourni
            if ($request->has('referral_code') && $request->filled('referral_code')) {
                $this->handleReferral($user, $request->input('referral_code'));
            }

            DB::commit();

            // Générer le token d'authentification
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'role' => $user->primary_role
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Enregistrer l'erreur
            SystemLog::create([
                'action_type' => 'user_creation_failed',
                'table_name' => 'users',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Gérer le parrainage
     */
    private function handleReferral($newUser, $referralCode)
    {
        // Chercher le parrain dans la table clients via referral_code
        $referrerClient = Client::where('referral_code', $referralCode)->first();

        if ($referrerClient && $referrerClient->id_user !== $newUser->id_user) {
            // Incrémenter le compteur de parrainages du parrain
            $referrerClient->increment('referrals_count');

            // Ajouter des points de fidélité au filleul (bonus de bienvenue)
            $newClient = $this->authService->getClientProfile($newUser);
            if ($newClient) {
                // Créer une entrée de points de bienvenue pour le filleul
                LoyaltyPoint::create([
                    'id_client' => $newClient->id_clients,
                    'transaction_type' => 'earned',
                    'source_type' => 'REFERRAL',
                    'points' => 50,  // Bonus pour le filleul
                    'current_balance' => 50,
                    'status' => 'active',
                    'notes' => 'Bonus de bienvenue - Parrainé par: ' . $referralCode,
                ]);
            }
            
            // Ajouter une récompense au parrain (pour chaque parrainage réussi)
            LoyaltyPoint::create([
                'id_client' => $referrerClient->id_clients,
                'transaction_type' => 'earned',
                'source_type' => 'REFERRAL',
                'points' => 25,  // Récompense pour le parrain
                'current_balance' => 25,
                'status' => 'active',
                'notes' => 'Récompense de parrainage - Client invité: ' . $newUser->email,
            ]);
            
            // Enregistrer l'action dans activity_logs
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'referral',
                'description' => 'Inscription via code de parrainage: ' . $referralCode,
                'causer_type' => 'App\Models\User',
                'causer_id' => $newUser->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $newUser->id_user,
                'ip_address' => request()->ip(),
                'status' => 'success',
            ]);
            
            // Enregistrer aussi l'action pour le parrain
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'referral_earned',
                'description' => 'Nouveau client parrainé: ' . $newUser->email,
                'causer_type' => 'App\Models\User',
                'causer_id' => $referrerClient->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $referrerClient->id_user,
                'ip_address' => request()->ip(),
                'status' => 'success',
            ]);
        }
    }

    /**
     * Connecter l'utilisateur avec email ou numéro de téléphone
     */
    public function login(LoginRequest $request)
    {
        try {
            $validated = $request->validated();
            $user = $this->authService->authenticateUser(
                $validated['email_or_phone'],
                $validated['password']
            );

            if (!$user) {
                // Tentative échouée : identifiants invalides
                ActivityLog::create([
                    'log_name' => 'auth',
                    'action' => 'login_failed',
                    'description' => 'Tentative de connexion échouée - Identifiants invalides - Email/Phone: ' . $validated['email_or_phone'],
                    'ip_address' => $request->ip(),
                    'status' => 'failed',
                ]);

                SystemLog::create([
                    'action_type' => 'login_failed_invalid_credentials',
                    'table_name' => 'users',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Identifiants invalides'
                ], 401);
            }

            // Vérifier que l'utilisateur est actif
            if (!$user->is_active) {
                // Tentative échouée : compte désactivé
                ActivityLog::create([
                    'log_name' => 'auth',
                    'action' => 'login_failed',
                    'description' => 'Tentative de connexion échouée - Compte désactivé',
                    'causer_type' => 'App\Models\User',
                    'causer_id' => $user->id_user,
                    'subject_type' => 'App\Models\User',
                    'subject_id' => $user->id_user,
                    'ip_address' => $request->ip(),
                    'status' => 'failed',
                ]);

                SystemLog::create([
                    'id_user' => $user->id_user,
                    'action_type' => 'login_failed_account_inactive',
                    'table_name' => 'users',
                    'record_id' => $user->id_user,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Compte désactivé'
                ], 403);
            }

            // Gérer le device_token s'il est fourni
            if ($request->has('device_token') && $request->filled('device_token')) {
                $this->updateOrCreateDevice($user, $request);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            // Créer une entrée de session dans user_sessions
            UserSession::create([
                'id_user' => $user->id_user,
                'token_hash' => hash('sha256', $token),
                'device_name' => $request->input('device_name', 'Unknown Device'),
                'browser' => $request->input('browser', 'Unknown Browser'),
                'os' => $request->input('os', 'Unknown OS'),
                'ip_address' => $request->ip(),
                'last_activity' => now(),
                'is_active' => true,
            ]);

            // Mettre à jour la dernière connexion
            $user->update(['last_login' => now()]);

            // Enregistrer la connexion réussie dans activity_logs
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'login',
                'description' => 'Connexion réussie',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $user->id_user,
                'ip_address' => $request->ip(),
                'status' => 'success',
            ]);

            // Enregistrer aussi dans les logs système
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'user_login',
                'table_name' => 'users',
                'record_id' => $user->id_user,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                    'role' => $user->primary_role,
                    'salon_id' => $this->getSalonIdForUser($user),
                    'salon_data' => $this->getSalonDataForUser($user),
                ]
            ], 200);

        } catch (\Exception $e) {
            // Erreur système lors de la connexion
            SystemLog::create([
                'action_type' => 'login_error',
                'table_name' => 'users',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la connexion',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mettre à jour ou créer un device pour l'utilisateur
     * Gère les cas suivants:
     * 1. Même token → Pas de doublon (juste marquer comme actif)
     * 2. Nouveau token Android → AJOUTER (pas remplacer, avoir 2 Android avec tokens différents)
     * 3. Android puis iOS → 2 devices différents stockés
     */
    private function updateOrCreateDevice($user, $request)
    {
        $expoToken = $request->input('device_token');
        $deviceType = $request->input('device_type', 'mobile');

        // CAS 1: Le expo_push_token existe déjà pour cet utilisateur
        // → Pas de doublon, juste mettre à jour last_active
        $existingDevice = UserDevice::where('id_user', $user->id_user)
                                    ->where('expo_push_token', $expoToken)
                                    ->first();

        if ($existingDevice) {
            // Même token → Juste refresh last_active
            $existingDevice->update([
                'last_active' => now(),
            ]);
            return;
        }

        // CAS 2 & 3: Nouveau token pour cet utilisateur
        // → AJOUTER le nouveau device (pas remplacer)
        // (Permet d'avoir 2 Android avec tokens différents, ou Android + iOS)
        UserDevice::create([
            'id_user' => $user->id_user,
            'expo_push_token' => $expoToken,
            'device_type' => $deviceType,
            'device_id' => null,
            'last_active' => now(),
        ]);
    }

    /**
     * Obtenir l'utilisateur courant
     */
    public function me()
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        // Charger la relation barber si elle existe
        $user->load('barber:id_barber,id_user,id_salon,status');

        $data = $user->toArray();

        // Ajouter id_barber si l'utilisateur a le rôle barber
        if ($user->barber) {
            $data['id_barber'] = $user->barber->id_barber;
            $data['barber'] = [
                'id' => $user->barber->id_barber,
                'salon_id' => $user->barber->id_salon,
                'status' => $user->barber->status,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    /**
     * Déconnecter l'utilisateur
     */
    public function logout()
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Non authentifié'
            ], 401);
        }

        try {
            // Supprimer tous les tokens Sanctum
            $user->tokens()->delete();

            // Invalider la session actuelle dans user_sessions
            $token = request()->bearerToken();
            if ($token) {
                $tokenHash = hash('sha256', $token);
                UserSession::where('id_user', $user->id_user)
                    ->where('token_hash', $tokenHash)
                    ->update(['is_active' => false]);
            }

            // Enregistrer la déconnexion
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'logout',
                'description' => 'Déconnexion réussie',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'user_logout',
                'table_name' => 'users',
                'record_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ], 200);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'logout_error',
                'table_name' => 'users',
                'record_id' => $user->id_user,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rafraîchir le token
     */
    public function refresh()
    {
        $user = auth('sanctum')->user();
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Token rafraîchi',
            'data' => [
                'token' => $token
            ]
        ], 200);
    }

    /**
     * Ajouter le rôle de barbier à un utilisateur existant
     */
    public function addBarberRole(AddBarberRoleRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = auth('sanctum')->user();

            // Vérifier que l'utilisateur n'a pas déjà le rôle barbier
            if ($user->barber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur a déjà un profil de barbier'
                ], 400);
            }

            // Créer le profil barbier
            $barber = $this->authService->createBarberProfile($user, $request->validated());

            if (!$barber) {
                throw new \Exception('Impossible de créer le profil de barbier');
            }

            // Ajouter le rôle barbier aux active_roles
            $activeRoles = json_decode($user->active_roles, true) ?? [];
            if (!in_array('barber', $activeRoles)) {
                $activeRoles[] = 'barber';
                $user->update(['active_roles' => json_encode($activeRoles)]);
            }

            // Enregistrer l'action dans activity_logs
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'role_added',
                'description' => 'Rôle de barbier ajouté au compte',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Barber',
                'subject_id' => $barber->id_barber,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            // Enregistrer dans les logs système
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'barber_role_added',
                'table_name' => 'barbers',
                'record_id' => $barber->id_barber,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            // Rafraîchir l'utilisateur pour avoir les dernières données
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Rôle de barbier ajouté avec succès',
                'data' => [
                    'user' => $user,
                    'barber' => $barber,
                    'primary_role' => 'barber'
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // Enregistrer l'erreur
            SystemLog::create([
                'id_user' => auth('sanctum')->user()?->id_user,
                'action_type' => 'barber_role_failed',
                'table_name' => 'barbers',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du rôle de barbier',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ajouter le rôle de propriétaire de salon à un utilisateur existant
     */
    public function addSalonOwnerRole(AddSalonOwnerRoleRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = auth('sanctum')->user();

            // Vérifier que l'utilisateur n'a pas déjà le rôle salon_owner
            if ($user->salon_owner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet utilisateur a déjà un profil de propriétaire de salon'
                ], 400);
            }

            // Créer le profil salon_owner (SANS création de salon)
            $salonOwner = $this->authService->createSalonOwnerProfile($user, $request->validated());

            if (!$salonOwner) {
                throw new \Exception('Impossible de créer le profil de propriétaire de salon');
            }

            // Ajouter le rôle salon_owner aux active_roles
            $activeRoles = json_decode($user->active_roles, true) ?? [];
            if (!in_array('salon_owner', $activeRoles)) {
                $activeRoles[] = 'salon_owner';
                $user->update(['active_roles' => json_encode($activeRoles)]);
            }

            // Enregistrer l'action dans activity_logs
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'role_added',
                'description' => 'Rôle de propriétaire de salon ajouté au compte',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\SalonOwner',
                'subject_id' => $salonOwner->id_owner,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            // Enregistrer dans les logs système
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'salon_owner_role_added',
                'table_name' => 'salon_owners',
                'record_id' => $salonOwner->id_owner,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            // Rafraîchir l'utilisateur pour avoir les dernières données
            $user->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Rôle de propriétaire de salon ajouté avec succès',
                'data' => [
                    'user' => $user,
                    'salon_owner' => $salonOwner,
                    'primary_role' => 'salon_owner'
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // Enregistrer l'erreur
            SystemLog::create([
                'id_user' => auth('sanctum')->user()?->id_user,
                'action_type' => 'salon_owner_role_failed',
                'table_name' => 'salon_owners',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du rôle de propriétaire de salon',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * ÉTAPE 1: Envoyer le lien de réinitialisation par email
     */
    public function sendPasswordResetLink(SendPasswordResetLinkRequest $request)
    {
        try {
            $result = $this->passwordResetService->sendPasswordResetLink(
                email: $request->validated()['email'],
                ipAddress: $request->ip(),
                userAgent: $request->userAgent()
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'expires_in' => $result['expires_in'], // En minutes
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * ÉTAPE 2: Vérifier le code de réinitialisation
     */
    public function verifyResetCode(VerifyResetCodeRequest $request)
    {
        try {
            $result = $this->passwordResetService->verifyResetCode(
                email: $request->validated()['email'],
                code: $request->validated()['code']
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'data' => [
                    'verified' => $result['verified'],
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * ÉTAPE 3: Confirmer la réinitialisation du mot de passe
     */
    public function confirmPasswordReset(ConfirmPasswordResetRequest $request)
    {
        try {
            $result = $this->passwordResetService->confirmPasswordReset(
                email: $request->validated()['email'],
                code: $request->validated()['code'],
                newPassword: $request->validated()['password']
            );

            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Créer un compte administrateur
     * POST /api/auth/create-admin
     * Admin only (protected by AdminMiddleware)
     */
    public function createAdmin(CreateAdminRequest $request)
    {
        try {
            $user = Auth::user();

            DB::beginTransaction();

            // Créer l'utilisateur admin
            $newAdmin = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password_hash' => Hash::make($request->password),
                'primary_role' => 'admin',
                'language' => $request->language ?? 'en',
                'is_active' => true,
                'is_deleted' => false,
            ]);

            // Enregistrer l'activité
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'create_admin',
                'description' => 'Compte admin créé: ' . $newAdmin->email,
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\User',
                'subject_id' => $newAdmin->id_user,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            // Enregistrer dans les logs système
            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'admin_created',
                'table_name' => 'users',
                'record_id' => $newAdmin->id_user,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Compte administrateur créé avec succès',
                'data' => [
                    'admin' => [
                        'id_user' => $newAdmin->id_user,
                        'name' => $newAdmin->name,
                        'email' => $newAdmin->email,
                        'primary_role' => $newAdmin->primary_role,
                        'is_active' => $newAdmin->is_active,
                        'created_at' => $newAdmin->created_at,
                    ],
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            $user = Auth::user();

            // Enregistrer l'erreur
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'create_admin',
                'description' => 'Erreur lors de la création d\'admin: ' . $e->getMessage(),
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'failed',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'admin_create_error',
                'table_name' => 'users',
                'record_id' => null,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du compte administrateur',
                'error_code' => 'CREATE_ADMIN_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get salon IDs for user (if salon owner with multiple salons)
     */
    private function getSalonIdForUser($user)
    {
        if ($user->primary_role !== 'salon_owner') {
            return null;
        }

        $owner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
        if (!$owner) {
            return null;
        }

        $salons = \App\Models\Salon::where('id_owner', $owner->id_owner)
            ->orderBy('created_at', 'desc')
            ->get();

        // Retourner le premier salon (principal) si plusieurs, sinon null
        return $salons->count() > 0 ? $salons->first()->id_salon : null;
    }

    /**
     * Get all salons data for user (if salon owner)
     */
    private function getSalonDataForUser($user)
    {
        if ($user->primary_role !== 'salon_owner') {
            return null;
        }

        $owner = \App\Models\SalonOwner::where('id_user', $user->id_user)->first();
        if (!$owner) {
            return null;
        }

        $salons = \App\Models\Salon::where('id_owner', $owner->id_owner)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($salons->isEmpty()) {
            return null;
        }

        // Si un seul salon, retourner objet
        if ($salons->count() === 1) {
            $salon = $salons->first();
            return [
                'id_salon' => $salon->id_salon,
                'name' => $salon->name,
                'email' => $salon->email,
                'phone' => $salon->phone,
                'address' => $salon->address,
                'city' => $salon->city,
                'status' => $salon->status,
                'is_active' => $salon->is_active,
            ];
        }

        // Si plusieurs salons, retourner tableau
        return $salons->map(function ($salon) {
            return [
                'id_salon' => $salon->id_salon,
                'name' => $salon->name,
                'email' => $salon->email,
                'phone' => $salon->phone,
                'address' => $salon->address,
                'city' => $salon->city,
                'status' => $salon->status,
                'is_active' => $salon->is_active,
            ];
        })->toArray();
    }

    /**
     * Merge guest account with registered user account
     * POST /api/auth/merge-guest-account
     * 
     * Allows a registered user to claim their walk-in guest history
     */
    public function mergeGuestAccount(\App\Http\Requests\MergeGuestAccountRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non authentifié',
                    'error_code' => 'UNAUTHENTICATED',
                ], 401);
            }

            // Find guest profile by phone number
            $guestClient = Client::where('guest_phone', $request->guest_phone)
                ->where('is_guest', true)
                ->first();

            if (!$guestClient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun profil invité trouvé avec ce numéro de téléphone',
                    'error_code' => 'GUEST_NOT_FOUND',
                ], 404);
            }

            // Verify phone number matches current user
            if ($user->phone_number !== $request->guest_phone) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le numéro de téléphone ne correspond pas à votre compte',
                    'error_code' => 'PHONE_MISMATCH',
                ], 422);
            }

            // Check if user already has a registered client profile
            $existingClient = Client::where('id_user', $user->id_user)
                ->where('is_guest', false)
                ->first();

            if ($existingClient) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà un profil client enregistré',
                    'error_code' => 'CLIENT_ALREADY_EXISTS',
                ], 422);
            }

            // Get all guest reservations and statistics
            $reservations = \App\Models\Reservation::where('id_client', $guestClient->id_clients)->get();
            $totalSpent = $reservations->sum('total_price');
            $visitCount = $reservations->count();
            $lastVisitDate = $reservations->max('reservation_date');

            // Update guest profile to registered user
            $guestClient->update([
                'id_user' => $user->id_user,
                'is_guest' => false,
                'guest_phone' => null,
                'guest_created_at' => null,
                'total_spent' => $totalSpent,
                'number_of_visits' => $visitCount,
                'last_visit_date' => $lastVisitDate,
            ]);

            // Log the merge action
            ActivityLog::create([
                'log_name' => 'auth',
                'action' => 'guest_account_merged',
                'description' => 'Compte invité fusionné avec compte utilisateur enregistré',
                'causer_type' => 'App\Models\User',
                'causer_id' => $user->id_user,
                'subject_type' => 'App\Models\Client',
                'subject_id' => $guestClient->id_clients,
                'properties' => json_encode([
                    'guest_phone' => $request->guest_phone,
                    'reservations_merged' => $visitCount,
                    'total_spent_merged' => $totalSpent,
                ]),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            SystemLog::create([
                'id_user' => $user->id_user,
                'action_type' => 'guest_account_merged',
                'table_name' => 'clients',
                'record_id' => $guestClient->id_clients,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Historique fusionné avec succès',
                'data' => [
                    'user' => [
                        'id_user' => $user->id_user,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone_number' => $user->phone_number,
                        'primary_role' => $user->primary_role,
                        'active_roles' => json_decode($user->active_roles),
                    ],
                    'merged_data' => [
                        'reservations_count' => $visitCount,
                        'total_spent' => $totalSpent,
                        'visits' => $visitCount,
                        'last_visit_date' => $lastVisitDate?->format('Y-m-d'),
                        'guest_profile_id' => $guestClient->id_clients,
                    ],
                ],
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            $user = auth('sanctum')->user();
            SystemLog::create([
                'id_user' => $user?->id_user ?? null,
                'action_type' => 'guest_account_merge_error',
                'table_name' => 'clients',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'error_message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la fusion du compte',
                'error_code' => 'MERGE_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
