<?php

namespace App\Http\Requests\API\V1\SalonOwner;

use Illuminate\Foundation\Http\FormRequest;

class ListStaffRequest extends FormRequest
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
            'status' => 'nullable|in:active,inactive,on_leave,terminated',
            'role' => 'nullable|in:manager,barber,receptionist,accountant,admin',
            'search' => 'nullable|string|max:255',
            'sort_by' => 'nullable|in:created_at,name,status,role,start_date',
            'sort_order' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }

    /**
     * Get custom validation messages
     */
    public function messages(): array
    {
        return [
            'salon_id.exists' => 'Le salon spécifié n\'existe pas',
            'status.in' => 'Le statut sélectionné est invalide',
            'role.in' => 'Le rôle sélectionné est invalide',
            'sort_by.in' => 'Le paramètre de tri est invalide',
            'sort_order.in' => 'L\'ordre de tri doit être asc ou desc',
            'per_page.max' => 'Le nombre maximum d\'éléments par page est 100',
        ];
    }
}
