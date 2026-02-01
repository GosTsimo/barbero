<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|regex:/^[0-9+\-\s()]*$/|max:20|unique:users,phone_number,' . auth('sanctum')->id() . ',id_user',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today',
            'language' => 'nullable|in:FR,EN,AR,ES',
            'preferred_service' => 'nullable|string|max:255',
            'hair_type' => 'nullable|string|max:100',
            'beard_type' => 'nullable|string|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères',
            'phone_number.regex' => 'Le numéro de téléphone n\'est pas valide',
            'phone_number.unique' => 'Ce numéro de téléphone est déjà utilisé',
            'phone_number.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères',
            'gender.in' => 'Le genre doit être male, female ou other',
            'date_of_birth.before' => 'La date de naissance doit être antérieure à aujourd\'hui',
            'language.in' => 'La langue doit être FR, EN, AR ou ES',
        ];
    }
}
