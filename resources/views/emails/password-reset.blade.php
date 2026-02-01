<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-bottom: 1px solid #ddd; }
        .content { padding: 20px; }
        .button { background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
        .footer { background-color: #f8f9fa; padding: 10px; text-align: center; font-size: 12px; border-top: 1px solid #ddd; }
        .code-block { background-color: #f4f4f4; padding: 15px; border-radius: 5px; word-break: break-all; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Réinitialiser votre mot de passe</h1>
        </div>
        
        <div class="content">
            <p>Bonjour {{ $user->name }},</p>
            
            <p>Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe.</p>
            
            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="button">Réinitialiser mon mot de passe</a>
            </div>
            
            <p style="color: #666; font-size: 14px;">
                <strong>Important :</strong> Ce lien expirera dans {{ $expiryMinutes }} minutes pour votre sécurité.
            </p>
            
            <p>Si le bouton ne fonctionne pas, copiez et collez ce lien dans votre navigateur :</p>
            <p><a href="{{ $resetUrl }}">{{ $resetUrl }}</a></p>
            
            <hr>
            
            <p><strong>Code de réinitialisation (si le lien ne fonctionne pas) :</strong></p>
            <div class="code-block">
                {{ $resetToken }}
            </div>
            
            <p style="color: #999; font-size: 12px;">
                Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer cet email ou contacter notre support.
            </p>
        </div>
        
        <div class="footer">
            <p>© 2026 Barbero. Tous droits réservés.</p>
            <p>Si vous avez des questions, contactez-nous à support@barbero.app</p>
        </div>
    </div>
</body>
</html>

