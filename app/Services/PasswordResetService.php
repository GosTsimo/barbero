<?php

namespace App\Services;

use App\Models\User;
use App\Models\PasswordResetToken;
use App\Models\SystemLog;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class PasswordResetService
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Envoyer un lien de réinitialisation par email
     */
    public function sendPasswordResetLink($email, $ipAddress = null, $userAgent = null)
    {
        $user = User::where('email', $email)->first();

        if (!$user) {
            // Pour des raisons de sécurité, ne pas révéler si l'email existe
            throw new \Exception('Si cet email existe, vous recevrez un message de réinitialisation');
        }

        // Révoquer les anciens tokens PASSWORD_RESET
        PasswordResetToken::whereHas('user', fn($q) => $q->where('id_user', $user->id_user))
                          ->where('token_type', 'PASSWORD_RESET')
                          ->where('is_used', false)
                          ->where('is_revoked', false)
                          ->update(['is_revoked' => true, 'revoked_at' => Carbon::now()]);

        // Générer un token unique hashé
        $plainToken = Str::random(32);
        $tokenHash = hash('sha256', $plainToken);

        // Générer un code OTP à 6 chiffres
        $otpCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Créer l'enregistrement du token
        $resetToken = PasswordResetToken::create([
            'user_id' => $user->id_user,
            'token_type' => 'PASSWORD_RESET',
            'token_hash' => $tokenHash,
            'otp_code' => $otpCode,
            'verification_method' => 'EMAIL',
            'contact_info' => $email,
            'purpose' => 'reset_password',
            'max_attempts' => 5,
            'attempts_count' => 0,
            'is_used' => false,
            'is_revoked' => false,
            'created_at' => Carbon::now(),
            'expires_at' => Carbon::now()->addHour(),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        // Envoyer l'email
        try {
            $this->emailService->sendPasswordResetEmail(
                email: $email,
                token: $otpCode,
                name: $user->name
            );
        } catch (\Exception $e) {
            // Révoquer le token si l'email échoue
            $resetToken->revoke();
            throw new \Exception('Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }

        // Logger dans system_logs
        SystemLog::create([
            'id_user' => $user->id_user,
            'action_type' => 'password_reset_requested',
            'table_name' => 'password_reset_tokens',
            'record_id' => $resetToken->id_token,
            'description' => 'Email de réinitialisation de password envoyé',
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'status' => 'success',
        ]);

        return [
            'message' => 'Un code de réinitialisation a été envoyé à ' . $email,
            'expires_in' => 60, // 1 heure en minutes
        ];
    }

    /**
     * Vérifier le code OTP de réinitialisation
     */
    public function verifyResetCode($email, $code)
    {
        // Chercher le token valide
        $resetToken = PasswordResetToken::where('contact_info', $email)
                                        ->where('otp_code', $code)
                                        ->where('token_type', 'PASSWORD_RESET')
                                        ->valid()
                                        ->first();

        if (!$resetToken) {
            // Chercher si le token existe mais a des problèmes
            $existingToken = PasswordResetToken::where('contact_info', $email)
                                              ->where('token_type', 'PASSWORD_RESET')
                                              ->whereIn('is_used', [true])
                                              ->orWhere('is_revoked', true)
                                              ->first();

            // Enregistrer la tentative échouée dans les logs
            if ($existingToken && $existingToken->user) {
                SystemLog::create([
                    'id_user' => $existingToken->user->id_user,
                    'action_type' => 'password_reset_code_verification_failed',
                    'table_name' => 'password_reset_tokens',
                    'record_id' => $existingToken->id_token,
                    'description' => $existingToken->is_used ? 'Code déjà utilisé' : 'Token révoqué ou expiré',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'status' => 'failed',
                ]);
            }

            if ($existingToken && $existingToken->is_used) {
                throw new \Exception('Ce code a déjà été utilisé. Demandez un nouveau code.');
            }

            if ($existingToken && $existingToken->isExpired()) {
                throw new \Exception('Ce code a expiré. Demandez un nouveau code.');
            }

            throw new \Exception('Code invalide ou expiré');
        }

        // Vérifier les tentatives
        if ($resetToken->hasMaxAttemptsReached()) {
            $resetToken->revoke();
            
            // Logger la tentative maximale atteinte
            SystemLog::create([
                'id_user' => $resetToken->user->id_user,
                'action_type' => 'password_reset_max_attempts_reached',
                'table_name' => 'password_reset_tokens',
                'record_id' => $resetToken->id_token,
                'description' => 'Tentatives maximales dépassées (5/5). Token révoqué.',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'failed',
            ]);
            
            throw new \Exception('Trop de tentatives échouées. Demandez un nouveau code.');
        }

        // Incrémenter les tentatives
        $resetToken->incrementAttempts();

        // Logger la vérification réussie du code
        SystemLog::create([
            'id_user' => $resetToken->user->id_user,
            'action_type' => 'password_reset_code_verified',
            'table_name' => 'password_reset_tokens',
            'record_id' => $resetToken->id_token,
            'description' => 'Code OTP vérifié avec succès. Tentative ' . $resetToken->attempts_count . '/' . $resetToken->max_attempts,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 'success',
        ]);

        return [
            'message' => 'Code vérifié avec succès',
            'verified' => true,
            'token_id' => $resetToken->id_token,
        ];
    }

    /**
     * Confirmer la réinitialisation du mot de passe
     */
    public function confirmPasswordReset($email, $code, $newPassword)
    {
        // Chercher le token valide
        $resetToken = PasswordResetToken::where('contact_info', $email)
                                        ->where('otp_code', $code)
                                        ->where('token_type', 'PASSWORD_RESET')
                                        ->valid()
                                        ->first();

        if (!$resetToken) {
            throw new \Exception('Code expiré ou invalide. Veuillez demander un nouveau code.');
        }

        // Chercher l'utilisateur
        $user = User::findOrFail($resetToken->user_id);

        // Mettre à jour le mot de passe
        $user->update([
            'password_hash' => Hash::make($newPassword),
        ]);

        // Marquer le token comme utilisé
        $resetToken->markAsUsed();

        // Déconnecter tous les appareils (sécurité)
        $user->tokens()->delete();

        // Logger dans system_logs
        SystemLog::create([
            'id_user' => $user->id_user,
            'action_type' => 'password_reset_completed',
            'table_name' => 'users',
            'record_id' => $user->id_user,
            'description' => 'Mot de passe réinitialisé avec succès. Tous les appareils déconnectés.',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => 'success',
        ]);

        return [
            'message' => 'Mot de passe réinitialisé avec succès. Veuillez vous reconnecter.',
            'success' => true,
        ];
    }

    /**
     * Nettoyer les tokens expirés et révoqués
     */
    public function cleanupExpiredAndRevokedTokens()
    {
        $deleted = PasswordResetToken::where(function ($query) {
            $query->where('expires_at', '<', Carbon::now())
                  ->orWhere('is_revoked', true);
        })->where('is_used', false)
          ->delete();

        return $deleted;
    }
}
