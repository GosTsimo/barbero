<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Données utilisateur obligatoires
            'email' => [
                'nullable',
                'email:rfc,dns',
                'unique:users,email',
                'max:255'
            ],
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[\pL\s\-\']+$/u' // Lettres, espaces, tirets, apostrophes
            ],
            'phone_number' => [
                'required',
                'string',
                'regex:/^\+?[0-9\s\-\(\)]{8,20}$/',
                'unique:users,phone_number'
            ],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],

            // Données client optionnelles
            'gender' => [
                'nullable',
                'string',
                'in:male,female,other'
            ],
            'date_of_birth' => [
                'nullable',
                'date',
                'before:today',
                'after:1900-01-01'
            ],
            'preferred_service' => [
                'nullable',
                'string',
                'max:100'
            ],

            // Informations du device
            'device_type' => [
                'nullable',
                'string',
                'in:mobile,tablet,web'
            ],
            'device_id' => [
                'nullable',
                'string',
                'max:255'
            ],
            'device_token' => [
                'nullable',
                'string',
                'max:500'
            ],

            // Préférences
            'language' => [
                'nullable',
                'string',
                'in:FR,EN,AR,ES'
            ],

            // Consentements RGPD/Cookies
            'consent_marketing' => [
                'nullable',
                'boolean'
            ],
            'consent_analytics' => [
                'nullable',
                'boolean'
            ],
            'consent_cookies' => [
                'nullable',
                'boolean'
            ],
            'consent_sms' => [
                'nullable',
                'boolean'
            ],
            'consent_email' => [
                'nullable',
                'boolean'
            ],

            // Parrainage (optionnel)
            'referral_code' => [
                'nullable',
                'string',
                'max:20',
                'exists:clients,referral_code'
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Email
            'email.required' => 'L\'adresse email est requise',
            'email.email' => 'L\'adresse email doit être valide',
            'email.unique' => 'Cette adresse email est déjà enregistrée',
            'email.max' => 'L\'email ne doit pas dépasser 255 caractères',

            // Nom
            'name.required' => 'Le nom complet est requis',
            'name.string' => 'Le nom doit être un texte valide',
            'name.min' => 'Le nom doit contenir au moins 3 caractères',
            'name.max' => 'Le nom ne doit pas dépasser 100 caractères',
            'name.regex' => 'Le nom contient des caractères invalides (lettres, espaces, tirets et apostrophes autorisés)',

            // Téléphone
            'phone_number.required' => 'Le numéro de téléphone est requis',
            'phone_number.string' => 'Le numéro de téléphone doit être valide',
            'phone_number.regex' => 'Le format du téléphone est invalide (ex: +212611223344)',
            'phone_number.unique' => 'Ce numéro de téléphone est déjà enregistré',

            // Mot de passe
            'password.required' => 'Le mot de passe est requis',
            'password.confirmed' => 'Les mots de passe ne correspondent pas',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères',
            'password.regex' => 'Le mot de passe doit contenir majuscules, minuscules, chiffres et caractères spéciaux',

            // Genre
            'gender.in' => 'Le genre doit être: male, female ou other',

            // Date de naissance
            'date_of_birth.date' => 'La date de naissance doit être au format valide',
            'date_of_birth.before' => 'La date de naissance doit être dans le passé',
            'date_of_birth.after' => 'La date de naissance n\'est pas valide',

            // Device
            'device_type.in' => 'Le type de device doit être: mobile, tablet ou web',
            'device_token.max' => 'Le token du device est trop long',

            // Langue
            'language.in' => 'La langue doit être: FR, EN, AR ou ES',

            // Consentements
            'consent_marketing.boolean' => 'Le consentement marketing doit être un booléen',
            'consent_analytics.boolean' => 'Le consentement analytics doit être un booléen',
            'consent_cookies.boolean' => 'Le consentement cookies doit être un booléen',
            'consent_sms.boolean' => 'Le consentement SMS doit être un booléen',
            'consent_email.boolean' => 'Le consentement email doit être un booléen',

            // Parrainage
            'referral_code.exists' => 'Le code de parrainage n\'existe pas',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower($this->email),
            'phone_number' => str_replace([' ', '-', '(', ')'], '', $this->phone_number),
            'language' => strtoupper($this->language ?? 'FR'),
        ]);
    }

    /**
     * Get the validated data from the request.
     */
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Supprimer le password_confirmation avant de retourner
        if (is_array($validated)) {
            unset($validated['password_confirmation']);
        }

        return $validated;
    }
}
