<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateBarberRequest extends FormRequest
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
            'id_user' => 'required|integer|exists:users,id_user|unique:barbers,id_user',
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'years_of_experience' => 'nullable|integer|min:0|max:100',
            'biography' => 'nullable|string|max:1000',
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
            'id_user.required' => 'L\'ID utilisateur est obligatoire',
            'id_user.integer' => 'L\'ID utilisateur doit être un nombre entier',
            'id_user.exists' => 'L\'utilisateur n\'existe pas',
            'id_user.unique' => 'Cet utilisateur est déjà un coiffeur',

            'id_salon.required' => 'L\'ID du salon est obligatoire',
            'id_salon.integer' => 'L\'ID du salon doit être un nombre entier',
            'id_salon.exists' => 'Le salon n\'existe pas',

            'years_of_experience.integer' => 'Les années d\'expérience doivent être un nombre entier',
            'years_of_experience.min' => 'Les années d\'expérience ne peuvent pas être négatives',
            'years_of_experience.max' => 'Les années d\'expérience ne peuvent pas dépasser 100',

            'biography.string' => 'La biographie doit être du texte',
            'biography.max' => 'La biographie ne peut pas dépasser 1000 caractères',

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
            'id_user' => 'Utilisateur',
            'id_salon' => 'Salon',
            'years_of_experience' => 'Années d\'expérience',
            'biography' => 'Biographie',
            'services' => 'Services',
        ];
    }
}
