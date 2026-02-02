<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSalonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'nullable|string|min:3|max:255',
            'description' => 'nullable|string|max:1000',
            'address' => 'nullable|string|min:5|max:500',
            'city' => 'nullable|string|min:2|max:100',
            'postal_code' => 'nullable|string|regex:/^[0-9]{5}$/',
            'phone' => 'nullable|string|regex:/^[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}$/',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url',
            'timezone' => 'nullable|timezone',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'booking_lead_time_hours' => 'nullable|integer|min:0|max:720',
            'auto_confirm_bookings' => 'nullable|boolean',
            'currency' => 'nullable|string|size:3',
            'cancellation_window_hours' => 'nullable|integer|min:0|max:720',
            'price_range' => 'nullable|in:budget,mid,premium,luxury',
            'capacity' => 'nullable|integer|min:1|max:500'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Le nom du salon est requis',
            'name.min' => 'Le nom du salon doit contenir au moins 3 caractères',
            'name.max' => 'Le nom du salon ne peut pas dépasser 255 caractères',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères',
            'address.min' => 'L\'adresse doit contenir au moins 5 caractères',
            'address.max' => 'L\'adresse ne peut pas dépasser 500 caractères',
            'city.min' => 'La ville doit contenir au moins 2 caractères',
            'city.max' => 'La ville ne peut pas dépasser 100 caractères',
            'postal_code.regex' => 'Le code postal doit être au format français (5 chiffres)',
            'phone.regex' => 'Le numéro de téléphone est invalide',
            'email.email' => 'L\'adresse email est invalide',
            'website.url' => 'L\'URL du site web est invalide',
            'timezone.timezone' => 'Le fuseau horaire est invalide',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            'longitude.between' => 'La longitude doit être entre -180 et 180',
            'booking_lead_time_hours.min' => 'Le délai de réservation ne peut pas être négatif',
            'booking_lead_time_hours.max' => 'Le délai de réservation ne peut pas dépasser 720 heures',
            'currency.size' => 'Le code devise doit être de 3 caractères',
            'cancellation_window_hours.min' => 'La fenêtre d\'annulation ne peut pas être négative',
            'cancellation_window_hours.max' => 'La fenêtre d\'annulation ne peut pas dépasser 720 heures',
            'price_range.in' => 'La gamme de prix doit être l\'une de: budget, mid, premium, luxury',
            'capacity.min' => 'La capacité doit être au moins 1',
            'capacity.max' => 'La capacité ne peut pas dépasser 500'
        ];
    }
}
