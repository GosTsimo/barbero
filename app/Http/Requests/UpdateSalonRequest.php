<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSalonRequest extends FormRequest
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
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'logo_url' => 'nullable|string|max:500|url',
            'address' => 'sometimes|required|string|max:500',
            'city' => 'sometimes|required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'phone' => 'sometimes|required|string|max:20',
            'email' => 'sometimes|required|email|max:255',
            'website' => 'nullable|string|max:500|url',
            'currency' => 'sometimes|required|string|size:3',
            'cancellation_window_hours' => 'sometimes|required|integer|min:0|max:720',
            'price_range' => 'nullable|string|in:budget,standard,premium,luxury',
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du salon est obligatoire',
            'name.max' => 'Le nom du salon ne doit pas dépasser 255 caractères',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères',
            'logo_url.url' => 'L\'URL du logo doit être une URL valide',
            'address.required' => 'L\'adresse est obligatoire',
            'address.max' => 'L\'adresse ne doit pas dépasser 500 caractères',
            'city.required' => 'La ville est obligatoire',
            'postal_code.max' => 'Le code postal ne doit pas dépasser 20 caractères',
            'latitude.numeric' => 'La latitude doit être un nombre',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            'longitude.numeric' => 'La longitude doit être un nombre',
            'longitude.between' => 'La longitude doit être entre -180 et 180',
            'phone.required' => 'Le numéro de téléphone est obligatoire',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères',
            'email.required' => 'L\'email est obligatoire',
            'email.email' => 'L\'email doit être une adresse email valide',
            'website.url' => 'Le site web doit être une URL valide',
            'currency.required' => 'La devise est obligatoire',
            'currency.size' => 'La devise doit être un code ISO 4217 (3 caractères)',
            'cancellation_window_hours.required' => 'La fenêtre d\'annulation est obligatoire',
            'cancellation_window_hours.integer' => 'La fenêtre d\'annulation doit être un nombre entier',
            'cancellation_window_hours.min' => 'La fenêtre d\'annulation doit être au minimum 0',
            'cancellation_window_hours.max' => 'La fenêtre d\'annulation ne doit pas dépasser 720 heures',
            'price_range.in' => 'La gamme de prix doit être l\'une des suivantes: budget, standard, premium, luxury',
        ];
    }
}
