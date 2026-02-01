<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddBarberServiceRequest extends FormRequest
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
            'id_service' => 'required|integer|exists:services,id_service',
            'proficiency_level' => 'required|string|in:junior,regular,senior,expert',
            'is_preferred' => 'sometimes|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'id_service.required' => 'Le service est requis.',
            'id_service.integer' => 'L\'ID du service doit être un nombre.',
            'id_service.exists' => 'Le service sélectionné n\'existe pas.',
            'proficiency_level.required' => 'Le niveau de compétence est requis.',
            'proficiency_level.in' => 'Le niveau de compétence doit être junior, regular, senior ou expert.',
            'is_preferred.boolean' => 'Le champ préféré doit être un booléen.',
        ];
    }
}
