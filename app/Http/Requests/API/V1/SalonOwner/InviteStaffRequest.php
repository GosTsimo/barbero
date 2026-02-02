<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class InviteStaffRequest extends FormRequest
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
            'email' => 'required|email|max:255',
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'role' => 'required|in:manager,barber,receptionist,accountant,admin',
            'start_date' => 'nullable|date|date_format:Y-m-d',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'fixed_salary' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'email.required' => 'L\'email est requis',
            'email.email' => 'L\'email doit être valide',
            'name.required' => 'Le nom est requis',
            'role.required' => 'Le rôle est requis',
            'role.in' => 'Le rôle sélectionné est invalide (manager, barber, receptionist, accountant, admin)',
            'salon_id.exists' => 'Le salon spécifié n\'existe pas',
            'start_date.date_format' => 'La date de début doit être au format Y-m-d',
            'commission_percentage.max' => 'Le pourcentage de commission ne peut pas dépasser 100',
            'fixed_salary.min' => 'Le salaire fixe doit être positif',
        ];
    }
}
