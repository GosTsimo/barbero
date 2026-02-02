<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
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
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|regex:/^[0-9]{5}$/',
            'country' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'address.required' => 'L\'adresse est requise',
            'address.string' => 'L\'adresse doit être une chaîne de caractères',
            'address.max' => 'L\'adresse ne peut pas dépasser 255 caractères',
            
            'city.required' => 'La ville est requise',
            'city.string' => 'La ville doit être une chaîne de caractères',
            'city.max' => 'La ville ne peut pas dépasser 100 caractères',
            
            'postal_code.required' => 'Le code postal est requis',
            'postal_code.regex' => 'Le code postal doit contenir 5 chiffres',
            
            'country.string' => 'Le pays doit être une chaîne de caractères',
            'country.max' => 'Le pays ne peut pas dépasser 100 caractères',
            
            'region.string' => 'La région doit être une chaîne de caractères',
            'region.max' => 'La région ne peut pas dépasser 100 caractères',
            
            'latitude.numeric' => 'La latitude doit être un nombre',
            'latitude.between' => 'La latitude doit être entre -90 et 90',
            
            'longitude.numeric' => 'La longitude doit être un nombre',
            'longitude.between' => 'La longitude doit être entre -180 et 180',
        ];
    }
}
