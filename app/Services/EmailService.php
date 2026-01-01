<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class EmailService
{
    protected $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        $this->configureMail();
    }

    /**
     * Configurer PHPMailer avec les paramètres
     */
    protected function configureMail(): void
    {
        try {
            // Serveur SMTP
            $this->mail->SMTPDebug = SMTP::DEBUG_OFF; // À changer en DEBUG_SERVER pour déboguer
            $this->mail->isSMTP();
            $this->mail->Host = env('MAIL_HOST', 'smtp.mailtrap.io');
            $this->mail->SMTPAuth = true;
            $this->mail->Username = env('MAIL_USERNAME');
            $this->mail->Password = env('MAIL_PASSWORD');
            $this->mail->SMTPSecure = env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
            $this->mail->Port = env('MAIL_PORT', 2525);

            // Paramètres généraux
            $this->mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@barbero.app'), env('MAIL_FROM_NAME', 'Barbero'));
            $this->mail->CharSet = PHPMailer::CHARSET_UTF8;
            $this->mail->isHTML(true);
        } catch (Exception $e) {
            \Log::error('PHPMailer Configuration Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Envoyer un email de réinitialisation de mot de passe
     */
    public function sendPasswordResetEmail($email, $token, $name = 'Utilisateur'): bool
    {
        try {
            // Créer une nouvelle instance pour éviter les conflits
            $mail = new PHPMailer(true);
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host = env('MAIL_HOST', 'smtp.mailtrap.io');
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');
            $mail->Password = env('MAIL_PASSWORD');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
            $mail->Port = env('MAIL_PORT', 2525);
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->isHTML(true);

            // Destinataire
            $mail->addAddress($email, $name);
            $mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@barbero.app'), env('MAIL_FROM_NAME', 'Barbero'));

            // Sujet
            $mail->Subject = 'Réinitialisation de votre mot de passe - Barbero';

            // Corps HTML
            $resetLink = env('APP_URL') . '/reset-password?token=' . $token . '&email=' . urlencode($email);
            $htmlBody = $this->getPasswordResetEmailTemplate($name, $token, $resetLink, $email);

            $mail->Body = $htmlBody;
            $mail->AltBody = strip_tags($htmlBody); // Version texte

            // Envoyer
            $mail->send();

            // Log de succès
            \Log::info('Password Reset Email Sent Successfully', [
                'email' => $email,
                'name' => $name,
                'token' => substr($token, 0, 3) . '***', // Masquer le token
            ]);

            return true;
        } catch (Exception $e) {
            \Log::error('Password Reset Email Send Error', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
            throw new \Exception('Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }
    }

    /**
     * Template HTML pour l'email de réinitialisation
     */
    protected function getPasswordResetEmailTemplate($name, $token, $resetLink, $email): string
    {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; color: white; text-align: center; border-radius: 5px 5px 0 0; }
                .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 5px 5px; }
                .code-box { background: white; border: 2px solid #667eea; padding: 20px; text-align: center; margin: 20px 0; border-radius: 5px; }
                .code { font-size: 32px; font-weight: bold; color: #667eea; letter-spacing: 5px; }
                .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .footer { background: #e8e8e8; padding: 15px; text-align: center; font-size: 12px; color: #666; }
                .warning { background: #fff3cd; border-left: 4px solid #ffc107; padding: 10px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🔐 Réinitialisation de Mot de Passe</h1>
                </div>
                <div class="content">
                    <p>Bonjour <strong>$name</strong>,</p>
                    
                    <p>Vous avez demandé une réinitialisation de votre mot de passe Barbero. Voici votre code de vérification:</p>
                    
                    <div class="code-box">
                        <p style="margin: 0; font-size: 14px; color: #999;">Votre code de réinitialisation</p>
                        <div class="code">$token</div>
                        <p style="margin: 10px 0 0 0; color: #666; font-size: 12px;">⏰ Ce code expire dans 1 heure</p>
                    </div>
                    
                    <p>Vous pouvez également utiliser ce lien directement:</p>
                    <p><a href="$resetLink" class="button">Réinitialiser mon mot de passe</a></p>
                    
                    <div class="warning">
                        <strong>⚠️ Important:</strong> Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer cet email et contacter notre support immédiatement.
                    </div>
                    
                    <p style="margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px; font-size: 12px; color: #999;">
                        Cet email a été envoyé à <strong>$email</strong>.<br>
                        Ne partagez jamais votre code avec quiconque.
                    </p>
                </div>
                <div class="footer">
                    <p>© 2026 Barbero. Tous les droits réservés.</p>
                    <p><a href="https://barbero.app" style="color: #667eea; text-decoration: none;">www.barbero.app</a></p>
                </div>
            </div>
        </body>
        </html>
        HTML;
    }

    /**
     * Envoyer un email générique
     */
    public function sendEmail($to, $subject, $htmlBody, $name = null): bool
    {
        try {
            $mail = new PHPMailer(true);
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->isSMTP();
            $mail->Host = env('MAIL_HOST', 'smtp.mailtrap.io');
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');
            $mail->Password = env('MAIL_PASSWORD');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
            $mail->Port = env('MAIL_PORT', 2525);
            $mail->CharSet = PHPMailer::CHARSET_UTF8;
            $mail->isHTML(true);

            $mail->addAddress($to, $name);
            $mail->setFrom(env('MAIL_FROM_ADDRESS', 'noreply@barbero.app'), env('MAIL_FROM_NAME', 'Barbero'));
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = strip_tags($htmlBody);

            return $mail->send();
        } catch (Exception $e) {
            \Log::error('Email Send Error', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage(),
            ]);
            throw new \Exception('Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
        }
    }

    /**
     * Envoyer un SMS de réinitialisation (futur)
     */
    public function sendPasswordResetSms($phone, $token, $name = 'Utilisateur'): bool
    {
        // TODO: Intégrer avec Firebase Cloud Messaging ou Twilio
        
        \Log::info('Password Reset SMS - To Be Implemented', [
            'phone' => $phone,
            'token' => substr($token, 0, 3) . '***',
            'name' => $name,
        ]);

        return true;
    }
}
