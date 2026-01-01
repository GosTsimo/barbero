<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddSalonOwnerRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // L'authentification est gérée par le middleware auth:sanctum
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'business_name' => 'required|string|max:255',
            'salon_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'currency' => 'nullable|string|size:3',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'business_name.required' => 'Le nom de l\'entreprise est obligatoire',
            'business_name.max' => 'Le nom de l\'entreprise ne peut pas dépasser 255 caractères',
            'salon_name.required' => 'Le nom du salon est obligatoire',
            'salon_name.max' => 'Le nom du salon ne peut pas dépasser 255 caractères',
            'address.max' => 'L\'adresse ne peut pas dépasser 500 caractères',
            'city.max' => 'La ville ne peut pas dépasser 100 caractères',
            'phone.max' => 'Le téléphone ne peut pas dépasser 20 caractères',
            'currency.size' => 'La devise doit être un code ISO à 3 lettres (EUR, USD, etc.)',
        ];
    }
}
