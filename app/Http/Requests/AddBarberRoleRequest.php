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
            'id_salon' => 'required|integer|exists:salons,id_salon',
            'specializations' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'years_of_experience' => 'nullable|integer|min:0|max:50',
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
            'years_of_experience.max' => 'L\'expérience ne peut pas dépasser 50 ans',
            'specializations.max' => 'La spécialisation ne peut pas dépasser 255 caractères',
            'id_salon.required' => 'Un salon est obligatoire',
            'id_salon.exists' => 'Le salon sélectionné n\'existe pas',
        ];
    }
}
