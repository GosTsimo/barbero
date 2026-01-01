<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddBarberRoleRequest extends FormRequest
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
            'years_of_experience' => 'required|integer|min:0|max:70',
            'specialization' => 'required|string|max:255',
            'id_salon' => 'required|integer|exists:salons,id_salon',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'years_of_experience.required' => 'L\'expérience en années est obligatoire',
            'years_of_experience.integer' => 'L\'expérience doit être un nombre',
            'years_of_experience.min' => 'L\'expérience doit être au minimum 0',
            'years_of_experience.max' => 'L\'expérience ne peut pas dépasser 70 ans',
            'specialization.required' => 'La spécialisation est obligatoire',
            'specialization.max' => 'La spécialisation ne peut pas dépasser 255 caractères',
            'id_salon.required' => 'Un salon est obligatoire',
            'id_salon.exists' => 'Le salon sélectionné n\'existe pas',
        ];
    }
}
