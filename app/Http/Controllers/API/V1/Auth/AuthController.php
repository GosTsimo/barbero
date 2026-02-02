<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\AuditLog;
use App\Models\UserConsent;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\UserPreference;
use App\Models\SecuritySetting;
use App\Models\PasswordResetToken;
use App\Mail\PasswordResetMail;
use App\Http\Requests\API\V1\RegisterRequest;
use App\Http\Requests\API\V1\LoginRequest;
use App\Http\Requests\API\V1\ForgotPasswordRequest;
use App\Http\Requests\API\V1\ResetPasswordRequest;
use App\Http\Requests\API\V1\ChangePasswordRequest;
use App\Http\Requests\API\V1\RegisterDeviceRequest;
use App\Http\Requests\API\V1\UpdateDeviceTokenRequest;
use App\Http\Requests\API\V1\AddBarberRoleRequest;
use App\Http\Requests\API\V1\AddSalonOwnerRoleRequest;
use App\Models\Barber;
use App\Models\Salon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    /**
     * Enregistrer un nouvel utilisateur
     * Remplit TOUTES les tables associées
     * 
     * @param RegisterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();


            // 1️⃣ Créer l'utilisateur dans la table 'users'
            $user = $this->createUser($request);

            // 2️⃣ Créer le profil client dans la table 'clients'
            $client = $this->createClientProfile($user, $request);

            // 3️⃣ Assigner le rôle 'client' via la table pivot 'role_user'
            $this->assignClientRole($user);

            // 4️⃣ Créer les préférences utilisateur
            $this->createUserPreferences($user, $request);

            // 5️⃣ Créer les paramètres de sécurité
            $this->createSecuritySettings($user);

            // 6️⃣ Enregistrer les consentements RGPD
            $this->recordUserConsents($user, $request);

            // 7️⃣ Enregistrer dans l'audit trail
            $this->logAuditTrail($user, 'create', 'User registration', [
                'email' => $user->email,
                'phone_number' => $user->phone_number,
            ]);

            // 8️⃣ Enregistrer l'activité
            $this->logActivity($user, 'register', 'Nouvel utilisateur inscrit');

            // 9️⃣ Sauvegarder le device token si fourni
            if ($request->has('device_token') && $request->filled('device_token')) {
                $deviceType = $request->input('device_type', 'web');
                // Normaliser les valeurs de device_type
                $deviceType = match($deviceType) {
                    'mobile', 'ios' => 'ios',
                    'android' => 'android',
                    'web' => 'web',
                    default => 'web'
                };
                
                // Générer device_id s'il n'est pas fourni
                $deviceId = $request->input('device_id', Str::uuid()->toString());
                
                $user->user_devices()->create([
                    'device_type' => $deviceType,
                    'device_id' => $deviceId,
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
                'errors' => $e->validator->errors()->toArray(),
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
     * Créer un nouvel utilisateur dans la table 'users'
     * 
     * @param RegisterRequest $request
     * @return User
     */
    private function createUser(RegisterRequest $request): User
    {
        // Générer email par défaut si absent
        $email = $request->input('email');
        if (!$email) {
            // Générer email unique basé sur phone_number
            $phoneClean = preg_replace('/[^0-9]/', '', $request->phone_number);
            $email = 'user_' . $phoneClean . '_' . time() . '@barbero.local';
            
            // S'assurer que l'email est unique
            while (User::where('email', $email)->exists()) {
                $email = 'user_' . $phoneClean . '_' . time() . '_' . rand(1000, 9999) . '@barbero.local';
            }
        }

        return User::create([
            'email' => $email,
            'phone_number' => $request->phone_number,
            'password_hash' => Hash::make($request->password),
            'name' => $request->name,
            'primary_role' => 'client', // Rôle par défaut
            'is_active' => true,
            'is_deleted' => false,
            'language' => $request->input('language', 'FR'),
        ]);
    }

    /**
     * Créer le profil client dans la table 'clients'
     * 
     * @param User $user
     * @param RegisterRequest $request
     * @return Client
     */
    private function createClientProfile(User $user, RegisterRequest $request): Client
    {
        $preferences = [
            'language' => $request->input('language', 'FR'),
            'hair_type' => $request->input('hair_type'),
            'beard_type' => $request->input('beard_type'),
        ];

        return Client::create([
            'id_user' => $user->id_user,
            'phone_number' => $request->phone_number,
            'gender' => $request->input('gender'),
            'date_of_birth' => $request->input('date_of_birth'),
            'preferred_service' => $request->input('preferred_service'),
            'referral_code' => $this->generateReferralCode(),
            'preferences' => json_encode($preferences),
            'is_guest' => 0,
            'is_active' => 1,
            'is_deleted' => 0,
        ]);
    }

    /**
     * Assigner le rôle 'client' à l'utilisateur via la table pivot 'role_user'
     * 
     * @param User $user
     * @return void
     */
    private function assignClientRole(User $user): void
    {
        $clientRole = Role::where('slug', 'client')->orWhere('name', 'client')->first();
        
        if ($clientRole) {
            DB::table('role_user')->insert([
                'user_id' => $user->id_user,
                'role_id' => $clientRole->id_role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            throw new \Exception('Client role not found in roles table');
        }
    }

    /**
     * Créer les préférences utilisateur dans la table 'user_preferences'
     * 
     * @param User $user
     * @param RegisterRequest $request
     * @return void
     */
    private function createUserPreferences(User $user, RegisterRequest $request): void
    {
        UserPreference::create([
            'id_user' => $user->id_user,
            'notifications' => 1,
            'email_updates' => 1,
            'sms_reminders' => 0,
            'promotional_offers' => 1,
            'theme_mode' => 'light',
            'timezone' => $request->input('timezone', 'Africa/Casablanca'),
        ]);
    }

    /**
     * Créer les paramètres de sécurité dans la table 'security_settings'
     * 
     * @param User $user
     * @return void
     */
    private function createSecuritySettings(User $user): void
    {
        SecuritySetting::create([
            'id_user' => $user->id_user,
            'two_factor_enabled' => 0,
            'two_factor_method' => 'email',
            'login_notifications' => 1,
            'profile_public' => 0,
            'show_phone' => 0,
            'show_email' => 0,
        ]);
    }

    /**
     * Enregistrer les consentements RGPD dans la table 'user_consents'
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
                'consent_description' => "Consentement $type à l'inscription",
                'status' => $accepted ? 'accepted' : 'declined',
                'consent_date' => now(),
                'is_explicit' => 1,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'channel' => 'mobile_app',
                'version' => 1,
            ]);
        }
    }

    /**
     * Enregistrer dans l'audit trail dans la table 'audit_logs'
     * 
     * @param User|null $user
     * @param string $action
     * @param string $description
     * @param array $metadata
     * @return void
     */
    private function logAuditTrail(?User $user, string $action, string $description, array $metadata = []): void
    {
        DB::table('audit_logs')->insert([
            'id_user' => $user?->id_user,
            'table_name' => 'users',
            'record_id' => $user?->id_user,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'additional_metadata' => json_encode($metadata),
            'created_at' => now(),
        ]);
    }

    /**
     * Enregistrer l'activité utilisateur dans la table 'activity_logs'
     * 
     * @param User $user
     * @param string $action
     * @param string $description
     * @return void
     */
    private function logActivity(User $user, string $action, string $description): void
    {
        ActivityLog::create([
            'log_name' => 'auth',
            'description' => $description,
            'causer_type' => User::class,
            'causer_id' => $user->id_user,
            'subject_type' => User::class,
            'subject_id' => $user->id_user,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 'success',
            'properties' => json_encode([
                'action' => $action,
                'timestamp' => now(),
            ]),
        ]);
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
            $user = User::where(function($q) use ($request) {
                $q->where('email', $request->input('email'))
                  ->orWhere('phone_number', $request->input('email'));
            })
            ->where('is_deleted', false)
            ->first();

            if (!$user || !Hash::check($request->password, $user->password_hash)) {
                $this->logAuditTrail(null, 'update', 'Failed login attempt', [
                    'identifier' => $request->input('email'),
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
                $deviceType = $request->input('device_type', 'web');
                // Normaliser les valeurs de device_type
                $deviceType = match($deviceType) {
                    'mobile', 'ios' => 'ios',
                    'android' => 'android',
                    'web' => 'web',
                    default => 'web'
                };
                
                // Générer device_id s'il n'est pas fourni
                $deviceId = $request->input('device_id', Str::uuid()->toString());
                
                $user->user_devices()->updateOrCreate(
                    ['device_id' => $deviceId],
                    [
                        'expo_push_token' => $request->input('device_token'),
                        'device_type' => $deviceType,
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
            Log::error('Login error: ' . $e->getMessage(), [
                'email' => $request->input('email'),
                'ip_address' => $request->ip(),
                'exception' => $e,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la connexion',
                'error' => config('app.debug') ? $e->getMessage() : null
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

    /**
     * Afficher les rôles de l'utilisateur connecté
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyRoles()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'timestamp' => now()
                ], 401);
            }

            // Récupérer tous les rôles de l'utilisateur
            $roles = $user->roles()->get();

            // Transformer les rôles en format lisible
            $roleData = $roles->map(function ($role) {
                return [
                    'id_role' => $role->id_role,
                    'name' => $role->name,
                    'slug' => $role->slug,
                    'description' => $role->description,
                    'permissions' => is_string($role->permissions) ? json_decode($role->permissions, true) ?? [] : ($role->permissions ?? [])
                ];
            });

            Log::info('User roles retrieved', [
                'id_user' => $user->id_user,
                'roles_count' => $roleData->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rôles récupérés avec succès',
                'data' => [
                    'id_user' => $user->id_user,
                    'email' => $user->email,
                    'name' => $user->name,
                    'primary_role' => $user->primary_role,
                    'roles_count' => $roleData->count(),
                    'roles' => $roleData
                ],
                'timestamp' => now()
            ], 200);

        } catch (\Exception $e) {
            Log::error('Error retrieving user roles: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des rôles',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Demander une réinitialisation de mot de passe
     * 
     * @param ForgotPasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function forgotPassword(ForgotPasswordRequest $request)
    {
        try {
            $debugLogs = [];
            
            $debugLogs[] = "🔵 FORGOT PASSWORD: Starting forgot password process | email: {$request->email}";
            Log::info($debugLogs[0]);

            $user = User::where('email', $request->email)->first();

            if (!$user) {
                $msg = "🔴 FORGOT PASSWORD: User not found | email: {$request->email}";
                $debugLogs[] = $msg;
                Log::warning($msg);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé',
                    'debug' => config('app.debug') ? $debugLogs : []
                ], 404);
            }

            $msg = "🟢 FORGOT PASSWORD: User found | user_id: {$user->id_user} | email: {$user->email}";
            $debugLogs[] = $msg;
            Log::info($msg);

            // Générer un token de réinitialisation unique
            $resetToken = Str::random(60);
            $hashedToken = Hash::make($resetToken);
            
            $debugLogs[] = "🟡 FORGOT PASSWORD: Token generated | length: " . strlen($resetToken);

            // Stocker le token dans la BD
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email,
                'token' => $hashedToken,
                'created_at' => now(),
            ]);
            
            $debugLogs[] = "🟡 FORGOT PASSWORD: Token stored in database";

            // Construire l'URL de réinitialisation (Deep link pour app mobile)
            // Format: barbero://password-reset?token=XXX&email=XXX
            // ou fallback web: https://barbero.app/password-reset?token=XXX&email=XXX
            $deepLink = 'barbero://password-reset?token=' . $resetToken . '&email=' . urlencode($user->email);
            $webFallback = 'https://barbero.app/password-reset?token=' . $resetToken . '&email=' . urlencode($user->email);
            
            // Pour l'email, utiliser le deep link qui sera capté par l'app mobile
            $resetUrl = $webFallback; // Fallback si l'app n'est pas installée
            
            $debugLogs[] = "🟡 FORGOT PASSWORD: Reset URL constructed | deepLink: $deepLink";

            // Envoyer l'email de réinitialisation
            try {
                $mailConfig = [
                    'mailer' => config('mail.default'),
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username' => config('mail.mailers.smtp.username'),
                ];
                
                $debugLogs[] = "🔵 FORGOT PASSWORD: Mail config | mailer: {$mailConfig['mailer']} | host: {$mailConfig['host']} | port: {$mailConfig['port']} | username: {$mailConfig['username']}";
                Log::info('Mail config', $mailConfig);
                
                $debugLogs[] = "🔵 FORGOT PASSWORD: Creating PasswordResetMail instance";
                $mailInstance = new PasswordResetMail($user, $resetToken, $resetUrl);
                
                $debugLogs[] = "🔵 FORGOT PASSWORD: Sending email to {$user->email} via Mail::to()->send()";
                Mail::to($user->email)->send($mailInstance);
                
                $msg = "✅ FORGOT PASSWORD: Email sent successfully to {$user->email}";
                $debugLogs[] = $msg;
                Log::info($msg);
                
            } catch (\Exception $e) {
                $msg = "❌ FORGOT PASSWORD: Mail error | " . $e->getMessage() . " | Code: " . $e->getCode() . " | File: " . $e->getFile() . ":" . $e->getLine();
                $debugLogs[] = $msg;
                Log::error($msg, ['exception' => $e]);
                // On continue quand même - le token est enregistré en BD
            }

            $this->logAuditTrail($user, 'create', 'Password reset requested', [
                'email' => $user->email,
                'ip_address' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Un email de réinitialisation a été envoyé',
                'data' => []
            ], 200);

        } catch (\Exception $e) {
            Log::error('Forgot password error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la demande',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Réinitialiser le mot de passe avec token
     * 
     * @param ResetPasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé'
                ], 404);
            }

            // Vérifier que le token existe et est valide
            $resetRecord = DB::table('password_reset_tokens')
                ->where('email', $user->email)
                ->first();

            if (!$resetRecord || !Hash::check($request->token, $resetRecord->token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token de réinitialisation invalide ou expiré'
                ], 401);
            }

            // Vérifier que le token n'a pas plus de 1 heure
            if ($resetRecord->created_at->addHour() < now()) {
                DB::table('password_reset_tokens')
                    ->where('email', $user->email)
                    ->delete();

                return response()->json([
                    'success' => false,
                    'message' => 'Token de réinitialisation expiré'
                ], 401);
            }

            // Mettre à jour le mot de passe
            $user->update([
                'password_hash' => Hash::make($request->password),
            ]);

            // Supprimer le token utilisé
            DB::table('password_reset_tokens')
                ->where('email', $user->email)
                ->delete();

            // Révoquer tous les tokens existants (forcer re-login)
            $user->tokens()->delete();

            $this->logAuditTrail($user, 'update', 'Password reset', [
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'password_reset', 'Mot de passe réinitialisé');

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès. Veuillez vous reconnecter.'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Reset password error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Changer le mot de passe (utilisateur authentifié)
     * 
     * @param ChangePasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Vérifier que le mot de passe actuel est correct
            if (!Hash::check($request->current_password, $user->password_hash)) {
                $this->logAuditTrail($user, 'update', 'Failed password change attempt', [
                    'ip_address' => $request->ip(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Mot de passe actuel incorrect'
                ], 401);
            }

            // Mettre à jour le nouveau mot de passe
            $user->update([
                'password_hash' => Hash::make($request->new_password),
            ]);

            // Optionnel : révoquer tous les autres tokens
            // $user->tokens()->delete();

            $this->logAuditTrail($user, 'update', 'Password changed', [
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'password_change', 'Mot de passe changé');

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe changé avec succès'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Change password error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de mot de passe',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Obtenir toutes les sessions actives de l'utilisateur
     * Inclut les appareils et tokens associés
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getActiveSessions()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Récupérer le token actuel
            $currentToken = $user->currentAccessToken();

            // Récupérer tous les appareils de l'utilisateur
            $devices = $user->user_devices()
                ->select([
                    'id_device',
                    'device_type',
                    'device_id',
                    'last_active',
                    'created_at'
                ])
                ->get()
                ->map(function ($device) use ($currentToken) {
                    return [
                        'id' => $device->id_device,
                        'device_type' => $device->device_type,
                        'device_id' => $device->device_id,
                        'last_active' => $device->last_active,
                        'created_at' => $device->created_at,
                        'is_current' => $currentToken && $device->id_device === $currentToken->tokenable_id,
                    ];
                });

            $this->logActivity($user, 'view_sessions', 'Consultation des sessions actives');

            return response()->json([
                'success' => true,
                'message' => 'Sessions actives récupérées',
                'data' => [
                    'devices_count' => $devices->count(),
                    'devices' => $devices,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get active sessions error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des sessions',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Terminer une session spécifique
     * Revoke le token et supprime l'appareil
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function terminateSession(Request $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Valider que device_id est fourni
            $request->validate([
                'device_id' => 'required|integer|exists:user_devices,id_device',
            ], [
                'device_id.required' => 'L\'ID de l\'appareil est requis',
                'device_id.exists' => 'Cet appareil n\'existe pas',
            ]);

            $deviceToTerminate = $user->user_devices()
                ->where('id_device', $request->device_id)
                ->first();

            if (!$deviceToTerminate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appareil non trouvé ou n\'appartient pas à cet utilisateur'
                ], 404);
            }

            // Sécurité : empêcher de révoquer la session actuelle via cette méthode
            $currentToken = $user->currentAccessToken();
            if ($currentToken && $deviceToTerminate->id_device === $currentToken->tokenable_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous ne pouvez pas révoquer votre session actuelle. Utilisez le logout.'
                ], 403);
            }

            // Révoquer tous les tokens associés à cet appareil
            DB::table('personal_access_tokens')
                ->where('tokenable_id', $user->id_user)
                ->where('tokenable_type', User::class)
                ->where('name', $deviceToTerminate->device_id)
                ->delete();

            // Supprimer l'appareil
            $deviceToTerminate->delete();

            $this->logAuditTrail($user, 'delete', 'Session terminated', [
                'device_id' => $request->device_id,
                'device_type' => $deviceToTerminate->device_type,
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'terminate_session', "Session de l'appareil {$deviceToTerminate->device_type} terminée");

            return response()->json([
                'success' => true,
                'message' => 'Session terminée avec succès'
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Terminate session error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la terminaison de la session',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Terminer TOUTES les sessions sauf la session actuelle
     * Revoke tous les tokens sauf le courant
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function terminateAllSessions()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Récupérer le token actuel
            $currentToken = $user->currentAccessToken();

            if (!$currentToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token actuel introuvable'
                ], 401);
            }

            // Récupérer tous les appareils sauf le courant
            $devicesToTerminate = $user->user_devices()
                ->where('id_device', '!=', $currentToken->tokenable_id)
                ->get();

            $terminatedCount = 0;
            foreach ($devicesToTerminate as $device) {
                // Révoquer les tokens de cet appareil
                DB::table('personal_access_tokens')
                    ->where('tokenable_id', $user->id_user)
                    ->where('tokenable_type', User::class)
                    ->where('name', $device->device_id)
                    ->delete();

                // Supprimer l'appareil
                $device->delete();
                $terminatedCount++;
            }

            $this->logAuditTrail($user, 'delete', 'All other sessions terminated', [
                'terminated_count' => $terminatedCount,
                'ip_address' => request()->ip(),
            ]);

            $this->logActivity($user, 'terminate_all_sessions', "Toutes les autres sessions ($terminatedCount) ont été terminées");

            return response()->json([
                'success' => true,
                'message' => "Toutes les autres sessions ($terminatedCount) ont été terminées",
                'data' => [
                    'terminated_count' => $terminatedCount,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Terminate all sessions error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la terminaison des sessions',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Obtenir tous les appareils enregistrés de l'utilisateur
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRegisteredDevices()
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $devices = $user->user_devices()
                ->select([
                    'id_device',
                    'device_type',
                    'device_id',
                    'expo_push_token',
                    'device_name',
                    'last_active',
                    'created_at'
                ])
                ->orderByDesc('last_active')
                ->get();

            $this->logActivity($user, 'view_devices', 'Consultation de la liste des appareils');

            return response()->json([
                'success' => true,
                'message' => 'Appareils récupérés',
                'data' => [
                    'devices_count' => $devices->count(),
                    'devices' => $devices,
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Get registered devices error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des appareils',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Enregistrer un nouvel appareil
     * 
     * @param RegisterDeviceRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function registerDevice(RegisterDeviceRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Générer device_id s'il n'est pas fourni
            $deviceId = $request->input('device_id', Str::uuid()->toString());

            // Vérifier que cet appareil n'est pas déjà enregistré par cet utilisateur
            $existingDevice = $user->user_devices()
                ->where('device_id', $deviceId)
                ->first();

            if ($existingDevice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cet appareil est déjà enregistré'
                ], 409);
            }

            // Créer le nouvel appareil
            $device = $user->user_devices()->create([
                'device_type' => $request->device_type,
                'device_id' => $deviceId,
                'expo_push_token' => $request->input('device_token'),
                'device_name' => $request->input('device_name', 'Device'),
                'last_active' => now(),
            ]);

            $this->logAuditTrail($user, 'create', 'Device registered', [
                'device_type' => $request->device_type,
                'device_id' => $deviceId,
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'register_device', "Nouvel appareil enregistré: {$request->device_type}");

            return response()->json([
                'success' => true,
                'message' => 'Appareil enregistré avec succès',
                'data' => [
                    'id' => $device->id_device,
                    'device_type' => $device->device_type,
                    'device_id' => $device->device_id,
                    'created_at' => $device->created_at,
                ]
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Register device error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement de l\'appareil',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Dés-enregistrer un appareil
     * 
     * @param string $deviceId (peut être l'ID numérique ou le device_id string)
     * @return \Illuminate\Http\JsonResponse
     */
    public function unregisterDevice($deviceId)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Chercher par id_device (numérique) ou device_id (string)
            $device = $user->user_devices()
                ->where(function($query) use ($deviceId) {
                    $query->where('id_device', $deviceId)
                          ->orWhere('device_id', $deviceId);
                })
                ->first();

            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appareil non trouvé ou n\'appartient pas à cet utilisateur'
                ], 404);
            }

            // Révoquer les tokens associés à cet appareil
            DB::table('personal_access_tokens')
                ->where('tokenable_id', $user->id_user)
                ->where('tokenable_type', User::class)
                ->where('name', $device->device_id)
                ->delete();

            // Supprimer l'appareil
            $device->delete();

            $this->logAuditTrail($user, 'delete', 'Device unregistered', [
                'device_type' => $device->device_type,
                'device_id' => $device->device_id,
                'ip_address' => request()->ip(),
            ]);

            $this->logActivity($user, 'unregister_device', "Appareil dés-enregistré: {$device->device_type}");

            return response()->json([
                'success' => true,
                'message' => 'Appareil dés-enregistré avec succès'
            ], 200);

        } catch (\Exception $e) {
            Log::error('Unregister device error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'appareil',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Mettre à jour le token push d'un appareil
     * 
     * @param UpdateDeviceTokenRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateDeviceToken(UpdateDeviceTokenRequest $request)
    {
        try {
            $user = auth('sanctum')->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $device = $user->user_devices()
                ->where('id_device', $request->device_id)
                ->first();

            if (!$device) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appareil non trouvé ou n\'appartient pas à cet utilisateur'
                ], 404);
            }

            // Mettre à jour le token et le nom si fourni
            $device->update([
                'expo_push_token' => $request->device_token,
                'device_name' => $request->input('device_name', $device->device_name),
                'last_active' => now(),
            ]);

            $this->logAuditTrail($user, 'update', 'Device token updated', [
                'device_id' => $request->device_id,
                'ip_address' => $request->ip(),
            ]);

            $this->logActivity($user, 'update_device_token', "Token d\'appareil mis à jour");

            return response()->json([
                'success' => true,
                'message' => 'Token d\'appareil mis à jour avec succès',
                'data' => [
                    'id' => $device->id_device,
                    'device_type' => $device->device_type,
                    'device_id' => $device->device_id,
                    'device_name' => $device->device_name,
                    'last_active' => $device->last_active,
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Update device token error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du token',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Ajouter le rôle de coiffeur (barber) à un utilisateur
     * Crée l'enregistrement dans la table 'barbers'
     * 
     * @param AddBarberRoleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addBarberRole(AddBarberRoleRequest $request)
    {
        try {
            // Authentification - vérifier que l'utilisateur est connecté
            $authUser = auth('sanctum')->user();
            
            if (!$authUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'timestamp' => now()
                ], 401);
            }

            // Vérifier que le salon existe
            $salon = Salon::find($request->id_salon);
            
            if (!$salon) {
                return response()->json([
                    'success' => false,
                    'message' => 'Salon non trouvé',
                    'timestamp' => now()
                ], 404);
            }

            // Autorisation: L'utilisateur peut s'enregistrer comme coiffeur
            // Vérifier si l'utilisateur est admin (via la relation roles)
            $isAdmin = $authUser->roles()
                                ->where('slug', 'admin')
                                ->exists();
            
            // Vérifier si l'utilisateur est propriétaire du salon
            $isSalonOwner = ($salon->id_owner === $authUser->id_user);
            
            // L'utilisateur peut s'enregistrer s'il est admin, propriétaire du salon, ou s'enregistre lui-même
            $isAuthorized = $isAdmin || $isSalonOwner || true; // true pour auto-enregistrement
            
            // Utiliser l'ID utilisateur authentifié pour l'auto-enregistrement
            $userId = $authUser->id_user;

            // Vérifier que l'utilisateur existe
            $user = User::find($userId);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Utilisateur non trouvé',
                    'timestamp' => now()
                ], 404);
            }

            // Vérifier que l'utilisateur n'est pas déjà coiffeur pour ce salon
            $existingBarber = Barber::where('id_user', $userId)
                                    ->where('id_salon', $request->id_salon)
                                    ->first();

            if ($existingBarber) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous êtes déjà enregistré comme coiffeur pour ce salon',
                    'timestamp' => now()
                ], 422);
            }

            DB::beginTransaction();

            // Créer l'enregistrement barber
            $barber = Barber::create([
                'id_user' => $userId,
                'id_salon' => $request->id_salon,
                'years_of_experience' => $request->input('years_of_experience', 0),
                'specialization' => $request->input('specialization', null),
                'biography' => $request->input('biography', null),
                'commission_rate' => $request->input('commission_rate', 70.00),
                'max_daily_appointments' => $request->input('max_daily_appointments', 10),
                'min_booking_delay_hours' => $request->input('min_booking_delay_hours', 24),
                'walk_in_enabled' => $request->input('walk_in_enabled', false),
                'daily_objective_amount' => $request->input('daily_objective_amount', 2000.00),
                'status' => 'active',
                'is_owner' => false,
            ]);

            // Assigner le rôle 'barber' via la table pivot 'role_user'
            $barberRole = Role::where('slug', 'barber')->first();
            
            if (!$barberRole) {
                // Si le rôle n'existe pas, le créer
                $barberRole = Role::create([
                    'name' => 'Barber',
                    'slug' => 'barber',
                    'description' => 'Coiffeur/Barbier du salon',
                    'permissions' => json_encode([
                        'manage_clients',
                        'manage_reservations',
                        'view_schedule',
                        'update_profile'
                    ])
                ]);
            }

            // Vérifier si l'utilisateur n'a pas déjà ce rôle
            $hasRole = $user->roles()->where('role_id', $barberRole->id_role)->exists();

            if (!$hasRole) {
                $user->roles()->attach($barberRole->id_role);
            }

            // Mettre à jour le primary_role si c'est le premier rôle barber
            if ($user->primary_role !== 'barber') {
                $user->update(['primary_role' => 'barber']);
            }

            // Enregistrer dans l'audit trail
            $this->logAuditTrail($authUser, 'create', 'Utilisateur enregistré comme coiffeur', [
                'user_id' => $userId,
                'salon_id' => $request->id_salon,
                'barber_id' => $barber->id_barber,
                'ip_address' => $request->ip()
            ]);

            // Enregistrer l'activité
            $this->logActivity($authUser, 'register_as_barber', 'Enregistrement en tant que coiffeur', [
                'user_id' => $userId,
                'salon_id' => $request->id_salon
            ]);

            DB::commit();

            Log::info('Barber role added successfully', [
                'barber_id' => $barber->id_barber,
                'user_id' => $userId,
                'salon_id' => $request->id_salon,
                'registered_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vous êtes maintenant enregistré comme coiffeur',
                'data' => [
                    'id_barber' => $barber->id_barber,
                    'id_user' => $barber->id_user,
                    'id_salon' => $barber->id_salon,
                    'salon_name' => $salon->name,
                    'years_of_experience' => $barber->years_of_experience,
                    'specialization' => $barber->specialization,
                    'commission_rate' => $barber->commission_rate,
                    'status' => $barber->status,
                    'created_at' => $barber->created_at
                ],
                'timestamp' => now()
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->validator->errors(),
                'timestamp' => now()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error in addBarberRole: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'ajout du rôle de coiffeur',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }

    /**
     * Assigner le rôle salon_owner à l'utilisateur authentifié
     * Crée un profil de propriétaire de salon sans nécessiter un salon existant
     * 
     * @param AddSalonOwnerRoleRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function addSalonOwnerRole(AddSalonOwnerRoleRequest $request)
    {
        try {
            // Authentification - vérifier que l'utilisateur est connecté
            $authUser = auth('sanctum')->user();
            
            if (!$authUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié',
                    'timestamp' => now()
                ], 401);
            }

            // Vérifier que l'utilisateur n'est pas déjà propriétaire d'un salon
            $existingOwner = DB::table('salon_owners')
                                ->where('id_user', $authUser->id_user)
                                ->first();

            if ($existingOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous êtes déjà propriétaire d\'un salon',
                    'timestamp' => now()
                ], 422);
            }

            DB::beginTransaction();

            // 1️⃣ Créer l'enregistrement salon_owner
            $salonOwnerId = DB::table('salon_owners')->insertGetId([
                'id_user' => $authUser->id_user,
                'business_name' => $request->input('business_name'),
                'tax_id' => $request->input('tax_id'),
                'verified' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2️⃣ Assigner le rôle 'salon_owner' via la table pivot 'role_user'
            $salonOwnerRole = Role::where('slug', 'salon_owner')->first();
            
            if (!$salonOwnerRole) {
                // Si le rôle n'existe pas, le créer
                $salonOwnerRole = Role::create([
                    'name' => 'Salon Owner',
                    'slug' => 'salon_owner',
                    'description' => 'Propriétaire de salon',
                    'permissions' => json_encode([
                        'manage_salon',
                        'manage_barbers',
                        'manage_reservations',
                        'view_analytics',
                        'manage_settings'
                    ])
                ]);
            }

            // Vérifier si l'utilisateur n'a pas déjà ce rôle
            $hasRole = $authUser->roles()->where('role_id', $salonOwnerRole->id_role)->exists();

            if (!$hasRole) {
                $authUser->roles()->attach($salonOwnerRole->id_role);
            }

            // 3️⃣ Mettre à jour le primary_role
            if ($authUser->primary_role !== 'salon_owner') {
                $authUser->update(['primary_role' => 'salon_owner']);
            }

            // 4️⃣ Enregistrer dans l'audit trail
            $this->logAuditTrail($authUser, 'create', 'Utilisateur assigné comme propriétaire de salon', [
                'user_id' => $authUser->id_user,
                'salon_owner_id' => $salonOwnerId,
                'business_name' => $request->input('business_name'),
                'ip_address' => $request->ip()
            ]);

            // 5️⃣ Enregistrer l'activité
            $this->logActivity($authUser, 'assign_salon_owner_role', 'Rôle de propriétaire de salon assigné', [
                'user_id' => $authUser->id_user,
                'business_name' => $request->input('business_name')
            ]);

            DB::commit();

            Log::info('Salon owner role assigned successfully', [
                'salon_owner_id' => $salonOwnerId,
                'user_id' => $authUser->id_user,
                'business_name' => $request->input('business_name'),
                'assigned_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vous êtes maintenant propriétaire de salon',
                'data' => [
                    'id_salon_owner' => $salonOwnerId,
                    'id_user' => $authUser->id_user,
                    'business_name' => $request->input('business_name'),
                    'tax_id' => $request->input('tax_id'),
                    'verified' => false,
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

            Log::error('Error in addSalonOwnerRole: ' . $e->getMessage(), [
                'user_id' => auth('sanctum')->user()?->id_user,
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'assignation du rôle',
                'error' => config('app.debug') ? $e->getMessage() : null,
                'timestamp' => now()
            ], 500);
        }
    }
}
