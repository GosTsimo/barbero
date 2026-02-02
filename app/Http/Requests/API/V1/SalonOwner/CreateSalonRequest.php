<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class CreateSalonRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Champs obligatoires
            'name' => 'required|string|max:255|min:2',
            'address' => 'required|string|max:500|min:5',
            'city' => 'required|string|max:100|min:2',
            'phone' => 'required|string|max:20|min:7|regex:/^[+]?[0-9\s\-()]+$/',
            'email' => 'required|email|max:255',
            
            // Champs optionnels
            'description' => 'nullable|string|max:2000',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'website' => 'nullable|url|max:255',
            'timezone' => 'nullable|string|timezone|max:255',
            'currency' => 'nullable|string|size:3|uppercase',
            'booking_lead_time_hours' => 'nullable|integer|min:0|max:720',
            'cancellation_window_hours' => 'nullable|integer|min:0|max:720',
            'auto_confirm_bookings' => 'nullable|boolean',
            'price_range' => 'nullable|in:budget,mid,premium,luxury',
            'capacity' => 'nullable|integer|min:1|max:500',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Nom du salon
            'name.required' => 'Le nom du salon est obligatoire',
            'name.string' => 'Le nom du salon doit être du texte',
            'name.max' => 'Le nom du salon ne doit pas dépasser 255 caractères',
            'name.min' => 'Le nom du salon doit contenir au moins 2 caractères',

            // Adresse
            'address.required' => 'L\'adresse est obligatoire',
            'address.string' => 'L\'adresse doit être du texte',
            'address.max' => 'L\'adresse ne doit pas dépasser 500 caractères',
            'address.min' => 'L\'adresse doit contenir au moins 5 caractères',

            // Ville
            'city.required' => 'La ville est obligatoire',
            'city.string' => 'La ville doit être du texte',
            'city.max' => 'La ville ne doit pas dépasser 100 caractères',
            'city.min' => 'La ville doit contenir au moins 2 caractères',

            // Téléphone
            'phone.required' => 'Le numéro de téléphone est obligatoire',
            'phone.string' => 'Le numéro de téléphone doit être du texte',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères',
            'phone.min' => 'Le numéro de téléphone doit contenir au moins 7 caractères',
            'phone.regex' => 'Le format du numéro de téléphone est invalide',

            // Email
            'email.required' => 'L\'email du salon est obligatoire',
            'email.email' => 'L\'email du salon doit être valide',
            'email.max' => 'L\'email du salon ne doit pas dépasser 255 caractères',

            // Description
            'description.string' => 'La description doit être du texte',
            'description.max' => 'La description ne doit pas dépasser 2000 caractères',

            // Code postal
            'postal_code.string' => 'Le code postal doit être du texte',
            'postal_code.max' => 'Le code postal ne doit pas dépasser 20 caractères',

            // Latitude/Longitude
            'latitude.numeric' => 'La latitude doit être un nombre',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            'longitude.numeric' => 'La longitude doit être un nombre',
            'longitude.between' => 'La longitude doit être entre -180 et 180',

            // Site web
            'website.url' => 'Le site web doit être une URL valide',
            'website.max' => 'Le site web ne doit pas dépasser 255 caractères',

            // Fuseau horaire
            'timezone.string' => 'Le fuseau horaire doit être du texte',
            'timezone.timezone' => 'Le fuseau horaire doit être valide',
            'timezone.max' => 'Le fuseau horaire ne doit pas dépasser 255 caractères',

            // Devise
            'currency.string' => 'La devise doit être du texte',
            'currency.size' => 'La devise doit contenir exactement 3 caractères',
            'currency.uppercase' => 'La devise doit être en majuscules',

            // Délai de réservation
            'booking_lead_time_hours.integer' => 'Le délai de réservation doit être un nombre entier',
            'booking_lead_time_hours.min' => 'Le délai de réservation ne doit pas être inférieur à 0',
            'booking_lead_time_hours.max' => 'Le délai de réservation ne doit pas dépasser 720 heures',

            // Délai d\'annulation
            'cancellation_window_hours.integer' => 'Le délai d\'annulation doit être un nombre entier',
            'cancellation_window_hours.min' => 'Le délai d\'annulation ne doit pas être inférieur à 0',
            'cancellation_window_hours.max' => 'Le délai d\'annulation ne doit pas dépasser 720 heures',

            // Confirmation automatique
            'auto_confirm_bookings.boolean' => 'La confirmation automatique doit être un booléen',

            // Gamme de prix
            'price_range.in' => 'La gamme de prix doit être: budget, mid, premium ou luxury',

            // Capacité
            'capacity.integer' => 'La capacité doit être un nombre entier',
            'capacity.min' => 'La capacité doit être d\'au moins 1',
            'capacity.max' => 'La capacité ne doit pas dépasser 500',
        ];
    }
}
