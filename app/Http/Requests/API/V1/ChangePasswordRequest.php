<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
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
     * @return array
     */
    public function rules()
    {
        return [
            'current_password' => ['required', 'string', 'min:6'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
            'new_password_confirmation' => ['required', 'string', 'min:8'],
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
            'current_password.required' => 'Mot de passe actuel requis',
            'new_password.required' => 'Nouveau mot de passe requis',
            'new_password.min' => 'Nouveau mot de passe doit contenir au moins 8 caractères',
            'new_password.confirmed' => 'Les nouveaux mots de passe ne correspondent pas',
            'new_password.different' => 'Le nouveau mot de passe doit être différent du mot de passe actuel',
        ];
    }
}
