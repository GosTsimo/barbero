@component('mail::message')
# Réinitialiser votre mot de passe

Bonjour {{ $user->name }},

Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le bouton ci-dessous pour créer un nouveau mot de passe.

@component('mail::button', ['url' => $resetUrl])
Réinitialiser mon mot de passe
@endcomponent

**Important :** Ce lien expirera dans {{ $expiryMinutes }} minutes pour votre sécurité.

Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer cet email ou contacter notre support.

---

**Code de réinitialisation (si le lien ne fonctionne pas):**
```
{{ $resetToken }}
```

Merci,  
L'équipe Barbero
@endcomponent
