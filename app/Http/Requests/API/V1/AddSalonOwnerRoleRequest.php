<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class AddSalonOwnerRoleRequest extends FormRequest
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
            'business_name' => 'required|string|max:255',
            'tax_id' => 'nullable|string|max:100',
        ];
    }

    /**
     * Get custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'business_name.required' => 'Le nom du business est obligatoire',
            'business_name.string' => 'Le nom du business doit être une chaîne de caractères',
            'business_name.max' => 'Le nom du business ne doit pas dépasser 255 caractères',
            
            'tax_id.string' => 'L\'ID fiscal doit être une chaîne de caractères',
            'tax_id.max' => 'L\'ID fiscal ne doit pas dépasser 100 caractères',
        ];
    }
}
