<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBarberRequest extends FormRequest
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
            'years_of_experience' => 'nullable|integer|min:0|max:100',
            'biography' => 'nullable|string|max:1000',
            'status' => 'sometimes|in:ACTIVE,INACTIVE,ON_LEAVE',
            'services' => 'nullable|array',
            'services.*' => 'integer|exists:services,id_service',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'years_of_experience.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'years_of_experience.min' => 'Les années d\'expérience ne peuvent pas être négatives',
            'years_of_experience.max' => 'Les années d\'expérience ne peuvent pas dépasser 100',

            'biography.string' => 'La biographie doit être du texte',
            'biography.max' => 'La biographie ne peut pas dépasser 1000 caractères',

            'status.in' => 'Le statut doit être l\'un de: ACTIVE, INACTIVE, ON_LEAVE',

            'services.array' => 'Les services doivent être un tableau',
            'services.*.integer' => 'Chaque service doit être un ID numérique',
            'services.*.exists' => 'Un ou plusieurs services n\'existent pas',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'years_of_experience' => 'Années d\'expérience',
            'biography' => 'Biographie',
            'status' => 'Statut',
            'services' => 'Services',
        ];
    }
}
