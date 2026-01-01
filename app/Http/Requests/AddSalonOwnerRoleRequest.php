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
        ];
    }
}
