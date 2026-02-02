<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class AddSalonOwnerRoleRequest extends FormRequest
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
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'logo_url' => 'nullable|url|max:500',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'currency' => 'nullable|string|size:3|regex:/^[A-Z]{3}$/',
            'booking_lead_time_hours' => 'nullable|integer|min:0|max:720',
            'auto_confirm_bookings' => 'nullable|boolean',
            'cancellation_window_hours' => 'nullable|integer|min:0|max:720',
            'timezone' => 'nullable|timezone',
            'price_range' => 'nullable|in:budget,mid,premium,luxury',
            'capacity' => 'nullable|integer|min:1|max:1000',
        ];
    }

    /**
     * Get custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'id_salon.required' => 'L\'ID du salon est obligatoire',
            'id_salon.integer' => 'L\'ID du salon doit être un entier',
            'id_salon.exists' => 'Le salon n\'existe pas',
            
            'name.required' => 'Le nom du salon est obligatoire',
            'name.string' => 'Le nom du salon doit être une chaîne de caractères',
            'name.max' => 'Le nom du salon ne doit pas dépasser 255 caractères',
            
            'description.string' => 'La description doit être une chaîne de caractères',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
            
            'logo_url.url' => 'L\'URL du logo doit être une URL valide',
            'logo_url.max' => 'L\'URL du logo ne doit pas dépasser 500 caractères',
            
            'address.required' => 'L\'adresse est obligatoire',
            'address.string' => 'L\'adresse doit être une chaîne de caractères',
            'address.max' => 'L\'adresse ne doit pas dépasser 500 caractères',
            
            'city.required' => 'La ville est obligatoire',
            'city.string' => 'La ville doit être une chaîne de caractères',
            'city.max' => 'La ville ne doit pas dépasser 100 caractères',
            
            'postal_code.string' => 'Le code postal doit être une chaîne de caractères',
            'postal_code.max' => 'Le code postal ne doit pas dépasser 20 caractères',
            
            'phone.required' => 'Le numéro de téléphone est obligatoire',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères',
            
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être une adresse email valide',
            'email.max' => 'L\'email ne doit pas dépasser 255 caractères',
            
            'website.url' => 'Le site web doit être une URL valide',
            'website.max' => 'Le site web ne doit pas dépasser 255 caractères',
            
            'currency.size' => 'La devise doit être un code ISO à 3 caractères (ex: EUR, USD)',
            'currency.regex' => 'La devise doit être un code ISO à 3 lettres majuscules',
            
            'booking_lead_time_hours.integer' => 'Le délai minimum doit être un entier',
            'booking_lead_time_hours.min' => 'Le délai minimum doit être au moins 0',
            'booking_lead_time_hours.max' => 'Le délai minimum ne doit pas dépasser 720 heures',
            
            'auto_confirm_bookings.boolean' => 'La confirmation automatique doit être un booléen',
            
            'cancellation_window_hours.integer' => 'La fenêtre d\'annulation doit être un entier',
            'cancellation_window_hours.min' => 'La fenêtre d\'annulation doit être au moins 0',
            'cancellation_window_hours.max' => 'La fenêtre d\'annulation ne doit pas dépasser 720 heures',
            
            'timezone.timezone' => 'Le fuseau horaire doit être un fuseau horaire valide',
            
            'price_range.in' => 'La gamme de prix doit être l\'une des valeurs: budget, mid, premium, luxury',
            
            'capacity.integer' => 'La capacité doit être un entier',
            'capacity.min' => 'La capacité doit être au moins 1',
            'capacity.max' => 'La capacité ne doit pas dépasser 1000',
        ];
    }
}
