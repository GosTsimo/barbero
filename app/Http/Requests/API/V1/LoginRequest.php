<?php

namespace App\Http\Requests\API\V1;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'email' => ['required', 'string', 'max:255'], // Peut être email ou phone
            'password' => ['required', 'string', 'min:6'],
            'device_token' => ['nullable', 'string'],
            'device_type' => ['nullable', 'string', 'in:ios,android,web,mobile'],
            'device_id' => ['nullable', 'string'],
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
            'email.required' => 'Email ou numéro de téléphone requis',
            'email.string' => 'Email ou numéro de téléphone doit être une chaîne',
            'password.required' => 'Mot de passe requis',
            'password.min' => 'Mot de passe doit contenir au moins 6 caractères',
            'device_type.in' => 'Type de device invalide (mobile, web, tablet)',
        ];
    }
}

