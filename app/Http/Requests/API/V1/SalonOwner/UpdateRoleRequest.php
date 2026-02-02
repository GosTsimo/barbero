<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoleRequest extends FormRequest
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
            'salon_id' => 'nullable|integer|exists:salons,id_salon',
            'role' => 'required|in:manager,barber,receptionist,accountant,admin',
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'role.required' => 'Le rôle est requis',
            'role.in' => 'Le rôle sélectionné est invalide (manager, barber, receptionist, accountant, admin)',
            'salon_id.exists' => 'Le salon spécifié n\'existe pas',
        ];
    }
}
