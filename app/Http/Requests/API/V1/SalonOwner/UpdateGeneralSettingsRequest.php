<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingsRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Salon basic info
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'phone' => 'nullable|regex:/^\+?[1-9]\d{1,14}$/',
            'email' => 'nullable|email:rfc,dns|max:255',
            'website' => 'nullable|url|max:255',
            'timezone' => 'nullable|timezone',
            'currency' => 'nullable|string|size:3',
            'price_range' => 'nullable|string|in:budget,moderate,expensive,luxury',
            'capacity' => 'nullable|integer|min:1|max:1000',
            
            // Social media
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du salon est requis',
            'name.string' => 'Le nom doit être une chaîne de caractères',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            
            'description.string' => 'La description doit être une chaîne de caractères',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères',
            
            'phone.regex' => 'Le numéro de téléphone est invalide',
            
            'email.email' => 'L\'email est invalide',
            
            'website.url' => 'L\'URL du site web est invalide',
            
            'timezone.timezone' => 'Le fuseau horaire est invalide',
            
            'currency.size' => 'Le code devise doit contenir exactement 3 caractères',
            
            'price_range.in' => 'La gamme de prix doit être: budget, moderate, expensive ou luxury',
            
            'capacity.integer' => 'La capacité doit être un nombre entier',
            'capacity.min' => 'La capacité doit être au moins 1',
            'capacity.max' => 'La capacité ne peut pas dépasser 1000',
            
            'facebook_url.url' => 'L\'URL Facebook est invalide',
            'instagram_url.url' => 'L\'URL Instagram est invalide',
            'twitter_url.url' => 'L\'URL Twitter est invalide',
            'tiktok_url.url' => 'L\'URL TikTok est invalide',
        ];
    }
}
